@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.systemType.title_singular') }}:
                    {{ trans('cruds.systemType.fields.id') }}
                    {{ $systemType->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('system-type.edit', [$systemType])
        </div>
    </div>
</div>
@endsection