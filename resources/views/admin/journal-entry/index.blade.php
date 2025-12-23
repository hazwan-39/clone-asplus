@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.journalEntry.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('journal_entry_create')
                    <a class="btn btn-indigo" href="{{ route('admin.journal-entries.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.journalEntry.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('journal-entry.index')

    </div>
</div>
@endsection