@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.assetDepreciation.title_singular') }}:
                    {{ trans('cruds.assetDepreciation.fields.id') }}
                    {{ $assetDepreciation->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.assetDepreciation.fields.id') }}
                            </th>
                            <td>
                                {{ $assetDepreciation->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetDepreciation.fields.code') }}
                            </th>
                            <td>
                                {{ $assetDepreciation->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetDepreciation.fields.asset') }}
                            </th>
                            <td>
                                @if($assetDepreciation->asset)
                                    <span class="badge badge-relationship">{{ $assetDepreciation->asset->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetDepreciation.fields.date') }}
                            </th>
                            <td>
                                {{ $assetDepreciation->date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetDepreciation.fields.amount') }}
                            </th>
                            <td>
                                {{ $assetDepreciation->amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetDepreciation.fields.cumulative_depreciation') }}
                            </th>
                            <td>
                                {{ $assetDepreciation->cumulative_depreciation }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetDepreciation.fields.description') }}
                            </th>
                            <td>
                                {{ $assetDepreciation->description }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('asset_depreciation_edit')
                    <a href="{{ route('admin.asset-depreciations.edit', $assetDepreciation) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.asset-depreciations.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection