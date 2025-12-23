@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.accountCategory.title_singular') }}:
                    {{ trans('cruds.accountCategory.fields.id') }}
                    {{ $accountCategory->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.accountCategory.fields.id') }}
                            </th>
                            <td>
                                {{ $accountCategory->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountCategory.fields.code') }}
                            </th>
                            <td>
                                {{ $accountCategory->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountCategory.fields.account_type') }}
                            </th>
                            <td>
                                @if($accountCategory->accountType)
                                    <span class="badge badge-relationship">{{ $accountCategory->accountType->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountCategory.fields.name') }}
                            </th>
                            <td>
                                {{ $accountCategory->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.accountCategory.fields.description') }}
                            </th>
                            <td>
                                {{ $accountCategory->description }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('account_category_edit')
                    <a href="{{ route('admin.account-categories.edit', $accountCategory) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.account-categories.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection