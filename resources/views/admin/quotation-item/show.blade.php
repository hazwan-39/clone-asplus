@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.quotationItem.title_singular') }}:
                    {{ trans('cruds.quotationItem.fields.id') }}
                    {{ $quotationItem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.id') }}
                            </th>
                            <td>
                                {{ $quotationItem->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.quotation') }}
                            </th>
                            <td>
                                @if($quotationItem->quotation)
                                    <span class="badge badge-relationship">{{ $quotationItem->quotation->quotation_number ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.product') }}
                            </th>
                            <td>
                                @if($quotationItem->product)
                                    <span class="badge badge-relationship">{{ $quotationItem->product->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.account') }}
                            </th>
                            <td>
                                @if($quotationItem->account)
                                    <span class="badge badge-relationship">{{ $quotationItem->account->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.description') }}
                            </th>
                            <td>
                                {{ $quotationItem->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.quantity') }}
                            </th>
                            <td>
                                {{ $quotationItem->quantity }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.price') }}
                            </th>
                            <td>
                                {{ $quotationItem->price }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.total_amount') }}
                            </th>
                            <td>
                                {{ $quotationItem->total_amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotationItem.fields.tax') }}
                            </th>
                            <td>
                                @if($quotationItem->tax)
                                    <span class="badge badge-relationship">{{ $quotationItem->tax->tax_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('quotation_item_edit')
                    <a href="{{ route('admin.quotation-items.edit', $quotationItem) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.quotation-items.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection