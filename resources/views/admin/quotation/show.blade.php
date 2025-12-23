@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.quotation.title_singular') }}:
                    {{ trans('cruds.quotation.fields.id') }}
                    {{ $quotation->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.id') }}
                            </th>
                            <td>
                                {{ $quotation->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.code') }}
                            </th>
                            <td>
                                {{ $quotation->code }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.quotation_number') }}
                            </th>
                            <td>
                                {{ $quotation->quotation_number }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.customer') }}
                            </th>
                            <td>
                                @if($quotation->customer)
                                    <span class="badge badge-relationship">{{ $quotation->customer->company_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.issue_date') }}
                            </th>
                            <td>
                                {{ $quotation->issue_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.expiry_date') }}
                            </th>
                            <td>
                                {{ $quotation->expiry_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.payment_term') }}
                            </th>
                            <td>
                                @if($quotation->paymentTerm)
                                    <span class="badge badge-relationship">{{ $quotation->paymentTerm->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.status') }}
                            </th>
                            <td>
                                {{ $quotation->status_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.total_amount') }}
                            </th>
                            <td>
                                {{ $quotation->total_amount }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.description') }}
                            </th>
                            <td>
                                {{ $quotation->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.file') }}
                            </th>
                            <td>
                                @foreach($quotation->file as $key => $entry)
                                    <a class="link-light-blue" href="{{ $entry['url'] }}">
                                        <i class="far fa-file">
                                        </i>
                                        {{ $entry['file_name'] }}
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.quotation.fields.remark') }}
                            </th>
                            <td>
                                {{ $quotation->remark }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('quotation_edit')
                    <a href="{{ route('admin.quotations.edit', $quotation) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.quotations.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection