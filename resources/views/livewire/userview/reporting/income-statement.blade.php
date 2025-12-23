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
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 uppercase">Income Statement</h1>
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
            <div class="-mx-4 -my-2 sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle" wire:init="loadPosts">

                    <div class="text-blueGray-900 text-center">
                        <svg class="animate-spin mr-3 h-8 w-8 text-secondary" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" wire:loading>
                            <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4">
                            </circle>
                            <path class="opacity-70" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </div>

                    <table class="min-w-full divide-y divide-gray-300" wire:loading.remove>
                        <tbody class="">
                            <tr class="bg-blueGray-100">
                                <td colspan="2"
                                    class="py-2 pl-4 pr-3 text-right text-sm font-semibold text-gray-900 uppercase">

                                    @if ($dateRangeType === 'custom' && $customFrom && $customTo)
                                        {{ \Carbon\Carbon::parse($customFrom)->format('d/m/Y') }}
                                        -
                                        {{ \Carbon\Carbon::parse($customTo)->format('d/m/Y') }}
                                    @else
                                        @if ($startMonthNumber == 1)
                                            @if ($this->month == 'all' && $this->year)
                                                {{ \Carbon\Carbon::now()->setYear($this->year)->startOfYear()->format('d/m/Y') }}
                                                -
                                                {{ \Carbon\Carbon::now()->setYear($this->year)->endOfYear()->format('d/m/Y') }}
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
                                </td>
                            </tr>

                            {{-- Income --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-4 text-left text-sm font-semibold text-gray-900 uppercase">
                                    Income
                                </td>
                            </tr>

                            @php
                                $totalIncome = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listIncomes as $listIncome)
                                @if ($listIncome->isParentAccount())
                                    @if ($this->calculateAmount($listIncome->id) != 0)
                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listIncome->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listIncome->id) > 0)
                                                            {{ number_format($this->calculateAmount($listIncome->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listIncome->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalIncome += $this->calculateAmount($listIncome->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach ($listIncome->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmount($subaccount->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalIncome += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach
                                @elseif(!$listIncome->parent_account_id)
                                    @if ($this->calculateAmount($listIncome->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listIncome->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listIncome->id) > 0)
                                                            {{ number_format($this->calculateAmount($listIncome->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listIncome->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalIncome += $this->calculateAmount($listIncome->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalIncome > 0)
                                                {{ number_format($totalIncome, 2) }}
                                            @else
                                                ({{ number_format(abs($totalIncome), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Cost of Sales --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-12 text-left text-sm font-semibold text-gray-900 uppercase">
                                    Less: Cost of sales
                                </td>
                            </tr>

                            @php
                                $totalCostOfSale = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listCostOfSales as $listCostOfSale)
                                @if ($listCostOfSale->isParentAccount())
                                    @if ($this->calculateAmount($listCostOfSale->id) != 0)
                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listCostOfSale->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listCostOfSale->id) > 0)
                                                            {{ number_format($this->calculateAmount($listCostOfSale->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listCostOfSale->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalCostOfSale += $this->calculateAmount($listCostOfSale->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach ($listCostOfSale->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmount($subaccount->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalCostOfSale += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach
                                @elseif(!$listCostOfSale->parent_account_id)
                                    @if ($this->calculateAmount($listCostOfSale->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listCostOfSale->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listCostOfSale->id) > 0)
                                                            {{ number_format($this->calculateAmount($listCostOfSale->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listCostOfSale->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalCostOfSale += $this->calculateAmount($listCostOfSale->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-b border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalCostOfSale > 0)
                                                {{ number_format($totalCostOfSale, 2) }}
                                            @else
                                                ({{ number_format(abs($totalCostOfSale), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Gross Profit
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-blueGray-800 border-double border-2 border-r-0 border-l-0 border-t-0 ">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalIncome - $totalCostOfSale > 0)
                                                {{ number_format($totalIncome - $totalCostOfSale, 2) }}
                                            @else
                                                ({{ number_format(abs($totalIncome - $totalCostOfSale), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Others income --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-12 text-left text-sm font-semibold text-gray-900 uppercase">
                                    Other income
                                </td>
                            </tr>

                            @php
                                $totalOtherIncome = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listOtherIncomes as $listOtherIncome)
                                @if ($listOtherIncome->isParentAccount())
                                    @if ($this->calculateAmount($listOtherIncome->id) != 0)
                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listOtherIncome->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listOtherIncome->id) > 0)
                                                            {{ number_format($this->calculateAmount($listOtherIncome->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listOtherIncome->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalOtherIncome += $this->calculateAmount($listOtherIncome->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach ($listOtherIncome->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmount($subaccount->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalOtherIncome += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach
                                @elseif(!$listOtherIncome->parent_account_id)
                                    @if ($this->calculateAmount($listOtherIncome->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listOtherIncome->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listOtherIncome->id) > 0)
                                                            {{ number_format($this->calculateAmount($listOtherIncome->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listOtherIncome->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalOtherIncome += $this->calculateAmount($listOtherIncome->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalOtherIncome > 0)
                                                {{ number_format($totalOtherIncome, 2) }}
                                            @else
                                                ({{ number_format(abs($totalOtherIncome), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Expenses --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-12 text-left text-sm font-semibold text-gray-900 uppercase">
                                    Less: Expenses
                                </td>
                            </tr>

                            @php
                                $totalExpenses = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listExpenses as $listExpense)

                                @if ($listExpense->isParentAccount())
                                    @if ($this->calculateAmount($listExpense->id) != 0)
                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listExpense->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listExpense->id) > 0)
                                                            {{ number_format($this->calculateAmount($listExpense->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listExpense->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalExpenses += $this->calculateAmount($listExpense->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach ($listExpense->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmount($subaccount->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalExpenses += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach
                                @elseif(!$listExpense->parent_account_id)
                                    @if ($this->calculateAmount($listExpense->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listExpense->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listExpense->id) > 0)
                                                            {{ number_format($this->calculateAmount($listExpense->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listExpense->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalExpenses += $this->calculateAmount($listExpense->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-b border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalExpenses > 0)
                                                {{ number_format($totalExpenses, 2) }}
                                            @else
                                                ({{ number_format(abs($totalExpenses), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            @php
                                $totalProfitBefTax =
                                    ($totalIncome + $totalOtherIncome) - $totalCostOfSale - $totalExpenses;
                            @endphp

                            <tr>
                                <td class="px-3 pt-4 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Profit before tax
                                </td>
                                <td class="px-3 pt-4 text-sm text-gray-900 align-top capitalize font-semibold">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalProfitBefTax > 0)
                                                {{ number_format($totalProfitBefTax, 2) }}
                                            @else
                                                ({{ number_format(abs($totalProfitBefTax), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Taxation --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-12 text-left text-sm font-semibold text-gray-900 uppercase">
                                    Taxation
                                </td>
                            </tr>

                            @php
                                $totalTaxation = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listTaxations as $listTaxation)

                                @if ($listTaxation->isParentAccount())
                                    @if ($this->calculateAmount($listTaxation->id) != 0)
                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listTaxation->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listTaxation->id) > 0)
                                                            {{ number_format($this->calculateAmount($listTaxation->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listTaxation->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalTaxation += $this->calculateAmount($listTaxation->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach ($listTaxation->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaacount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaacount->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmount($subaacount->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalTaxation += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach
                                @elseif(!$listTaxation->parent_account_id)
                                    @if ($this->calculateAmount($listTaxation->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listTaxation->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listTaxation->id) > 0)
                                                            {{ number_format($this->calculateAmount($listTaxation->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listTaxation->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalTaxation += $this->calculateAmount($listTaxation->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-b border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalTaxation > 0)
                                                {{ number_format($totalTaxation, 2) }}
                                            @else
                                                ({{ number_format(abs($totalTaxation), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            @php
                                $totalNetProfit =
                                    ($totalIncome + $totalOtherIncome) -
                                    $totalCostOfSale -
                                    $totalExpenses -
                                    $totalTaxation;
                            @endphp

                            <tr>
                                <td class="px-3 pt-4 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Net Profit/Loss
                                </td>
                                <td
                                    class="px-3 pt-4 text-sm text-gray-900 align-top capitalize text-right font-semibold border-blueGray-800 border-double border-2 border-r-0 border-l-0 border-t-0 ">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalNetProfit > 0)
                                                {{ number_format($totalNetProfit, 2) }}
                                            @else
                                                ({{ number_format(abs($totalNetProfit), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>