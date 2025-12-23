@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.companyUser.title_singular') }}:
                    {{ trans('cruds.companyUser.fields.id') }}
                    {{ $companyUser->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.companyUser.fields.id') }}
                            </th>
                            <td>
                                {{ $companyUser->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.companyUser.fields.company') }}
                            </th>
                            <td>
                                @if($companyUser->company)
                                    <span class="badge badge-relationship">{{ $companyUser->company->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.companyUser.fields.user') }}
                            </th>
                            <td>
                                @if($companyUser->user)
                                    <span class="badge badge-relationship">{{ $companyUser->user->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.companyUser.fields.role') }}
                            </th>
                            <td>
                                @if($companyUser->role)
                                    <span class="badge badge-relationship">{{ $companyUser->role->title ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('company_user_edit')
                    <a href="{{ route('admin.company-users.edit', $companyUser) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.company-users.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection