@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.purchasePayment.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('purchase_payment_create')
                    <a class="btn btn-indigo" href="{{ route('admin.purchase-payments.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.purchasePayment.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('purchase-payment.index')

    </div>
</div>
@endsection