@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.accountTransfer.title_singular') }}:
                    {{ trans('cruds.accountTransfer.fields.id') }}
                    {{ $accountTransfer->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.id') }}
                            </th>
                            <td>
                                {{ $accountTransfer->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.code') }}
                            </th>
                            <td>
                                {{ $accountTransfer->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.from_account') }}
                            </th>
                            <td>
                                @if($accountTransfer->fromAccount)
                                    <span class="badge badge-relationship">{{ $accountTransfer->fromAccount->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.to_account') }}
                            </th>
                            <td>
                                @if($accountTransfer->toAccount)
                                    <span class="badge badge-relationship">{{ $accountTransfer->toAccount->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.transfer_date') }}
                            </th>
                            <td>
                                {{ $accountTransfer->transfer_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.amount') }}
                            </th>
                            <td>
                                {{ $accountTransfer->amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.description') }}
                            </th>
                            <td>
                                {{ $accountTransfer->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.status') }}
                            </th>
                            <td>
                                {{ $accountTransfer->status_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountTransfer.fields.related_journal_entry') }}
                            </th>
                            <td>
                                @if($accountTransfer->relatedJournalEntry)
                                    <span class="badge badge-relationship">{{ $accountTransfer->relatedJournalEntry->reference_number ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('account_transfer_edit')
                    <a href="{{ route('admin.account-transfers.edit', $accountTransfer) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.account-transfers.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection