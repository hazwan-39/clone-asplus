@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.quotationItem.title_singular') }}:
                    {{ trans('cruds.quotationItem.fields.id') }}
                    {{ $quotationItem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('quotation-item.edit', [$quotationItem])
        </div>
    </div>
</div>
@endsection