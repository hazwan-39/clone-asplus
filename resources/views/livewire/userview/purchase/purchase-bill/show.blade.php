<div class="px-0 md:px-10">
    <div class="space-y-4">
        <div class="border-b border-gray-900/10 border rounded-lg p-4 shadow-lg">
            <div class="flex items-center justify-between gap-x-2">
                <div class="flex gap-x-2">
                    <div>
                        <div class="rounded-full border-2 border-blueGray-800 inline-block p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold leading-7 text-gray-900">Create Bill </h2>
                        <p class="mt-1 text-sm font-semibold text-gray-900"> Created: <span
                            class="text-gray-400">{{ \Carbon\Carbon::parse($purchaseBill->order_date)->format('d F Y')  }}</span></p>
                    </div>
                </div>

                <div class="hidden lg:flex  items-center gap-x-2">
                    @if ($purchaseBill->status == 'draft')
                    <button type="button" wire:click="approveInvoice"
                        class="rounded-md border border-blueGray-800  bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm">Approve draft</button>
                    <a href="{{ route('user.purchases.purchase-bills.edit', $purchaseBill) }}"
                        class="btn rounded-md border border-blueGray-800 text-blueGray-800 px-3 py-1 text-sm font-semibold shadow-sm">Edit</a>
                    @endif

                    @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '0' && $purchaseBill->payments->count() == 0)
                    <a href="{{ route('user.purchases.purchase-bills.edit', $purchaseBill) }}"
                        class="btn rounded-md border border-blueGray-800 text-blueGray-800 px-3 py-1 text-sm font-semibold shadow-sm">Edit</a>
                    @endif

                    @if ($purchaseBill->status != 'draft')
                    <button type="button" wire:click="showPdf"
                        class="rounded-md border border-blueGray-800  bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm">Download</button>
                    @endif
                </div>
            </div>

            <div class="lg:hidden text-right py-2">
                @if ($purchaseBill->status == 'draft')
                    <button type="button" wire:click="approveInvoice"
                        class="rounded-md border border-blueGray-800  bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm">Approve draft</button>
                    <a href="{{ route('user.purchases.purchase-bills.edit', $purchaseBill) }}"
                        class="btn rounded-md border border-blueGray-800 text-blueGray-800 px-3 py-1 text-sm font-semibold shadow-sm">Edit</a>
                    @endif

                    @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '0')
                    <a href="{{ route('user.purchases.purchase-bills.edit', $purchaseBill) }}"
                        class="btn rounded-md border border-blueGray-800 text-blueGray-800 px-3 py-1 text-sm font-semibold shadow-sm">Edit</a>
                    @endif

                    @if ($purchaseBill->status != 'draft')
                    <button type="button" wire:click="showPdf"
                        class="rounded-md border border-blueGray-800  bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm">Download</button>
                    @endif
            </div>
        </div>

        @if ($purchaseBill->status != 'draft')
        <div class="border-b border-gray-900/10 border rounded-lg p-4 shadow-lg">
            <div class="flex items-center justify-between gap-x-2 mt-4">
                <div class="flex gap-x-2">
                    <div>
                        <div class="rounded-full border-2 border-blueGray-800 inline-block p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>

                        </div>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold leading-7 text-gray-900">Manage Payment</h2>
                        <div class="hidden lg:flex justify-between gap-x-4">
                            <p class="mt-1 text-sm font-semibold text-gray-900"> Amount: <span
                                class="text-gray-400">RM {{ $purchaseBill->total_amount }}</span></p>

                            @if ($purchaseBill->status == 'partially')
                            <p class="mt-1 text-sm font-semibold text-gray-900"> Balance Amount: <span
                                class="text-red-500">RM {{ number_format($this->countBalance(), 2) }}</span></p>
                            @endif

                            <p class="mt-1 text-sm font-semibold text-gray-900"> Status: <span
                                class="text-gray-400">{!! StatusHelper::statusPurchaseBillShow($purchaseBill->status) !!}</span></p>
                        </div>

                        <div class="lg:hidden whitespace-nowrap">
                            <p class="mt-1 text-sm font-semibold text-gray-900"> Amount Due: <span
                                class="text-gray-400">RM {{ $purchaseBill->total_amount }}</span></p>

                            @if ($purchaseBill->status == 'partially')
                            <p class="mt-1 text-sm font-semibold text-gray-900"> Balance Amount: <span
                                class="text-red-500">RM {{ number_format($this->countBalance(), 2) }}</span></p>
                            @endif

                            <p class="mt-1 text-sm font-semibold text-gray-900"> Status: <span
                                class="text-gray-400">{!! StatusHelper::statusPurchaseBillShow($purchaseBill->status) !!}</span></p>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:flex items-center gap-x-2 border-t">
                    @if ($purchaseBill->status != 'draft')
                        @if ($payments && $payments->sum('payment_amount') < $purchaseBill->total_amount)
                        <button type="button" wire:click="paymentModal(true)"
                            class="rounded-md border border-blueGray-800  bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm">Record a payment</button>
                        @endif
                    @endif
                </div>
            </div>

            <div class="lg:hidden text-right pt-2">
                @if ($purchaseBill->status != 'draft')
                    @if ($payments && $payments->sum('payment_amount') < $purchaseBill->total_amount)
                    <button type="button" wire:click="paymentModal(true)"
                        class="rounded-md border border-blueGray-800  bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm">Record a payment</button>
                    @endif
                @endif
            </div>

            @if ($payments->count() > 0)
            <div class="mt-4 border-t">
                <h2 class="text-sm font-semibold leading-7 text-gray-900 pt-4">Payment Received:</h2>
                    @foreach ($payments as $key => $payment)
                        <p class="mt-1 text-sm text-gray-900"> {{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y') }} - A payment for <span class="font-semibold">RM {{ number_format($payment->payment_amount, 2) }}</span> was made using {{ $payment->payment_method }}. </p>
                        <div class="flex gap-x-2 items-center">
                            <button type="button" wire:click="paymentModalEdit({{ $payment->id }})"
                            class="btn rounded-md text-blueGray-800 text-sm font-semibold">Edit payment</button>
                            |
                            <button type="button" wire:click="paymentModalDelete({{ $payment->id }})"
                            class="btn rounded-md text-red-500 text-sm font-semibold">Remove payment</button>
                            |
                            <a target="_blank" href="{{ route('invoice-company.viewReceiptPurchasePayment', [auth()->user()->company->name, $payment->random_number])}}"
                            class="btn rounded-md text-blueGray8500 text-sm font-semibold">Download Payment Voucher</a>
                        </div>
                    @endforeach
            </div>
            @endif

            @if ($showPaymentModal)
                <div class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                        <div
                            class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                            <div
                                class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                    <button type="button"
                                        class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                        wire:click="paymentModal(false)">
                                        <span class="sr-only">Close</span>
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                <div>
                                    <div class="space-y-12">
                                        <div class="border-b border-gray-900/10 pb-4">
                                            <h2
                                                class="text-base font-semibold leading-7 text-gray-900 border-b border-gray-900/10">
                                                Record a payment for this purchaseBill</h2>
                                                <p class="mt-1 text-sm leading-6 text-gray-600">Record a payment you’ve already received, such as cash, cheque, or bank payment.</p>

                                            <div
                                                class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                <div class="col-span-full">
                                                    <label for="price" class="block text-sm font-medium leading-6 text-gray-900"><span
                                                            class="text-red-500">*</span> Date</label>
                                                    <div class="mt-2">
                                                        <input type="date" wire:model="payment_date" min="{{ \Carbon\Carbon::parse($purchaseBill->order_date)->format('Y-m-d') }}"
                                                            class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                    </div>
                                                    @if($errors->has('payment_date'))
                                                    <div class="text-red-500 text-sm">
                                                        {{ $errors->first('payment_date') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-span-full">
                                                    <label for="total_amount"
                                                        class="block text-sm font-medium leading-6 text-gray-900 capitalize"><span
                                                            class="text-red-500">*</span> Amount</label>
                                                    <div class="mt-2">
                                                        <input type="number" name="amount" id="amount" wire:model="amount"
                                                            step="0.01"
                                                            class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @if($errors->has('amount'))
                                                        <div class="text-red-500 text-sm">
                                                            {{ $errors->first('amount') }}</div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-span-full">
                                                    <label for="contact"
                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                            class="text-red-500">*</span> Method</label>
                                                    <div class="mt-2">
                                                        <select id="method" name="method"
                                                            wire:model="method"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:max-w-xs text-sm">
                                                            <option value="null" disabled>
                                                                {{ trans('global.pleaseSelect') }}...
                                                            </option>
                                                            <option value="bank">Bank Payment</option>
                                                            <option value="cash">Cash</option>
                                                            <option value="cheque">Cheque</option>
                                                            <option value="credit card">Credit Card</option>
                                                            <option value="Other">Other payment method</option>
                                                        </select>
                                                    </div>
                                                    @if($errors->has('method'))
                                                    <div class="text-red-500 text-sm">
                                                        {{ $errors->first('method') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-span-full">
                                                    <label for="contact"
                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                            class="text-red-500">*</span> Account</label>
                                                    <div class="mt-2">
                                                        <select id="account" name="account"
                                                            wire:model="account"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:max-w-xs text-sm">
                                                            <option value="null" disabled>
                                                                {{ trans('global.pleaseSelect') }}...
                                                            </option>
                                                            @foreach($this->listsForFields['payment_account'] as $key => $value)
                                                                <option value="{{ $key }}">{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    @if($errors->has('account'))
                                                    <div class="text-red-500 text-sm">
                                                        {{ $errors->first('account') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-span-full">
                                                    <label for="contact"
                                                        class="block text-sm font-medium leading-6 text-gray-900">Notes</label>
                                                    <div class="mt-2">
                                                        <textarea wire:model="notes" rows="5"
                                                        class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                                                    </div>
                                                    @if($errors->has('notes'))
                                                    <div class="text-red-500 text-sm">
                                                        {{ $errors->first('notes') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-span-full">
                                                    <div class="">
                                                        <label for="transaction-amount" class="block text-sm font-medium text-gray-900">Upload
                                                            Document</label>
                                                        <div
                                                            class="mt-2 relative block w-full rounded-lg border-2 border-dashed border-gray-300 p-12 text-center hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                            <label for="files" class="flex flex-col items-center py-4">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                                    stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                                                                </svg>


                                                                <span class="mt-2 block text-sm font-semibold text-gray-900">Upload
                                                                    File/Document</span>
                                                                <input type="file" id="files" wire:model="file" class="sr-only">
                                                                @if($file)
                                                                    <span
                                                                        class="text-sm font-medium text-gray-600">{{ $file->getClientOriginalName() }}</span>
                                                                @endif
                                                            </label>
                                                        </div>
                                                        <div class="validation-message text-red-500 text-sm">
                                                            {{ $errors->first('file') }}
                                                        </div>
                                                    </div>
                                                </div>

                                                @if($hasPayment && $hasPayment->getMedia('purchase_payment_file')->count() > 0)
                                                    <div class="col-span-full">
                                                        <label for="total_amount"
                                                            class="block text-sm font-medium leading-6 text-gray-900 capitalize">Current Document</label>
                                                        <div class="mt-2">
                                                            {{-- @if($transaction->getMedia('transaction_files')->count() > 0) --}}
                                                                @foreach($hasPayment->getMedia('purchase_payment_file') as $media)
                                                                    @if($media->mime_type === 'application/pdf')
                                                                        <!-- Display PDF Preview -->
                                                                        {{-- <iframe src="{{ $media->getUrl() }}" width="800" height="600" style="border: none;"></iframe> --}}
                                                                    @elseif(str_contains($media->mime_type, 'image'))
                                                                        <!-- Display Image Preview -->
                                                                        {{-- <img src="{{ $media->getUrl() }}" alt="Image Preview" class="w-32"> --}}
                                                                    @endif
                                                                    <a class="link-light-blue flex items-center mt-2 space-x-2" href="{{ $media->getUrl() }}" target="_blank">
                                                                        <span class="text-sm font-medium text-gray-600">{{ $media->file_name }} <span class="text-blue-500 italic">(Click here to see) </span></span>
                                                                    </a>
                                                                @endforeach
                                                            {{-- @else
                                                            <label for="total_amount"
                                                            class="block text-sm font-medium leading-6 text-gray-900 capitalize">No uploaded Document</label>
                                                            @endif --}}
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                    <button type="button"  wire:click="savePaymentRecord"
                                        class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Save</button>
                                    <button type="button"
                                        class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                        wire:click="paymentModal(false)">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        @endif

        <div class="text-right pr-2">
            <button onclick="copyLinkToClipboard()"
            class="rounded-md border border-blueGray-800 text-sm bg-blueGray-800 px-3 py-1 font-semibold text-white shadow-sm">Copy Link</button>
        </div>

        <div class="border-b border-gray-900/10 border rounded-lg p-4 shadow-lg">
            {{-- <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 px-6"> --}}
                {{-- <div class="border-b border-blueGray-800 pb-4">
                    <div class="flex justify-between mt-4">
                        <div>
                            @if (!auth()->user()->company->getLogoAttribute()->isEmpty() || (isset(auth()->user()->company->logo[0]) && file_exists(auth()->user()->company->logo[0]['preview_thumbnail'])))
                                <img src="{{ auth()->user()->company->logo[0]['preview_thumbnail'] }}" alt="Company Logo" style="border: 2px solid #000; border-radius: 50%;">
                            @endif
                        </div>

                        <div class="text-right text-sm">
                            <p class="uppercase font-semibold text-gray-900  ">{{ auth()->user()->company->name }}</p>

                            <p class="capitalize">{{ auth()->user()->company->address }}</p>
                            <p class="capitalize">{{ auth()->user()->company->poscode }} {{ auth()->user()->company->city }}</p>
                            <p class="capitalize">{{ auth()->user()->company->state }}
                                </p>
                            <p class="capitalize">{{ auth()->user()->company->country }}</p>

                            <p>{{ auth()->user()->company->phone_no }}</p>
                            <p>{{ auth()->user()->company->email }}</p>
                        </div>
                    </div>
                </div> --}}

                <div class="md:hidden text-sm py-4 border-b">
                    <div>
                        <h2 class="text-2xl font-medium text-gray-900 uppercase">{{ $purchaseBill->order}}</h2>
                        <p class="capitalize leading-7 text-gray-800 pt-2"><span class="font-semibold"> Bill Date : </span>{{ $purchaseBill->order_date ? \Carbon\Carbon::parse($purchaseBill->order_date)->format('d F Y') : '-' }}</p>
                        <p class="capitalize leading-7 text-gray-800"><span class="font-semibold"> Due Date : </span> {{ $purchaseBill->order_date ? \Carbon\Carbon::parse($purchaseBill->expected_delivery_date)->format('d F Y') : '-' }}</p>
                    </div>
                </div>

                <div class="flex justify-between text-sm pt-4">
                    <div>
                        <h2 class="font-semibold leading-7 text-gray-500">Bill From</h2>
                        <p class="capitalize font-semibold leading-7 text-gray-800">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->company_name : '' }} </p>
                        <p class="capitalize">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->name : '' }} </p>
                        <p class="capitalize">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->address : '' }} </p>
                        <p class="capitalize">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->postcode : '' }} {{ $purchaseBill->supplier_id ? $purchaseBill->supplier->city : '' }} </p>
                        <p class="capitalize">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->state : '' }} </p>
                        <p class="capitalize">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->country : '' }} </p>
                        <p>{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->phone_no : '' }} </p>
                        <p>{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->email : '' }} </p>
                    </div>

                    <div class="hidden md:block text-right">
                        <table class="min-w-full divide-y divide-gray-300">
                            <tr>
                                <th colspan="2"
                                    class="text-sm font-semibold text-gray-900 align-top">
                                    <p class="text-2xl font-medium text-gray-900">{{ $purchaseBill->order_number}}</p></th>
                            </tr>
                            <tr>
                                <th
                                class="pt-4 text-sm font-semibold text-gray-900 align-top">
                                    Bill Date :</th>
                                <td class="pt-4 text-left text-sm text-gray-900 align-top">
                                    {{ $purchaseBill->order_date ? \Carbon\Carbon::parse($purchaseBill->order_date)->format('d F Y') : '-' }}
                                </td>
                            </th>
                            <tr>
                                <th
                                    class="pt-4 text-sm font-semibold text-gray-900 align-top">
                                    Due Date :</th>
                                <td class="pt-4 text-left text-sm text-gray-900 align-top">
                                    {{ $purchaseBill->order_date ? \Carbon\Carbon::parse($purchaseBill->expected_delivery_date)->format('d F Y') : '-' }}
                                </td>
                            </th>
                        </table>
                    </div>
                </div>

                <div>
                    <div class="mt-8 flow-root">
                        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <div class="overflow-hidden">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-blueGray-800">
                                            <tr>
                                                <th scope="col"
                                                    class="w-6/12 px-3 py-2 text-left text-sm font-semibold text-white hidden lg:table-cell ">
                                                    Items</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-center text-sm font-semibold text-white hidden lg:table-cell ">
                                                    Quantity</th>
                                                <th scope="col"
                                                    class="w-2/12 px-3 py-2 text-center text-sm font-semibold text-white hidden lg:table-cell ">
                                                    Price</th>
                                                <th scope="col"
                                                    class="w-2/12 px-3 py-2 text-sm font-semibold text-white hidden lg:table-cell  text-center">
                                                    Discount</th>
                                                <th scope="col"
                                                    class="w-2/12 px-3 py-2 text-sm font-semibold text-white hidden lg:table-cell  text-center">
                                                    Amount</th>
                                            </tr>

                                            <tr class="lg:hidden">
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Items</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Quantity</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Price</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Discount</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white">
                                            @php
                                                $total_amount = 0;
                                                $total_price = 0;
                                                $total_discount = 0;
                                            @endphp
                                            @if ($purchaseBill->purchaseBillItems->count() > 0)
                                                @foreach ($purchaseBill->purchaseBillItems as $purchaseBillItem)
                                                    <tr class="border-b">
                                                        <td
                                                            class="w-6/12 px-3 py-1.5 text-left text-sm capitalize align-top">
                                                            <p class="font-semibold text-gray-900">
                                                            {{ $purchaseBillItem->product->name}}</p>

                                                            <p class="py-2 hidden lg:table-cell">
                                                                {!! nl2br(e($purchaseBillItem->description)) !!}</p>

                                                            <div class="whitespace-nowrap lg:hidden py-2">
                                                                <div class="whitespace-nowrap h-40 w-full overflow-y-auto rounded-md border p-2">
                                                                    {!! nl2br(e($purchaseBillItem->description)) !!}</p>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td
                                                            class=" px-3 py-1.5 text-center text-sm align-top whitespace-nowrap">
                                                            {{ $purchaseBillItem->quantity }}</td>
                                                        <td
                                                            class="w-2/12 px-3 py-1.5 text-center text-sm align-top whitespace-nowrap">
                                                            RM {{ number_format($purchaseBillItem->price_per_unit, 2) }}</td>
                                                        <td
                                                            class="w-2/12 px-3 py-1.5 text-sm text-center align-top whitespace-nowrap">
                                                            RM {{ number_format($purchaseBillItem->discount, 2) }}</td>
                                                        <td
                                                            class="w-2/12 px-3 py-1.5 text-sm text-center align-top whitespace-nowrap">
                                                            RM {{ number_format($purchaseBillItem->total, 2) }}</td>

                                                    </tr>
                                                    @php
                                                        $total_price += $purchaseBillItem->price_per_unit * $purchaseBillItem->quantity;
                                                        $total_amount += $purchaseBillItem->total;
                                                        $total_discount += $purchaseBillItem->discount;
                                                    @endphp
                                                @endforeach
                                            @else
                                                <tr class="border-b">
                                                    <td colspan="5"
                                                        class="px-3 py-1.5 text-center text-xs">
                                                        @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '1')
                                                            <p class="text-lg italic font-semibold text-red-500">This bill is generate from opening balance</p>
                                                        @else
                                                            <p class="italic text-gray-900">

                                                                You have not added any items.</p>
                                                        @endif

                                                    </td>
                                                </tr>

                                            @endif

                                            <tr class="border-t">
                                                <td colspan="4"
                                                    class="pt-4 px-3 text-right text-sm text-gray-500">
                                                    Sub Total
                                                </td>
                                                <td
                                                    class="pt-4 px-3 text-center text-sm text-gray-500 whitespace-nowrap">
                                                    @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '1')
                                                        RM {{ number_format($purchaseBill->total_amount, 2) }}
                                                    @else
                                                        RM {{ number_format($total_price, 2) }}
                                                    @endif

                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="4"
                                                    class="px-3 text-right text-sm text-gray-500">
                                                    Discount
                                                </td>
                                                <td
                                                    class="px-3 text-center text-sm text-gray-500 whitespace-nowrap">
                                                    @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '1')
                                                        RM {{ number_format($purchaseBill->total_amount, 2) }}
                                                    @else
                                                        RM {{ number_format($total_discount, 2) }}
                                                    @endif

                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="4"
                                                    class="px-3 text-right text-sm font-semibold text-gray-900">
                                                    Total
                                                </td>
                                                <td
                                                    class="px-3 text-center text-sm text-gray-900 whitespace-nowrap">
                                                    @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '1')
                                                        RM {{ number_format($purchaseBill->total_amount, 2) }}
                                                    @else
                                                        RM {{ number_format($total_amount, 2) }}
                                                    @endif

                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($purchaseBill->notes)
                <div>
                    <div class="">
                        <label for="price" class="block text-sm font-medium leading-6 text-gray-900">Notes /
                            Terms</label>
                        <div class="mt-2">
                            <p class="text-sm">{!! nl2br(e($purchaseBill->notes)) !!}</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- <div>
                    <div class="text-center">
                        <div class="mt-2 text-gray-500">
                            <p class="text-sm">{!! nl2br(e($purchaseBill->terms)) !!}</p>
                        </div>
                    </div>
                </div> --}}
            {{-- </div> --}}
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyLinkToClipboard() {
        // Construct the complete URL using the environment variable APP_URL and company name / random number
        var link = '{{ route("invoice-company.viewPurchaseBill", [auth()->user()->company->name, $purchaseBill->code]) }}';

        var inputElement = document.createElement('input');
        inputElement.setAttribute('value', link);
        document.body.appendChild(inputElement);

        inputElement.select();
        inputElement.setSelectionRange(0, 99999); // For mobile devices

        document.execCommand('copy');

        document.body.removeChild(inputElement);

        // Create a div for the success notification message
        var successNotificationDiv = document.createElement('div');
        successNotificationDiv.className = 'rounded-md bg-green-50 p-2 mb-2';
        successNotificationDiv.innerHTML = `
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">Link copied to clipboard</p>
                </div>
            </div>
        `;

        // Prepend the success notification message before the "Copy Link" button
        var copyLinkButton = document.querySelector('button[onclick="copyLinkToClipboard()"]');
        copyLinkButton.parentNode.insertBefore(successNotificationDiv, copyLinkButton);

        // Remove the success notification message after 5 seconds
        setTimeout(function() {
            successNotificationDiv.remove();
        }, 5000); // 5000 milliseconds = 5 seconds
    }
</script>
@endpush