<div>
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap">
            <div class="flex items-center py-4 w-full">
                <div class="w-full">
                    <div class="">
                        <div class="flex flex-wrap justify-between">
                            <div class="items-center ">
                                <h1 class="font-semibold text-xl mb-0 block dark:text-slate-100">Dashboard</h1>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 relative pb-2">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
            <div class="md:row-span-1 lg:row-span-1 xl:row-span-2 md:col-span-2 lg:col-span-2 xl:col-span-1">
                <div
                    class=" bg-white overflow-hidden grid md:gap-4 lg:gap-2 xl:gap-4 md:grid-cols-1 lg:grid-cols-4 gap-y-4">
                    <div class="md:col-span-1 lg:col-span-2 xl:col-span-4 border p-4 shadow rounded-md w-full">
                        <h3 class="text-2xl font-bold  text-gray-900 sm:truncate sm:leading-9 capitalize">Hello
                            {{ auth()->user()->name }}
                        </h3>
                        @livewire('userview.dashboard.company-info')
                    </div>
                    <div class="md:col-span-4 lg:col-span-2 xl:col-span-4 border p-2 shadow rounded-md w-full">
                        <h2 class=" text-xl font-bold tracking-tight text-black pb-4">What do you want
                            to do today?</h2>

                        <div class="grid grid-cols-1 gap-2 mb-4 ">
                            <a href="{{ route('user.sales.invoices.create') }}"
                                class="flex items-center rounded-md border border-blueGray-800 px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <div
                                    class="flex flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white px-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor"
                                        class="h-6 w-6 text-gray-600 group-hover:text-blueGray-900">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                </div>
                                Invoice
                            </a>
                            <a href="{{ route('user.transaction.transactions.create', ['type' => 'income']) }}"
                                class="flex items-center rounded-md border border-blueGray-800 px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <div
                                    class="flex flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white px-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        class="h-6 w-6 text-gray-600 group-hover:text-blueGray-900">
                                        <path d="M12 7.5a2.25 2.25 0 100 4.5 2.25 2.25 0 000-4.5z" />
                                        <path fill-rule="evenodd"
                                            d="M1.5 4.875C1.5 3.839 2.34 3 3.375 3h17.25c1.035 0 1.875.84 1.875 1.875v9.75c0 1.036-.84 1.875-1.875 1.875H3.375A1.875 1.875 0 011.5 14.625v-9.75zM8.25 9.75a3.75 3.75 0 117.5 0 3.75 3.75 0 01-7.5 0zM18.75 9a.75.75 0 00-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 00.75-.75V9.75a.75.75 0 00-.75-.75h-.008zM4.5 9.75A.75.75 0 015.25 9h.008a.75.75 0 01.75.75v.008a.75.75 0 01-.75.75H5.25a.75.75 0 01-.75-.75V9.75z"
                                            clip-rule="evenodd" />
                                        <path
                                            d="M2.25 18a.75.75 0 000 1.5c5.4 0 10.63.722 15.6 2.075 1.19.324 2.4-.558 2.4-1.82V18.75a.75.75 0 00-.75-.75H2.25z" />
                                    </svg>
                                </div>
                                Money In
                            </a>

                            <a href="{{ route('user.transaction.transactions.create', ['type' => 'expenses']) }}"
                                class="flex items-center rounded-md border border-blueGray-800 px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <div
                                    class="flex flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white px-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor"
                                        class="h-6 w-6 text-gray-600 group-hover:text-blueGray-900">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                                    </svg>
                                </div>
                                Money Out
                            </a>

                            <a href="{{ route('user.accounting.journal-entries.create') }}"
                                class="flex items-center rounded-md border border-blueGray-800 px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <div
                                    class="flex flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white px-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        class="h-6 w-6 text-gray-600 group-hover:text-blueGray-900">
                                        <path d="M12 7.5a2.25 2.25 0 100 4.5 2.25 2.25 0 000-4.5z" />
                                        <path fill-rule="evenodd"
                                            d="M1.5 4.875C1.5 3.839 2.34 3 3.375 3h17.25c1.035 0 1.875.84 1.875 1.875v9.75c0 1.036-.84 1.875-1.875 1.875H3.375A1.875 1.875 0 011.5 14.625v-9.75zM8.25 9.75a3.75 3.75 0 117.5 0 3.75 3.75 0 01-7.5 0zM18.75 9a.75.75 0 00-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 00.75-.75V9.75a.75.75 0 00-.75-.75h-.008zM4.5 9.75A.75.75 0 015.25 9h.008a.75.75 0 01.75.75v.008a.75.75 0 01-.75.75H5.25a.75.75 0 01-.75-.75V9.75z"
                                            clip-rule="evenodd" />
                                        <path
                                            d="M2.25 18a.75.75 0 000 1.5c5.4 0 10.63.722 15.6 2.075 1.19.324 2.4-.558 2.4-1.82V18.75a.75.75 0 00-.75-.75H2.25z" />
                                    </svg>
                                </div>
                                Journal Entries
                            </a>
                        </div>
                    </div>
                </div> <!--end inner-grid-->
            </div>
            <div class="sm:col-span-3 md:col-span-2 lg:col-span-2 xl:col-span-3 border rounded-md p-4 space-y-4">
                <div class="flex justify-between">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">
                        As of

                        @if ($startMonthNumber == 1)
                            {{ \Carbon\Carbon::now()->setYear($this->year)->startOfYear()->format('d/m/Y') }}
                            - {{ \Carbon\Carbon::now()->setYear($this->year)->endOfYear()->format('d/m/Y') }}
                        @else
                            {{ \Carbon\Carbon::create($this->year, $this->startMonthNumber, 1)->subYear()->format('d/m/Y') }}
                            -
                            {{ \Carbon\Carbon::create($this->year, $this->endMonthNumber, 1)->endOfMonth()->format('d/m/Y') }}
                        @endif
                    </h3>
                    <div class="shadow-lg">
                        <select id="year" name="year" autocomplete="year" wire:model="year"
                            class="block capitalize rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                            @foreach ($this->listYearly as $key => $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @livewire('userview.dashboard.invoice-coming-due')
                    @livewire('userview.dashboard.invoice-overdue')
                    @livewire('userview.dashboard.money-in')
                    @livewire('userview.dashboard.money-out')
                </div>
                <div class="md:col-span-4 lg:col-span-4 xl:col-span-3">
                    @livewire('userview.dashboard.graph')
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2 gap-6">
            @livewire('userview.dashboard.list-invoice')

            @livewire('userview.dashboard.list-money-in')

            @livewire('userview.dashboard.list-money-out')
        </div>
    </div>
</div>
