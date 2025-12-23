{{-- @extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.subscription.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('subscription_create')
                    <a class="btn btn-indigo" href="{{ route('admin.subscriptions.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.subscription.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('subscription.index')

    </div>
</div>
@endsection --}}


@extends('layouts.admin')
@section('content')
<div class="row">
    <section class="flex flex-col my-4">
        <ol class="list-none p-0 inline-flex text-sm mb-2">
            <li class="flex items-center text-gray-800 hover:text-gray-600">
                <a href="">
                    Home
                </a>
            </li>
            <li class="flex items-center text-gray-800">
                <svg class="fill-current w-3 h-3 mx-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path
                        d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z" />
                </svg>
            <li class="flex items-center text-gray-800 hover:text-gray-600">
                <a href="">
                    List {{ trans('cruds.subscription.title_singular') }}
                </a>
            </li>
        </ol>
    </section>

    @if(session('success'))
        <div class="notification-container" id="notificationContainer">
            <div aria-live="assertive" class="pointer-events-none fixed inset-0 flex items-end px-4 py-4 sm:items-start sm:p-6" style="padding-top: 50px;margin-right: 10px;">
                <div class="flex w-full flex-col items-center space-y-4 sm:items-end">
                    <div class="pointer-events-auto w-full max-w-sm overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5">
                        <div class="p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-3 w-0 flex-1 pt-0.5">
                                    <p class="text-sm font-medium text-gray-900">Successfully saved!</p>
                                    <p class="mt-1 text-sm text-gray-500">{{ session('success') }}</p>
                                </div>
                                <div class="ml-4 flex flex-shrink-0">
                                    <button type="button" class="inline-flex rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" onclick="hideNotification()">
                                        <span class="sr-only">Close</span>
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card bg-white">
        <div class="p-4">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                <h1 class="text-base font-semibold leading-6 text-gray-900">{{ trans('cruds.subscription.title_singular') }}</h1>
                <p class="mt-2 text-sm text-gray-700">A list of all the {{ trans('cruds.subscription.title_singular') }}.</p>
                </div>
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <a href="{{ route('admin.subscriptions.create') }}" type="button" class="block rounded-md bg-blueGray-800 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800"> {{ trans('global.add') }} {{ trans('cruds.subscription.title_singular') }}</a>
                </div>
            </div>

            @livewire('subscription.index')
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function hideNotification() {
        const notificationContainer = document.getElementById('notificationContainer');
        notificationContainer.style.display = 'none';
    }

    // Set a timeout to hide the notification after 5 seconds (5000 milliseconds)
    setTimeout(hideNotification, 5000);
</script>
@endpush