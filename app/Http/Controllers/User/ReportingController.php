<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class ReportingController extends Controller
{
    public function index()
    {
        return view('userview.report.index');
    }

    public function generalLedger()
    {
        return view('userview.report.general-ledger.index');
    }

    public function balanceSheet()
    {
        return view('userview.report.balance-sheet.index');
    }

    public function incomeStatement()
    {
        return view('userview.report.income-statement.index');
    }

    public function trialBalance()
    {
        return view('userview.report.trial-balance.index');
    }

    public function cashFlow()
    {
        return view('userview.report.cash-flow.index');
    }
}
