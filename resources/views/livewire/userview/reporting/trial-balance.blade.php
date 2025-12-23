<div>
    <div class="space-y-4 pb-4">
        <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-3">
            <div class="">
                <label for="year" class="block text-sm font-medium leading-6 text-gray-900"> Year </label>
                <div class="mt-2">
                    <select id="year" name="year" autocomplete="year" wire:model="year"
                        class="block w-full capitalize rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                        @foreach ($this->listYearly as $key => $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="">
                <label class="block text-sm font-medium leading-6 text-gray-900 mb-2"> Date Range </label>
                <div class="mt-2 flex items-center gap-4">
                    <label class="flex items-center">
                        <input type="radio" wire:model="dateRangeType" value="month" class="h-4 w-4 text-blueGray-800 focus:ring-blueGray-800">
                        <span class="ml-2 text-sm text-gray-900">Month:</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" wire:model="dateRangeType" value="custom" class="h-4 w-4 text-blueGray-800 focus:ring-blueGray-800">
                        <span class="ml-2 text-sm text-gray-900">OR Custom Range</span>
                    </label>
                </div>
                
                @if($dateRangeType === 'month')
                    @if ($startMonthNumber == 1)
                        <div class="mt-2">
                            <label for="month" class="block text-sm font-medium leading-6 text-gray-900"> Month </label>
                            <div class="mt-2">
                                <select id="month" name="month" autocomplete="month" wire:model="month"
                                    class="block w-full capitalize rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                    <option value="all">All</option>
                                    @foreach ($this->listMonthly as $key => $month)
                                        <option value="{{ $key }}">{{ $month }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="mt-2 grid grid-cols-2 gap-4">
                        <div>
                            <label for="customFrom" class="block text-sm font-medium leading-6 text-gray-900">From:</label>
                            <div class="mt-2">
                                <input type="date" wire:model="customFrom" id="customFrom"
                                    class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                        </div>
                        <div>
                            <label for="customTo" class="block text-sm font-medium leading-6 text-gray-900">To:</label>
                            <div class="mt-2">
                                <input type="date" wire:model="customTo" id="customTo" 
                                    @if($customFrom) min="{{ $customFrom }}" @endif
                                    class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex items-end space-x-2 ">
                <button wire:click="resetSearch" type="button"
                    class="rounded-md bg-red-500 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Reset</button>

                <button type="button" wire:click="downloadPdf"
                    class="rounded-md bg-blueGray-800 px-3 py-2 text-xs font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">
                    Download PDF</button>
            </div>
        </div>
    </div>
    <div class="pt-4 py-2 border-t">
        <div class="text-center font-semibold pb-2 text-sm">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 uppercase">Trial Balance</h1>
            <p class="uppercase">{{ auth()->user()->company->name }}
                @if (auth()->user()->company->registration_no)
                    ({{ auth()->user()->company->registration_no }})
                @endif
            </p>
            <p>As of
                @if ($dateRangeType === 'custom' && $customFrom && $customTo)
                    {{ \Carbon\Carbon::parse($customFrom)->format('d/m/Y') }}
                    - {{ \Carbon\Carbon::parse($customTo)->format('d/m/Y') }}
                @else
                    @if ($startMonthNumber == 1)
                        @if ($this->month == 'all' && $this->year)
                            {{ \Carbon\Carbon::now()->setYear($this->year)->startOfYear()->format('d/m/Y') }}
                            - {{ \Carbon\Carbon::now()->setYear($this->year)->endOfYear()->format('d/m/Y') }}
                        @elseif ($this->month !== 'all')
                            {{ \Carbon\Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->startOfMonth()->format('d/m/Y') }}
                            -
                            {{ \Carbon\Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->endOfMonth()->format('d/m/Y') }}
                        @else
                            {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}
                            - {{ \Carbon\Carbon::now()->endOfMonth()->format('d/m/Y') }}
                        @endif
                    @else
                        {{ \Carbon\Carbon::create($this->year, $this->startMonthNumber, 1)->subYear()->format('d/m/Y') }}
                        -
                        {{ \Carbon\Carbon::create($this->year, $this->endMonthNumber, 1)->endOfMonth()->format('d/m/Y') }}
                    @endif
                @endif
            </p>
        </div>

        <div class="mt-2 flow-root px-0 lg:px-4">
            <div class="-mx-4 -my-2 overflow-x-auto  sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle">
                    <table class="overflow-hidden  min-w-full divide-y divide-gray-300">
                        <thead class="bg-blueGray-100">
                            <tr>
                                <th scope="col"
                                    class="w-6/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Account
                                </th>
                                <th scope="col"
                                    class="w-2/12 py-3.5 px-3 text-right text-sm font-semibold text-gray-900"> Debit
                                    (RM)</th>
                                <th scope="col"
                                    class="w-2/12 py-3.5 px-3 text-right text-sm font-semibold text-gray-900"> Credit
                                    (RM)</th>
                            </tr>
                        </thead>
                        <tbody wire:init="loadPosts">

                            <tr>
                                <td colspan="3">
                                    <div class="text-blueGray-900 text-center mt-2">
                                        <svg class="animate-spin mr-3 h-8 w-8 text-secondary"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            wire:loading>
                                            <circle class="opacity-20" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4">
                                            </circle>
                                            <path class="opacity-70" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                    </div>
                                </td>
                            </tr>

                            <div wire:loading.remove>
                                @php
                                    $debitTotal = 0.0;
                                    $creditTotal = 0.0;
                                    $nodata = true;
                                @endphp
                                @foreach ($accounts as $account)
                                    @if ($account->journalItems()->count() > 0)
                                        @if ($account->isParentAccount())
                                            {{-- @if ($this->calculateAmount($account->id) > 0 || $this->calculateAmount($account->id) < 0) --}}
                                                <tr wire:loading.remove>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-900">
                                                        {{ $account->name }}
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-900 text-right">
                                                        @if ($this->calculateAmount($account->id) > 0)
                                                            {{ number_format($this->calculateAmount($account->id), 2) }}

                                                            @php  $debitTotal += $this->calculateAmount($account->id) @endphp
                                                        @else
                                                            {{ number_format(0, 2) }}
                                                        @endif
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-900 text-right">
                                                        @if ($this->calculateAmount($account->id) < 0)
                                                            {{ number_format(abs($this->calculateAmount($account->id)), 2) }}

                                                            @php  $creditTotal += abs($this->calculateAmount($account->id)) @endphp
                                                        @else
                                                            {{ number_format(0, 2) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            {{-- @endif --}}

                                            @foreach ($account->subaccounts as $subaccount)
                                                @if ($this->calculateAmount($subaccount->id) > 0 || $this->calculateAmount($subaccount->id) < 0)
                                                    <tr wire:loading.remove>
                                                        <td
                                                            class="whitespace-nowrap border-b border-gray-200 px-6 py-2 text-sm text-gray-500">
                                                            {{ $subaccount->name }}
                                                        </td>
                                                        <td
                                                            class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-500 text-right">
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}

                                                                @php  $debitTotal += $this->calculateAmount($subaccount->id) @endphp
                                                            @else
                                                                {{ number_format(0, 2) }}
                                                            @endif
                                                        </td>
                                                        <td
                                                            class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-500 text-right">
                                                            @if ($this->calculateAmount($subaccount->id) < 0)
                                                                {{ number_format(abs($this->calculateAmount($subaccount->id)), 2) }}

                                                                @php  $creditTotal += abs($this->calculateAmount($subaccount->id)) @endphp
                                                            @else
                                                                {{ number_format(0, 2) }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @elseif(!$account->parent_account_id)
                                            @if ($this->calculateAmount($account->id) > 0 || $this->calculateAmount($account->id) < 0)
                                                <tr wire:loading.remove>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-900">
                                                        {{ $account->name }}
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-900 text-right">
                                                        @if ($this->calculateAmount($account->id) > 0)
                                                            {{ number_format($this->calculateAmount($account->id), 2) }}

                                                            @php  $debitTotal += $this->calculateAmount($account->id) @endphp
                                                        @else
                                                            {{ number_format(0, 2) }}
                                                        @endif
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-900 text-right">
                                                        @if ($this->calculateAmount($account->id) < 0)
                                                            {{ number_format(abs($this->calculateAmount($account->id)), 2) }}

                                                            @php  $creditTotal += abs($this->calculateAmount($account->id)) @endphp
                                                        @else
                                                            {{ number_format(0, 2) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif
                                        @php $nodata = false @endphp
                                    @endif
                                @endforeach

                                @if ($nodata)
                                    <tr>
                                        <td colspan="3"
                                            class="hidden lg:table-cell uppercase whitespace-nowrap border-gray-200 py-4 pl-4 pr-3 text-sm text-center font-medium text-gray-900 sm:pl-6 lg:pl-8">
                                            No Data
                                        </td>
                                        <td colspan="3"
                                            class="lg:hidden uppercase whitespace-nowrap border-gray-200 py-2 pl-4 pr-3 text-sm text-center font-medium text-gray-900 sm:pl-6 lg:pl-8">
                                            No Data
                                        </td>
                                    </tr>
                                @else
                                    <tr wire:loading.remove>
                                        <td
                                            class="uppercase whitespace-nowrap border-b border-gray-200  px-3 py-2 text-sm font-medium text-gray-900">
                                            Total
                                        </td>
                                        <td
                                            class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 text-right">
                                            {{ number_format($debitTotal, 2) }}
                                        </td>
                                        <td
                                            class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 text-right">
                                            {{ number_format($creditTotal, 2) }}
                                        </td>
                                    </tr>
                                @endif
                            </div>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
