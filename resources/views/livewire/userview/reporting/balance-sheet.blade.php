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
                <button  wire:click="resetSearch" type="button"
                class="rounded-md bg-red-500 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Reset</button>

                <button type="button" wire:click="downloadPdf"
                class="rounded-md bg-blueGray-800 px-3 py-2 text-xs font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">
                      Download PDF</button>
            </div>
        </div>
    </div>
    <div class="pt-4 py-2 border-t">
        <div class="text-center font-semibold pb-2 text-sm">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 uppercase">Balance Sheet</h1>
            <p class="uppercase">{{ auth()->user()->company->name }}
                @if(auth()->user()->company->registration_no)
                    ({{auth()->user()->company->registration_no}})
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
                            - {{ \Carbon\Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->endOfMonth()->format('d/m/Y') }}
                        @else
                            {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}
                            - {{ \Carbon\Carbon::now()->endOfMonth()->format('d/m/Y') }}
                        @endif
                    @else
                        {{ \Carbon\Carbon::create($this->year, $this->startMonthNumber, 1)->subYear()->format('d/m/Y') }}
                            - {{ \Carbon\Carbon::create($this->year, $this->endMonthNumber, 1)->endOfMonth()->format('d/m/Y') }}
                    @endif
                @endif
            </p>
        </div>

        <div class="mt-2 flow-root px-0 lg:px-4">
            <div class="-mx-4 -my-2 sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle" wire:init="loadPosts">

                    <div class="text-blueGray-900 text-center">
                        <svg class="animate-spin mr-3 h-8 w-8 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" wire:loading>
                            <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-70" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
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
                                        - {{ \Carbon\Carbon::parse($customTo)->format('d/m/Y') }}
                                    @else
                                        @if ($startMonthNumber == 1)
                                            @if ($this->month == 'all' && $this->year)
                                                {{ \Carbon\Carbon::now()->setYear($this->year)->startOfYear()->format('d/m/Y') }}
                                                - {{ \Carbon\Carbon::now()->setYear($this->year)->endOfYear()->format('d/m/Y') }}
                                            @elseif ($this->month !== 'all')
                                                {{ \Carbon\Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->startOfMonth()->format('d/m/Y') }}
                                                - {{ \Carbon\Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->endOfMonth()->format('d/m/Y') }}
                                            @else
                                                {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}
                                                - {{ \Carbon\Carbon::now()->endOfMonth()->format('d/m/Y') }}
                                            @endif
                                        @else
                                            {{ \Carbon\Carbon::create($this->year, $this->startMonthNumber, 1)->subYear()->format('d/m/Y') }}
                                            - {{ \Carbon\Carbon::create($this->year, $this->endMonthNumber, 1)->endOfMonth()->format('d/m/Y') }}
                                        @endif
                                    @endif
                                </td>
                            </tr>

                            {{-- Non Current Assets --}}
                            <tr class="">
                                <td colspan="2" class="px-3 pt-4 text-left text-sm font-semibold text-gray-900 uppercase">
                                    Non Current Assets
                                </td>
                            </tr>

                            @php
                                $totalNonCurrentAssetAmount = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach($listNonCurrentAssets as $listAsset )
                                @if($listAsset->isParentAccount())
                                    @if ($this->calculateAmount($listAsset->id) != 0)
                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listAsset->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listAsset->id) > 0)
                                                            {{ number_format($this->calculateAmount($listAsset->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listAsset->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalNonCurrentAssetAmount += $this->calculateAmount($listAsset->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach($listAsset->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class=" py-1 text-sm text-gray-500 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ (number_format(abs($this->calculateAmount($subaccount->id)), 2)) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalNonCurrentAssetAmount += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach

                                @elseif(!$listAsset->parent_account_id)
                                        @if ($this->calculateAmount($listAsset->id) != 0)
                                            <tr>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    {{ $listAsset->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($listAsset->id) > 0)
                                                                {{ number_format($this->calculateAmount($listAsset->id), 2) }}
                                                            @else
                                                                ({{ (number_format(abs($this->calculateAmount($listAsset->id)), 2)) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalNonCurrentAssetAmount += $this->calculateAmount($listAsset->id);
                                            @endphp
                                        @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalNonCurrentAssetAmount > 0)
                                                {{ number_format($totalNonCurrentAssetAmount, 2) }}
                                            @else
                                                ({{ (number_format(abs($totalNonCurrentAssetAmount), 2)) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Assets --}}
                            <tr class="">
                                <td colspan="2" class="px-3 pt-4 text-left text-sm font-semibold  text-gray-900 uppercase">
                                    Current Assets
                                </td>
                            </tr>

                            @php
                                $totalCurrentAssetAmount = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach($listCurrentAssets as $listAsset )
                                @if($listAsset->isParentAccount())
                                    @if ($this->calculateAmount($listAsset->id) != 0)

                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listAsset->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listAsset->id) > 0)
                                                            {{ number_format($this->calculateAmount($listAsset->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listAsset->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalCurrentAssetAmount += $this->calculateAmount($listAsset->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach($listAsset->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize text-right">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ (number_format(abs($this->calculateAmount($subaccount->id)), 2)) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalCurrentAssetAmount += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach

                                @elseif(!$listAsset->parent_account_id)
                                    @if ($this->calculateAmount($listAsset->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listAsset->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listAsset->id) > 0)
                                                            {{ number_format($this->calculateAmount($listAsset->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listAsset->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalCurrentAssetAmount += $this->calculateAmount($listAsset->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-b border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalCurrentAssetAmount > 0)
                                                {{ number_format($totalCurrentAssetAmount, 2) }}
                                            @else
                                                ({{ (number_format(abs($totalCurrentAssetAmount), 2)) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total Assets
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-blueGray-800 border-double border-2 border-r-0 border-l-0 border-t-0 ">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalNonCurrentAssetAmount + $totalCurrentAssetAmount > 0)
                                                {{ number_format($totalNonCurrentAssetAmount + $totalCurrentAssetAmount, 2) }}
                                            @else
                                                ({{ (number_format(abs($totalNonCurrentAssetAmount + $totalCurrentAssetAmount), 2)) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Non Current Liabilities --}}
                            <tr class="">
                                <td colspan="2" class="px-3 pt-12 text-left text-sm font-semibold text-gray-900 uppercase">
                                    Non Current Liabilities
                                </td>
                            </tr>

                            @php
                                $totalNonCurrentLiabilitiesAmount = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach($listNonCurrentLiabilities as $listLiabilities )
                                @if($listLiabilities->isParentAccount())
                                    @if ($this->calculateAmount($listLiabilities->id) != 0)

                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listLiabilities->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listLiabilities->id) > 0)
                                                            {{ number_format($this->calculateAmount($listLiabilities->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listLiabilities->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalNonCurrentLiabilitiesAmount += $this->calculateAmount($listLiabilities->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach($listLiabilities->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class=" py-1 text-sm text-gray-500 align-top capitalize">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ (number_format(abs($this->calculateAmount($subaccount->id)), 2)) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalNonCurrentLiabilitiesAmount += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach

                                @elseif(!$listLiabilities->parent_account_id)
                                    @if ($this->calculateAmount($listLiabilities->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listLiabilities->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listLiabilities->id) > 0)
                                                            {{ number_format($this->calculateAmount($listLiabilities->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listLiabilities->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalNonCurrentLiabilitiesAmount += $this->calculateAmount($listLiabilities->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalNonCurrentLiabilitiesAmount > 0)
                                                {{ number_format($totalNonCurrentLiabilitiesAmount, 2) }}
                                            @else
                                                ({{ (number_format(abs($totalNonCurrentLiabilitiesAmount), 2)) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Liabilities --}}
                            <tr class="">
                                <td colspan="2" class="px-3 pt-4 text-left text-sm font-semibold  text-gray-900 uppercase">
                                    Current Liabilities
                                </td>
                            </tr>

                            @php
                                $totalCurrentLiabilitiesAmount = 0; // Initialize the total amount variable.
                            @endphp

                            @foreach($listCurrentLiabilities as $listLiabilities )
                                @if($listLiabilities->isParentAccount())
                                    @if ($this->calculateAmount($listLiabilities->id) != 0)

                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listLiabilities->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listLiabilities->id) > 0)
                                                            {{ number_format($this->calculateAmount($listLiabilities->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listLiabilities->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalCurrentLiabilitiesAmount += $this->calculateAmount($listLiabilities->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach($listLiabilities->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize text-right">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ (number_format(abs($this->calculateAmount($subaccount->id)), 2)) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalCurrentLiabilitiesAmount += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach

                                @elseif(!$listLiabilities->parent_account_id)
                                    @if ($this->calculateAmount($listLiabilities->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listLiabilities->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listLiabilities->id) > 0)
                                                            {{ number_format($this->calculateAmount($listLiabilities->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listLiabilities->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalCurrentLiabilitiesAmount += $this->calculateAmount($listLiabilities->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-b border-blueGray-500">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalCurrentLiabilitiesAmount > 0)
                                                {{ number_format($totalCurrentLiabilitiesAmount, 2) }}
                                            @else
                                                ({{ (number_format(abs($totalCurrentLiabilitiesAmount), 2)) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total Liabilities
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold  border-blueGray-800 border-double border-2 border-r-0 border-l-0 border-t-0">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount > 0)
                                                {{ number_format($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount, 2) }}
                                            @else
                                                ({{ (number_format(abs($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount), 2)) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            {{-- Equity --}}
                            <tr class="">
                                <td colspan="2" class="px-3 pt-12 text-left text-sm font-semibold  text-gray-900 uppercase">
                                    Equity
                                </td>
                            </tr>

                            @php
                                $totalEquity = 0; // Initialize the total amount variable.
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
                                                ({{ (number_format(abs($this->calculateAmountRetained()), 2)) }})
                                            @endif</span>
                                    </div>
                                </td>
                            </tr>

                            @php
                                $totalEquity += $this->calculateAmountRetained();
                            @endphp

                            @endif

                            @foreach($listEquities as $listEquity )
                                @if($listEquity->isParentAccount())
                                    @if ($this->calculateAmount($listEquity->id) != 0)

                                        <!-- Display Parent Account -->
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listEquity->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listEquity->id) > 0)
                                                            {{ number_format($this->calculateAmount($listEquity->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listEquity->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @php
                                            $totalEquity += $this->calculateAmount($listEquity->id);
                                        @endphp
                                    @endif

                                    <!-- Loop through subaccounts for the current parent account -->
                                    @foreach($listEquity->subaccounts as $subaccount)
                                        @if ($this->calculateAmount($subaccount->id) != 0)
                                            <!-- Display Subaccount -->
                                            <tr>
                                                <td class="px-6 py-1 text-sm text-gray-500 align-top capitalize">
                                                    {{ $subaccount->name }}
                                                </td>
                                                <td class="px-3 py-1 text-sm text-gray-500 align-top capitalize text-right">
                                                    <div class="flex justify-between">
                                                        <span> RM </span>
                                                        <span>
                                                            @if ($this->calculateAmount($subaccount->id) > 0)
                                                                {{ number_format($this->calculateAmount($subaccount->id), 2) }}
                                                            @else
                                                                ({{ (number_format(abs($this->calculateAmount($subaccount->id)), 2)) }})
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                                $totalEquity += $this->calculateAmount($subaccount->id);
                                            @endphp
                                        @endif
                                    @endforeach

                                @elseif(!$listEquity->parent_account_id)
                                    @if ($this->calculateAmount($listEquity->id) != 0)
                                        <tr>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize">
                                                {{ $listEquity->name }}
                                            </td>
                                            <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right">
                                                <div class="flex justify-between">
                                                    <span> RM </span>
                                                    <span>
                                                        @if ($this->calculateAmount($listEquity->id) > 0)
                                                            {{ number_format($this->calculateAmount($listEquity->id), 2) }}
                                                        @else
                                                            ({{ (number_format(abs($this->calculateAmount($listEquity->id)), 2)) }})
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        @php
                                            $totalEquity += $this->calculateAmount($listEquity->id);
                                        @endphp
                                    @endif
                                @endif
                            @endforeach

                            <tr>
                                <td class="px-6 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-t border-b border-blueGray-500 border-double border-2 border-r-0 border-l-0">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalEquity > 0)
                                                {{ number_format($totalEquity, 2) }}
                                            @else
                                                ({{ (number_format(abs($totalEquity), 2)) }})
                                            @endif
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top uppercase font-semibold">
                                    Total Liabitilites + Equity
                                </td>
                                <td class="px-3 py-1 text-sm text-gray-900 align-top capitalize text-right font-semibold border-blueGray-800 border-double border-2 border-r-0 border-l-0 border-t ">
                                    <div class="flex justify-between">
                                        <span> RM </span>
                                        <span>
                                            @if ($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount + $totalEquity > 0)
                                                {{ number_format($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount + $totalEquity, 2) }}
                                            @else
                                                ({{ (number_format(abs($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount + $totalEquity), 2)) }})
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