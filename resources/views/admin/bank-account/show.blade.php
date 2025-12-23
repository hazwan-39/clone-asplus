@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.bankAccount.title_singular') }}:
                    {{ trans('cruds.bankAccount.fields.id') }}
                    {{ $bankAccount->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.bankAccount.fields.id') }}
                            </th>
                            <td>
                                {{ $bankAccount->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankAccount.fields.code') }}
                            </th>
                            <td>
                                {{ $bankAccount->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankAccount.fields.account') }}
                            </th>
                            <td>
                                @if($bankAccount->account)
                                    <span class="badge badge-relationship">{{ $bankAccount->account->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankAccount.fields.bank_name') }}
                            </th>
                            <td>
                                {{ $bankAccount->bank_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankAccount.fields.account_number') }}
                            </th>
                            <td>
                                {{ $bankAccount->account_number }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankAccount.fields.account_holder_name') }}
                            </th>
                            <td>
                                {{ $bankAccount->account_holder_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankAccount.fields.opening_balance') }}
                            </th>
                            <td>
                                {{ $bankAccount->opening_balance }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankAccount.fields.current_balance') }}
                            </th>
                            <td>
                                {{ $bankAccount->current_balance }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('bank_account_edit')
                    <a href="{{ route('admin.bank-accounts.edit', $bankAccount) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection