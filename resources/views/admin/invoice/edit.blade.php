@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.invoice.title_singular') }}:
                    {{ trans('cruds.invoice.fields.id') }}
                    {{ $invoice->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('invoice.edit', [$invoice])
        </div>
    </div>
</div>
@endsection