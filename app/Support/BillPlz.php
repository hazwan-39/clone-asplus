<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use App\Models\Subscription;
use Exception;

class BillPlz
{
    const PRODUCTION_URL = 'https://www.billplz.com/api/';
    const STAGING_URL = 'https://www.billplz-sandbox.com/api/';

    private $api_key;
    private $collection_id;

    public $is_staging;
    public $url;
    public $response;
    public $callback_url;
    public $redirect_url;

    public function __construct()
    {
        $this->api_key = config('services.billplz.api_key');
        $this->collection_id = config('services.billplz.collection_id');
        $this->is_staging = config('services.billplz.is_sandbox');
        $this->callback_url = config('services.billplz.callback_url');
        $this->redirect_url = config('services.billplz.redirect_url');
        $this->response = Http::withBasicAuth($this->api_key, '')->retry(3, 10000);
    }

    public function testConnection()
    {
        $this->url = $this->is_staging ? self::STAGING_URL : self::PRODUCTION_URL;

        try {
            $this->response = $this->response->get($this->url . 'v4/webhook_rank');
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function createBill(Subscription $subscription)
    {
        $this->url = $this->is_staging ? self::STAGING_URL : self::PRODUCTION_URL;

        //validate email
        $email = $subscription->user->email;

        if (empty($email)) {
            $email = 'noreply@akaunsimple.com';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email = 'noreply@akaunsimple.com';
        }

        //validate mobile
        // $mobile = $subscription->user->phone;
        // if (empty($mobile)) {
            $mobile = '';
        // }

        if (!empty($mobile)) {
            /* Strip all unwanted character */
            $mobile  = preg_replace('/[^0-9]/', '', $mobile);

            /* Add '6' if applicable */
            $mobile  = $mobile[0] === '0' ? '6' . $mobile  : $mobile;

            /* If the number doesn't have valid formatting, reject it */
            /* The ONLY valid format '<1 Number>' + <10 Numbers> or '<1 Number>' + <11 Numbers> */
            /* Example: '60141234567' or '601412345678' */
            if (!preg_match('/^(601).{8,9}$/', $mobile, $m)) {
                $mobile  = '';
            }
        }

        $amount = $subscription->price;
        if ($this->is_staging) {
            $amount = 1.00;
        }

        try {
            $this->response = $this->response->post($this->url . 'v3/bills', [
                'collection_id' => $this->collection_id,
                'email' => $email,
                'name' => $subscription->user->name,
                'mobile' => $mobile,
                'amount' => $amount * 100,
                'description' => 'Order Ref. ' . $subscription->order_ref,
                'callback_url' => $this->callback_url,
                'redirect_url' => $this->redirect_url,
            ]);

            return json_decode($this->response->body());
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function getBill($bill_id)
    {
        $this->url = $this->is_staging ? self::STAGING_URL : self::PRODUCTION_URL;

        $this->response = $this->response->get($this->url . 'v3/bills/' . $bill_id);

        return json_decode($this->response->body());
    }

    public static function deep_map_pairs($data = array())
    {
        $a = array();

        foreach ($data as $k => $v) {
            if ($k == 'x_signature') {
                continue;
            }
            if (is_array($v) && array_keys($v) !== range(0, count($v) - 1)) {
                $b = array();
                $dmp = self::deep_map_pairs($v);
                $flatted_dmp = new \RecursiveIteratorIterator(new \RecursiveArrayIterator($dmp));
                foreach ($flatted_dmp as $p) {
                    $b[] = $k . $p;
                }
                $a[] = $b;
            } else if (is_array($v)) {
                $b = array();
                foreach ($v as $c) {
                    $b[] = self::deep_map_pairs(array($k => $c));
                }
                $a[] = $b;
            } else {
                $a[] = $k . $v;
            }
        }

        return $a;
    }

    public static function getXSignature($x_signature_key, $request, $type = '')
    {

        if ($type == 'bill_redirect') {
            foreach ($request as $key => $d) {
                $data['billplz'][$key] = $d;
            }
        } else {
            $data = $request;
        }

        $deep_map_pairs = self::deep_map_pairs($data);

        if ($type == 'bill_redirect') {
            $flatted_new = new \RecursiveIteratorIterator(new \RecursiveArrayIterator($deep_map_pairs));

            $array_flatted = [];
            foreach ($flatted_new as $p) {
                $array_flatted[] = $p;
            }

            $compacted_af = array_filter($array_flatted, function ($var) {
                return ($var !== NULL && $var !== FALSE && $var !== "");
            });
        } else {
            $compacted_af = $deep_map_pairs;
        }


        sort($compacted_af, SORT_REGULAR | SORT_FLAG_CASE);
        $signing = implode('|', $compacted_af);

        $signed = hash_hmac('sha256', $signing, $x_signature_key);

        if ($type == 'bill_redirect') {
            $data = $data['billplz'];
        }

        if (hash_equals($signed, $data['x_signature'])) {
            return $status = true;
        }

        return $status = false;
    }
}