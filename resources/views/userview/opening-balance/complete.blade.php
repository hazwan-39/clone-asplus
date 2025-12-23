@extends('layouts.user')
@section('content')
    <div class="row bg-white rounded-lg py-2">
        @if (session('success'))
            <div class="notification-container" id="notificationContainer">
                <div aria-live="assertive"
                    class="pointer-events-none fixed inset-0 flex items-end px-4 py-4 sm:items-start sm:p-6"
                    style="padding-top: 80px;margin-right: 10px;">
                    <div class="flex w-full flex-col items-center space-y-4 sm:items-end">
                        <div
                            class="pointer-events-auto w-full max-w-sm overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5">
                            <div class="p-4">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3 w-0 flex-1 pt-0.5">
                                        {{-- <p class="text-sm font-medium text-gray-900">Successfully saved.</p> --}}
                                        <p class="text-sm text-gray-500">{{ session('success') }}</p>
                                    </div>
                                    <div class="ml-4 flex flex-shrink-0">
                                        <button type="button"
                                            class="inline-flex rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                            onclick="hideNotification()">
                                            <span class="sr-only">Close</span>
                                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path
                                                    d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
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
                                                    <h1 class="font-semibold text-xl mb-0 block dark:text-slate-100">Opening
                                                        Balance</h1>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-4 lg:px-0">
                            <div class="">
                                <div class="sm:flex sm:items-center">
                                    <div class="sm:flex-auto">
                                        <p class="mt-2 text-sm text-gray-700">A list of all the opening balance</p>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <div class="space-y-4">
                                        <nav aria-label="Progress">
                                            <ol role="list" class="space-y-4 md:flex md:space-x-8 md:space-y-0">
                                                <li class="md:flex-1">
                                                    <!-- Completed Step -->
                                                    <a href="#"
                                                        class="group flex flex-col border-l-4 border-blueGray-800 py-2 pl-4 hover:border-blueGray-800 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                                                        <span
                                                            class="text-sm font-medium text-blueGray-800 group-hover:text-blueGray-800">Step
                                                            1</span>
                                                        <span class="text-sm font-medium">Opening Balance</span>
                                                    </a>
                                                </li>
                                                <li class="md:flex-1">
                                                    <!-- Current Step -->
                                                    <a href="#"
                                                        class="group flex flex-col border-l-4 border-blueGray-800 py-2 pl-4 hover:border-blueGray-800 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                                                        <span class="text-sm font-medium text-blueGray-800">Step 2</span>
                                                        <span class="text-sm font-medium">Outstanding Invoices</span>
                                                    </a>
                                                </li>
                                                <li class="md:flex-1">
                                                    <!-- Current Step -->
                                                    <a href="#"
                                                        class="group flex flex-col border-l-4 border-blueGray-800 py-2 pl-4 hover:border-blueGray-800 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                                                        <span class="text-sm font-medium text-blueGray-800">Step 3</span>
                                                        <span class="text-sm font-medium">Outstanding Bills</span>
                                                    </a>
                                                </li>
                                                <li class="md:flex-1">
                                                    <!-- Upcoming Step -->
                                                    <a href="#"
                                                        class="group flex flex-col border-l-4 border-blueGray-800 py-2 pl-4 hover:border-blueGray-800 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                                                        <span
                                                            class="text-sm font-medium text-gray-500 group-hover:text-gray-700">Step
                                                            4</span>
                                                        <span class="text-sm font-medium">Completed</span>
                                                    </a>
                                                </li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                                <div class="px-4 lg:px-0">
                                    <div class="">
                                        {{-- <div class="sm:flex sm:items-center">
                                            <div class="sm:flex-auto">
                                                <p class="mt-2 text-sm text-gray-700">A list of all the opening balance</p>
                                            </div>
                                        </div> --}}

                                        <div class="mt-4">
                                            <div class="space-y-4">
                                                @livewire('userview.opening-balance.index')
                                        </div>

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

@push('scripts')
    <script>
        // Function to hide the notification after a delay
        function hideNotification() {
            const notificationContainer = document.getElementById('notificationContainer');
            notificationContainer.style.display = 'none';
        }

        // Set a timeout to hide the notification after 5 seconds (5000 milliseconds)
        setTimeout(hideNotification, 5000);
    </script>
@endpush
