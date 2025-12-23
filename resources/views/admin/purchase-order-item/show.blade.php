@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.purchaseOrderItem.title_singular') }}:
                    {{ trans('cruds.purchaseOrderItem.fields.id') }}
                    {{ $purchaseOrderItem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrderItem.fields.id') }}
                            </th>
                            <td>
                                {{ $purchaseOrderItem->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrderItem.fields.purchase_order') }}
                            </th>
                            <td>
                                @if($purchaseOrderItem->purchaseOrder)
                                    <span class="badge badge-relationship">{{ $purchaseOrderItem->purchaseOrder->order_number ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrderItem.fields.product') }}
                            </th>
                            <td>
                                @if($purchaseOrderItem->product)
                                    <span class="badge badge-relationship">{{ $purchaseOrderItem->product->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrderItem.fields.description') }}
                            </th>
                            <td>
                                {{ $purchaseOrderItem->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrderItem.fields.quantity') }}
                            </th>
                            <td>
                                {{ $purchaseOrderItem->quantity }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrderItem.fields.price_per_unit') }}
                            </th>
                            <td>
                                {{ $purchaseOrderItem->price_per_unit }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrderItem.fields.tax') }}
                            </th>
                            <td>
                                @if($purchaseOrderItem->tax)
                                    <span class="badge badge-relationship">{{ $purchaseOrderItem->tax->tax_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrderItem.fields.total') }}
                            </th>
                            <td>
                                {{ $purchaseOrderItem->total }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('purchase_order_item_edit')
                    <a href="{{ route('admin.purchase-order-items.edit', $purchaseOrderItem) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.purchase-order-items.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection