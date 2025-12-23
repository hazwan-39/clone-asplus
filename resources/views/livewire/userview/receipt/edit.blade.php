<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-4">
            <div class="border-b border-gray-900/10 pb-10">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Edit Receipt</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span
                                class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="contact_id"
                            class="block text-sm font-medium leading-6 text-gray-900">
                            <span class="text-red-500">*</span> Contact</label>
                        <div class="mt-2">
                            <div x-data="{ isContactDropdownOpen: @entangle('isContactDropdownOpen').defer }" @click.away="isContactDropdownOpen = false">
                                <input wire:model="searchContact" x-on:click="isContactDropdownOpen = !isContactDropdownOpen"
                                    class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                    placeholder="Search Contact" type="search">

                                <div x-show="isContactDropdownOpen" class="mt-2 h-60 overflow-y-auto border rounded-md" aria-label="DirectoryProduct">
                                    @foreach ($this->listsForFields['contact'] as $contactType => $contacts)
                                        <div class="relative">
                                            <div class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                <p class="text-lg font-bold leading-6 text-gray-900 capitalize">{{ $contactType }}</p>
                                            </div>
                                            <ul role="list" class="px-3">
                                                @forelse ($contacts as $contact)
                                                    <li class="py-1">
                                                        <p wire:click="selectedContact({{ $contact['id'] }}, '{{ $contact['name'] }}'); isContactDropdownOpen = false;"
                                                            class="text-sm text-gray-500 capitalize">{{ $contact['name'] }}</p>
                                                    </li>
                                                @empty
                                                    <li class="text-sm text-gray-500 capitalize">No data</li>
                                                @endforelse
                                            </ul>
                                        </div>
                                    @endforeach

                                    <div class="flex justify-center py-2 border-t">
                                        <div class="bg-blueGray-800 text-white p-1 rounded-lg text-sm">
                                            <p  wire:click="addUserReceipt(true)">Create a new contact</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($errors->has('receipt.contact_id'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('receipt.contact_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Date</label>
                        <div class="mt-2">
                            <input type="date" wire:model="receipt.date"
                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                max="{{ now()->format('Y-m-d') }}">
                        </div>
                        @if($errors->has('receipt.date'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('receipt.date') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="description"
                            class="block text-sm font-medium leading-6 text-gray-900">Reference No.</label>
                        <div class="mt-2">
                            <input type="text" name="description" id="description"
                                autocomplete="description" wire:model.defer="receipt.description"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('receipt.description'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('receipt.description') }}</div>
                        @endif
                    </div>
                </div>

                 @if ($addUser)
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
                                            wire:click="addUserReceipt(false)">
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
                                                    New Customer Details</h2>

                                                <div
                                                    class="mt-4 grid grid-cols-6 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                    <div class="sm:col-span-4 col-span-4">
                                                        <label for="contact"
                                                            class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                class="text-red-500">*</span> Contact
                                                            {{ trans('cruds.contact.fields.type') }}</label>
                                                        <div class="mt-2">
                                                            <select id="contact" name="contact"
                                                                autocomplete="contact-type"
                                                                wire:model="customer_type"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:max-w-xs text-sm">
                                                                <option value="null" disabled>
                                                                    {{ trans('global.pleaseSelect') }}...
                                                                </option>
                                                                <option value="Customer">Customer</option>
                                                                <option value="Employee">Employee</option>
                                                                <option value="Other">Other</option>
                                                            </select>
                                                        </div>
                                                        @if($errors->has('customer_type'))
                                                        <div class="text-red-500 text-sm">
                                                            {{ $errors->first('customer_type') }}</div>
                                                        @endif
                                                    </div>

                                                    <div class="sm:col-span-3 col-span-3">
                                                        <label for="customer_company_name"
                                                            class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                class="text-red-500">*</span> Name</label>
                                                        <div class="mt-2">
                                                            <input type="text" name="customer_company_name"
                                                                id="customer_company_name" autocomplete="customer_company_name"
                                                                wire:model.defer="customer_company_name"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                        @if($errors->has('customer_company_name'))
                                                        <div class="text-red-500 text-sm">
                                                            {{ $errors->first('customer_company_name') }}</div>
                                                        @endif
                                                    </div>

                                                    <div class="sm:col-span-3 col-span-3">
                                                        <label for="customer_registration_no"
                                                            class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.contact.fields.registration_no') }}</label>
                                                        <div class="mt-2">
                                                            <input type="text" name="customer_registration_no"
                                                                id="customer_registration_no"
                                                                autocomplete="customer_registration_no"
                                                                wire:model.defer="customer_registration_no"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                    </div>

                                                    <div class="sm:col-span-3 col-span-3">
                                                        <label for="customer_name"
                                                            class="block text-sm font-medium leading-6 text-gray-900">Person In Charge</label>
                                                        <div class="mt-2">
                                                            <input type="text" name="customer_name" id="customer_name"
                                                                autocomplete="customer_name"
                                                                wire:model.defer="customer_name"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                        @if($errors->has('customer_name'))
                                                        <div class="text-red-500 text-sm">
                                                            {{ $errors->first('customer_name') }}</div>
                                                        @endif
                                                    </div>

                                                    <div class="sm:col-span-3 col-span-3">
                                                        <label for="customer_company_phone_no"
                                                            class="block text-sm font-medium leading-6 text-gray-900">Phone
                                                            Number</label>
                                                        <div class="mt-2">
                                                            <input type="text" name="customer_company_phone_no" id="customer_company_phone_no"
                                                                autocomplete="customer_company_phone_no"
                                                                wire:model.defer="customer_company_phone_no"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                        @if($errors->has('customer_company_phone_no'))
                                                        <div class="text-red-500 text-sm">
                                                            {{ $errors->first('customer_company_phone_no') }}</div>
                                                        @endif
                                                    </div>

                                                    <div class="sm:col-span-4 col-span-4">
                                                        <label for="customer_company_email"
                                                            class="block text-sm font-medium leading-6 text-gray-900">Email
                                                            address</label>
                                                        <div class="mt-2">
                                                            <input id="customer_company_email" name="customer_company_email" type="email"
                                                                autocomplete="customer_company_email"
                                                                wire:model.defer="customer_company_email"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                        @if($errors->has('customer_company_email'))
                                                        <div class="text-red-500 text-sm">
                                                            {{ $errors->first('customer_company_email') }}</div>
                                                        @endif
                                                    </div>

                                                    <div class="col-span-full">
                                                        <label for="customer_company_address"
                                                            class="block text-sm font-medium leading-6 text-gray-900">Street
                                                            address</label>
                                                        <div class="mt-2">
                                                            <input type="text" name="customer_company_address" id="customer_company_address"
                                                                autocomplete="customer_company_address"
                                                                wire:model.defer="customer_company_address"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                    </div>

                                                    <div class="sm:col-span-2 sm:col-start-1 col-span-3">
                                                        <label for="customer_company_city"
                                                            class="block text-sm font-medium leading-6 text-gray-900">City</label>
                                                        <div class="mt-2">
                                                            <input type="text" name="customer_company_city" id="customer_company_city"
                                                                autocomplete="customer_company_city"
                                                                wire:model.defer="customer_company_city"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                    </div>

                                                    <div class="sm:col-span-2 col-span-3">
                                                        <label for="customer_company_state"
                                                            class="block text-sm font-medium leading-6 text-gray-900">State
                                                        </label>
                                                        <div class="mt-2">
                                                            <input type="text" name="customer_company_state" id="customer_company_state"
                                                                autocomplete="customer_company_state"
                                                                wire:model.defer="customer_company_state"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                    </div>

                                                    <div class="sm:col-span-2 col-span-3">
                                                        <label for="customer_company_postcode"
                                                            class="block text-sm font-medium leading-6 text-gray-900">ZIP
                                                            / Postal
                                                            code</label>
                                                        <div class="mt-2">
                                                            <input type="number" name="customer_company_postcode"
                                                                id="customer_company_postcode" autocomplete="customer_company_postcode"
                                                                wire:model.defer="customer_company_postcode" step="1"
                                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        </div>
                                                    </div>

                                                    <div class="sm:col-span-3 col-span-3">
                                                        <label for="customer_company_country"
                                                            class="block text-sm font-medium leading-6 text-gray-900">Country</label>
                                                        <div class="mt-2">
                                                            <div x-data="{ isCountryDropdownOpen: @entangle('isCountryDropdownOpen').defer }" @click.away="isCountryDropdownOpen = false">
                                                                <input wire:model="searchCountry" x-on:click="isCountryDropdownOpen = !isCountryDropdownOpen"
                                                                    class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                    placeholder="Search Country" type="search">

                                                                <div x-show="isCountryDropdownOpen" class="mt-2 h-60 overflow-y-auto border rounded-md" aria-label="DirectoryProduct">
                                                                    <ul role="list" class="px-3">
                                                                        @forelse ($this->listsForFields['countries'] as $key => $country)
                                                                            <li class="py-1">
                                                                                <p wire:click="selectedCountry({{ $key }}, '{{ $country }}'); isCountryDropdownOpen = false;"
                                                                                    class="text-sm text-gray-500 capitalize">{{ $country }}</p>
                                                                            </li>
                                                                        @empty
                                                                            <li class="text-sm text-gray-500 capitalize">No data</li>
                                                                        @endforelse
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                        <button type="button"  wire:click="saveUserInvoice"
                                            class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Save</button>
                                        <button type="button"
                                            class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                            wire:click="addUserReceipt(false)">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="border-b border-gray-900/10 pb-10">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Receipt Item</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Put the details of receipt item. (<span
                                class="text-red-500">*</span> Required to fill)</p></p>

                <div class="mt-8 flow-root">
                    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th scope="col"
                                                class="w-4/12 px-1 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Item</th>
                                            {{-- <th scope="col"
                                                class="hidden w-2/12 px-1 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                Account</th> --}}
                                            <th scope="col"
                                                class="md:hidden px-1 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Details</th>
                                            <th scope="col"
                                                class="hidden px-1 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                Quantity</th>
                                            <th scope="col"
                                                class="hidden w-2/12 px-1 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                Price</th>
                                            <th scope="col"
                                                class="hidden w-2/12 px-1 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                Amount</th>
                                            <th scope="col"
                                                class="hidden w-2/12 px-1 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                Discount</th>
                                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                                <span class="sr-only">Edit</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        @foreach ($listProductArr as $key => $listProduct )
                                            <tr wire:key="{{ $key }}">
                                                <td
                                                    class="py-4 px-1 text-sm capitalize align-top">
                                                    <p class="font-medium  text-gray-900">{{ $listProduct['name'] }}</p>
                                                </td>

                                                <td class="md:hidden w-full max-w-0 px-1 py-4 text-sm text-gray-500 text-left align-top sm:w-auto sm:max-w-none space-y-2">

                                                    {{-- <div>
                                                        <span class="text-gray-800 font-medium">Account :</span>
                                                        @if ($editingProductData && $editingKey == $key)

                                                        <div x-data="{ isOpen: @entangle('isOpenDropdown').defer }" @click.away="isOpen = false">
                                                            <input wire:model="searchAccount" x-on:click="isOpen = !isOpen"
                                                                class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                placeholder="Search Account" type="search">

                                                            <div x-show="isOpen" class="mt-2 h-60 overflow-y-auto border rounded-md" aria-label="DirectoryAccount">
                                                                @foreach ($this->listsForFields['account'] as $accountType => $accounts)
                                                                    <div class="relative">
                                                                        <div class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                                            <p class="text-lg font-bold leading-6 text-gray-900 capitalize">{{ $accountType }}</p>
                                                                        </div>
                                                                        <ul role="list" class="px-3">
                                                                            @forelse ($accounts as $accountId => $accountName)
                                                                                <li class="py-1">
                                                                                    <p wire:click="selectedAccount({{ $accountId }}, '{{ $accountName }}'); isOpen = false;"
                                                                                        class="text-sm text-gray-500 capitalize">{{ $accountName }}</p>
                                                                                </li>
                                                                            @empty
                                                                                <li class="text-sm text-gray-500 capitalize">No data</li>
                                                                            @endforelse
                                                                        </ul>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        @else
                                                        {{ $listProduct['account_name'] }}
                                                        @endif
                                                    </div> --}}

                                                    <div>
                                                        <span class="text-gray-800 font-medium">Quantity :</span>
                                                        @if ($editingProductData && $editingKey == $key)
                                                        <input wire:model="quantity" type="number" step="1"
                                                            class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @else
                                                        {{ $listProduct['quantity'] }}
                                                        @endif
                                                    </div>

                                                    <div class="whitespace-nowrap ">
                                                        <span class="text-gray-800 font-medium">Price : RM</span>
                                                        @if ($editingProductData && $editingKey == $key)
                                                        <input wire:model="price" type="number" step="0.01"
                                                            class="whitespace-nowrap  block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @else
                                                        {{ number_format($listProduct['price'],2) }}
                                                        @endif
                                                    </div>

                                                    <div class="whitespace-nowrap ">
                                                        <span class="text-gray-800 font-medium">Amount : RM</span>
                                                        @if ($editingProductData && $editingKey == $key)
                                                        {{ number_format($amount,2) }}
                                                        @else
                                                        {{ number_format($listProduct['amount'],2) }}
                                                        @endif
                                                    </div>

                                                    <div class="whitespace-nowrap ">
                                                        <span class="text-gray-800 font-medium">Discount : </span>
                                                        @if ($editingProductData && $editingKey == $key)
                                                        <input wire:model="discount" type="number" step="0.01"
                                                            class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @else

                                                        {{ number_format($listProduct['discount'] , 2) }}
                                                        @endif
                                                    </div>
                                                </td>

                                                {{-- <td class="hidden px-1 py-4 text-sm text-gray-500 text-left align-top lg:table-cell">
                                                    @if ($editingProductData && $editingKey == $key)

                                                    <div x-data="{ isOpen: @entangle('isOpenDropdown').defer }" @click.away="isOpen = false">
                                                        <input wire:model="searchAccount" x-on:click="isOpen = !isOpen"
                                                            class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                            placeholder="Search Account" type="search">

                                                        <div x-show="isOpen" class="mt-2 h-60 overflow-y-auto border rounded-md" aria-label="DirectoryAccount">
                                                            @foreach ($this->listsForFields['account'] as $accountType => $accounts)
                                                                <div class="relative">
                                                                    <div class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                                        <p class="text-lg font-bold leading-6 text-gray-900 capitalize">{{ $accountType }}</p>
                                                                    </div>
                                                                    <ul role="list" class="px-3">
                                                                        @forelse ($accounts as $accountId => $accountName)
                                                                            <li class="py-1">
                                                                                <p wire:click="selectedAccount({{ $accountId }}, '{{ $accountName }}'); isOpen = false;"
                                                                                    class="text-sm text-gray-500 capitalize">{{ $accountName }}</p>
                                                                            </li>
                                                                        @empty
                                                                            <li class="text-sm text-gray-500 capitalize">No data</li>
                                                                        @endforelse
                                                                    </ul>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    @else
                                                    {{ $listProduct['account_name'] }}
                                                    @endif
                                                </td> --}}

                                                <td class="hidden px-1 py-4 text-sm text-gray-500 text-left align-top lg:table-cell">
                                                    @if ($editingProductData && $editingKey == $key)
                                                    <input wire:model="quantity" type="number" step="1"
                                                        class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                    @else
                                                    {{ $listProduct['quantity'] }}
                                                    @endif
                                                </td>

                                                <td class="hidden px-1 py-4 text-sm text-gray-500 text-left align-top lg:table-cell">
                                                    @if ($editingProductData && $editingKey == $key)
                                                    <input wire:model="price" type="number" step="0.01"
                                                        class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                    @else
                                                    {{ number_format($listProduct['price'],2) }}
                                                    @endif
                                                </td>

                                                <td class="hidden px-1 py-4 text-sm text-gray-500 text-left align-top lg:table-cell">
                                                    @if ($editingProductData && $editingKey == $key)
                                                    {{ number_format($amount,2) }}
                                                    @else
                                                    {{ number_format($listProduct['amount'],2) }}
                                                    @endif
                                                </td>

                                                <td class="hidden px-1 py-4 text-sm text-gray-500 text-left align-top lg:table-cell">
                                                    @if ($editingProductData && $editingKey == $key)
                                                    <input wire:model="discount" type="number" step="0.01"
                                                        class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                    @else

                                                    {{ number_format($listProduct['discount'] , 2) }}
                                                    @endif
                                                </td>

                                                <td
                                                    class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 align-top">

                                                    @if ($editingProductData && $editingKey == $key)
                                                    <button type="button" wire:click="updateSelectedRow({{ $key }})"
                                                        wire:loading.attr="disabled"
                                                        class="text-green-700 hover:text-green-700">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-5 h-5">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M9 3.75H6.912a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859M12 3v8.25m0 0l-3-3m3 3l3-3" />
                                                            </svg>
                                                    </button>

                                                    <button type="button" wire:click="closeEditProduct"
                                                        wire:loading.attr="disabled"
                                                        class="text-red-600 hover:text-red-600">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                    </button>
                                                    @else
                                                    <button type="button" wire:click="editProductData({{ $key }})"
                                                        wire:loading.attr="disabled"
                                                        class="text-green-700 hover:text-green-700">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24" fill="currentColor"
                                                                class="w-5 h-5">
                                                                <path
                                                                    d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z" />
                                                            </svg>
                                                    </button>

                                                    <button type="button" wire:click="deleteProductData({{ $key }})"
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
                                            <td colspan="3" class="px-4 py-3 text-left text-sm text-gray-900">
                                                <div class="flex space-x-2 pb-2">
                                                    @if (!$editingProductData)
                                                        @if ($showProduct)
                                                            <button type="button" wire:click="addProduct(false)"
                                                            class="inline-flex justify-center rounded-md bg-red-600 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Cancel</button>
                                                        @else
                                                            <button type="button" wire:click="addProduct(true)"
                                                            class="rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Add
                                                            Item</button>
                                                        @endif
                                                    @endif
                                                </div>


                                                @if ($showProduct)
                                                <nav class="h-60 overflow-y-auto border rounded-md"
                                                    aria-label="DirectoryProduct">
                                                    <div class="relative">
                                                        <div
                                                            class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                            <input wire:model="searchProduct"
                                                                class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                placeholder="Search Product" type="search">
                                                        </div>

                                                        <ul role="list" class="divide-y divide-gray-100">
                                                            @foreach ($this->listsForFields['product'] as $product)
                                                            <li class="flex justify-between gap-x-4 px-3 py-1"
                                                                wire:click="selectedProduct({{$product->id}})">
                                                                <div class="w-9/12">
                                                                    <p
                                                                        class="text-sm font-semibold leading-6 text-gray-900 capitalize">
                                                                        {{ $product->name }}</p>
                                                                    {{-- <p
                                                                        class="text-xs leading-6 text-gray-500 capitalize">
                                                                        {!! nl2br(e($product->description)) !!}</p> --}}
                                                                </div>
                                                                <p
                                                                    class="whitespace-nowrap mt-1 text-sm leading-5 text-gray-500">
                                                                    RM {{ number_format($product->price) }}</p>
                                                            </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </nav>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="4"
                                                class="hidden px-3 pt-4 text-right text-sm text-gray-500 lg:table-cell">
                                                Sub Total
                                            </td>
                                            <td
                                                class="hidden px-3 pt-4 text-left text-sm text-gray-500 lg:table-cell">
                                                RM {{ number_format($total_price, 2) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="4"
                                                class="hidden px-3 text-right text-sm text-gray-500 lg:table-cell">
                                                Discount Given
                                            </td>
                                            <td
                                                class="hidden px-3 text-left text-sm text-gray-500 lg:table-cell">
                                                RM {{ number_format($total_discount, 2) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="4"
                                                class="hidden px-3 pb-4 text-right text-sm font-semibold text-gray-900 lg:table-cell">
                                                TOTAL
                                            </td>
                                            <td
                                                class="hidden px-3 pb-4 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                RM {{ number_format($total_amount , 2) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="2"
                                                class="md:hidden border-t w-2/12 text-right p-2 text-sm text-gray-500 align-top">
                                                Sub Total
                                            </td>
                                            <td
                                                class="md:hidden border-t p-2 text-sm text-gray-500 align-top whitespace-nowrap ">
                                                RM {{ number_format($total_price, 2) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="2"
                                                class="md:hidden w-2/12 text-right px-2 pb-2 text-sm text-gray-500 align-top whitespace-nowrap ">
                                                Discount Given
                                            </td>
                                            <td
                                                class="md:hidden px-2 pb-2 text-sm text-gray-500 align-top whitespace-nowrap ">
                                                RM {{ number_format($total_discount, 2) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="2"
                                                class="md:hidden w-2/12 text-right px-2 pb-2 text-sm font-semibold text-gray-900 align-top">
                                                TOTAL
                                            </td>
                                            <td
                                                class="md:hidden px-2 pb-2 text-sm font-semibold text-gray-900 align-top whitespace-nowrap ">
                                                RM {{ number_format($total_amount , 2) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            @if ($errors->has('total_amount'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('total_amount') }}</div>
                            @endif

                            @if($errors->has('listProductArr'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('listProductArr') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-b border-gray-900/10 pb-10">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Others</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share.</p>

                <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-4">
                        <label for="payment_account"
                            class="block text-sm font-medium leading-6 text-gray-900">Payment Received</label>
                        <div class="mt-2">
                            <select id="payment_account" name="payment_account" autocomplete="payment_account"
                                wire:model="receipt.payment_account_id"
                                class="font-medium capitalize block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                <option value="null" disabled>{{ trans('global.pleaseSelect') }}...
                                </option>
                                @foreach($this->listsForFields['payment_account'] as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($errors->has('receipt.payment_account_id'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('receipt.payment_account_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="contact_id"
                            class="block text-sm font-medium leading-6 text-gray-900">Remarks</label>
                        <div class="mt-2">
                            <textarea wire:model.defer="receipt.remarks" rows="8"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                        </div>
                        @if($errors->has('receipt.remarks'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('receipt.remarks') }}</div>
                        @endif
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


@push('scripts')
<script>
    // JavaScript function to extract only numbers from a string
    function extractNumbers(input) {
        return input.replace(/\D/g, '');
    }
</script>
@endpush
