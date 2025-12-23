@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.paymentTerm.title_singular') }}:
                    {{ trans('cruds.paymentTerm.fields.id') }}
                    {{ $paymentTerm->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('payment-term.edit', [$paymentTerm])
        </div>
    </div>
</div>
@endsection