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
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 uppercase">Cash Flow Statement</h1>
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

                            {{-- Operating --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-4 text-left text-sm font-semibold text-gray-900 uppercase">
                                    OPERATING ACTIVITIES
                                </td>
                            </tr>

                            @php
                                $totalNonCashOperating = 0; // Initialize the total amount variable.
                            @endphp

                            <tr>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                    Profit before tax
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($this->calculateCurrentYearEarning() > 0)
                                                {{ number_format($this->calculateCurrentYearEarning(), 2) }}
                                            @else
                                                ({{ number_format(abs($this->calculateCurrentYearEarning()), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            @php
                                $totalNonCashOperating += $this->calculateCurrentYearEarning();
                            @endphp


                            <tr class="">
                                <td colspan="2" class="px-3 pt-4 text-left text-sm text-gray-500 font-semibold ">
                                    Adjustments for:
                                </td>
                            </tr>

                            @foreach ($listNonCashOperatings as $listNonCashOperating)
                                @if ($this->calculateAmountNonCash($listNonCashOperating->id) != 0)
                                    @if ($listNonCashOperating->isParentAccount())
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listNonCashOperating->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountNonCash($listNonCashOperating->id) > 0)
                                                            {{ number_format($this->calculateAmountNonCash($listNonCashOperating->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountNonCash($listNonCashOperating->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalNonCashOperating += $this->calculateAmountNonCash(
                                                $listNonCashOperating->id,
                                            );
                                        @endphp

                                        @foreach ($listNonCashOperating->subaccounts as $subaccount)
                                            @if ($this->calculateAmountNonCash($subaccount->id) != 0)
                                                <!-- Display Subaccount -->
                                                <tr>
                                                    <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                        {{ $subaccount->name }}
                                                    </td>
                                                    <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                        <div class="flex justify-between">
                                                            <span> RM </span>
                                                            <span>
                                                                @if ($this->calculateAmountNonCash($subaccount->id) > 0)
                                                                    {{ number_format($this->calculateAmountNonCash($subaccount->id), 2) }}
                                                                @else
                                                                    ({{ number_format(abs($this->calculateAmountNonCash($subaccount->id)), 2) }})
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @php
                                                    $totalNonCashOperating += $this->calculateAmountNonCash(
                                                        $subaccount->id,
                                                    );
                                                @endphp
                                            @endif
                                        @endforeach
                                    @elseif(!$listNonCashOperating->parent_account_id)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listNonCashOperating->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountNonCash($listNonCashOperating->id) > 0)
                                                            {{ number_format($this->calculateAmountNonCash($listNonCashOperating->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountNonCash($listNonCashOperating->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalNonCashOperating += $this->calculateAmountNonCash(
                                                $listNonCashOperating->id,
                                            );
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-3 py-1 text-sm text-gray-900 font-semibold align-top uppercase">
                                    Operating profit before working capital changes
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalNonCashOperating > 0)
                                                {{ number_format($totalNonCashOperating, 2) }}
                                            @else
                                                ({{ number_format(abs($totalNonCashOperating), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            <tr class="">
                                <td colspan="2" class="px-3 pt-4 text-left text-sm text-gray-500 font-semibold ">
                                    Changes ni working capital:
                                </td>
                            </tr>

                            @php
                                $totalOperating = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listOperatings as $listOperating)
                                @if ($listOperating->admin_name !== 'Trade Receivables' && $listOperating->admin_name !== 'Trade Payables')
                                    @if ($this->calculateAmountOperating($listOperating->id) != 0)
                                        <!-- Display Parent Account -->
                                        {{-- <tr>
                                            <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                {{ $listOperating->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountOperating($listOperating->id) > 0)
                                                            {{ number_format($this->calculateAmountOperating($listOperating->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountOperating($listOperating->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalOperating += $this->calculateAmountOperating($listOperating->id);
                                        @endphp --}}

                                        @if ($listOperating->isParentAccount())
                                            <tr>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    {{ $listOperating->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmountOperating($listOperating->id) > 0)
                                                                {{ number_format($this->calculateAmountOperating($listOperating->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmountOperating($listOperating->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalOperating += $this->calculateAmountOperating($listOperating->id);
                                            @endphp

                                            @foreach ($listOperating->subaccounts as $subaccount)
                                                @if ($this->calculateAmountOperating($subaccount->id) != 0)
                                                    <!-- Display Subaccount -->
                                                    <tr>
                                                        <td
                                                            class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                            {{ $subaccount->name }}
                                                        </td>
                                                        <td
                                                            class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                            <div class="flex justify-between">
                                                                <span> RM </span>
                                                                <span>
                                                                    @if ($this->calculateAmountOperating($subaccount->id) > 0)
                                                                        {{ number_format($this->calculateAmountOperating($subaccount->id), 2) }}
                                                                    @else
                                                                        ({{ number_format(abs($this->calculateAmountOperating($subaccount->id)), 2) }})
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @php
                                                        $totalOperating += $this->calculateAmountOperating($subaccount->id);
                                                    @endphp
                                                @endif
                                            @endforeach
                                        @elseif(!$listOperating->parent_account_id)
                                            <tr>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    {{ $listOperating->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmountOperating($listOperating->id) > 0)
                                                                {{ number_format($this->calculateAmountOperating($listOperating->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmountOperating($listOperating->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalOperating += $this->calculateAmountOperating($listOperating->id);
                                            @endphp
                                        @endif
                                    @endif
                                @elseif ($listOperating->admin_name == 'Trade Receivables')
                                    @if ($this->calculateAmountOperatingReceiveable($listOperating->id) != 0)
                                        <!-- Display Parent Account -->
                                        {{-- <tr>
                                            <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                {{ $listOperating->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountOperatingReceiveable($listOperating->id) > 0)
                                                            {{ number_format($this->calculateAmountOperatingReceiveable($listOperating->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountOperatingReceiveable($listOperating->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalOperating += $this->calculateAmountOperatingReceiveable(
                                                $listOperating->id,
                                            );
                                        @endphp --}}

                                        @if ($listOperating->isParentAccount())
                                            <tr>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    {{ $listOperating->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmountOperatingReceiveable($listOperating->id) > 0)
                                                                {{ number_format($this->calculateAmountOperatingReceiveable($listOperating->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmountOperatingReceiveable($listOperating->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalOperating += $this->calculateAmountOperatingReceiveable(
                                                    $listOperating->id,
                                                );
                                            @endphp

                                            @foreach ($listOperating->subaccounts as $subaccount)
                                                @if ($this->calculateAmountOperatingReceiveable($subaccount->id) != 0)
                                                    <!-- Display Subaccount -->
                                                    <tr>
                                                        <td
                                                            class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                            {{ $subaccount->name }}
                                                        </td>
                                                        <td
                                                            class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                            <div class="flex justify-between">
                                                                <span> RM </span>
                                                                <span>
                                                                    @if ($this->calculateAmountOperatingReceiveable($subaccount->id) > 0)
                                                                        {{ number_format($this->calculateAmountOperatingReceiveable($subaccount->id), 2) }}
                                                                    @else
                                                                        ({{ number_format(abs($this->calculateAmountOperatingReceiveable($subaccount->id)), 2) }})
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @php
                                                        $totalOperating += $this->calculateAmountOperatingReceiveable(
                                                            $subaccount->id,
                                                        );
                                                    @endphp
                                                @endif
                                            @endforeach
                                        @elseif(!$listOperating->parent_account_id)
                                            <tr>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    {{ $listOperating->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmountOperatingReceiveable($listOperating->id) > 0)
                                                                {{ number_format($this->calculateAmountOperatingReceiveable($listOperating->id), 2) }}
                                                            @else
                                                                ({{ number_format(abs($this->calculateAmountOperatingReceiveable($listOperating->id)), 2) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalOperating += $this->calculateAmountOperatingReceiveable(
                                                    $listOperating->id,
                                                );
                                            @endphp
                                        @endif
                                    @endif
                                @endif
                            @endforeach

                            @foreach ($listPayableOperatings as $listPayableOperating)
                                @if ($this->calculateAmountOperatingPayable($listPayableOperating->id) != 0)
                                    <!-- Display Parent Account -->
                                    {{-- <tr>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            {{ $listPayableOperating->name }}
                                        </td>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            <div class="flex justify-between">
                                                <span> RM </span>
                                                <span>
                                                    @if ($this->calculateAmountOperatingPayable($listPayableOperating->id) > 0)
                                                        {{ number_format($this->calculateAmountOperatingPayable($listPayableOperating->id), 2) }}
                                                    @else
                                                        ({{ number_format(abs($this->calculateAmountOperatingPayable($listPayableOperating->id)), 2) }})
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                    </tr>

                                    @php
                                        $totalOperating += $this->calculateAmountOperatingPayable(
                                            $listPayableOperating->id,
                                        );
                                    @endphp --}}

                                    @if ($listPayableOperating->isParentAccount())
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listPayableOperating->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountOperatingPayable($listPayableOperating->id) > 0)
                                                            {{ number_format($this->calculateAmountOperatingPayable($listPayableOperating->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountOperatingPayable($listPayableOperating->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalOperating += $this->calculateAmountOperatingPayable(
                                                $listPayableOperating->id,
                                            );
                                        @endphp

                                        @foreach ($listPayableOperating->subaccounts as $subaccount)
                                            @if ($this->calculateAmountOperatingPayable($subaccount->id) != 0)
                                                <!-- Display Subaccount -->
                                                <tr>
                                                    <td
                                                        class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                        {{ $subaccount->name }}
                                                    </td>
                                                    <td
                                                        class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                        <div class="flex justify-between">
                                                            <span> RM </span>
                                                            <span>
                                                                @if ($this->calculateAmountOperatingPayable($subaccount->id) > 0)
                                                                    {{ number_format($this->calculateAmountOperatingPayable($subaccount->id), 2) }}
                                                                @else
                                                                    ({{ number_format(abs($this->calculateAmountOperatingPayable($subaccount->id)), 2) }})
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @php
                                                    $totalOperating += $this->calculateAmountOperatingPayable(
                                                        $subaccount->id,
                                                    );
                                                @endphp
                                            @endif
                                        @endforeach
                                    @elseif(!$listPayableOperating->parent_account_id)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listPayableOperating->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountOperatingPayable($listPayableOperating->id) > 0)
                                                            {{ number_format($this->calculateAmountOperatingPayable($listPayableOperating->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountOperatingPayable($listPayableOperating->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalOperating += $this->calculateAmountOperatingPayable(
                                                $listPayableOperating->id,
                                            );
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-3 py-1 text-sm font-semibold text-gray-900 align-top uppercase">
                                    Cash generated from operations
                                </td>
                                <td
                                    class="px-3 py-1 text-sm font-semibold text-gray-900 align-top capitalize text-right border-t border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalNonCashOperating + $totalOperating > 0)
                                                {{ number_format($totalNonCashOperating + $totalOperating, 2) }}
                                            @else
                                                ({{ number_format(abs($totalNonCashOperating + $totalOperating), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            <tr class="">
                                <td colspan="2" class="px-3 pt-4 text-left text-sm font-semibold text-gray-900">

                                </td>
                            </tr>

                            @php
                                $totalTaxOperating = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listTaxOperatings as $listTaxOperating)
                                @if ($this->calculateAmount($listTaxOperating->id) != 0)
                                    {{-- <tr>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            {{ $listTaxOperating->name }}
                                        </td>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            <div class="flex justify-between">
                                                <span> RM </span>
                                                <span>
                                                    @if ($this->calculateAmount($listTaxOperating->id) > 0)
                                                        {{ number_format($this->calculateAmount($listTaxOperating->id), 2) }}
                                                    @else
                                                        ({{ number_format(abs($this->calculateAmount($listTaxOperating->id)), 2) }})
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                    @php
                                        $totalTaxOperating += $this->calculateAmount($listTaxOperating->id);
                                    @endphp --}}

                                    @if ($listTaxOperating->isParentAccount())
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listTaxOperating->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listTaxOperating->id) > 0)
                                                            {{ number_format($this->calculateAmount($listTaxOperating->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listTaxOperating->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalTaxOperating += $this->calculateAmount($listTaxOperating->id);
                                        @endphp

                                        @foreach ($listTaxOperating->subaccounts as $subaccount)
                                            @if ($this->calculateAmount($subaccount->id) != 0)
                                                <!-- Display Subaccount -->
                                                <tr>
                                                    <td
                                                        class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                        {{ $subaccount->name }}
                                                    </td>
                                                    <td
                                                        class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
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
                                                    $totalTaxOperating += $this->calculateAmount($subaccount->id);
                                                @endphp
                                            @endif
                                        @endforeach
                                    @elseif(!$listTaxOperating->parent_account_id)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listTaxOperating->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listTaxOperating->id) > 0)
                                                            {{ number_format($this->calculateAmount($listTaxOperating->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listTaxOperating->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalTaxOperating += $this->calculateAmount($listTaxOperating->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            @php
                                $totalAllOperating = $totalNonCashOperating + $totalOperating + $totalTaxOperating;
                            @endphp

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalAllOperating > 0)
                                                {{ number_format($totalAllOperating, 2) }}
                                            @else
                                                ({{ number_format(abs($totalAllOperating), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Investing --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-4 text-left text-sm font-semibold text-gray-900 uppercase">
                                    INVESTING ACTIVITIES
                                </td>
                            </tr>

                            @php
                                $totalInvesting = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listInvestings as $listInvesting)
                                @if ($this->calculateAmount($listInvesting->id) != 0)
                                    <!-- Display Parent Account -->
                                    {{-- <tr>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            {{ $listInvesting->name }}
                                        </td>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            <div class="flex justify-between">
                                                <span> RM </span>
                                                <span>
                                                    @if ($this->calculateAmount($listInvesting->id) > 0)
                                                        {{ number_format($this->calculateAmount($listInvesting->id), 2) }}
                                                    @else
                                                        ({{ number_format(abs($this->calculateAmount($listInvesting->id)), 2) }})
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                    </tr>

                                    @php
                                        $totalInvesting += $this->calculateAmount($listInvesting->id);
                                    @endphp --}}

                                    @if ($listInvesting->isParentAccount())
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listInvesting->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listInvesting->id) > 0)
                                                            {{ number_format($this->calculateAmount($listInvesting->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listInvesting->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalInvesting += $this->calculateAmount($listInvesting->id);
                                        @endphp

                                        @foreach ($listInvesting->subaccounts as $subaccount)
                                            @if ($this->calculateAmount($subaccount->id) != 0)
                                                <!-- Display Subaccount -->
                                                <tr>
                                                    <td
                                                        class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                        {{ $subaccount->name }}
                                                    </td>
                                                    <td
                                                        class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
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
                                                    $totalInvesting += $this->calculateAmount($subaccount->id);
                                                @endphp
                                            @endif
                                        @endforeach
                                    @elseif(!$listInvesting->parent_account_id)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listInvesting->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listInvesting->id) > 0)
                                                            {{ number_format($this->calculateAmount($listInvesting->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listInvesting->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalInvesting += $this->calculateAmount($listInvesting->id);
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
                                            @if ($totalInvesting > 0)
                                                {{ number_format($totalInvesting, 2) }}
                                            @else
                                                ({{ number_format(abs($totalInvesting), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>


                            {{-- Finance --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-4 text-left text-sm font-semibold text-gray-900 uppercase">
                                    FINANCING ACTIVITIES
                                </td>
                            </tr>

                            @php
                                $totalFinance = 0; // Initialize the total amount variable.
                            @endphp

                            @if ($this->calculateAmountRetained() !== 0)
                                <tr>
                                    <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                        Retained Earning
                                    </td>
                                    <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right">
                                        <div class="flex justify-between">
                                            <span> RM </span>
                                            <span>
                                                @if ($this->calculateAmountRetained() > 0)
                                                    {{ number_format($this->calculateAmountRetained(), 2) }}
                                                @else
                                                    ({{ number_format(abs($this->calculateAmountRetained()), 2) }})
                                                @endif
                                            </span>
                                        </div>
                                    </td>
                                </tr>

                                @php
                                    $totalFinance += $this->calculateAmountRetained();
                                @endphp

                            @endif


                            @foreach ($listFinancings as $listFinance)
                                @if ($this->calculateAmount($listFinance->id) != 0)
                                    <!-- Display Parent Account -->
                                    {{-- <tr>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            {{ $listFinance->name }}
                                        </td>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            <div class="flex justify-between">
                                                <span> RM </span>
                                                <span>
                                                    @if ($this->calculateAmount($listFinance->id, $listFinance->name) > 0)
                                                        {{ number_format($this->calculateAmount($listFinance->id, $listFinance->name), 2) }}
                                                    @else
                                                        ({{ number_format(abs($this->calculateAmount($listFinance->id, $listFinance->name)), 2) }})
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                    </tr>

                                    @php
                                        $totalFinance += $this->calculateAmount($listFinance->id, $listFinance->name);
                                    @endphp --}}

                                    @if ($listFinance->isParentAccount())
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listFinance->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listFinance->id, $listFinance->name) > 0)
                                                            {{ number_format($this->calculateAmount($listFinance->id, $listFinance->name), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listFinance->id, $listFinance->name)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalFinance += $this->calculateAmount($listFinance->id, $listFinance->name);
                                        @endphp

                                        @foreach ($listFinance->subaccounts as $subaccount)
                                            @if ($this->calculateAmount($subaccount->id) != 0)
                                                <!-- Display Subaccount -->
                                                <tr>
                                                    <td
                                                        class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                        {{ $subaccount->name }}
                                                    </td>
                                                    <td
                                                        class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                        <div class="flex justify-between">
                                                            <span> RM </span>
                                                            <span>
                                                                @if ($this->calculateAmount($subaccount->id, $subaccount->name) > 0)
                                                                    {{ number_format($this->calculateAmount($subaccount->id, $subaccount->name), 2) }}
                                                                @else
                                                                    ({{ number_format(abs($this->calculateAmount($subaccount->id, $subaccount->name)), 2) }})
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @php
                                                    $totalFinance += $this->calculateAmount($subaccount->id, $subaccount->name);
                                                @endphp
                                            @endif
                                        @endforeach
                                    @elseif(!$listFinance->parent_account_id)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listFinance->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listFinance->id, $listFinance->name) > 0)
                                                            {{ number_format($this->calculateAmount($listFinance->id, $listFinance->name), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmount($listFinance->id, $listFinance->name)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalFinance += $this->calculateAmount($listFinance->id, $listFinance->name);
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
                                            @if ($totalFinance > 0)
                                                {{ number_format($totalFinance, 2) }}
                                            @else
                                                ({{ number_format(abs($totalFinance), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-4 text-left text-sm font-semibold text-gray-900 uppercase">

                                </td>
                            </tr>

                            <tr>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    NET CASH INCREASE/DECREASE FOR PERIOD
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-blueGray-800 border-double border-2 border-r-0 border-l-0 border-t ">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalAllOperating + $totalInvesting + $totalFinance > 0)
                                                {{ number_format($totalAllOperating + $totalInvesting + $totalFinance, 2) }}
                                            @else
                                                ({{ number_format(abs($totalAllOperating + $totalInvesting + $totalFinance), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Cash at start --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-4 text-left text-sm font-semibold text-gray-900 uppercase">
                                    CASH AT START OF PERIOD
                                </td>
                            </tr>

                            @php
                                $totalCashStart = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listCashStarts as $listCashStart)
                                @if ($this->calculateAmountStart($listCashStart->id) != 0)
                                    <!-- Display Parent Account -->
                                    {{-- <tr>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            {{ $listCashStart->name }}
                                        </td>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            <div class="flex justify-between">
                                                <span> RM </span>
                                                <span>
                                                    @if ($this->calculateAmountStart($listCashStart->id) > 0)
                                                        {{ number_format($this->calculateAmountStart($listCashStart->id), 2) }}
                                                    @else
                                                        ({{ number_format(abs($this->calculateAmountStart($listCashStart->id)), 2) }})
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                    </tr>

                                    @php
                                        $totalCashStart += $this->calculateAmountStart($listCashStart->id);
                                    @endphp --}}

                                    @if ($listCashStart->isParentAccount())
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listCashStart->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountStart($listCashStart->id) > 0)
                                                            {{ number_format($this->calculateAmountStart($listCashStart->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountStart($listCashStart->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalCashStart += $this->calculateAmountStart($listCashStart->id);
                                        @endphp

                                        @foreach ($listCashStart->subaccounts as $subaccount)
                                            @if ($this->calculateAmountStart($subaccount->id) != 0)
                                                <!-- Display Subaccount -->
                                                <tr>
                                                    <td
                                                        class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                        {{ $subaccount->name }}
                                                    </td>
                                                    <td
                                                        class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                        <div class="flex justify-between">
                                                            <span> RM </span>
                                                            <span>
                                                                @if ($this->calculateAmountStart($subaccount->id) > 0)
                                                                    {{ number_format($this->calculateAmountStart($subaccount->id), 2) }}
                                                                @else
                                                                    ({{ number_format(abs($this->calculateAmountStart($subaccount->id)), 2) }})
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @php
                                                    $totalCashStart += $this->calculateAmountStart($subaccount->id);
                                                @endphp
                                            @endif
                                        @endforeach
                                    @elseif(!$listCashStart->parent_account_id)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listCashStart->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountStart($listCashStart->id) > 0)
                                                            {{ number_format($this->calculateAmountStart($listCashStart->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountStart($listCashStart->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalCashStart += $this->calculateAmountStart($listCashStart->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-blueGray-800 border-double border-2 border-r-0 border-l-0 border-t ">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalCashStart > 0)
                                                {{ number_format($totalCashStart, 2) }}
                                            @else
                                                ({{ number_format(abs($totalCashStart), 2) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Cash at end --}}
                            <tr class="">
                                <td colspan="2"
                                    class="px-3 pt-4 text-left text-sm font-semibold text-gray-900 uppercase">
                                    CASH AT END OF PERIOD
                                </td>
                            </tr>

                            @php
                                $totalCashEnd = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach ($listCashEnds as $listCashEnd)
                                @if ($this->calculateAmountCashEnd($listCashEnd->id) != 0)
                                    <!-- Display Parent Account -->
                                    {{-- <tr>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            {{ $listCashEnd->name }}
                                        </td>
                                        <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                            <div class="flex justify-between">
                                                <span> RM </span>
                                                <span>
                                                    @if ($this->calculateAmountCashEnd($listCashEnd->id) > 0)
                                                        {{ number_format($this->calculateAmountCashEnd($listCashEnd->id), 2) }}
                                                    @else
                                                        ({{ number_format(abs($this->calculateAmountCashEnd($listCashEnd->id)), 2) }})
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                    </tr>

                                    @php
                                        $totalCashEnd += $this->calculateAmountCashEnd($listCashEnd->id);
                                    @endphp --}}

                                    @if ($listCashEnd->isParentAccount())
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listCashEnd->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountCashEnd($listCashEnd->id) > 0)
                                                            {{ number_format($this->calculateAmountCashEnd($listCashEnd->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountCashEnd($listCashEnd->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalCashEnd += $this->calculateAmountCashEnd($listCashEnd->id);
                                        @endphp

                                        @foreach ($listCashEnd->subaccounts as $subaccount)
                                            @if ($this->calculateAmountCashEnd($subaccount->id) != 0)
                                                <!-- Display Subaccount -->
                                                <tr>
                                                    <td
                                                        class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                        {{ $subaccount->name }}
                                                    </td>
                                                    <td
                                                        class="px-3 py-1 text-sm text-gray-500 align-top capitalize">
                                                        <div class="flex justify-between">
                                                            <span> RM </span>
                                                            <span>
                                                                @if ($this->calculateAmountCashEnd($subaccount->id) > 0)
                                                                    {{ number_format($this->calculateAmountCashEnd($subaccount->id), 2) }}
                                                                @else
                                                                    ({{ number_format(abs($this->calculateAmountCashEnd($subaccount->id)), 2) }})
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @php
                                                    $totalCashEnd += $this->calculateAmountCashEnd($subaccount->id);
                                                @endphp
                                            @endif
                                        @endforeach
                                    @elseif(!$listCashEnd->parent_account_id)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listCashEnd->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmountCashEnd($listCashEnd->id) > 0)
                                                            {{ number_format($this->calculateAmountCashEnd($listCashEnd->id), 2) }}
                                                        @else
                                                            ({{ number_format(abs($this->calculateAmountCashEnd($listCashEnd->id)), 2) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalCashEnd += $this->calculateAmountCashEnd($listCashEnd->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td
                                    class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-blueGray-800 border-double border-2 border-r-0 border-l-0 border-t ">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalCashEnd > 0)
                                                {{ number_format($totalCashEnd, 2) }}
                                            @else
                                                ({{ number_format(abs($totalCashEnd), 2) }})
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
