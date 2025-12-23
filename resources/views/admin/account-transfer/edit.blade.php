@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.accountTransfer.title_singular') }}:
                    {{ trans('cruds.accountTransfer.fields.id') }}
                    {{ $accountTransfer->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('account-transfer.edit', [$accountTransfer])
        </div>
    </div>
</div>
@endsection