@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.systemType.title_singular') }}:
                    {{ trans('cruds.systemType.fields.id') }}
                    {{ $systemType->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.systemType.fields.id') }}
                            </th>
                            <td>
                                {{ $systemType->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.systemType.fields.code') }}
                            </th>
                            <td>
                                {{ $systemType->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.systemType.fields.name') }}
                            </th>
                            <td>
                                {{ $systemType->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.systemType.fields.description') }}
                            </th>
                            <td>
                                {{ $systemType->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.systemType.fields.normal_balance') }}
                            </th>
                            <td>
                                {{ $systemType->normal_balance_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('system_type_edit')
                    <a href="{{ route('admin.system-types.edit', $systemType) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.system-types.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection