@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.invoiceItem.title_singular') }}:
                    {{ trans('cruds.invoiceItem.fields.id') }}
                    {{ $invoiceItem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.id') }}
                            </th>
                            <td>
                                {{ $invoiceItem->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.invoice') }}
                            </th>
                            <td>
                                @if($invoiceItem->invoice)
                                    <span class="badge badge-relationship">{{ $invoiceItem->invoice->invoice_number ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.account') }}
                            </th>
                            <td>
                                @if($invoiceItem->account)
                                    <span class="badge badge-relationship">{{ $invoiceItem->account->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.product') }}
                            </th>
                            <td>
                                @if($invoiceItem->product)
                                    <span class="badge badge-relationship">{{ $invoiceItem->product->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.description') }}
                            </th>
                            <td>
                                {{ $invoiceItem->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.quantity') }}
                            </th>
                            <td>
                                {{ $invoiceItem->quantity }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.price') }}
                            </th>
                            <td>
                                {{ $invoiceItem->price }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.tax') }}
                            </th>
                            <td>
                                @if($invoiceItem->tax)
                                    <span class="badge badge-relationship">{{ $invoiceItem->tax->tax_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.invoiceItem.fields.total') }}
                            </th>
                            <td>
                                {{ $invoiceItem->total }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('invoice_item_edit')
                    <a href="{{ route('admin.invoice-items.edit', $invoiceItem) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.invoice-items.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection