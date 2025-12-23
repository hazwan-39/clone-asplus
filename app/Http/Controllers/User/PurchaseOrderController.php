<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('purchase_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.purchase.purchase-orders.index');
    }

    public function create()
    {
        abort_if(Gate::denies('purchase_order_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.purchase.purchase-orders.create');
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        abort_if(Gate::denies('purchase_order_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.purchase.purchase-orders.edit', compact('purchaseOrder'));
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        abort_if(Gate::denies('purchase_order_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrder->load('supplier', 'team');

        return view('userview.purchase.purchase-orders.show', compact('purchaseOrder'));
    }

    public function viewPurchaseOrder($company_name, $random_number)
    {
        return view('userview.purchase.purchase-orders.show-purchase-order', compact('company_name', 'random_number'));
    }
}
