<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrderItem;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PurchaseOrderItemController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('purchase_order_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purchase-order-item.index');
    }

    public function create()
    {
        abort_if(Gate::denies('purchase_order_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purchase-order-item.create');
    }

    public function edit(PurchaseOrderItem $purchaseOrderItem)
    {
        abort_if(Gate::denies('purchase_order_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purchase-order-item.edit', compact('purchaseOrderItem'));
    }

    public function show(PurchaseOrderItem $purchaseOrderItem)
    {
        abort_if(Gate::denies('purchase_order_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderItem->load('purchaseOrder', 'product', 'tax', 'team');

        return view('admin.purchase-order-item.show', compact('purchaseOrderItem'));
    }
}
