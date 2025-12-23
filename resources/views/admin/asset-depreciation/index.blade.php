@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.assetDepreciation.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('asset_depreciation_create')
                    <a class="btn btn-indigo" href="{{ route('admin.asset-depreciations.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.assetDepreciation.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('asset-depreciation.index')

    </div>
</div>
@endsection