@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.assetType.title_singular') }}:
                    {{ trans('cruds.assetType.fields.id') }}
                    {{ $assetType->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.assetType.fields.id') }}
                            </th>
                            <td>
                                {{ $assetType->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetType.fields.code') }}
                            </th>
                            <td>
                                {{ $assetType->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetType.fields.name') }}
                            </th>
                            <td>
                                {{ $assetType->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetType.fields.description') }}
                            </th>
                            <td>
                                {{ $assetType->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.assetType.fields.is_active') }}
                            </th>
                            <td>
                                {{ $assetType->is_active_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('asset_type_edit')
                    <a href="{{ route('admin.asset-types.edit', $assetType) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.asset-types.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection