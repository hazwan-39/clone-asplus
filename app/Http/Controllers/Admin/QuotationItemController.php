<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuotationItem;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QuotationItemController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('quotation_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.quotation-item.index');
    }

    public function create()
    {
        abort_if(Gate::denies('quotation_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.quotation-item.create');
    }

    public function edit(QuotationItem $quotationItem)
    {
        abort_if(Gate::denies('quotation_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.quotation-item.edit', compact('quotationItem'));
    }

    public function show(QuotationItem $quotationItem)
    {
        abort_if(Gate::denies('quotation_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $quotationItem->load('quotation', 'product', 'account', 'tax', 'team');

        return view('admin.quotation-item.show', compact('quotationItem'));
    }
}
