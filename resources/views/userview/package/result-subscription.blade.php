@extends('layouts.user')
@section('content')
<div class="row bg-white rounded-lg py-2">
    <div class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true" id="notificationContainer">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:justify-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-sm sm:p-6">
                    <div>
                        @if($paid)
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>
                        @else
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-red-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        @endif
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Payment {{ $paid ? 'Successful' : 'Failed' }}</h3>
                            <div class="mt-2">
                                @if($paid)
                                <p class="text-sm text-gray-500">Thank you for your payment. Your payment has been successfully processed.</p>
                                @else
                                <p class="text-sm text-gray-500">Sorry, your payment was unsuccessful. Please review your payment details and try again.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-6">
                        <a href="{{ route("user.home") }}" class="btn inline-flex w-full justify-center rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Go to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="md:py-0">
        <div class="px-4">
            <div class="flex flex-col">
                <div class="relative">
                    <div class="container mx-auto">
                        <div class="flex flex-wrap">
                            <div class="flex items-center py-4 w-full">
                                <div class="w-full">
                                    <div class="">
                                        <div class="flex flex-wrap justify-between">
                                            <div class="items-center ">
                                                <h1 class="font-semibold text-xl mb-0 block dark:text-slate-100">Settings</h1>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-0">
                        <div class="">

                            <div class="mt-4">
                                <div class="space-y-4">
                                    @livewire('userview.package-plan.index')
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

