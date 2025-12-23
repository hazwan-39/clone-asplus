<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountDefault;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AccountDefaultController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-default.index');
    }

    public function create()
    {
        abort_if(Gate::denies('account_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-default.create');
    }

    public function edit(AccountDefault $accountDefault)
    {
        abort_if(Gate::denies('account_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-default.edit', compact('accountDefault'));
    }

    public function show(AccountDefault $account)
    {
        abort_if(Gate::denies('account_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $account->load('accountType', 'type', 'parentAccount', 'team');

        return view('admin.account-default.show', compact('account'));
    }
}
