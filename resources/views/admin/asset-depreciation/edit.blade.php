@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.assetDepreciation.title_singular') }}:
                    {{ trans('cruds.assetDepreciation.fields.id') }}
                    {{ $assetDepreciation->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('asset-depreciation.edit', [$assetDepreciation])
        </div>
    </div>
</div>
@endsection