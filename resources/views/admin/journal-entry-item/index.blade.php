@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.journalEntryItem.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('journal_entry_item_create')
                    <a class="btn btn-indigo" href="{{ route('admin.journal-entry-items.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.journalEntryItem.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('journal-entry-item.index')

    </div>
</div>
@endsection