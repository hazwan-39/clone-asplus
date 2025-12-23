<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Subscription;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PackageController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('package_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.package.index');
    }

    public function viewResult($order_ref)
    {
        $subscription = Subscription::where('order_ref', $order_ref)->firstOrFail();

        return view('userview.package.result-subscription')
            ->with([
                'paid' => $subscription->status_payment == 'approved' ? true : false,
            ]);
    }
}
