@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.transaction.title_singular') }}:
                    {{ trans('cruds.transaction.fields.id') }}
                    {{ $transaction->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.id') }}
                            </th>
                            <td>
                                {{ $transaction->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.code') }}
                            </th>
                            <td>
                                {{ $transaction->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.date') }}
                            </th>
                            <td>
                                {{ $transaction->date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.account') }}
                            </th>
                            <td>
                                @if($transaction->account)
                                    <span class="badge badge-relationship">{{ $transaction->account->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.description') }}
                            </th>
                            <td>
                                {{ $transaction->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.amount') }}
                            </th>
                            <td>
                                {{ $transaction->amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.payment_account') }}
                            </th>
                            <td>
                                @if($transaction->paymentAccount)
                                    <span class="badge badge-relationship">{{ $transaction->paymentAccount->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.total_amount') }}
                            </th>
                            <td>
                                {{ $transaction->total_amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.transaction_type') }}
                            </th>
                            <td>
                                {{ $transaction->transaction_type_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.transaction.fields.file') }}
                            </th>
                            <td>
                                @foreach($transaction->file as $key => $entry)
                                    <a class="link-light-blue" href="{{ $entry['url'] }}">
                                        <i class="far fa-file">
                                        </i>
                                        {{ $entry['file_name'] }}
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('transaction_edit')
                    <a href="{{ route('admin.transactions.edit', $transaction) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection