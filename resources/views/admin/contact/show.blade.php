@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.contact.title_singular') }}:
                    {{ trans('cruds.contact.fields.id') }}
                    {{ $contact->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.id') }}
                            </th>
                            <td>
                                {{ $contact->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.code') }}
                            </th>
                            <td>
                                {{ $contact->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.company_name') }}
                            </th>
                            <td>
                                {{ $contact->company_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.name') }}
                            </th>
                            <td>
                                {{ $contact->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.registration_no') }}
                            </th>
                            <td>
                                {{ $contact->registration_no }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.type') }}
                            </th>
                            <td>
                                {{ $contact->type_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.email') }}
                            </th>
                            <td>
                                <a class="link-light-blue" href="mailto:{{ $contact->email }}">
                                    <i class="far fa-envelope fa-fw">
                                    </i>
                                    {{ $contact->email }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.phone_no') }}
                            </th>
                            <td>
                                {{ $contact->phone_no }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.address') }}
                            </th>
                            <td>
                                {{ $contact->address }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.city') }}
                            </th>
                            <td>
                                {{ $contact->city }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.state') }}
                            </th>
                            <td>
                                {{ $contact->state }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.postcode') }}
                            </th>
                            <td>
                                {{ $contact->postcode }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.country') }}
                            </th>
                            <td>
                                {{ $contact->country }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.is_billing') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $contact->is_billing ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.is_shipping') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $contact->is_shipping ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.remark') }}
                            </th>
                            <td>
                                {{ $contact->remark }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.is_active') }}
                            </th>
                            <td>
                                {{ $contact->is_active_label }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('contact_edit')
                    <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection