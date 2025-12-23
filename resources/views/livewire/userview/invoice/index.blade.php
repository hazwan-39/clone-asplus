<div class="-mx-4 mt-4 sm:-mx-0">
    <div class="space-y-4 pb-4">
        <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-3">
            <div class="">
                <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"> Search :</label>
                <div class="mt-2">
                    <div class="relative text-gray-400 focus-within:text-gray-600">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input wire:model="search"
                            class="block w-full rounded-md border-0 pl-10 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                            placeholder="Search" type="search">
                    </div>
                </div>
            </div>

            <div class="">
                <label for="form_date" class="block text-sm font-medium leading-6 text-gray-900"> From </label>
                <div class="mt-2">
                    <input type="date" wire:model="from" id="fromDate"
                        class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                </div>
            </div>

            <div class="">
                <label for="to_date" class="block text-sm font-medium leading-6 text-gray-900"> To </label>
                <div class="mt-2">
                    <input type="date" wire:model="to" id="toDate" min="{{ $from }}"
                        class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                </div>
            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button wire:click="resetSearch" type="button"
                class="rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Reset</button>
        </div>
    </div>

    @livewire('userview.invoice.statistic')

    <div class="pb-4">
        <div class="">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 justify-center" aria-label="Tabs">
                    <a href="{{ route('user.sales.invoices.index', ['status' => 'All']) }}"
                        class="{{ $status == 'All' ? 'border-blueGray-500 text-blueGray-600' : 'border-transparent text-gray-500' }}  hover:border-gray-200 hover:text-gray-700 flex whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                        All
                    </a>

                    @if(!$this->from && !$this->search)
                    <a href="{{ route('user.sales.invoices.index', ['status' => 'Draft']) }}"
                        class="{{ $status == 'Draft' ? 'border-blueGray-500 text-blueGray-600' : 'border-transparent text-gray-500' }}  hover:border-gray-200 hover:text-gray-700 flex whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                        Draft
                        @if ($this->status('Draft') > 0)
                            <span
                                class="bg-gray-100 text-gray-900 ml-3 hidden rounded-full py-0.5 px-2.5 text-xs font-medium md:inline-block">{{ $this->status('Draft') }}</span>
                        @endif
                    </a>
                    <a href="{{ route('user.sales.invoices.index', ['status' => 'New']) }}"
                        class="{{ $status == 'New' ? 'border-blueGray-500 text-blueGray-600' : 'border-transparent text-gray-500' }} flex whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium"
                        aria-current="page">
                        New
                        @if ($this->status('New') > 0)
                            <span
                                class="bg-gray-100 text-gray-900 ml-3 hidden rounded-full py-0.5 px-2.5 text-xs font-medium md:inline-block">{{ $this->status('New') }}</span>
                        @endif
                    </a>
                    <a href="{{ route('user.sales.invoices.index', ['status' => 'Overdue']) }}"
                        class="{{ $status == 'Overdue' ? 'border-blueGray-500 text-blueGray-600' : 'border-transparent text-gray-500' }}  hover:border-gray-200 hover:text-gray-700 flex whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                        Overdue
                        @if ($this->status('Overdue') > 0)
                            <span
                                class="bg-gray-100 text-gray-900 ml-3 hidden rounded-full py-0.5 px-2.5 text-xs font-medium md:inline-block">{{ $this->status('Overdue') }}</span>
                        @endif
                    </a>
                    @endif
                </nav>
            </div>
        </div>
    </div>


    <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-blueGray-100">
            <tr>
                <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900 align-top">No.</th>
                <th scope="col"
                    class="w-2/12 hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell align-top">
                    Invoice No
                    @include('components.table.sort', ['field' => 'invoice_number'])
                </th>
                <th scope="col"
                    class="w-1/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell align-top">
                    Status</th>
                <th scope="col"
                    class="w-2/12 hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell align-top">
                    Date
                    @include('components.table.sort', ['field' => 'issue_date'])</th>
                <th scope="col"
                    class="w-4/12 hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell align-top">
                    Customer</th>
                <th scope="col" class="w-6/12 md:hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                    Customer Details</th>
                <th scope="col"
                    class="w-2/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell align-top">
                    Amount</th>
                <th scope="col"
                    class="w-2/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell align-top">
                    Balance Amount</th>
                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                    <span class="sr-only">Edit</span>
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-400 bg-white">
            @forelse($invoices as $key => $invoice)
                <tr class="{{ $invoice->status == "overdue" ? 'bg-red-100' : ''}}">
                    <td class="px-3 py-4 text-sm text-gray-500 align-top">{{ $invoices->firstItem() + $key }} </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                        {{ $invoice->invoice_number }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">{!! StatusHelper::statusinvoice($invoice->status) !!}
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                        {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d/m/Y') }}</td>
                    <td
                        class="whitespace-nowrap w-full max-w-0 py-4 px-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top capitalize">
                        <dl class="lg:hidden">
                            <dt class="sr-only sm:hidden">invoice no</dt>
                            <dd class="text-gray-500 font-semibold">Invoice No : {{ $invoice->invoice_number }}</dd>
                        </dl>

                        {{ $invoice->customer->name ?? '-' }}

                        <p class="text-gray-500 font-light normal-case">{{ $invoice->customer->company_name ?? '-' }}
                        </p>
                        <p class="text-gray-500 font-light lowercase">{{ $invoice->customer->email ?? '-' }}</p>

                        <dl class="font-normal lg:hidden">
                            <dt class="sr-only">status</dt>
                            <dd class="mt-1 text-gray-700">Status : {!! StatusHelper::statusInvoice($invoice->status) !!}</dd>
                            <dt class="sr-only sm:hidden">amount</dt>
                            <dd class="mt-1 text-gray-500">Amount : RM {{ number_format($invoice->total_amount, 2) }}
                            </dd>

                            @if ($invoice->status != 'paid')
                                <dt class="sr-only sm:hidden">balance amount</dt>
                                <dd class="mt-1 text-gray-500 italic">Balance Amount: RM
                                    {{ number_format($this->countBalance($invoice->id, $invoice->total_amount), 2) }}
                                </dd>
                            @endif

                            <dt class="sr-only sm:hidden">date</dt>
                            <dd class="mt-1 text-gray-500">Date :
                                {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d/m/Y') }}</dd>
                        </dl>
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                        <div class="flex justify-start space-x-2">
                            <span> RM </span>
                            <span> {{ number_format($invoice->total_amount, 2) }}</span>
                        </div>
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                        <div class="flex justify-start space-x-2">
                            <span> RM </span>
                            <span>
                                {{ number_format($this->countBalance($invoice->id, $invoice->total_amount), 2) }}</span>
                        </div>
                    </td>
                    <td class="py-4 px-3 text-right text-sm font-medium align-top">
                        {{-- <a href="{{ route("user.sales.invoices.edit", $invoice) }}"
                        class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                    <a> --}}
                        <a href="{{ route('user.sales.invoices.show', $invoice) }}"
                            class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-5 h-5">
                                <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                                <path fill-rule="evenodd"
                                    d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                        <button type="button"
                            wire:click="showModalInvoice({{ $invoice->id }}, '{{ $invoice->invoice_number }}', '{{ $invoice->journal ? ($invoice->journal->is_openbalance == '1' ? 'yes' : 'no') : 'no' }}')"
                            class="text-red-500 hover:text-red-500 flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-5 h-5">
                                <path fill-rule="evenodd"
                                    d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-3 py-6 text-center text-sm font-medium">No entries found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($showDeleteModal)
        <div class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div
                        class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                        <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                            <button type="button" wire:click="closeModalDelete()"
                                class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Delete
                                    Invoice {{ $invoice_no }}</h3>
                                <div class="mt-2">
                                    @if ($opening_balance == 'yes')
                                        <p class="text-sm text-gray-500">You cannot to delete this invoice because it
                                            generate from opening balance.</p>
                                    @elseif ($has_payment > 0)
                                        <p class="text-sm text-gray-500">You cannot to delete this invoice because it
                                            already have payment.</p>
                                    @else
                                        <p class="text-sm text-gray-500">Are you sure you want to delete this invoice?
                                            This action cannot be undo.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                            @if ($opening_balance == 'no' && $has_payment == 0)
                                <button type="button" wire:click="deleteInvoiceItem({{ $deleteInvoiceId }})"
                                    class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Confirm
                                    Delete</button>
                            @endif
                            <button type="button" wire:click="closeModalDelete()"
                                class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif


    <div class="">
        <div class="pt-3">
            {{ $invoices->links() }}
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:load', function() {
            Livewire.on('dateValidation', (message) => {
                const alertDiv = document.createElement('div');
                alertDiv.className = 'rounded-md bg-yellow-50 p-4';
                alertDiv.innerHTML = `
                  <div class="flex">
                      <div class="flex-shrink-0">
                          <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                              <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                          </svg>
                      </div>
                      <div class="ml-3">
                          <h3 class="text-sm font-medium text-yellow-800">Attention needed</h3>
                          <div class="mt-2 text-sm text-yellow-700">
                              <p>${message}</p>
                          </div>
                      </div>
                  </div>
              `;
                const parentElement = document.querySelector('.space-y-4');
                parentElement.insertBefore(alertDiv, parentElement.firstChild);

                // Remove the alert message when user interacts with input fields
                const inputFields = document.querySelectorAll('input');
                inputFields.forEach(input => {
                    input.addEventListener('input', function() {
                        alertDiv.remove();
                    });
                });
            });
        });
    </script>
@endpush
