@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.journalEntryItem.title_singular') }}:
                    {{ trans('cruds.journalEntryItem.fields.id') }}
                    {{ $journalEntryItem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('journal-entry-item.edit', [$journalEntryItem])
        </div>
    </div>
</div>
@endsection