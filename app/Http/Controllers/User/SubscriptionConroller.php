<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Subscription;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SubscriptionConroller extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('package_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.subscription.index');
    }

    public function show($order_ref)
    {
        abort_if(Gate::denies('package_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.subscription.show-receipt', compact('order_ref'));
    }
}
