@extends('layouts.user-view')
@section('content')
<div class="row bg-white rounded-lg py-2 lg:mt-0">

    <div class="md:py-0">
        <div class="px-4">
            <div class="flex flex-col">
                <div class="relative">
                    <div class="mt-2">

                        <div class="space-y-4">
                            @livewire('userview.purchase.purchase-order.user-purchase', [$random_number])
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
