<div>
    <div class="space-y-4 pb-2">
        <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-4">
            <div class="">
                <label for="search" class="block text-sm font-medium leading-6 text-gray-900"> Search :</label>
                <div class="mt-2">
                    <div x-data="{ isOpen: @entangle('isOpenDropdown').defer }" @click.away="isOpen = false" class="relative">
                        <input wire:model="searchAccount" x-on:click="isOpen = !isOpen"
                            class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                            placeholder="Search Account" type="search">

                        <div x-show="isOpen"
                            class="absolute z-10 mt-2 w-full max-h-60 overflow-y-auto border rounded-md bg-white"
                            aria-label="DirectoryProduct">
                            @forelse ($this->listsForFields['account'] as $accountType => $account)
                                <div class="relative">
                                    <div
                                        class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                        <p class="text-lg font-bold leading-6 text-gray-900 capitalize">
                                            {{ $accountType }}</p>
                                    </div>
                                    <ul role="list" class="px-3">
                                        @forelse ($account as $accountId => $accountName)
                                            <li class="py-1">
                                                <p wire:click="selectedAccount({{ $accountId }}, '{{ $accountName }}'); isOpen = false;"
                                                    class="text-sm text-gray-800 capitalize">{{ $accountName }}</p>
                                            </li>
                                        @empty
                                            <li class="text-sm text-gray-800 capitalize">No data</li>
                                        @endforelse
                                    </ul>
                                </div>
                            @empty
                                <div class="relative">
                                    <ul role="list" class="px-3 bg-blueGray-800">
                                        <li class="text-sm text-white font-semibold capitalize p-2 text-center">No data
                                            account found</li>
                                    </ul>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="">
                <label class="block text-sm font-medium leading-6 text-gray-900"> Search Details:</label>
                <div class="mt-2">
                    <input wire:model="searchDescription"
                        class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                        placeholder="Search Details" type="text">
                </div>
            </div>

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
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-2">
            <button wire:click="resetSearch" type="button"
                class="rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Reset</button>
            <button wire:click="searching" type="button"
                class="rounded-md border border-blueGray-800 px-3 py-2 text-sm font-semibold text-black shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Search</button>
            <button type="button" wire:click="downloadCsv"
            class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">
                Download CSV</button>
        </div>
    </div>

    <div class="px-2">
        <div class="text-center font-semibold pb-2 text-sm">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 uppercase">General Ledger</h1>
            <p class="uppercase">{{ auth()->user()->company->name }}
                @if (auth()->user()->company->registration_no)
                    ({{ auth()->user()->company->registration_no }})
                @endif
            </p>
            <p>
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
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle">
                    <table class="min-w-full divide-y divide-gray-300 border-separate border-spacing-0">
                        <thead class="bg-blueGray-100">
                            <tr>
                                <th scope="col"
                                    class="w-1/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Date</th>
                                <th scope="col"
                                    class="w-1/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell hidden">
                                    Ref No.</th>
                                <th scope="col"
                                    class="w-3/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell hidden">
                                    Contact</th>
                                <th scope="col"
                                    class="w-6/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                    Description</th>
                                <th scope="col"
                                    class="w-2/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Debit (RM)
                                </th>
                                <th scope="col"
                                    class="w-2/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Credit
                                    (RM)</th>
                                <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                    Balance (RM)</th>
                            </tr>
                        </thead>
                        <tbody wire:init="loadPosts">
                            <tr>
                                <td colspan="7">
                                    <div class="text-blueGray-900 text-center">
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
                                @php $nodata = true @endphp
                                @foreach ($this->accounts as $account)
                                    @php
                                        $debitTotal = 0.0;
                                        $creditTotal = 0.0;
                                        $balance = 0.0;
                                    @endphp

                                    @if (
                                        $account->journalItems->count() > 0 &&
                                            ($account->totalJournalItemsDebit($this->year, $this->month) !== 0 ||
                                                $account->totalJournalItemsCredit($this->year, $this->month) !== 0))
                                        @php
                                            $openBalanceComplete = false;
                                        @endphp

                                        @foreach ($account->journalItems as $journalItem)
                                            @if (
                                                ($journalItem->is_openbalance == '1' &&
                                                    $journalItem->status == 'complete' &&
                                                    ($journalItem->debit_amount > 0 || $journalItem->credit_amount > 0)) ||
                                                    $journalItem->is_openbalance == '0')
                                                @php
                                                    $openBalanceComplete = true;
                                                @endphp
                                            @endif
                                        @endforeach

                                        @if ($openBalanceComplete)
                                            <tr wire:loading.remove>
                                                <td colspan="7"
                                                    class="uppercase whitespace-nowrap border-b border-t bg-blueGray-200 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 lg:pl-8">
                                                    {{ $account->name }}
                                                </td>
                                            </tr>
                                        @endif

                                        @php
                                            $isRetainedEarnings = $account->admin_name === 'Retained Earnings';
                                            $retainedEarningsOpeningBalance = null;
                                            
                                            // Get correct opening balance for Retained Earnings
                                            // Use cached value from getAccountsProperty if available, otherwise calculate
                                            if ($isRetainedEarnings) {
                                                if (isset($account->correctOpeningBalance)) {
                                                    $retainedEarningsOpeningBalance = $account->correctOpeningBalance;
                                                } else {
                                                    $retainedEarningsOpeningBalance = $this->getRetainedEarningsOpening($this->year);
                                                }
                                                
                                                // Display correct opening balance for Retained Earnings first
                                                // Retained Earnings is equity account, so positive balance is credit
                                                $balance = $retainedEarningsOpeningBalance;
                                                
                                                // For display: if positive, show as credit; if negative, show as debit
                                                if ($retainedEarningsOpeningBalance >= 0) {
                                                    $debitTotal += 0;
                                                    $creditTotal += abs($retainedEarningsOpeningBalance);
                                                } else {
                                                    $debitTotal += abs($retainedEarningsOpeningBalance);
                                                    $creditTotal += 0;
                                                }
                                            }
                                        @endphp

                                        {{-- Display correct opening balance for Retained Earnings --}}
                                        @if ($isRetainedEarnings && $retainedEarningsOpeningBalance !== null)
                                            <tr>
                                                <td
                                                    class="whitespace-nowrap border-b border-gray-200 py-2 text-sm px-3 text-gray-800 align-top">
                                                    {{ \Carbon\Carbon::create($this->year, $this->startMonthNumber, 1)->format('d-m-Y') }}
                                                </td>
                                                <td
                                                    class="whitespace-nowrap border-b border-gray-200 hidden px-3 py-2 text-sm text-gray-800 lg:table-cell align-top">
                                                    {{-- Ref No. hidden on mobile --}}
                                                </td>
                                                <td
                                                    class="whitespace-nowrap border-b border-gray-200 hidden px-3 py-2 text-sm text-gray-800 lg:table-cell align-top">
                                                    {{-- Contact hidden on mobile --}}
                                                </td>
                                                <td
                                                    class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 align-top capitalize">
                                                    Balance b/f
                                                </td>
                                                <td
                                                    class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                    @if ($retainedEarningsOpeningBalance < 0)
                                                        {{ number_format(abs($retainedEarningsOpeningBalance), 2) }}
                                                    @endif
                                                </td>
                                                <td
                                                    class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                    @if ($retainedEarningsOpeningBalance >= 0)
                                                        {{ number_format(abs($retainedEarningsOpeningBalance), 2) }}
                                                    @endif
                                                </td>
                                                <td
                                                    class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                    @if ($balance > 0)
                                                        {{ number_format($balance, 2) }}
                                                    @else
                                                        ({{ number_format(abs($balance), 2) }})
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif

                                        @foreach ($account->journalItems as $journalItem)
                                            {{-- <tr><td class="bg-red-500">{{ $journalItem->description }}</td></tr> --}}
                                            @if (
                                                $journalItem->is_openbalance == '1' &&
                                                    $journalItem->status == 'complete' &&
                                                    ($journalItem->debit_amount > 0 || $journalItem->credit_amount > 0))
                                                @php
                                                    // For Retained Earnings, skip opening balance entries as we've already displayed correct one
                                                    $skipThisEntry = $isRetainedEarnings;
                                                    
                                                    if (!$skipThisEntry) {
                                                        // For other accounts, use normal logic
                                                        $balance += $journalItem->debit_amount - $journalItem->credit_amount;
                                                        $debitTotal += $journalItem->debit_amount;
                                                        $creditTotal += $journalItem->credit_amount;
                                                    }
                                                @endphp
                                                @if (!$skipThisEntry)
                                                <tr>
                                                    <td colspan="3"
                                                        class="whitespace-nowrap border-b border-gray-200 py-2 px-3 text-sm text-gray-800 align-top">
                                                        {{ \Carbon\Carbon::parse($journalItem->journalEntry->date)->format('d-m-Y') }}
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 align-top capitalize">
                                                        {{ $journalItem->description }}
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                        @if ($journalItem->debit_amount > 0)
                                                            {{ number_format($journalItem->debit_amount, 2) }}
                                                        @elseif ($journalItem->debit_amount < 0)
                                                            ({{ number_format(abs($journalItem->debit_amount), 2) }})
                                                        @endif
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                        @if ($journalItem->credit_amount > 0)
                                                            {{ number_format($journalItem->credit_amount, 2) }}
                                                        @elseif ($journalItem->credit_amount < 0)
                                                            ({{ number_format(abs($journalItem->credit_amount), 2) }})
                                                        @endif
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                        @if ($balance > 0)
                                                            {{ number_format($balance, 2) }}
                                                        @else
                                                            ({{ number_format(abs($balance), 2) }})
                                                        @endif

                                                    </td>
                                                </tr>
                                                @endif
                                            @elseif ($journalItem->is_openbalance == '0')
                                                @php
                                                    // For Retained Earnings, skip any entries with "Balance b/f" description
                                                    // This catches old duplicate opening balance entries that might not be marked correctly
                                                    $skipThisRegularEntry = false;
                                                    if ($isRetainedEarnings) {
                                                        $descriptionLower = strtolower(trim($journalItem->description ?? ''));
                                                        // Skip entries that contain "balance" and "b/f" (case-insensitive)
                                                        // This catches "Balance B/F", "Balance b/f", "Balance B/f", etc.
                                                        if (str_contains($descriptionLower, 'balance') && str_contains($descriptionLower, 'b/f')) {
                                                            $skipThisRegularEntry = true;
                                                        }
                                                    }
                                                    
                                                    if (!$skipThisRegularEntry) {
                                                        // if ($journalItem->account->accountType->id == 6 || $journalItem->account->accountType->id == 7 || $journalItem->account->accountType->id == 3 || $journalItem->account->accountType->id == 4 || $journalItem->account->accountType->id == 5  ) {
                                                        //     $balance += $journalItem->credit_amount - $journalItem->debit_amount;
                                                        // } else {
                                                        $balance +=
                                                            $journalItem->debit_amount - $journalItem->credit_amount;
                                                        // }

                                                        $debitTotal += $journalItem->debit_amount;
                                                        $creditTotal += $journalItem->credit_amount;
                                                    }
                                                @endphp
                                                @if (!$skipThisRegularEntry)
                                                <tr>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 py-2 text-sm px-3 text-gray-800 align-top">
                                                        {{ \Carbon\Carbon::parse($journalItem->journalEntry->date)->format('d-m-Y') }}
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 hidden px-3 py-2 text-sm text-gray-800 lg:table-cell align-top">
                                                        {{ $journalItem->journalEntry->reference_number }}
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 hidden px-3 py-2 text-sm text-gray-800 lg:table-cell align-top">
                                                        {{ $journalItem->contact_id ? $journalItem->contact->company_name : '' }}
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 align-top capitalize">
                                                        @if (
                                                            ($journalItem->payment_id || $journalItem->invoice_id) &&
                                                                !$journalItem->purchase_payment_id &&
                                                                !$journalItem->purchase_bill_id &&
                                                                !$journalItem->receipt_id)
                                                            <a href="{{ route('user.sales.invoices.show', $journalItem->invoice_id) }}"
                                                                class="text-blue-500 hover:text-blue-500">
                                                                {{ $journalItem->description }}
                                                            </a>
                                                        @elseif (
                                                            ($journalItem->purchase_payment_id || $journalItem->purchase_bill_id) &&
                                                                !$journalItem->receipt_id &&
                                                                !$journalItem->payment_id &&
                                                                !$journalItem->invoice_id)
                                                            <a href="{{ route('user.purchases.purchase-bills.show', $journalItem->purchase_bill_id) }}"
                                                                class="text-blue-500 hover:text-blue-500">
                                                                {{ $journalItem->description }}
                                                            </a>
                                                        @elseif (
                                                            $journalItem->receipt_id &&
                                                                !$journalItem->purchase_payment_id &&
                                                                !$journalItem->purchase_bill_id &&
                                                                !$journalItem->payment_id &&
                                                                !$journalItem->invoice_id)
                                                            <a href="{{ route('user.sales.receipts.show', $journalItem->receipt_id) }}"
                                                                class="text-blue-500 hover:text-blue-500">
                                                                {{ $journalItem->description }}
                                                            </a>
                                                            {{-- @elseif ($journalItem->transaction_id)
                                                            <a href="{{ route('user.transaction.transactions.edit', [$journalItem->transaction, $journalItem->transaction->transaction_type]) }}" class="text-blue-500 hover:text-blue-500">
                                                                {{ $journalItem->description }}
                                                            </a> --}}
                                                        @else
                                                            {{ $journalItem->description }}
                                                        @endif

                                                        <dl class="font-normal lg:hidden">
                                                            <dt class="sr-only">reference no</dt>
                                                            <dd class="mt-1 truncate text-gray-400 text-xs">Reference
                                                                No :
                                                                {{ $journalItem->journalEntry->reference_number ?? '-' }}
                                                            </dd>
                                                            <dt class="sr-only sm:hidden">company_name</dt>
                                                            <dd class="mt-1 truncate text-gray-400 text-xs">Contact :
                                                                {{ $journalItem->contact_id ? $journalItem->contact->company_name : '-' }}
                                                            </dd>
                                                        </dl>
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                        @if ($journalItem->debit_amount > 0)
                                                            {{ number_format($journalItem->debit_amount, 2) }}
                                                        @elseif ($journalItem->debit_amount < 0)
                                                            ({{ number_format(abs($journalItem->debit_amount), 2) }})
                                                        @endif
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                        @if ($journalItem->credit_amount > 0)
                                                            {{ number_format($journalItem->credit_amount, 2) }}
                                                        @elseif ($journalItem->credit_amount < 0)
                                                            ({{ number_format(abs($journalItem->credit_amount), 2) }})
                                                        @endif
                                                    </td>
                                                    <td
                                                        class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm text-gray-800 text-right align-top">
                                                        @if ($balance > 0)
                                                            {{ number_format($balance, 2) }}
                                                        @else
                                                            ({{ number_format(abs($balance), 2) }})
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                            @endif
                                        @endforeach

                                        @if ($debitTotal > 0 || $creditTotal > 0)
                                            <tr>
                                                <td colspan="4"
                                                    class="hidden lg:table-cell uppercase whitespace-nowrap border-b border-gray-200 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 lg:pl-8">
                                                    Total
                                                </td>
                                                <td colspan="2"
                                                    class="lg:hidden uppercase whitespace-nowrap border-b border-gray-200 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 lg:pl-8">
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
                                                <td
                                                    class="whitespace-nowrap border-b border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 text-right">
                                                </td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td colspan="7"
                                                class="hidden lg:table-cell uppercase whitespace-nowrap border-gray-200 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 lg:pl-8">

                                            </td>
                                            <td colspan="7"
                                                class="lg:hidden uppercase whitespace-nowrap border-gray-200 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 lg:pl-8">

                                            </td>
                                        </tr>
                                        @php $nodata = false @endphp
                                    @endif
                                @endforeach

                                @if ($nodata)
                                    <tr>
                                        <td colspan="7"
                                            class="hidden lg:table-cell uppercase whitespace-nowrap border-gray-200 py-4 pl-4 pr-3 text-sm text-center font-medium text-gray-900 sm:pl-6 lg:pl-8">
                                            No Data
                                        </td>
                                        <td colspan="7"
                                            class="lg:hidden uppercase whitespace-nowrap border-gray-200 py-2 pl-4 pr-3 text-sm text-center font-medium text-gray-900 sm:pl-6 lg:pl-8">
                                            No Data
                                        </td>
                                    </tr>
                                @endif
                            </div>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="mt-4">
            @if($this->accounts instanceof \Illuminate\Pagination\LengthAwarePaginator || $this->accounts instanceof \Illuminate\Contracts\Pagination\Paginator)
                {{ $this->accounts->links() }}
            @endif
        </div>
    </div>
</div>
