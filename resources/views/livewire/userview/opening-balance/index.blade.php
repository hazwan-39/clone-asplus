<div>
    @if ($journals->status == 'draft')
        <div class="rounded-md bg-yellow-50 p-4 mb-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Attention needed</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>Your opening balance is currently in draft status. Please review and finalize.</p>
                    </div>
                </div>
            </div>
        </div>
    @elseif($journals->status == 'complete')
        <div class="rounded-md bg-green-50 p-4 mb-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-800">Opening Balance updated</h3>
                    <div class="mt-2 text-sm text-green-700">
                        <p>Your opening balance is already updated and finalize.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit.prevent="updateJournalEntries">
        <div class="space-y-4">
            {{-- @if ($startMonthNumber == 1) --}}
            <div class="pb-2 border-t border-gray-900/10">
                <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Year {{ $this->year }}</label>
                        <div class="mt-2">
                            <input type="number" wire:model="year" min="1900" max="2100" placeholder="YYYY"
                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                oninput="this.value = this.value.slice(0, 4)">
                        </div>
                        @if ($errors->has('year'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('year') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            {{-- @else
                This opening year is for the previous year since your End Financial Year every {{ \Carbon\Carbon::create($this->year, $this->endMonthNumber, 1)->format('F') }}
            @endif --}}


            <div class="border-b border-gray-900/10 pb-10">

                @if ($errors->has('totalDebit'))
                    <div class="rounded-md bg-red-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">The Journal Entry Item Debit Credit NOT
                                    EQUAL</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul role="list" class="list-disc space-y-1 pl-5">
                                        <li>Your debit/credit must be same value before submit</li>
                                        <li>You must double check your entry item</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mt-8 flow-root">
                    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                            <div class="overflow-hidden">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            {{-- <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Code</th> --}}
                                            <th scope="col"
                                                class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                                Account</th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Debit
                                            </th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Credit
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        {{-- this is the trick to sort by account type id --}}
                                        @php
                                            $sortedJournalEntryItems = $journals->journalEntryItems->sortBy(function (
                                                $journalItem,
                                            ) {
                                                return $journalItem->account->type_id;
                                            });
                                        @endphp

                                        @foreach ($sortedJournalEntryItems as $key => $journalItem)
                                            <tr>
                                                {{-- <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 align-top">{{ $journalItem->account->code }}</td> --}}
                                                <td
                                                    class="whitespace-nowrap py-1 pl-4 pr-3 text-sm text-gray-900 sm:pl-6 align-top">
                                                    {{ $journalItem->account->name }}
                                                </td>
                                                <td class="whitespace-nowrap px-3 py-1 text-sm text-gray-500 align-top">
                                                    <input type="number" name="debit_amount"
                                                        id="debit_amount_{{ $key }}"
                                                        wire:model="debitAmounts.{{ $key }}" step="0.01"
                                                        wire:change="updateTotal('{{ $key }}', 'debit')"
                                                        class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                                        wire:init="initializeDebitAmountRead('{{ $key }}', '{{ $journalItem->debit_amount }}')">
                                                    @if ($errors->has("debitAmounts.$key"))
                                                        <div class="text-red-500 text-sm">
                                                            {{ $errors->first("debitAmounts.$key") }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td
                                                    class="whitespace-nowrap px-3 py-1 text-sm text-gray-500 align-top">
                                                    <input type="number" name="credit_amount"
                                                        id="credit_amount_{{ $key }}"
                                                        wire:model="creditAmounts.{{ $key }}" step="0.01"
                                                        wire:change="updateTotal('{{ $key }}', 'credit')"
                                                        class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                                        wire:init="initializeCreditAmountRead('{{ $key }}', '{{ $journalItem->credit_amount }}')">
                                                    @if ($errors->has("creditAmounts.$key"))
                                                        <div class="text-red-500 text-sm">
                                                            {{ $errors->first("creditAmounts.$key") }}
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr>
                                            <td
                                                class="whitespace-nowrap px-3 py-4 text-sm text-gray-800 text-right font-medium uppercase">
                                                Total</td>
                                            <td
                                                class="whitespace-nowrap px-3 py-4 text-sm text-gray-800 text-right font-medium ">
                                                RM {{ number_format($totalDebit, 2) }}</td>
                                            <td
                                                class="whitespace-nowrap px-3 py-4 text-sm text-gray-800 text-right font-medium">
                                                RM {{ number_format($totalCredit, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="submit"
                class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Save</button>
        </div>
    </form>
</div>