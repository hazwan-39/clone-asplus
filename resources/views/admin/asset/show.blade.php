@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.asset.title_singular') }}:
                    {{ trans('cruds.asset.fields.id') }}
                    {{ $asset->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.id') }}
                            </th>
                            <td>
                                {{ $asset->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.code') }}
                            </th>
                            <td>
                                {{ $asset->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.name') }}
                            </th>
                            <td>
                                {{ $asset->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.asset_type') }}
                            </th>
                            <td>
                                @if($asset->assetType)
                                    <span class="badge badge-relationship">{{ $asset->assetType->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.purchase_date') }}
                            </th>
                            <td>
                                {{ $asset->purchase_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.purchase_price') }}
                            </th>
                            <td>
                                {{ $asset->purchase_price }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.current_value') }}
                            </th>
                            <td>
                                {{ $asset->current_value }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.depreciation_method') }}
                            </th>
                            <td>
                                {{ $asset->depreciation_method_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.useful_life') }}
                            </th>
                            <td>
                                {{ $asset->useful_life_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.location') }}
                            </th>
                            <td>
                                {{ $asset->location }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.description') }}
                            </th>
                            <td>
                                {{ $asset->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.asset.fields.is_active') }}
                            </th>
                            <td>
                                {{ $asset->is_active_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('asset_edit')
                    <a href="{{ route('admin.assets.edit', $asset) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection