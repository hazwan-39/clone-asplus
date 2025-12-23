<?php

namespace App\Http\Controllers\PaymentCallback;

use Illuminate\Http\Request;
use App\Support\BillPlz;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionReceipt;
use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class BillplzController extends Controller
{
    private $x_signature;

    public function __construct()
    {
        $this->x_signature = config('services.billplz.x_signature');
    }

    //redirect from billplz
    public function billplzRedirect(Request $request)
    {
        //validate the signature
        $status = BillPlz::getXSignature($this->x_signature, $request->billplz, 'bill_redirect');
        $subscription = Subscription::where('billing_id', $request->billplz['id'])->first();


        if ($subscription) {
            if ($subscription->status_payment != 'approved') {
                $payment_status = 'failed';
                $payment_paid_at = Carbon::now();
                $subscription_status = 'pending';

                if ($status && $request->billplz['paid'] == "true") {
                    $payment_status = $request->billplz['paid'] == "true" ? 'approved' : 'failed';
                    $payment_paid_at = Carbon::parse($request->billplz['paid_at']);
                    $subscription_status = 'active';

                    Subscription::where('company_id', $subscription->company_id)->where('status', 'active')->update(['status'=>'inactive']);
                }

                DB::beginTransaction();

                try {
                    $subscription->status_payment = $payment_status;
                    $subscription->payment_paid_at = $payment_paid_at;
                    $subscription->status = $subscription_status;
                    $subscription->payment_type = 'billplz';
                    $subscription->save();

                    Mail::to($subscription->user->email)->send(new SubscriptionReceipt($subscription));
                    
                    if ($status && $request->billplz['paid'] == "true") {
                        if($subscription->package->is_lifetime == 1){
                            $package = $subscription->package;
                            if($package->limit_subscribers > 0){
                                if($package->limit_subscribers == 1){
                                    $package->status = "deactive";
                                }
                                $package->limit_subscribers = $package->limit_subscribers - 1;
                            }else if($package->status == "active"){
                                $package->status = "deactive";
                            }
                            $package->save();
                            $subscription->end_date('2037-12-31 23:59:59');
                            $subscription->save();
                        }
                    }

                    DB::commit();
                } catch (Exception $e) {
                    DB::rollBack();
                }
            }

            return redirect()->route('subscription.viewresult', [$subscription->order_ref]);
        }

        // if order not found, abort
        abort('500');
    }

    //callback from billplz
    public function billplzCallback(Request $request)
    {
        $status = BillPlz::getXSignature($this->x_signature, $request->all(), 'bill_callback');
        $subscription = Subscription::where('billing_id', $request->id)->first();

        if ($subscription) {
            if ($subscription->status != 'approved') {
                $payment_status = 'failed';
                $payment_paid_at = Carbon::now();
                $subscription_status = 'pending';

                if ($status && $request->paid == "true" ) {
                    $payment_status = $request->paid == "true" ? 'approved' : 'failed';
                    $payment_paid_at = Carbon::parse($request->paid_at);
                    $subscription_status = 'active';

                    Subscription::where('company_id', $subscription->company_id)->where('status', 'active')->update(['status'=>'inactive']);
                }

                DB::beginTransaction();

                try {
                    $subscription->status_payment = $payment_status;
                    $subscription->payment_paid_at = $payment_paid_at;
                    $subscription->status = $subscription_status;
                    $subscription->payment_type = 'billplz';
                    $subscription->save();
                    
                    if ($status && $request->paid == "true" ) {
                        if($subscription->package->is_lifetime == 1){
                            $package = $subscription->package;
                            if($package->limit_subscribers > 0){
                                if($package->limit_subscribers == 1){
                                    $package->status = "deactive";
                                }
                                $package->limit_subscribers = $package->limit_subscribers - 1;
                            }else if($package->status == "active"){
                                $package->status = "deactive";
                            }
                            $package->save();
                        }
                    }

                    DB::commit();
                } catch (Exception $e) {
                    DB::rollBack();
                }

                if ($request->paid == "true") {
                    try {
                        Mail::to($subscription->user->email)->send(new SubscriptionReceipt($subscription));
                    } catch (Exception $e) {
                        report($e);
                    }
                }
            }
        }

        //required from billplz to send status 200.
        return response('', 200)
            ->header('Content-Type', 'text/plain');
    }
}