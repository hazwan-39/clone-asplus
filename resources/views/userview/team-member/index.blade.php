@extends('layouts.user')
@section('content')
<div class="row bg-white rounded-lg py-2">
    @if(session('success'))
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
                                    <p class="text-sm font-medium text-gray-900">Successfully saved!</p>
                                    <p class="mt-1 text-sm text-gray-500">{{ session('success') }}</p>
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
                                                <h1 class="font-semibold text-xl mb-0 block dark:text-slate-100">Settings</h1>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 lg:px-0">
                        <div class="">
                            <x-user-nav-settings />

                            <div class="pt-4 sm:flex sm:items-center">
                                <div class="sm:flex-auto">
                                    <p class="mt-2 text-sm text-gray-700">A list of all the team members </p>
                                </div>

                                {{-- @if(auth()->user()->company->latestSubscription && (auth()->user()->company->latestSubscription->package->max_employee > auth()->user()->company->totalEmployees())) --}}
                                    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                                        <a style="cursor:pointer" onclick="addTeam()"
                                            class="btn block rounded-md bg-blueGray-800 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Add
                                            new</a>
                                    </div>
                                {{-- @else --}}
                                <div class="relative z-10" id="modal-unlimited-users" aria-labelledby="modal-title" style="display:none;" role="dialog" aria-modal="true">
                                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                            <div
                                                class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                                <div class="sm:flex sm:items-start">
                                                    <div
                                                        class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                                        </svg>
                                                    </div>
                                                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                                        <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Subscription Update
                                                            Recommended!</h3>
                                                        <div class="mt-2">
                                                            <p class="text-sm text-gray-500">Please consider upgrading or renewing your subscription to
                                                                unlock unlimited users.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                                    <a href="{{ route('user.package-plan.index') }}"
                                                        class="btn inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Upgrade
                                                        Plan</a>
                                                    <a class="btnmt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" style="cursor: pointer" onclick="hideUpgradeModal()">No, thanks</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- @endif --}}
                            </div>

                            <div class="mt-4">
                                <div class="space-y-4">
                                    @livewire('userview.team-member.index')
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
        var routeAdd = "{{ route('user.teams.create') }}";
        var fullEmp = {{ $fullEmps }};
        // Function to hide the notification after a delay
        function hideNotification() {
            const notificationContainer = document.getElementById('notificationContainer');
            notificationContainer.style.display = 'none';
        }

        // Set a timeout to hide the notification after 5 seconds (5000 milliseconds)
        setTimeout(hideNotification, 5000);

        function hideUpgradeModal(){
            $('#modal-unlimited-users').hide();
        }

        function addTeam(){
            if(fullEmp){
                $('#modal-unlimited-users').show();
            }else{
                $('#modal-unlimited-users').hide();
                window.location = routeAdd;
            }
        }
    </script>
@endpush
