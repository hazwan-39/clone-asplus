@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.account.title_singular') }}:
                    {{ trans('cruds.account.fields.id') }}
                    {{ $account->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.id') }}
                            </th>
                            <td>
                                {{ $account->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.code') }}
                            </th>
                            <td>
                                {{ $account->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.account_type') }}
                            </th>
                            <td>
                                @if($account->accountType)
                                    <span class="badge badge-relationship">{{ $account->accountType->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.type') }}
                            </th>
                            <td>
                                @if($account->type)
                                    <span class="badge badge-relationship">{{ $account->type->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.parent_account') }}
                            </th>
                            <td>
                                @if($account->parentAccount)
                                    <span class="badge badge-relationship">{{ $account->parentAccount->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.name') }}
                            </th>
                            <td>
                                {{ $account->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.description') }}
                            </th>
                            <td>
                                {{ $account->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.balance') }}
                            </th>
                            <td>
                                {{ $account->balance }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.is_default') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $account->is_default ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.account.fields.is_active') }}
                            </th>
                            <td>
                                {{ $account->is_active_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('account_edit')
                    <a href="{{ route('admin.accounts.edit', $account) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection