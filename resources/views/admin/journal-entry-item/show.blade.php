@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.journalEntryItem.title_singular') }}:
                    {{ trans('cruds.journalEntryItem.fields.id') }}
                    {{ $journalEntryItem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntryItem.fields.id') }}
                            </th>
                            <td>
                                {{ $journalEntryItem->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntryItem.fields.journal_entry') }}
                            </th>
                            <td>
                                @if($journalEntryItem->journalEntry)
                                    <span class="badge badge-relationship">{{ $journalEntryItem->journalEntry->reference_number ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntryItem.fields.account') }}
                            </th>
                            <td>
                                @if($journalEntryItem->account)
                                    <span class="badge badge-relationship">{{ $journalEntryItem->account->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntryItem.fields.description') }}
                            </th>
                            <td>
                                {{ $journalEntryItem->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntryItem.fields.debit_amount') }}
                            </th>
                            <td>
                                {{ $journalEntryItem->debit_amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntryItem.fields.credit_amount') }}
                            </th>
                            <td>
                                {{ $journalEntryItem->credit_amount }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('journal_entry_item_edit')
                    <a href="{{ route('admin.journal-entry-items.edit', $journalEntryItem) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.journal-entry-items.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection