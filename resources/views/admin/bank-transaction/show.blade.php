@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.bankTransaction.title_singular') }}:
                    {{ trans('cruds.bankTransaction.fields.id') }}
                    {{ $bankTransaction->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.bankTransaction.fields.id') }}
                            </th>
                            <td>
                                {{ $bankTransaction->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankTransaction.fields.bank_account') }}
                            </th>
                            <td>
                                @if($bankTransaction->bankAccount)
                                    <span class="badge badge-relationship">{{ $bankTransaction->bankAccount->bank_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankTransaction.fields.transaction_date') }}
                            </th>
                            <td>
                                {{ $bankTransaction->transaction_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankTransaction.fields.description') }}
                            </th>
                            <td>
                                {{ $bankTransaction->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankTransaction.fields.amount') }}
                            </th>
                            <td>
                                {{ $bankTransaction->amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankTransaction.fields.transaction_type') }}
                            </th>
                            <td>
                                {{ $bankTransaction->transaction_type_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.bankTransaction.fields.related_journal_entry') }}
                            </th>
                            <td>
                                @if($bankTransaction->relatedJournalEntry)
                                    <span class="badge badge-relationship">{{ $bankTransaction->relatedJournalEntry->reference_number ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('bank_transaction_edit')
                    <a href="{{ route('admin.bank-transactions.edit', $bankTransaction) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.bank-transactions.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection