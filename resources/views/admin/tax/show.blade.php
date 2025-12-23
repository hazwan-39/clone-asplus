@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.tax.title_singular') }}:
                    {{ trans('cruds.tax.fields.id') }}
                    {{ $tax->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.tax.fields.id') }}
                            </th>
                            <td>
                                {{ $tax->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.tax.fields.code') }}
                            </th>
                            <td>
                                {{ $tax->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.tax.fields.tax_name') }}
                            </th>
                            <td>
                                {{ $tax->tax_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.tax.fields.tax_rate') }}
                            </th>
                            <td>
                                {{ $tax->tax_rate }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.tax.fields.tax_type') }}
                            </th>
                            <td>
                                {{ $tax->tax_type_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.tax.fields.is_compound') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $tax->is_compound ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.tax.fields.description') }}
                            </th>
                            <td>
                                {{ $tax->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.tax.fields.status') }}
                            </th>
                            <td>
                                {{ $tax->status_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('tax_edit')
                    <a href="{{ route('admin.taxes.edit', $tax) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.taxes.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection