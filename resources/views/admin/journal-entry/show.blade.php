@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.journalEntry.title_singular') }}:
                    {{ trans('cruds.journalEntry.fields.id') }}
                    {{ $journalEntry->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.id') }}
                            </th>
                            <td>
                                {{ $journalEntry->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.code') }}
                            </th>
                            <td>
                                {{ $journalEntry->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.date') }}
                            </th>
                            <td>
                                {{ $journalEntry->date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.description') }}
                            </th>
                            <td>
                                {{ $journalEntry->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.reference_number') }}
                            </th>
                            <td>
                                {{ $journalEntry->reference_number }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.contact') }}
                            </th>
                            <td>
                                @if($journalEntry->contact)
                                    <span class="badge badge-relationship">{{ $journalEntry->contact->company_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.file') }}
                            </th>
                            <td>
                                @foreach($journalEntry->file as $key => $entry)
                                    <a class="link-light-blue" href="{{ $entry['url'] }}">
                                        <i class="far fa-file">
                                        </i>
                                        {{ $entry['file_name'] }}
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.remark') }}
                            </th>
                            <td>
                                {{ $journalEntry->remark }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.journalEntry.fields.status') }}
                            </th>
                            <td>
                                {{ $journalEntry->status_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('journal_entry_edit')
                    <a href="{{ route('admin.journal-entries.edit', $journalEntry) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.journal-entries.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection