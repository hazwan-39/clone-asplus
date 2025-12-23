@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.paymentTerm.title_singular') }}:
                    {{ trans('cruds.paymentTerm.fields.id') }}
                    {{ $paymentTerm->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.paymentTerm.fields.id') }}
                            </th>
                            <td>
                                {{ $paymentTerm->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.paymentTerm.fields.code') }}
                            </th>
                            <td>
                                {{ $paymentTerm->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.paymentTerm.fields.name') }}
                            </th>
                            <td>
                                {{ $paymentTerm->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.paymentTerm.fields.days_until_due') }}
                            </th>
                            <td>
                                {{ $paymentTerm->days_until_due }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.paymentTerm.fields.description') }}
                            </th>
                            <td>
                                {{ $paymentTerm->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.paymentTerm.fields.status') }}
                            </th>
                            <td>
                                {{ $paymentTerm->status_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('payment_term_edit')
                    <a href="{{ route('admin.payment-terms.edit', $paymentTerm) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.payment-terms.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection