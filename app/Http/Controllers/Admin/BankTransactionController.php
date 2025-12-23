<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankTransaction;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BankTransactionController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('bank_transaction_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.bank-transaction.index');
    }

    public function create()
    {
        abort_if(Gate::denies('bank_transaction_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.bank-transaction.create');
    }

    public function edit(BankTransaction $bankTransaction)
    {
        abort_if(Gate::denies('bank_transaction_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.bank-transaction.edit', compact('bankTransaction'));
    }

    public function show(BankTransaction $bankTransaction)
    {
        abort_if(Gate::denies('bank_transaction_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $bankTransaction->load('bankAccount', 'relatedJournalEntry', 'team');

        return view('admin.bank-transaction.show', compact('bankTransaction'));
    }
}
