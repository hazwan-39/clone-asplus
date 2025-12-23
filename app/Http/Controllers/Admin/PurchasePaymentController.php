<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchasePayment;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PurchasePaymentController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('purchase_payment_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purchase-payment.index');
    }

    public function create()
    {
        abort_if(Gate::denies('purchase_payment_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purchase-payment.create');
    }

    public function edit(PurchasePayment $purchasePayment)
    {
        abort_if(Gate::denies('purchase_payment_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purchase-payment.edit', compact('purchasePayment'));
    }

    public function show(PurchasePayment $purchasePayment)
    {
        abort_if(Gate::denies('purchase_payment_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchasePayment->load('purchaseOrder', 'paymentAccount', 'team');

        return view('admin.purchase-payment.show', compact('purchasePayment'));
    }
}
