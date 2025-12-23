@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.purchasePayment.title_singular') }}:
                    {{ trans('cruds.purchasePayment.fields.id') }}
                    {{ $purchasePayment->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.id') }}
                            </th>
                            <td>
                                {{ $purchasePayment->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.purchase_order') }}
                            </th>
                            <td>
                                @if($purchasePayment->purchaseOrder)
                                    <span class="badge badge-relationship">{{ $purchasePayment->purchaseOrder->order_number ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.payment_date') }}
                            </th>
                            <td>
                                {{ $purchasePayment->payment_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.payment_amount') }}
                            </th>
                            <td>
                                {{ $purchasePayment->payment_amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.payment_method') }}
                            </th>
                            <td>
                                {{ $purchasePayment->payment_method_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.payment_reference') }}
                            </th>
                            <td>
                                {{ $purchasePayment->payment_reference }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.payment_account') }}
                            </th>
                            <td>
                                @if($purchasePayment->paymentAccount)
                                    <span class="badge badge-relationship">{{ $purchasePayment->paymentAccount->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.status') }}
                            </th>
                            <td>
                                {{ $purchasePayment->status_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.purchasePayment.fields.remarks') }}
                            </th>
                            <td>
                                {{ $purchasePayment->remarks }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('purchase_payment_edit')
                    <a href="{{ route('admin.purchase-payments.edit', $purchasePayment) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.purchase-payments.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection