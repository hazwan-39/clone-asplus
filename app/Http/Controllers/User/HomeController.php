<?php

namespace App\Http\Controllers\User;

use LaravelDaily\LaravelCharts\Classes\LaravelChart;
use App\Models\Subscription;
use Carbon\Carbon;
use Hashids\Hashids;
use App\Support\BillPlz;

class HomeController
{
    public function index()
    {
        $subscription = Subscription::where('company_id', auth()->user()->company_id)->latest()->first();

        // if ($subscription->status_payment == 'pending') {
        //      // Billplz adapter
        //     $billplz_test = new BillPlz();
        //     // dd($billplz_test->testConnection());
        //     if ($billplz_test->testConnection()) {
        //         $billplz = new BillPlz();
        //         $response = $billplz->createBill($subscription);
        //         // dd( $response);
        //         $subscription->billing_id = $response->id;
        //         $subscription->gateway_charge = config('services.billplz.gateway_charge');
        //         $subscription->save();

        //         return redirect($response->url);
        //     }
        // }

        return view('userview.dashboard');
    }
}