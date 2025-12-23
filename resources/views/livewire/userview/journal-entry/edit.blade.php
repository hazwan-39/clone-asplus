<div>
    @if (session('success'))
        <div class="notification-container" id="notificationContainer">
            <div aria-live="assertive"
                class="pointer-events-none fixed inset-0 flex items-end px-4 py-4 sm:items-start sm:p-6"
                style="padding-top: 80px;margin-right: 10px;">
                <div class="flex w-full flex-col items-center space-y-4 sm:items-end">
                    <div
                        class="pointer-events-auto w-full max-w-sm overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5">
                        <div class="p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-3 w-0 flex-1 pt-0.5">
                                    {{-- <p class="text-sm font-medium text-gray-900">Successfully saved!</p> --}}
                                    <p class="mt-1 text-sm text-gray-500">{{ session('success') }}</p>
                                </div>
                                <div class="ml-4 flex flex-shrink-0">
                                    <button type="button"
                                        class="inline-flex rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                        onclick="hideNotification()">
                                        <span class="sr-only">Close</span>
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit.prevent="submit">
        <div class="space-y-4">
            <div class="border-b border-gray-900/10 pb-10">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Edit Journal Entry</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Date</label>
                        <div class="mt-2">
                            <input type="date" wire:model="journalEntry.date"
                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                max="{{ now()->format('Y-m-d') }}">
                        </div>
                        @if ($errors->has('journalEntry.date'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('journalEntry.date') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="reference_number"
                            class="block text-sm font-medium leading-6 text-gray-900">Reference No.</label>
                        <div class="mt-2">
                            <input type="text" name="reference_number" id="reference_number"
                                autocomplete="reference_number" wire:model.defer="journalEntry.reference_number"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('journalEntry.reference_number'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('journalEntry.reference_number') }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="border-b border-gray-900/10 pb-10">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Journal Entry Item</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Put the details of journal entry item. (<span
                        class="text-red-500">*</span> Required to fill)</p>
                </p>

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

                @if ($editingJournalItemData)
                    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-2">
                            <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"><span
                                    class="text-red-500">*</span> Account</label>

                            <div class="mt-2">
                                <div x-data="{ isOpen: @entangle('isOpenDropdown').defer }" @click.away="isOpen = false">
                                    <input wire:model="searchAccount" x-on:click="isOpen = !isOpen"
                                        class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                        placeholder="Search Account" type="search">

                                    <div x-show="isOpen" class="mt-2 h-60 overflow-y-auto border rounded-md"
                                        aria-label="DirectoryProduct">
                                        @foreach ($this->listsForFields['account'] as $accountType => $accounts)
                                            <div class="relative">
                                                <div
                                                    class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                    <p class="text-lg font-bold leading-6 text-gray-900 capitalize">
                                                        {{ $accountType }}</p>
                                                </div>
                                                <ul role="list" class="px-3">
                                                    @forelse ($accounts as $accountId => $accountName)
                                                        <li class="py-1">
                                                            <p wire:click="selectedAccount({{ $accountId }}, '{{ $accountName }}'); isOpen = false;"
                                                                class="text-sm text-gray-500 capitalize">
                                                                {{ $accountName }}</p>
                                                        </li>
                                                    @empty
                                                        <li class="text-sm text-gray-500 capitalize">No data</li>
                                                    @endforelse
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2">
                                <p class="text-sm text-gray-700">Selected Account:
                                    @if ($account_name_selected)
                                        {{ $account_name_selected }}
                                    @else
                                        <span class="italic"> No selected </span>
                                    @endif
                                </p>
                            </div>

                            @if ($errors->has('account'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('account') }}</div>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-medium leading-6 text-gray-900"><span
                                    class="text-red-500">*</span> Description</label>
                            <div class="mt-2">
                                <input type="text"
                                    class="capitalize block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                    name="description" id="description" wire:model.defer="description">
                            </div>
                            @if ($errors->has('description'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('description') }}</div>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="contact_id" class="block text-sm font-medium leading-6 text-gray-900">
                                Contact</label>
                            <div class="mt-2">
                                <div x-data="{ isContactDropdownOpen: @entangle('isContactDropdownOpen').defer }" @click.away="isContactDropdownOpen = false">
                                    <input wire:model="searchContact"
                                        x-on:click="isContactDropdownOpen = !isContactDropdownOpen"
                                        class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                        placeholder="Search Contact" type="search">

                                    <div x-show="isContactDropdownOpen"
                                        class="mt-2 h-60 overflow-y-auto border rounded-md"
                                        aria-label="DirectoryProduct">
                                        @foreach ($this->listsForFields['contact'] as $contactType => $contacts)
                                            <div class="relative">
                                                <div
                                                    class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                    <p class="text-lg font-bold leading-6 text-gray-900 capitalize">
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
                                                        <li class="text-sm text-gray-500 capitalize">No data</li>
                                                    @endforelse
                                                </ul>
                                            </div>
                                        @endforeach
                                        <li class="flex justify-center py-2">
                                            <div class="bg-blueGray-800 text-white p-1 rounded-lg text-sm">
                                                <p wire:click="addUser(true)">Create a new
                                                    customer</p>
                                            </div>
                                        </li>
                                    </div>
                                </div>
                            </div>
                            @if ($errors->has('contact_id'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('contact_id') }}</div>
                            @endif

                            @if ($addUser)
                                <div class="relative z-10" aria-labelledby="modal-title" role="dialog"
                                    aria-modal="true">
                                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity">
                                    </div>

                                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                        <div
                                            class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                            <div
                                                class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                                <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                                    <button type="button"
                                                        class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                        wire:click="addUser(false)">
                                                        <span class="sr-only">Close</span>
                                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                                            stroke-width="1.5" stroke="currentColor"
                                                            aria-hidden="true">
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
                                                                New User Details</h2>

                                                            <div
                                                                class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                                <div class="sm:col-span-4">
                                                                    <label for="contact"
                                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                            class="text-red-500">*</span>
                                                                        Contact
                                                                        {{ trans('cruds.contact.fields.type') }}</label>
                                                                    <div class="mt-2">
                                                                        <select id="contact" name="contact"
                                                                            autocomplete="contact-type"
                                                                            wire:model="customer_type"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:max-w-xs text-sm">
                                                                            <option value="null" disabled>
                                                                                {{ trans('global.pleaseSelect') }}...
                                                                            </option>
                                                                            <option value="Customer">
                                                                                Customer</option>
                                                                            <option value="Employee">
                                                                                Employee</option>
                                                                            <option value="Supplier">
                                                                                Employee</option>
                                                                            <option value="Other">Other
                                                                            </option>
                                                                        </select>
                                                                    </div>
                                                                    @if ($errors->has('customer_type'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_type') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_company_name"
                                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                            class="text-red-500">*</span>
                                                                        Name</label>
                                                                    <div class="mt-2">
                                                                        <input type="text"
                                                                            name="customer_company_name"
                                                                            id="customer_company_name"
                                                                            autocomplete="customer_company_name"
                                                                            wire:model.defer="customer_company_name"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_company_name'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_company_name') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_registration_no"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.contact.fields.registration_no') }}</label>
                                                                    <div class="mt-2">
                                                                        <input type="text"
                                                                            name="customer_registration_no"
                                                                            id="customer_registration_no"
                                                                            autocomplete="customer_registration_no"
                                                                            wire:model.defer="customer_registration_no"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_name"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">
                                                                        Person In Charge</label>
                                                                    <div class="mt-2">
                                                                        <input type="text" name="customer_name"
                                                                            id="customer_name"
                                                                            autocomplete="customer_name"
                                                                            wire:model.defer="customer_name"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_name'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_name') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_company_phone_no"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Phone
                                                                        Number</label>
                                                                    <div class="mt-2">
                                                                        <input type="tel"
                                                                            name="customer_company_phone_no"
                                                                            id="customer_company_phone_no"
                                                                            autocomplete="customer_company_phone_no"
                                                                            wire:model.defer="customer_company_phone_no"
                                                                            oninput="this.value = extractNumbers(this.value)"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_company_phone_no'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_company_phone_no') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-4">
                                                                    <label for="customer_company_email"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">
                                                                        Email
                                                                        address</label>
                                                                    <div class="mt-2">
                                                                        <input id="customer_company_email"
                                                                            name="customer_company_email"
                                                                            type="email"
                                                                            autocomplete="customer_company_email"
                                                                            wire:model.defer="customer_company_email"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_company_email'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_company_email') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="col-span-full">
                                                                    <label for="customer_company_address"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Street
                                                                        address</label>
                                                                    <div class="mt-2">
                                                                        <input type="text"
                                                                            name="customer_company_address"
                                                                            id="customer_company_address"
                                                                            autocomplete="customer_company_address"
                                                                            wire:model.defer="customer_company_address"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                </div>

                                                                <div class="sm:col-span-2 sm:col-start-1">
                                                                    <label for="customer_company_city"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">City</label>
                                                                    <div class="mt-2">
                                                                        <input type="text"
                                                                            name="customer_company_city"
                                                                            id="customer_company_city"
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
                                                                        <input type="text"
                                                                            name="customer_company_state"
                                                                            id="customer_company_state"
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
                                                                        <input type="number"
                                                                            name="customer_company_postcode"
                                                                            id="customer_company_postcode"
                                                                            autocomplete="customer_company_postcode"
                                                                            wire:model.defer="customer_company_postcode"
                                                                            step="1"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_company_country"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Country</label>
                                                                    <div class="mt-2">
                                                                        <div x-data="{ isCountryDropdownOpen: @entangle('isCountryDropdownOpen').defer }"
                                                                            @click.away="isCountryDropdownOpen = false">
                                                                            <input wire:model="searchCountry"
                                                                                x-on:click="isCountryDropdownOpen = !isCountryDropdownOpen"
                                                                                class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                                placeholder="Search Country"
                                                                                type="search">

                                                                            <div x-show="isCountryDropdownOpen"
                                                                                class="mt-2 h-60 overflow-y-auto border rounded-md"
                                                                                aria-label="DirectoryProduct">
                                                                                <ul role="list" class="px-3">
                                                                                    @forelse ($this->listsForFields['countries'] as $key => $country)
                                                                                        <li class="py-1">
                                                                                            <p wire:click="selectedCountry({{ $key }}, '{{ $country }}'); isCountryDropdownOpen = false;"
                                                                                                class="text-sm text-gray-500 capitalize">
                                                                                                {{ $country }}
                                                                                            </p>
                                                                                        </li>
                                                                                    @empty
                                                                                        <li
                                                                                            class="text-sm text-gray-500 capitalize">
                                                                                            No data</li>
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
                                                    <button type="button" wire:click="saveUser"
                                                        class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Save</button>
                                                    <button type="button"
                                                        class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                                        wire:click="addUser(false)">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="debit_amount" class="block text-sm font-medium leading-6 text-gray-900"><span
                                    class="text-red-500">*</span> Debit</label>
                            <div class="mt-2">
                                <input type="number" name="debit_amount" id="debit_amount"
                                    wire:model="debit_amount" step="0.01"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                            @if ($errors->has('debit_amount'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('debit_amount') }}</div>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="credit_amount" class="block text-sm font-medium leading-6 text-gray-900"><span
                                    class="text-red-500">*</span> Credit</label>
                            <div class="mt-2">
                                <input type="number" name="credit_amount" id="credit_amount"
                                    wire:model="credit_amount" step="0.01"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                            @if ($errors->has('credit_amount'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('credit_amount') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-2 flex items-center justify-end gap-x-2">
                        <button type="button" wire:click="updateSelectedRow({{ $uniqueIdentifier }})"
                            class="btn rounded-md bg-blueGray-800 px-2 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">
                            Update
                        </button>
                        <button type="button" wire:click="exitUpdateSelectedRow"
                            class="btn rounded-md bg-red-500 px-2 py-1 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">
                            Cancel
                        </button>
                    </div>
                @else
                    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-2">
                            <label for="account_type_id"
                                class="block text-sm font-medium leading-6 text-gray-900"><span
                                    class="text-red-500">*</span> Account</label>

                            <div class="mt-2">
                                <div x-data="{ isOpen: @entangle('isOpenDropdown').defer }" @click.away="isOpen = false">
                                    <input wire:model="searchAccount" x-on:click="isOpen = !isOpen"
                                        class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                        placeholder="Search Account" type="search">

                                    <div x-show="isOpen" class="mt-2 h-60 overflow-y-auto border rounded-md"
                                        aria-label="DirectoryProduct">
                                        @foreach ($this->listsForFields['account'] as $accountType => $accounts)
                                            <div class="relative">
                                                <div
                                                    class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                    <p class="text-lg font-bold leading-6 text-gray-900 capitalize">
                                                        {{ $accountType }}</p>
                                                </div>
                                                <ul role="list" class="px-3">
                                                    @forelse ($accounts as $accountId => $accountName)
                                                        <li class="py-1">
                                                            <p wire:click="selectedAccount({{ $accountId }}, '{{ $accountName }}'); isOpen = false;"
                                                                class="text-sm text-gray-500 capitalize">
                                                                {{ $accountName }}</p>
                                                        </li>
                                                    @empty
                                                        <li class="text-sm text-gray-500 capitalize">No data</li>
                                                    @endforelse
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2">
                                <p class="text-sm text-gray-700">Selected Account:
                                    @if ($account_name_selected)
                                        {{ $account_name_selected }}
                                    @else
                                        <span class="italic"> No selected </span>
                                    @endif
                                </p>
                            </div>

                            @if ($errors->has('account'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('account') }}</div>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-medium leading-6 text-gray-900"><span
                                    class="text-red-500">*</span> Description</label>
                            <div class="mt-2">
                                <input type="text"
                                    class="capitalize block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                    name="description" id="description" wire:model.defer="description">
                            </div>
                            @if ($errors->has('description'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('description') }}</div>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="contact_id" class="block text-sm font-medium leading-6 text-gray-900">
                                Contact</label>
                            <div class="mt-2">
                                <div x-data="{ isContactDropdownOpen: @entangle('isContactDropdownOpen').defer }" @click.away="isContactDropdownOpen = false">
                                    <input wire:model="searchContact"
                                        x-on:click="isContactDropdownOpen = !isContactDropdownOpen"
                                        class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                        placeholder="Search Contact" type="search">

                                    <div x-show="isContactDropdownOpen"
                                        class="mt-2 h-60 overflow-y-auto border rounded-md"
                                        aria-label="DirectoryProduct">
                                        @foreach ($this->listsForFields['contact'] as $contactType => $contacts)
                                            <div class="relative">
                                                <div
                                                    class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                    <p class="text-lg font-bold leading-6 text-gray-900 capitalize">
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
                                                        <li class="text-sm text-gray-500 capitalize">No data</li>
                                                    @endforelse
                                                </ul>
                                            </div>
                                        @endforeach
                                        <li class="flex justify-center py-2">
                                            <div class="bg-blueGray-800 text-white p-1 rounded-lg text-sm">
                                                <p wire:click="addUser(true)">Create a new
                                                    customer</p>
                                            </div>
                                        </li>
                                    </div>
                                </div>
                            </div>
                            @if ($errors->has('contact_id'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('contact_id') }}</div>
                            @endif

                            @if ($addUser)
                                <div class="relative z-10" aria-labelledby="modal-title" role="dialog"
                                    aria-modal="true">
                                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity">
                                    </div>

                                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                        <div
                                            class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                            <div
                                                class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                                <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                                    <button type="button"
                                                        class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                        wire:click="addUser(false)">
                                                        <span class="sr-only">Close</span>
                                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                                            stroke-width="1.5" stroke="currentColor"
                                                            aria-hidden="true">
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
                                                                New User Details</h2>

                                                            <div
                                                                class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                                <div class="sm:col-span-4">
                                                                    <label for="contact"
                                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                            class="text-red-500">*</span>
                                                                        Contact
                                                                        {{ trans('cruds.contact.fields.type') }}</label>
                                                                    <div class="mt-2">
                                                                        <select id="contact" name="contact"
                                                                            autocomplete="contact-type"
                                                                            wire:model="customer_type"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:max-w-xs text-sm">
                                                                            <option value="null" disabled>
                                                                                {{ trans('global.pleaseSelect') }}...
                                                                            </option>
                                                                            <option value="Customer">
                                                                                Customer</option>
                                                                            <option value="Employee">
                                                                                Employee</option>
                                                                            <option value="Supplier">
                                                                                Employee</option>
                                                                            <option value="Other">Other
                                                                            </option>
                                                                        </select>
                                                                    </div>
                                                                    @if ($errors->has('customer_type'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_type') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_company_name"
                                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                            class="text-red-500">*</span>
                                                                        Name</label>
                                                                    <div class="mt-2">
                                                                        <input type="text"
                                                                            name="customer_company_name"
                                                                            id="customer_company_name"
                                                                            autocomplete="customer_company_name"
                                                                            wire:model.defer="customer_company_name"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_company_name'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_company_name') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_registration_no"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.contact.fields.registration_no') }}</label>
                                                                    <div class="mt-2">
                                                                        <input type="text"
                                                                            name="customer_registration_no"
                                                                            id="customer_registration_no"
                                                                            autocomplete="customer_registration_no"
                                                                            wire:model.defer="customer_registration_no"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_name"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">
                                                                        Person In Charge</label>
                                                                    <div class="mt-2">
                                                                        <input type="text" name="customer_name"
                                                                            id="customer_name"
                                                                            autocomplete="customer_name"
                                                                            wire:model.defer="customer_name"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_name'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_name') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_company_phone_no"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Phone
                                                                        Number</label>
                                                                    <div class="mt-2">
                                                                        <input type="tel"
                                                                            name="customer_company_phone_no"
                                                                            id="customer_company_phone_no"
                                                                            autocomplete="customer_company_phone_no"
                                                                            wire:model.defer="customer_company_phone_no"
                                                                            oninput="this.value = extractNumbers(this.value)"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_company_phone_no'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_company_phone_no') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-4">
                                                                    <label for="customer_company_email"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">
                                                                        Email
                                                                        address</label>
                                                                    <div class="mt-2">
                                                                        <input id="customer_company_email"
                                                                            name="customer_company_email"
                                                                            type="email"
                                                                            autocomplete="customer_company_email"
                                                                            wire:model.defer="customer_company_email"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_company_email'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_company_email') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="col-span-full">
                                                                    <label for="customer_company_address"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Street
                                                                        address</label>
                                                                    <div class="mt-2">
                                                                        <input type="text"
                                                                            name="customer_company_address"
                                                                            id="customer_company_address"
                                                                            autocomplete="customer_company_address"
                                                                            wire:model.defer="customer_company_address"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                </div>

                                                                <div class="sm:col-span-2 sm:col-start-1">
                                                                    <label for="customer_company_city"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">City</label>
                                                                    <div class="mt-2">
                                                                        <input type="text"
                                                                            name="customer_company_city"
                                                                            id="customer_company_city"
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
                                                                        <input type="text"
                                                                            name="customer_company_state"
                                                                            id="customer_company_state"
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
                                                                        <input type="number"
                                                                            name="customer_company_postcode"
                                                                            id="customer_company_postcode"
                                                                            autocomplete="customer_company_postcode"
                                                                            wire:model.defer="customer_company_postcode"
                                                                            step="1"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                </div>

                                                                <div class="sm:col-span-3">
                                                                    <label for="customer_company_country"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Country</label>
                                                                    <div class="mt-2">
                                                                        <div x-data="{ isCountryDropdownOpen: @entangle('isCountryDropdownOpen').defer }"
                                                                            @click.away="isCountryDropdownOpen = false">
                                                                            <input wire:model="searchCountry"
                                                                                x-on:click="isCountryDropdownOpen = !isCountryDropdownOpen"
                                                                                class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                                placeholder="Search Country"
                                                                                type="search">

                                                                            <div x-show="isCountryDropdownOpen"
                                                                                class="mt-2 h-60 overflow-y-auto border rounded-md"
                                                                                aria-label="DirectoryProduct">
                                                                                <ul role="list" class="px-3">
                                                                                    @forelse ($this->listsForFields['countries'] as $key => $country)
                                                                                        <li class="py-1">
                                                                                            <p wire:click="selectedCountry({{ $key }}, '{{ $country }}'); isCountryDropdownOpen = false;"
                                                                                                class="text-sm text-gray-500 capitalize">
                                                                                                {{ $country }}
                                                                                            </p>
                                                                                        </li>
                                                                                    @empty
                                                                                        <li
                                                                                            class="text-sm text-gray-500 capitalize">
                                                                                            No data</li>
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
                                                    <button type="button" wire:click="saveUser"
                                                        class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Save</button>
                                                    <button type="button"
                                                        class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                                        wire:click="addUser(false)">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="debit_amount" class="block text-sm font-medium leading-6 text-gray-900"><span
                                    class="text-red-500">*</span> Debit</label>
                            <div class="mt-2">
                                <input type="number" name="debit_amount" id="debit_amount"
                                    wire:model="debit_amount" step="0.01"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                            @if ($errors->has('debit_amount'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('debit_amount') }}</div>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="credit_amount" class="block text-sm font-medium leading-6 text-gray-900"><span
                                    class="text-red-500">*</span> Credit</label>
                            <div class="mt-2">
                                <input type="number" name="credit_amount" id="credit_amount"
                                    wire:model="credit_amount" step="0.01"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                            @if ($errors->has('credit_amount'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('credit_amount') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-2 flex items-center justify-end gap-x-6">
                        <button type="button" wire:click="saveJournalItemData()"
                            class="btn rounded-md bg-blueGray-800 px-2 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">
                            Add
                        </button>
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
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">No.
                                            </th>
                                            <th scope="col"
                                                class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                                Account</th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Description</th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Contact</th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-sm font-semibold text-gray-900 text-right">
                                                Debit</th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-sm font-semibold text-gray-900 text-right">
                                                Credit</th>
                                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                                <span class="sr-only">Edit</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        @foreach ($listJournalItemArr as $key => $listJournalItem)
                                            <tr wire:key="{{ $key }}">
                                                <td class="w-1/12 px-3 py-4 text-sm text-gray-500 align-top">
                                                    {{ $key + 1 }}</td>
                                                <td
                                                    class="w-2/12 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 capitalize align-top">
                                                    {{ $listJournalItem['account_name'] }}</td>
                                                <td
                                                    class="w-6/12 px-3 py-4 text-sm text-gray-500 capitalize align-top">
                                                    {{ $listJournalItem['description'] }}</td>
                                                <td
                                                    class="w-2/12 px-3 py-4 text-sm text-gray-500 capitalize align-top">
                                                    {{ $listJournalItem['contact_name'] ?? '-' }}</td>
                                                <td
                                                    class="w-1/12 px-3 py-4 text-sm text-gray-500 text-right align-top">
                                                    {{ number_format($listJournalItem['debit_amount'], 2) }}</td>
                                                <td
                                                    class="w-1/12 px-3 py-4 text-sm text-gray-500 text-right align-top">
                                                    {{ number_format($listJournalItem['credit_amount'], 2) }}</td>
                                                <td
                                                    class="w-2/12 relative py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 align-top">
                                                    <button type="button"
                                                        wire:click="editJournalItemData({{ $key }})"
                                                        class="text-green-700 hover:text-green-700">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                            fill="currentColor" class="w-5 h-5">
                                                            <path
                                                                d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button"
                                                        wire:click="deleteJournalItemData({{ $key }})"
                                                        class="text-red-500 hover:text-red-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-5 h-5">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                        </svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach

                                        @if ($listJournalItemArr)
                                            <tr>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-800 text-right font-medium"
                                                    colspan="4">Total Debit/Credit</td>
                                                <td
                                                    class="whitespace-nowrap px-3 py-4 text-sm text-gray-800 text-right font-medium ">
                                                    RM {{ number_format($totalDebit, 2) }}</td>
                                                <td
                                                    class="whitespace-nowrap px-3 py-4 text-sm text-gray-800 text-right font-medium">
                                                    RM {{ number_format($totalCredit, 2) }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            @if ($errors->has('listJournalItemArr'))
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
                                            <h3 class="text-sm font-medium text-red-800">The Journal Entry Item is
                                                required</h3>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-b border-gray-900/10 pb-10">
                {{-- <h2 class="text-base font-semibold leading-7 text-gray-900">Others</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share.</p> --}}

                <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-4">
                        <label for="contact_id"
                            class="block text-sm font-medium leading-6 text-gray-900">Remarks</label>
                        <div class="mt-2">
                            <textarea wire:model.defer="journalEntry.remark" rows="8"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                        </div>
                        @if ($errors->has('journalEntry.contact_id'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('journalEntry.contact_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <div class="">
                            <label for="transaction-amount" class="block text-sm font-medium text-gray-900">Upload
                                Documents</label>
                            <div
                                class="mt-2 relative block w-full rounded-lg border-2 border-dashed border-gray-300 p-12 text-center hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <label for="files" class="flex flex-col items-center py-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                                    </svg>
                                    {{-- <span class="mt-2 block text-sm font-semibold text-gray-900">Upload File/Document</span> --}}
                                    <button type="button" id="addFile"
                                        class="mt-2 block text-sm font-semibold cursor-pointer border bg-gray-100 p-1 rounded-lg">Upload
                                        File/Document</button>
                                </label>
                            </div>
                            {{-- <div class="validation-message text-red-500 text-sm">
                                {{ $errors->first('files.*') }}
                            </div> --}}
                            <input type="file" id="fileInput" wire:model="files" class="sr-only">
                            @if ($errors->has('files.*'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('files.*') }}</div>
                            @endif
                        </div>

                        <div>
                            @if ($files)
                                @foreach ($files as $index => $file)
                                    <div class="space-y-2">
                                        <span class="text-sm font-medium text-gray-600">
                                            File {{ $index + 1 }}: {{ $file->getClientOriginalName() }}
                                        </span>
                                        <button type="button"
                                            class="ml-2 text-xs p-1 font-medium cursor-pointer border bg-red-500 text-white rounded-lg"
                                            wire:click="removeFile({{ $index }})">Delete</button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div class="sm:col-span-4">
                        <label for="total_amount"
                            class="block text-sm font-medium leading-6 text-gray-900 capitalize">Current
                            Document</label>
                        <div class="mt-2">
                            {{-- @if ($journalEntry->getMedia('journal_entry_files')->count() > 0)
                                @foreach ($journalEntry->getMedia('journal_entry_files') as $media)
                                    @if ($media->mime_type === 'application/pdf')
                                        <!-- Display PDF Preview -->
                                        <iframe src="{{ $media->getUrl() }}" width="800" height="600" style="border: none;"></iframe>
                                    @elseif(str_contains($media->mime_type, 'image'))
                                        <!-- Display Image Preview -->
                                        <img src="{{ $media->getUrl() }}" alt="Image Preview" class="w-32">
                                    @endif
                                    <div class="flex items-center">
                                        <a class="link-light-blue flex items-center mt-2 space-x-2" href="{{ $media->getUrl() }}" target="_blank">
                                            <span class="text-sm font-medium text-gray-600">{{ $media->file_name }} <span class="text-blue-500 italic">(Click here to see) </span></span>
                                        </a>
                                        <button type="button" class="ml-2 text-xs p-1 font-medium cursor-pointer border bg-red-500 text-white rounded-lg" wire:click="showModalUpdateJournalEntry({{ $media->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                            <label for="total_amount"
                            class="block text-sm font-medium leading-6 text-gray-900 capitalize">No uploaded Document</label>
                            @endif
                        </div> --}}

                            @if ($mediaList->count() > 0)
                                @foreach ($mediaList as $media)
                                    <!-- Display the file -->
                                    @if ($media->mime_type === 'application/pdf')
                                        <!-- Display PDF Preview -->
                                    @elseif(str_contains($media->mime_type, 'image'))
                                        <!-- Display Image Preview -->
                                    @endif
                                    <div class="flex items-center">
                                        <a class="link-light-blue flex items-center mt-2 space-x-2"
                                            href="{{ $media->getUrl() }}" target="_blank">
                                            <span class="text-sm font-medium text-gray-600">{{ $media->file_name }}
                                                <span class="text-blue-500 italic">(Click here to see) </span></span>
                                        </a>
                                        <button type="button"
                                            class="ml-2 text-xs p-1 font-medium cursor-pointer border bg-red-500 text-white rounded-lg"
                                            wire:click="showModalUpdateJournalEntry({{ $media->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <label for="total_amount"
                                    class="block text-sm font-medium leading-6 text-gray-900 capitalize">No uploaded
                                    Document</label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-x-6">
                {{-- <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button> --}}
                <button type="submit"
                    class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Save</button>
            </div>
    </form>

    @if ($showModal)
        <div class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div
                        class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl border transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                        <div>
                            <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block mt-2">
                                <button type="button" wire:click="closeModalUpdateJournalEntry"
                                    class="border border-blueGray-800 rounded-md bg-white border-blueGray-800 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    <span class="sr-only">Close</span>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-5">
                                <h3 class="text-base font-semibold leading-6 text-gray-900 capitalize"
                                    id="modal-title">Are sure to delete?</h3>
                                <div class="mt-2">
                                    <div>
                                        <div class="mt-4 flex justify-between space-x-3">
                                            <button type="button" wire:click="closeModalUpdateJournalEntry"
                                                class="w-full border border-blueGray-800 rounded-lg px-4 py-2 text-sm font-semibold text-blueGray-800 shadow-sm">Cancel</button>
                                            <button wire:click="removeFileUpload({{ $media->id }})" type="button"
                                                class=" w-full border bg-red-500 rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm">Delete</button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        // Add this JavaScript code at the bottom of your Blade template or in a separate JavaScript file.

        document.addEventListener('DOMContentLoaded', function() {
            const addFileButton = document.getElementById('addFile');
            const fileInput = document.getElementById('fileInput');

            addFileButton.addEventListener('click', function() {
                fileInput.click();
            });
        });

        // Function to hide the notification after a delay
        function hideNotification() {
            const notificationContainer = document.getElementById('notificationContainer');
            notificationContainer.style.display = 'none';
        }

        // Set a timeout to hide the notification after 5 seconds (5000 milliseconds)
        setTimeout(hideNotification, 5000);
    </script>
@endpush
