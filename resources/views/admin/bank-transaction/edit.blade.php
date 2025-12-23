@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.bankTransaction.title_singular') }}:
                    {{ trans('cruds.bankTransaction.fields.id') }}
                    {{ $bankTransaction->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('bank-transaction.edit', [$bankTransaction])
        </div>
    </div>
</div>
@endsection