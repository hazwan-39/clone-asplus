<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentTerm;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaymentTermController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('payment_term_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.payment-term.index');
    }

    public function create()
    {
        abort_if(Gate::denies('payment_term_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.payment-term.create');
    }

    public function edit(PaymentTerm $paymentTerm)
    {
        abort_if(Gate::denies('payment_term_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.payment-term.edit', compact('paymentTerm'));
    }

    public function show(PaymentTerm $paymentTerm)
    {
        abort_if(Gate::denies('payment_term_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $paymentTerm->load('team');

        return view('admin.payment-term.show', compact('paymentTerm'));
    }
}
