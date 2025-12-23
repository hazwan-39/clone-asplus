@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.invoiceItem.title_singular') }}:
                    {{ trans('cruds.invoiceItem.fields.id') }}
                    {{ $invoiceItem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('invoice-item.edit', [$invoiceItem])
        </div>
    </div>
</div>
@endsection