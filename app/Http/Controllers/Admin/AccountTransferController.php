<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountTransfer;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AccountTransferController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('account_transfer_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-transfer.index');
    }

    public function create()
    {
        abort_if(Gate::denies('account_transfer_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-transfer.create');
    }

    public function edit(AccountTransfer $accountTransfer)
    {
        abort_if(Gate::denies('account_transfer_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-transfer.edit', compact('accountTransfer'));
    }

    public function show(AccountTransfer $accountTransfer)
    {
        abort_if(Gate::denies('account_transfer_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $accountTransfer->load('fromAccount', 'toAccount', 'relatedJournalEntry', 'team');

        return view('admin.account-transfer.show', compact('accountTransfer'));
    }
}
