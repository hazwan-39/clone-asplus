@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.item.title_singular') }}:
                    {{ trans('cruds.item.fields.id') }}
                    {{ $item->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.id') }}
                            </th>
                            <td>
                                {{ $item->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.code') }}
                            </th>
                            <td>
                                {{ $item->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.name') }}
                            </th>
                            <td>
                                {{ $item->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.description') }}
                            </th>
                            <td>
                                {{ $item->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.price') }}
                            </th>
                            <td>
                                {{ $item->price }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.sell_this') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $item->sell_this ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.income_account') }}
                            </th>
                            <td>
                                @if($item->incomeAccount)
                                    <span class="badge badge-relationship">{{ $item->incomeAccount->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.buy_this') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $item->buy_this ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.expense_account') }}
                            </th>
                            <td>
                                @if($item->expenseAccount)
                                    <span class="badge badge-relationship">{{ $item->expenseAccount->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.sales_tax') }}
                            </th>
                            <td>
                                @if($item->salesTax)
                                    <span class="badge badge-relationship">{{ $item->salesTax->tax_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.item.fields.is_active') }}
                            </th>
                            <td>
                                {{ $item->is_active_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('item_edit')
                    <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.items.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection