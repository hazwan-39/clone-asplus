<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OpeningBalanceController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.opening-balance.index');
    }

    public function invoice($journal_item_id)
    {
        abort_if(Gate::denies('account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.opening-balance.invoice', compact('journal_item_id'));
    }

    public function bill($journal_item_id)
    {
        abort_if(Gate::denies('account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.opening-balance.bill', compact('journal_item_id'));
    }

    public function show()
    {
        abort_if(Gate::denies('account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.opening-balance.complete');
    }


}
