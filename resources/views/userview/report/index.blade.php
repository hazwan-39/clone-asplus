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
                                                    <h1 class="font-semibold text-xl mb-0 block dark:text-slate-100">Report
                                                    </h1>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @livewire('userview.reporting.update-data')

                        <div class="px-0">
                            <div class="">
                                <div class="mt-4">
                                    <div class="space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <div class="rounded-lg border bg-white p-2">
                                                <div>
                                                    <span class="inline-flex rounded-lg p-3 bg-blueGray-800 text-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="w-6 h-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="mt-4">
                                                    <h3 class="text-base font-semibold text-gray-900">
                                                        <a href="{{ route('user.report.general-ledger') }}"
                                                            class="focus:outline-none">
                                                            General Ledger
                                                        </a>
                                                    </h3>
                                                    <p class="mt-2 text-sm text-gray-500">
                                                        The general ledger is where transactions are initially recorded in
                                                        detail, while the ledger is a structured system for classifying,
                                                        summarizing, and tracking those transactions by account.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="rounded-lg border bg-white p-4">
                                                <div>
                                                    <span class="inline-flex rounded-lg p-3 bg-blueGray-800 text-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="w-6 h-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="mt-4">
                                                    <h3 class="text-base font-semibold text-gray-900">
                                                        <a href="{{ route('user.report.balance-sheet') }}"
                                                            class="focus:outline-none">
                                                            Balance Sheet
                                                        </a>
                                                    </h3>
                                                    <p class="mt-2 text-sm text-gray-500">
                                                        A balance sheet is a financial statement that provides a snapshot of
                                                        a company's financial position at a specific point in time, showing
                                                        its assets, liabilities, and shareholders' equity.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="rounded-lg border bg-white p-4">
                                                <div>
                                                    <span class="inline-flex rounded-lg p-3 bg-blueGray-800 text-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="w-6 h-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="mt-4">
                                                    <h3 class="text-base font-semibold text-gray-900">
                                                        <a href="{{ route('user.report.income-statement') }}"
                                                            class="focus:outline-none">
                                                            Income Statement
                                                        </a>
                                                    </h3>
                                                    <p class="mt-2 text-sm text-gray-500">
                                                        An Income Statement, also known as a Profit and Loss Statement
                                                        (P&L), is a financial report that provides a summary of a company's
                                                        revenues, expenses, gains, and losses over a specific period,
                                                        typically a fiscal quarter or year.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="rounded-lg border bg-white p-4">
                                                <div>
                                                    <span class="inline-flex rounded-lg p-3 bg-blueGray-800 text-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="w-6 h-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="mt-4">
                                                    <h3 class="text-base font-semibold text-gray-900">
                                                        <a href="{{ route('user.report.trial-balance') }}"
                                                            class="focus:outline-none">
                                                            Trial Balance
                                                        </a>
                                                    </h3>
                                                    <p class="mt-2 text-sm text-gray-500">
                                                        A trial balance is a financial statement that summarizes the
                                                        balances of all the general ledger accounts at a specific point in
                                                        time.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="rounded-lg border bg-white p-4">
                                                <div>
                                                    <span class="inline-flex rounded-lg p-3 bg-blueGray-800 text-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="w-6 h-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="mt-4">
                                                    <h3 class="text-base font-semibold text-gray-900">
                                                        <a href="{{ route('user.report.cashflow') }}"
                                                            class="focus:outline-none">
                                                            Cashflow
                                                        </a>
                                                    </h3>
                                                    <p class="mt-2 text-sm text-gray-500">
                                                        A cash flow synopsis provides a concise overview of the concept and
                                                        importance of cash flow in financial management.
                                                    </p>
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
        </div>
    </div>
@endsection
