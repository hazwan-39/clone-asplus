<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


use Symfony\Component\HttpKernel\Exception\HttpException;

class InvoiceController extends Controller
{
    public function index($status)
    {
        abort_if(Gate::denies('invoice_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (!in_array($status, ['All', 'Draft', 'New', 'Partially', 'Paid', 'Overdue', 'Comingdue'])) {
            throw new HttpException(Response::HTTP_FORBIDDEN, '403 Forbidden');
            // abort(403);
        }

        return view('userview.invoice.index', compact('status'));
    }

    public function create()
    {
        abort_if(Gate::denies('invoice_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.invoice.create');
    }

    public function edit(Invoice $invoice)
    {
        abort_if(Gate::denies('invoice_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.invoice.edit', compact('invoice'));
    }

    public function show(Invoice $invoice)
    {
        abort_if(Gate::denies('invoice_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $invoice->load('customer', 'paymentTerm', 'team');

        return view('userview.invoice.show', compact('invoice'));
    }

    public function viewReceipt($company_name, $random_number)
    {
        return view('userview.invoice.show-receipt', compact('company_name', 'random_number'));
    }

    public function viewInvoice($company_name, $random_number)
    {
        return view('userview.invoice.show-invoice', compact('company_name', 'random_number'));
    }

    public function storeMedia(Request $request)
    {
        abort_if(Gate::none(['invoice_create', 'invoice_edit']), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->has('size')) {
            $this->validate($request, [
                'file' => 'max:' . $request->input('size') * 1024,
            ]);
        }

        $model                     = new Invoice();
        $model->id                 = $request->input('model_id', 0);
        $model->exists             = true;
        $media                     = $model->addMediaFromRequest('file')->toMediaCollection($request->input('collection_name'));
        $media->wasRecentlyCreated = true;

        return response()->json(compact('media'), Response::HTTP_CREATED);
    }
}
