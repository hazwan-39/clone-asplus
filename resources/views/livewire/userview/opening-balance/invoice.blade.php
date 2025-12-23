<div>
    <form wire:submit.prevent="saveInvoice">
        <div class="space-y-4">
            <nav aria-label="Progress">
                <ol role="list" class="space-y-4 md:flex md:space-x-8 md:space-y-0">
                    <li class="md:flex-1">
                        <!-- Completed Step -->
                        <a href="#"
                            class="group flex flex-col border-l-4 border-blueGray-800 py-2 pl-4 hover:border-blueGray-800 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                            <span class="text-sm font-medium text-blueGray-800 group-hover:text-blueGray-800">Step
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
                            class="group flex flex-col border-l-4 border-gray-200 py-2 pl-4 hover:border-gray-300 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                            <span class="text-sm font-medium text-blueGray-800">Step 3</span>
                            <span class="text-sm font-medium">Outstanding Bills</span>
                        </a>
                    </li>
                    <li class="md:flex-1">
                        <!-- Upcoming Step -->
                        <a href="#"
                            class="group flex flex-col border-l-4 border-gray-200 py-2 pl-4 hover:border-gray-300 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                            <span class="text-sm font-medium text-gray-500 group-hover:text-gray-700">Step 3</span>
                            <span class="text-sm font-medium">Completed</span>
                        </a>
                    </li>
                </ol>
            </nav>


            <div class="border-b border-gray-900/10 pb-10">

                @if ($errors->has('total_amount'))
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
                                <h3 class="text-sm font-medium text-red-800">Total amount receivable is NOT EQUAL total
                                    amount applied</h3>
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
                                            <th scope="col"
                                                class="w-5/12 py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                                Customer</th>
                                            <th scope="col"
                                                class="w-2/12 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Date</th>
                                            <th scope="col"
                                                class="w-3/12 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Description</th>
                                            <th scope="col"
                                                class="w-2/12 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Amount</th>
                                            <th scope="col" class="w-2/12 relative py-3.5 pl-3 pr-4 sm:pr-6">
                                                <span class="sr-only">Edit</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        @foreach ($listInvoiceArr as $key => $listInvoice)
                                            <tr wire:key="{{ $key }}">
                                                <td
                                                    class="py-4 pl-4 pr-3 text-sm text-gray-500 sm:pl-6 capitalize align-top">
                                                    @if ($editingInvoiceData && $editingKey == $key)
                                                        <div x-data="{ isContactDropdownOpen: @entangle('isContactDropdownOpen').defer }"
                                                            @click.away="isContactDropdownOpen = false">
                                                            <input wire:model="searchContact"
                                                                x-on:click="isContactDropdownOpen = !isContactDropdownOpen"
                                                                class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                placeholder="Search Contact" type="search">

                                                            <div x-show="isContactDropdownOpen"
                                                                class="mt-2 h-60 overflow-y-auto border rounded-md"
                                                                aria-label="DirectoryProduct">
                                                                @forelse ($this->listsForFields['contact'] as $contactType => $contacts)
                                                                    <div class="relative">
                                                                        <div
                                                                            class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                                            <p
                                                                                class="text-sm font-bold leading-6 text-gray-900 capitalize">
                                                                                {{ $contactType }}</p>
                                                                        </div>
                                                                        <ul role="list" class="px-3">
                                                                            @forelse ($contacts as $contactId => $contactName)
                                                                                <li class="py-1">
                                                                                    <p wire:click="selectedContact({{ $contactId }}, '{{ $contactName }}'); isContactDropdownOpen = false;"
                                                                                        class="text-sm text-gray-500 capitalize">
                                                                                        {{ $contactName }}</p>
                                                                                </li>
                                                                            @empty
                                                                                <li
                                                                                    class="text-sm text-gray-500 capitalize">
                                                                                    No data</li>
                                                                            @endforelse
                                                                        </ul>
                                                                    </div>
                                                                @empty
                                                                    <div class="relative">
                                                                        <p
                                                                            class="px-3 py-2 text-sm text-gray-500 capitalize">
                                                                            No data</p>
                                                                    </div>
                                                                @endforelse
                                                            </div>
                                                        </div>
                                                        @if ($errors->has('searchContact'))
                                                            <div class="text-red-500 text-sm">
                                                                {{ $errors->first('searchContact') }}</div>
                                                        @endif
                                                    @else
                                                        {{ $listInvoice['contact_name'] }}
                                                    @endif
                                                </td>
                                                <td class="px-3 py-4 text-sm text-gray-500 capitalize align-top">
                                                    {{-- @if ($editingInvoiceData && $editingKey == $key)
                                                <input type="date" wire:model="invoice_date" max="{{ $invoice_date }}"
                                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                @if ($errors->has('invoice_date'))
                                                <div class="text-red-500 text-sm">
                                                    {{ $errors->first('invoice_date') }}</div>
                                                @endif
                                                @else
                                                {{ \Carbon\Carbon::parse($listInvoice['date'])->format('d F Y') }}
                                                @endif --}}
                                                    {{ \Carbon\Carbon::parse($listInvoice['date'])->format('d F Y') }}
                                                </td>
                                                <td class="px-3 py-4 text-sm text-gray-500 capitalize align-top">
                                                    @if ($editingInvoiceData && $editingKey == $key)
                                                        <input type="text" wire:model="invoice_description"
                                                            class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @if ($errors->has('invoice_description'))
                                                            <div class="text-red-500 text-sm">
                                                                {{ $errors->first('invoice_description') }}</div>
                                                        @endif
                                                    @else
                                                        {!! nl2br(e($listInvoice['description'])) !!}
                                                    @endif
                                                </td>
                                                <td class="px-3 py-4 text-sm text-gray-500 text-left align-top">
                                                    @if ($editingInvoiceData && $editingKey == $key)
                                                        <input wire:model="invoice_amount" type="number" step="1"
                                                            class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @if ($errors->has('invoice_amount'))
                                                            <div class="text-red-500 text-sm">
                                                                {{ $errors->first('invoice_amount') }}</div>
                                                        @endif
                                                    @else
                                                        {{ number_format($listInvoice['amount'], 2) }}
                                                    @endif
                                                </td>
                                                <td
                                                    class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 align-top">

                                                    @if ($editingInvoiceData && $editingKey == $key)
                                                        <button type="button"
                                                            wire:click="updateSelectedRow({{ $key }})"
                                                            wire:loading.attr="disabled"
                                                            class="text-green-700 hover:text-green-700">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-5 h-5">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M9 3.75H6.912a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859M12 3v8.25m0 0l-3-3m3 3l3-3" />
                                                            </svg>
                                                        </button>

                                                        <button type="button" wire:click="closeEditInvoice"
                                                            wire:loading.attr="disabled"
                                                            class="text-red-600 hover:text-red-600">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    @else
                                                        <button type="button"
                                                            wire:click="editInvoiceData({{ $key }})"
                                                            wire:loading.attr="disabled"
                                                            class="text-green-700 hover:text-green-700">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24" fill="currentColor"
                                                                class="w-5 h-5">
                                                                <path
                                                                    d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z" />
                                                            </svg>
                                                        </button>

                                                        <button type="button"
                                                            wire:click="deleteInvoiceData({{ $key }})"
                                                            wire:loading.attr="disabled"
                                                            class="text-red-500 hover:text-red-500">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-5 h-5">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                            </svg>
                                                        </button>
                                                    @endif

                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr>
                                            <td class="px-3 py-3.5 text-left text-sm text-gray-900">
                                                <div class="flex space-x-2 pb-2">
                                                    @if (!$editingInvoiceData)
                                                        <button type="button" wire:click="addInvoice(true)"
                                                            class="rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Add
                                                            Invoice</button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div>
                                    <table class="border-collapse block flex justify-end">
                                        <tbody>
                                            <tr>
                                                <td colspan="3"
                                                    class=" px-3 text-right text-sm font-semibold text-gray-900">

                                                </td>
                                                <td
                                                    class="border border-2 px-3 text-left text-sm font-semibold text-gray-900">
                                                    Total
                                                </td>
                                                <td
                                                    class="border border-2 px-3 text-left text-sm font-semibold text-gray-900">
                                                    Applied
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2"
                                                    class=" px-3 text-right text-sm font-semibold text-gray-900">

                                                </td>
                                                <td
                                                    class="border border-2 px-3 py-3.5 text-right text-sm font-semibold text-gray-900">
                                                    Accounts Receivable
                                                </td>
                                                <td
                                                    class="border border-2 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    RM
                                                    {{ number_format($journalEntryItem->debit_amount + $journalEntryItem->credit_amount, 2) }}
                                                </td>
                                                <td
                                                    class="border border-2 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    RM {{ number_format($total_amount, 2) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-x-2">
                <a href="{{ route('user.accounting.opening-balance.index') }}"
                    class="flex items-center rounded-md border border-blueGray-800 blueGray-800  px-3 py-2 text-sm font-semibold shadow-sm hover:bg-blueGray-800  hover:text-white">
                    Back
                </a>
                <button type="submit"
                    class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Save</button>
            </div>
    </form>
</div>
