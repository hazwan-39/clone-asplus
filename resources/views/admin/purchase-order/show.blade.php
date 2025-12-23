@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.purchaseOrder.title_singular') }}:
                    {{ trans('cruds.purchaseOrder.fields.id') }}
                    {{ $purchaseOrder->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.id') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.code') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.supplier') }}
                            </th>
                            <td>
                                @if($purchaseOrder->supplier)
                                    <span class="badge badge-relationship">{{ $purchaseOrder->supplier->company_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.order_number') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->order_number }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.order_date') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->order_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.expected_delivery_date') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->expected_delivery_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.total_amount') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->total_amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.status') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->status_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.title') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.notes') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->notes }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchaseOrder.fields.terms') }}
                            </th>
                            <td>
                                {{ $purchaseOrder->terms }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('purchase_order_edit')
                    <a href="{{ route('admin.purchase-orders.edit', $purchaseOrder) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.purchase-orders.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection