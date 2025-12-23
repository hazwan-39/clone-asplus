<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


use Symfony\Component\HttpKernel\Exception\HttpException;

class ReceiptController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('receipt_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.receipt.index');
    }

    public function create()
    {
        abort_if(Gate::denies('receipt_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.receipt.create');
    }

    public function edit(Receipt $receipt)
    {
        abort_if(Gate::denies('receipt_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $receipt->load('customer', 'paymentTerm', 'team');

        return view('userview.receipt.edit', compact('receipt'));
    }

    public function show(Receipt $receipt)
    {
        abort_if(Gate::denies('receipt_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $receipt->load('customer', 'paymentTerm', 'team');

        return view('userview.receipt.show', compact('receipt'));
    }

    public function viewReceipt($company_name, $random_number)
    {
        return view('userview.receipt.show-receipt', compact('company_name', 'random_number'));
    }
}
