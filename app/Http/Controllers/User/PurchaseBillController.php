<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PurchaseBill;
use App\Models\PurchaseOrder;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PurchaseBillController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('purchase_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.purchase.purchase-bill.index');
    }

    public function create()
    {
        abort_if(Gate::denies('purchase_order_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.purchase.purchase-bill.create');
    }

    public function edit(PurchaseBill $purchaseBill)
    {
        abort_if(Gate::denies('purchase_order_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.purchase.purchase-bill.edit', compact('purchaseBill'));
    }

    public function show(PurchaseBill $purchaseBill)
    {
        abort_if(Gate::denies('purchase_order_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseBill->load('supplier', 'team');

        return view('userview.purchase.purchase-bill.show', compact('purchaseBill'));
    }

    public function viewPurchaseBill($company_name, $random_number)
    {
        return view('userview.purchase.purchase-bill.show-purchase-bill', compact('company_name', 'random_number'));
    }

    public function viewReceipt($company_name, $random_number)
    {
        return view('userview.purchase.purchase-bill.show-receipt', compact('company_name', 'random_number'));
    }
}
