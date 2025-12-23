@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.invoice.title_singular') }}:
                    {{ trans('cruds.invoice.fields.id') }}
                    {{ $invoice->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.id') }}
                            </th>
                            <td>
                                {{ $invoice->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.invoice_number') }}
                            </th>
                            <td>
                                {{ $invoice->invoice_number }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.issue_date') }}
                            </th>
                            <td>
                                {{ $invoice->issue_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.customer') }}
                            </th>
                            <td>
                                @if($invoice->customer)
                                    <span class="badge badge-relationship">{{ $invoice->customer->company_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.due_date') }}
                            </th>
                            <td>
                                {{ $invoice->due_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.payment_term') }}
                            </th>
                            <td>
                                @if($invoice->paymentTerm)
                                    <span class="badge badge-relationship">{{ $invoice->paymentTerm->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.subtotal') }}
                            </th>
                            <td>
                                {{ $invoice->subtotal }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.total_amount') }}
                            </th>
                            <td>
                                {{ $invoice->total_amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.remarks') }}
                            </th>
                            <td>
                                {{ $invoice->remarks }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.file') }}
                            </th>
                            <td>
                                @foreach($invoice->file as $key => $entry)
                                    <a class="link-light-blue" href="{{ $entry['url'] }}">
                                        <i class="far fa-file">
                                        </i>
                                        {{ $entry['file_name'] }}
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoice.fields.status') }}
                            </th>
                            <td>
                                {{ $invoice->status_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('invoice_edit')
                    <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection