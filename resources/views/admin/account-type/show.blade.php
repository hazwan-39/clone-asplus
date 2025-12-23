@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.accountType.title_singular') }}:
                    {{ trans('cruds.accountType.fields.id') }}
                    {{ $accountType->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.accountType.fields.id') }}
                            </th>
                            <td>
                                {{ $accountType->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountType.fields.code') }}
                            </th>
                            <td>
                                {{ $accountType->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountType.fields.name') }}
                            </th>
                            <td>
                                {{ $accountType->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountType.fields.description') }}
                            </th>
                            <td>
                                {{ $accountType->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountType.fields.system_type') }}
                            </th>
                            <td>
                                @if($accountType->systemType)
                                    <span class="badge badge-relationship">{{ $accountType->systemType->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountType.fields.classification') }}
                            </th>
                            <td>
                                {{ $accountType->classification_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('account_type_edit')
                    <a href="{{ route('admin.account-types.edit', $accountType) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.account-types.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection