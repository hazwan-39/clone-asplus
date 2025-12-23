<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-4">
            <div class="border-b border-gray-900/10 pb-10">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Create Money {{ $type == 'income' ? 'In' : 'Out' }}</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span
                                class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="contact_id"
                            class="block text-sm font-medium leading-6 text-gray-900">Contact</label>
                        <div class="mt-2 relative">
                            <div x-data="{ isContactDropdownOpen: @entangle('isContactDropdownOpen').defer }" @click.away="isContactDropdownOpen = false">
                                <input wire:model="searchContact" x-on:click="isContactDropdownOpen = !isContactDropdownOpen"
                                    class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                    placeholder="Search Contact" type="search">

                                <div x-show="isContactDropdownOpen" class="absolute top-full left-0 right-0 z-50 mt-1 h-60 overflow-y-auto border rounded-md bg-white shadow-lg" aria-label="DirectoryProduct">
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
                                            <p wire:click="addUserInvoice(true)">Create a new contact</p>
                                        </div>
                                    </div>
                                </div>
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
                                                    wire:click="addUserInvoice(false)">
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
                                                            class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                            <div class="sm:col-span-4">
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
                                                                        <option value="Supplier">Supplier</option>
                                                                        <option value="Employee">Employee</option>
                                                                        <option value="Other">Other</option>
                                                                    </select>
                                                                </div>
                                                                @if($errors->has('customer_type'))
                                                                <div class="text-red-500 text-sm">
                                                                    {{ $errors->first('customer_type') }}</div>
                                                                @endif
                                                            </div>

                                                            <div class="sm:col-span-3">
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

                                                            <div class="sm:col-span-3">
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

                                                            <div class="sm:col-span-3">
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

                                                            <div class="sm:col-span-3">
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

                                                            <div class="sm:col-span-4">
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

                                                            <div class="sm:col-span-2 sm:col-start-1">
                                                                <label for="customer_company_city"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">City</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="customer_company_city" id="customer_company_city"
                                                                        autocomplete="customer_company_city"
                                                                        wire:model.defer="customer_company_city"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-2">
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

                                                            <div class="sm:col-span-2">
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

                                                            <div class="sm:col-span-3">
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
                                                    wire:click="addUserInvoice(false)">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="mt-2">
                            <p class="text-sm text-gray-700">Selected Contact:
                                @if($contact_name_selected)
                                    <span class="font-semibold capitalize"> {{ $contact_name_selected }}</span>
                                @else
                                    <span class="italic"> No selected </span>
                                @endif
                            </p>
                        </div>

                        @if($errors->has('transaction.contact_id'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('transaction.contact_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="date" class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Date</label>
                        <div class="mt-2">
                            <input type="date" wire:model="transaction.date"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('transaction.date'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('transaction.date') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="reference_number"
                            class="block text-sm font-medium leading-6 text-gray-900">Reference No.</label>
                        <div class="mt-2">
                            <input type="text" name="reference_number" id="reference_number"
                                autocomplete="reference_number" wire:model.defer="transaction.reference_number"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('transaction.reference_number'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('transaction.reference_number') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="account" class="block text-sm font-medium leading-6 text-gray-900">
                            <span class="text-red-500">*</span> Account
                        </label>

                        <div class="mt-2">
                            <div x-data="{ isOpen: @entangle('isOpenDropdown').defer }" @click.away="isOpen = false">
                                <input wire:model="searchAccount" x-on:click="isOpen = !isOpen"
                                    class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                    placeholder="Search Account" type="search">

                                <div x-show="isOpen" class="mt-2 h-60 overflow-y-auto border rounded-md" aria-label="DirectoryProduct">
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

                                    <div class="flex justify-center py-2 border-t">
                                        <div class="bg-blueGray-800 text-white p-1 rounded-lg text-sm">
                                            <p  wire:click="addNewAccount(true)">Create a new account</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($addAccount)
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
                                                    wire:click="addNewAccount(false)">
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
                                                            New Account Details</h2>

                                                        <div
                                                            class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                            <div class="col-span-full">
                                                                <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Account Type</label>
                                                                <div class="mt-2">
                                                                    <div x-data="{ isAccountTypeOpenDropdown: @entangle('isAccountTypeOpenDropdown').defer }" @click.away="isAccountTypeOpenDropdown = false">
                                                                        <input wire:model="searchAccountType" x-on:click="isAccountTypeOpenDropdown = !isAccountTypeOpenDropdown"
                                                                            class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                            placeholder="Search Account Type" type="search">

                                                                        <div x-show="isAccountTypeOpenDropdown" class="mt-2 h-60 overflow-y-auto border rounded-md" aria-label="DirectoryProduct">
                                                                            <div class="relative">
                                                                                <ul role="list" class="px-3">
                                                                                    @foreach($this->listsForFields['account_type'] as $key => $value)
                                                                                        <li class="py-1">
                                                                                            <p wire:click="selectedAccountType({{ $key }}, '{{ $value }}'); isAccountTypeOpenDropdown = false;"
                                                                                                class="text-sm text-gray-500 capitalize">{{ $value }}</p>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @if($errors->has('account_type_id'))
                                                                    <div class="text-red-500 text-sm">{{ $errors->first('account_type_id') }}</div>
                                                                @endif
                                                            </div>

                                                            <div class="col-span-full">
                                                                <label for="type" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Detail Type</label>
                                                                <div class="mt-2">
                                                                    <div x-data="{ isAccountDetailOpenDropdown: @entangle('isAccountDetailOpenDropdown').defer }" @click.away="isAccountDetailOpenDropdown = false">
                                                                        <input wire:model="searchAccountDetail" x-on:click="isAccountDetailOpenDropdown = !isAccountDetailOpenDropdown"
                                                                            class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                            placeholder="Search Detail Type" type="search">

                                                                        <div x-show="isAccountDetailOpenDropdown" class="mt-2 h-40 overflow-y-auto border rounded-md" aria-label="DirectoryProduct">
                                                                            <div class="relative">
                                                                                <ul role="list" class="px-3">
                                                                                    @foreach($this->listsForFields['type'] as $key => $value)
                                                                                        <li class="py-1">
                                                                                            <p wire:click="selectedAccountDetail({{ $key }}, '{{ $value }}'); isAccountDetailOpenDropdown = false;"
                                                                                                class="text-sm text-gray-500 capitalize">{{ $value }}</p>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @if($errors->has('account_detail_id'))
                                                                    <div class="text-red-500 text-sm">{{ $errors->first('account_detail_id') }}</div>
                                                                @endif
                                                            </div>

                                                            <div class="col-span-full">
                                                                <label for="name" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Name</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="name" id="name" autocomplete="name" wire:model.defer="account_name"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                </div>
                                                                @if($errors->has('account_name'))
                                                                    <div class="text-red-500 text-sm">{{ $errors->first('account_name') }}</div>
                                                                @endif
                                                            </div>

                                                            <div class="col-span-full">
                                                                <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                                                                <div class="mt-2">
                                                                    <textarea name="description" id="description" wire:model.defer="account_description" rows="4" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm"></textarea>
                                                                </div>
                                                                @if($errors->has('account_description'))
                                                                    <div class="text-red-500 text-sm">{{ $errors->first('account_description') }}</div>
                                                                @endif
                                                            </div>

                                                            <div class="col-span-full">
                                                                <div class="flex mt-2 items-center space-x-4">
                                                                    <input class="block rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm" type="checkbox" name="subaccount" wire:model="subaccount">
                                                                    <label class="block text-sm font-medium leading-6 text-gray-900" for="subaccount">Is sub-account</label>
                                                                </div>

                                                                @if($subaccount)
                                                                    <div class="mt-2">
                                                                        <div x-data="{ isAccountParentOpenDropdown: @entangle('isAccountParentOpenDropdown').defer }" @click.away="isAccountParentOpenDropdown = false">
                                                                            <input wire:model="searchAccountParent" x-on:click="isAccountParentOpenDropdown = !isAccountParentOpenDropdown"
                                                                                class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                                placeholder="Search Sub Account" type="search">

                                                                            <div x-show="isAccountParentOpenDropdown" class="mt-2 h-40 overflow-y-auto border rounded-md" aria-label="DirectoryProduct">
                                                                                <div class="relative">
                                                                                    <ul role="list" class="px-3">
                                                                                        @foreach($this->listsForFields['parent_account'] as $key => $value)
                                                                                            <li class="py-1">
                                                                                                <p wire:click="selectedAccountParent({{ $key }}, '{{ $value }}'); isAccountParentOpenDropdown = false;"
                                                                                                    class="text-sm text-gray-500 capitalize">{{ $value }}</p>
                                                                                            </li>
                                                                                        @endforeach
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endif

                                                                @if($errors->has('account_parent_account_id'))
                                                                    <div class="text-red-500 text-sm">{{ $errors->first('account_parent_account_id') }}</div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                                <button type="button"  wire:click="saveAccount"
                                                    class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Save</button>
                                                <button type="button"
                                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                                    wire:click="addNewAccount(false)">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="mt-2">
                            <p class="text-sm text-gray-700">Selected Account:
                                @if($account_name_selected)
                                   <span class="font-semibold"> {{ $account_name_selected }}</span>
                                @else
                                    <span class="italic"> No selected </span>
                                @endif
                            </p>
                        </div>

                        @if($errors->has('transaction.account_id'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('transaction.account_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="amount" class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Amount</label>
                        <div class="mt-2">
                            <input type="number" name="transaction.amount" id="transaction.amount" wire:model="transaction.amount"
                                step="0.01"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('transaction.amount'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('transaction.amount') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="description"
                            class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Description</label>
                        <div class="mt-2">
                            <textarea wire:model.defer="transaction.description" rows="4"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                        </div>
                        @if($errors->has('transaction.description'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('transaction.description') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="payment_account"
                            class="block text-sm font-medium leading-6 text-gray-900 capitalize"><span
                                class="text-red-500">*</span> Payment {{ $type == 'income' ? 'received' : 'made' }}</label>
                        <div class="mt-2">
                            <select id="payment_account" name="payment_account" autocomplete="payment_account"
                                wire:model="transaction.payment_account_id"
                                class="font-medium capitalize block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                <option value="null" disabled>{{ trans('global.pleaseSelect') }}...
                                </option>
                                @foreach($this->listsForFields['payment_account'] as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($errors->has('transaction.payment_account_id'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('transaction.payment_account_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="total_amount"
                            class="block text-sm font-medium leading-6 text-gray-900 capitalize"><span
                                class="text-red-500">*</span> Amount {{ $type == 'income' ? 'received' : 'made' }}</label>
                        <div class="mt-2">
                            <input type="number" disabled
                                wire:model="transaction.amount"
                                class="block w-full rounded-md border-0  bg-gray-100 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                    </div>

                    <div class="sm:col-span-4">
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
