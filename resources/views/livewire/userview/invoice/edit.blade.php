<div class="px-0 lg:px-10">
    <form wire:submit.prevent="submit">
        <div class="space-y-4">
            <div class=" border-gray-900/10 pb-2 border rounded-lg p-4 ">
                <div class="border-b">
                    <h2 class="text-sm font-semibold leading-7 text-gray-900">Business address and contact details and
                        logo</h2>
                </div>

                <div class="hidden md:block md:flex justify-between mt-4">
                    <div>
                        @if (auth()->user()->company->getLogoAttribute()->isEmpty())
                            <div
                                class="mt-2 relative block w-full rounded-lg border-2 border-dashed border-gray-300 p-12 text-center hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <label for="files" class="flex flex-col items-center py-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                                    </svg>
                                    <span class="mt-2 block text-sm font-semibold text-gray-900">Upload Logo</span>
                                    <input type="file" id="files" wire:model="file" class="sr-only">
                                </label>
                            </div>
                            <div class="validation-message text-red-500 text-sm">
                                {{ $errors->first('file') }}
                            </div>
                        @else
                            <label for="files" class="cursor-pointer">
                                <img src="{{ auth()->user()->company->logo[0]['preview_thumbnail'] }}"
                                    alt="Company Logo" class="rounded-full h-40 w-40 mx-auto">
                                <p class="text-center mt-2 text-sm font-semibold text-gray-900">Click to Change Logo</p>
                            </label>
                            <input type="file" id="files" wire:model="file" class="sr-only">
                            <div class="validation-message text-red-500 text-sm">
                                {{ $errors->first('file') }}
                            </div>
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

                        <p wire:click="editCompany(true)" class="text-blue-500">Edit</p>


                        @if ($editcompany)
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
                                                    wire:click="editCompany(false)">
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
                                                            Edit Business Address and Contact Details</h2>

                                                        <div
                                                            class="pt-4 grid max-w-2xl grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 md:col-span-2">
                                                            <div class="sm:col-span-3">
                                                                <label for="name"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Company
                                                                    Name</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_name"
                                                                        id="company_name"
                                                                        wire:model.defer="company_name"
                                                                        class="uppercase block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>


                                                            <div class="sm:col-span-3">
                                                                <label for="phone_no"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Phone
                                                                    Number</label>
                                                                <div class="mt-2">
                                                                    <input type="tel" name="company_phone_no"
                                                                        id="company_phone_no"
                                                                        autocomplete="company_phone_no"
                                                                        wire:model.defer="company_phone_no"
                                                                        oninput="this.value = extractNumbers(this.value)"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-3">
                                                                <label for="email"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Email
                                                                    address</label>
                                                                <div class="mt-2">
                                                                    <input id="email" name="company_email"
                                                                        type="company_email"
                                                                        wire:model.defer="company_email"
                                                                        autocomplete="email"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-3">
                                                                <label for="website"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Website</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_website"
                                                                        id="company_website"
                                                                        wire:model.defer="company_website"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="col-span-full">
                                                                <label for="company_address"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Street
                                                                    address</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_address"
                                                                        id="company_address"
                                                                        autocomplete="company_address"
                                                                        wire:model.defer="company_address"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-2 sm:col-start-1">
                                                                <label for="company_city"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">City</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_city"
                                                                        id="company_city"
                                                                        autocomplete="address-level2"
                                                                        wire:model.defer="company_city"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-2">
                                                                <label for="company_state"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">State
                                                                    /
                                                                    Province</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_state"
                                                                        id="company_state"
                                                                        autocomplete="address-level1"
                                                                        wire:model.defer="company_state"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-2">
                                                                <label for="postal-code"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">ZIP
                                                                    /
                                                                    Postal code</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="postal-code"
                                                                        id="postal-code" autocomplete="postal-code"
                                                                        wire:model.defer="company_poscode"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>


                                                            <div class="sm:col-span-3">
                                                                <label for="company_country"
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
                                                                                            {{ $country }}</p>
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
                                                <button type="button" wire:click="updateCompany"
                                                    class=" inline-flex w-full justify-center rounded-md bg-red-600 px-3
                                                py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3
                                                sm:w-auto">Save</button>
                                                <button type="button"
                                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                                    wire:click="editCompany(false)">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="md:hidden block grid grid-cols-1 space-y-4">
                    <div class="border-b py-2">
                        @if (auth()->user()->company->getLogoAttribute()->isEmpty())
                            <div
                                class="mt-2 relative block w-full rounded-lg border-2 border-dashed border-gray-300 p-12 text-center hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <label for="files" class="flex flex-col items-center py-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                                    </svg>
                                    <span class="mt-2 block text-sm font-semibold text-gray-900">Upload Logo</span>
                                    <input type="file" id="files" wire:model="file" class="sr-only">
                                </label>
                            </div>
                            @if ($errors->has('file'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('file') }}</div>
                            @endif
                        @else
                            <label for="files" class="cursor-pointer">
                                <img src="{{ auth()->user()->company->logo[0]['preview_thumbnail'] }}"
                                    alt="Company Logo" class="rounded-full h-40 w-40 mx-auto">
                                <p class="text-center mt-2 text-sm font-semibold text-gray-900">Click to Change Logo
                                </p>
                            </label>
                            <input type="file" id="files" wire:model="file" class="sr-only">
                            @if ($errors->has('file'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('file') }}</div>
                            @endif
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

                        <p wire:click="editCompany(true)" class="text-blue-500">Edit</p>


                        @if ($editcompany)
                            <div class="relative z-10" aria-labelledby="modal-title" role="dialog"
                                aria-modal="true">
                                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                    <div
                                        class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                        <div
                                            class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                            <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                                <button type="button"
                                                    class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                    wire:click="editCompany(false)">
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
                                                            Edit Business Address and Contact Details</h2>

                                                        <div
                                                            class="mt-4 grid grid-cols-6 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                            <div class="sm:col-span-3 col-span-4">
                                                                <label for="name"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Company
                                                                    Name</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_name"
                                                                        id="company_name"
                                                                        wire:model.defer="company_name"
                                                                        class="uppercase block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>


                                                            <div class="sm:col-span-3 col-span-4">
                                                                <label for="phone_no"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Phone
                                                                    Number</label>
                                                                <div class="mt-2">
                                                                    <input type="tel" name="company_phone_no"
                                                                        id="company_phone_no"
                                                                        autocomplete="company_phone_no"
                                                                        wire:model.defer="company_phone_no"
                                                                        oninput="this.value = extractNumbers(this.value)"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-3 col-span-4">
                                                                <label for="email"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Email
                                                                    address</label>
                                                                <div class="mt-2">
                                                                    <input id="email" name="company_email"
                                                                        type="company_email"
                                                                        wire:model.defer="company_email"
                                                                        autocomplete="email"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-3 col-span-4">
                                                                <label for="website"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Website</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_website"
                                                                        id="company_website"
                                                                        wire:model.defer="company_website"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="col-span-full">
                                                                <label for="company_address"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Street
                                                                    address</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_address"
                                                                        id="company_address"
                                                                        autocomplete="company_address"
                                                                        wire:model.defer="company_address"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-2 sm:col-start-1 col-span-3">
                                                                <label for="company_city"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">City</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_city"
                                                                        id="company_city"
                                                                        autocomplete="address-level2"
                                                                        wire:model.defer="company_city"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-2 col-span-3">
                                                                <label for="company_state"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">State
                                                                    /
                                                                    Province</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="company_state"
                                                                        id="company_state"
                                                                        autocomplete="address-level1"
                                                                        wire:model.defer="company_state"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>

                                                            <div class="sm:col-span-2 col-span-3">
                                                                <label for="postal-code"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">ZIP
                                                                    /
                                                                    Postal code</label>
                                                                <div class="mt-2">
                                                                    <input type="text" name="postal-code"
                                                                        id="postal-code" autocomplete="postal-code"
                                                                        wire:model.defer="company_poscode"
                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                                                                </div>
                                                            </div>


                                                            <div class="sm:col-span-3 col-span-3">
                                                                <label for="company_country"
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
                                                                                            {{ $country }}</p>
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
                                                <button type="button" wire:click="updateCompany"
                                                    class=" inline-flex w-full justify-center rounded-md bg-red-600 px-3
                                                py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3
                                                sm:w-auto">Save</button>
                                                <button type="button"
                                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                                    wire:click="editCompany(false)">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            <div class="border-b border-gray-900/10 border rounded-lg p-4 shadow-lg">
                <div class="hidden md:block">
                    <table class="min-w-full divide-y divide-gray-300">
                        <tbody class="bg-white">
                            <tr>
                                <td class="w-3/12 px-3 py-3.5 align-top">
                                    <div>
                                        @if (!$contact_id)
                                            <div class="space-y-2">
                                                <div
                                                    class="mt-2 relative block w-full rounded-lg border-2 border-dashed border-gray-300 p-12 text-center hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                    <label class="flex flex-col items-center py-4">
                                                        <button type="button" wire:click="showUserList(true)"
                                                            class="flex flex-col items-center text-center mt-2 rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-12 h-12">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            </svg>
                                                            Add User</button>
                                                    </label>
                                                </div>

                                                @if ($showUserList)
                                                    <button type="button" wire:click="showUserList(false)"
                                                        class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Cancel</button>
                                                @endif
                                            </div>
                                        @else
                                            <div>
                                                <h2 class="text-sm font-semibold leading-7 text-gray-900">Bill to</h2>
                                                <p class="text-medium font-semibold  text-gray-900">
                                                    {{ $contact_company_name }} </p>
                                                <p> {{ $contact_name }} </p>

                                                <p class="capitalize">{{ $contact_address }}</p>
                                                <p class="capitalize">{{ $contact_postcode }} {{ $contact_city }}</p>
                                                <p class="capitalize">{{ $contact_state }}
                                                    </p>
                                                <p class="capitalize">{{ $contact_country }}</p>
                                                </p>

                                                <p>{{ $contact_phone_no }}</p>
                                                <p> {{ $contact_email }} </p>
                                            </div>

                                            <div class="space-x-2 space-y-2">
                                                <button type="button" wire:click="editUserList(true)"
                                                    class="mt-2 rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Edit
                                                    User</button>

                                                <button type="button" wire:click="showUserList(true)"
                                                    class="mt-2 rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Choose
                                                    a different customer</button>

                                                @if ($showUserList)
                                                    <button type="button" wire:click="showUserList(false)"
                                                        class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Cancel</button>
                                                @endif
                                            </div>
                                        @endif

                                        @if ($errors->has('contact_id'))
                                            <div class="text-red-500 text-sm">
                                                {{ $errors->first('contact_id') }}</div>
                                        @endif

                                        @if ($showUserList)
                                            <nav class="mt-2 h-60 overflow-y-auto border rounded-md"
                                                aria-label="DirectoryProduct">
                                                <div class="relative">
                                                    <div
                                                        class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                        <input wire:model="searchContact"
                                                            class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                            placeholder="Search Contact" type="search">
                                                    </div>

                                                    <ul role="list" class="divide-y divide-gray-100">
                                                        @foreach ($this->listsForFields['contact'] as $contactType => $contacts)
                                                            <li class="flex justify-between gap-x-4 px-3 py-2">
                                                                <div>
                                                                    <p
                                                                        class="text-lg font-bold leading-6 text-gray-900 capitalize">
                                                                        {{ $contactType }}</p>
                                                                    <!-- <optgroup label="{{ $contactType }}"> -->
                                                                    @forelse ($contacts as $contactId => $contactName)
                                                                        <p wire:click="selectedUser({{ $contactId }})"
                                                                            class="text-sm text-gray-500 capitalize">
                                                                            {{ $contactName }}</p>
                                                                    @empty
                                                                        <p
                                                                            class="text-sm text-gray-500 capitalize italic">
                                                                            No data</p>
                                                                    @endforelse
                                                                    <!-- </optgroup> -->
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                        <li class="flex justify-center py-2">
                                                            <div
                                                                class="bg-blueGray-800 text-white p-1 rounded-lg text-sm">
                                                                <!-- <p class="text-sm font-semibold leading-6 text-gray-900 capitalize">{{ $contactType }}</p> -->
                                                                <!-- <optgroup label="{{ $contactType }}"> -->
                                                                <p wire:click="addUserInvoice(true)">Create a new
                                                                    customer</p>
                                                                <!-- </optgroup> -->
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </nav>
                                        @endif

                                        @if ($addUser)
                                            <div class="relative z-10" aria-labelledby="modal-title" role="dialog"
                                                aria-modal="true">
                                                <div
                                                    class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity">
                                                </div>

                                                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                                    <div
                                                        class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                                        <div
                                                            class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                                            <div
                                                                class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                                                <button type="button"
                                                                    class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                                    wire:click="addUserInvoice(false)">
                                                                    <span class="sr-only">Close</span>
                                                                    <svg class="h-6 w-6" fill="none"
                                                                        viewBox="0 0 24 24" stroke-width="1.5"
                                                                        stroke="currentColor" aria-hidden="true">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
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
                                                                                        class="text-red-500">*</span>
                                                                                    Contact
                                                                                    {{ trans('cruds.contact.fields.type') }}</label>
                                                                                <div class="mt-2">
                                                                                    <select id="contact"
                                                                                        name="contact"
                                                                                        autocomplete="contact-type"
                                                                                        wire:model="customer_type"
                                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:max-w-xs text-sm">
                                                                                        <option value="null"
                                                                                            disabled>
                                                                                            {{ trans('global.pleaseSelect') }}...
                                                                                        </option>
                                                                                        <option value="Customer">
                                                                                            Customer</option>
                                                                                        <option value="Employee">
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
                                                                                    <input type="text"
                                                                                        name="customer_name"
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
                                                                                        <input
                                                                                            wire:model="searchCountry"
                                                                                            x-on:click="isCountryDropdownOpen = !isCountryDropdownOpen"
                                                                                            class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                                            placeholder="Search Country"
                                                                                            type="search">

                                                                                        <div x-show="isCountryDropdownOpen"
                                                                                            class="mt-2 h-60 overflow-y-auto border rounded-md"
                                                                                            aria-label="DirectoryProduct">
                                                                                            <ul role="list"
                                                                                                class="px-3">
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
                                                                <button type="button" wire:click="saveUserInvoice"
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

                                        @if ($editUserList)
                                            <div class="relative z-10" aria-labelledby="modal-title" role="dialog"
                                                aria-modal="true">
                                                <div
                                                    class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity">
                                                </div>

                                                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                                    <div
                                                        class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                                        <div
                                                            class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                                            <div
                                                                class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                                                <button type="button"
                                                                    class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                                    wire:click="editUserList(false)">
                                                                    <span class="sr-only">Close</span>
                                                                    <svg class="h-6 w-6" fill="none"
                                                                        viewBox="0 0 24 24" stroke-width="1.5"
                                                                        stroke="currentColor" aria-hidden="true">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M6 18L18 6M6 6l12 12" />
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            <div>
                                                                <div class="space-y-12">
                                                                    <div class="border-b border-gray-900/10 pb-4">
                                                                        <h2
                                                                            class="text-base font-semibold leading-7 text-gray-900 border-b border-gray-900/10">
                                                                            Edit Customer Details</h2>

                                                                        <div
                                                                            class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                                            <div class="sm:col-span-4">
                                                                                <label for="contact"
                                                                                    class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                                        class="text-red-500">*</span>
                                                                                    Contact
                                                                                    {{ trans('cruds.contact.fields.type') }}</label>
                                                                                <div class="mt-2">
                                                                                    <select id="contact"
                                                                                        name="contact"
                                                                                        autocomplete="contact-type"
                                                                                        wire:model="customer_type"
                                                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:max-w-xs text-sm">
                                                                                        <option value="null"
                                                                                            disabled>
                                                                                            {{ trans('global.pleaseSelect') }}...
                                                                                        </option>
                                                                                        <option value="Customer">
                                                                                            Customer</option>
                                                                                        <option value="Employee">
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
                                                                                    <input type="text"
                                                                                        name="customer_name"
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
                                                                                    class="block text-sm font-medium leading-6 text-gray-900">
                                                                                    Phone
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
                                                                                    class="block text-sm font-medium leading-6 text-gray-900">Email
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
                                                                                        <input
                                                                                            wire:model="searchCountry"
                                                                                            x-on:click="isCountryDropdownOpen = !isCountryDropdownOpen"
                                                                                            class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                                            placeholder="Search Country"
                                                                                            type="search">

                                                                                        <div x-show="isCountryDropdownOpen"
                                                                                            class="mt-2 h-60 overflow-y-auto border rounded-md"
                                                                                            aria-label="DirectoryProduct">
                                                                                            <ul role="list"
                                                                                                class="px-3">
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
                                                                <button type="button" wire:click="updateUserInvoice"
                                                                    class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Save</button>
                                                                <button type="button"
                                                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                                                    wire:click="editUserList(false)">Cancel</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="w-1/12 px-3 py-3.5 align-top">
                                    <div class="">
                                        <div class="mt-2 text-right">
                                            <p class="text-2xl font-medium leading-6 text-gray-900">
                                                {{ $invoice->invoice_number }}</p>
                                        </div>

                                        <div class="mt-4">
                                            <label for="price"
                                                class="block text-sm font-medium leading-6 text-gray-900"><span
                                                    class="text-red-500">*</span> Date</label>
                                            <div class="mt-2">
                                                <input type="date" wire:model="invoice.issue_date"
                                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                            </div>
                                            @if ($errors->has('invoice.issue_date'))
                                                <div class="text-red-500 text-sm">
                                                    {{ $errors->first('invoice.issue_date') }}</div>
                                            @endif
                                        </div>

                                        <div class="mt-2">
                                            <label for="price"
                                                class="block text-sm font-medium leading-6 text-gray-900"><span
                                                    class="text-red-500">*</span> Payment due</label>
                                            <div class="mt-2">
                                                <input type="date" wire:model="invoice.due_date"
                                                    min="{{ $invoice->issue_date }}"
                                                    @if (!$invoice->issue_date) disabled @endif
                                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                            </div>
                                            @if ($errors->has('invoice.due_date'))
                                                <div class="text-red-500 text-sm">
                                                    {{ $errors->first('invoice.due_date') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden block space-y-2">
                    <div class="py-2">
                        <div class="">
                            <div class="mt-2 text-right">
                                <p class="text-2xl font-medium leading-6 text-gray-900">{{ $invoice->invoice_number }}
                                </p>
                            </div>

                            <div class="mt-4">
                                <label for="price" class="block text-sm font-medium leading-6 text-gray-900"><span
                                        class="text-red-500">*</span> Date</label>
                                <div class="mt-2">
                                    <input type="date" wire:model="invoice.issue_date"
                                        class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                </div>
                                @if ($errors->has('invoice.issue_date'))
                                    <div class="text-red-500 text-sm">
                                        {{ $errors->first('invoice.issue_date') }}</div>
                                @endif
                            </div>

                            <div class="mt-2">
                                <label for="price" class="block text-sm font-medium leading-6 text-gray-900"><span
                                        class="text-red-500">*</span> Payment due</label>
                                <div class="mt-2">
                                    <input type="date" wire:model="invoice.due_date"
                                        min="{{ $invoice->issue_date }}"
                                        @if (!$invoice->issue_date) disabled @endif
                                        class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                </div>
                                @if ($errors->has('invoice.due_date'))
                                    <div class="text-red-500 text-sm">
                                        {{ $errors->first('invoice.due_date') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="border-t py-2">
                        <div>
                            @if (!$contact_id)
                                <div class="space-y-2">
                                    <div
                                        class="mt-2 relative block w-full rounded-lg border-2 border-dashed border-gray-300 p-12 text-center hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                        <label class="flex flex-col items-center py-4">
                                            <button type="button" wire:click="showUserList(true)"
                                                class="flex flex-col items-center text-center mt-2 rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-12 h-12">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                Add User</button>
                                        </label>
                                    </div>

                                    @if ($showUserList)
                                        <button type="button" wire:click="showUserList(false)"
                                            class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Cancel</button>
                                    @endif
                                </div>
                            @else
                                <div>
                                    <h2 class="text-xl font-semibold leading-7 text-gray-700">Bill to</h2>
                                    <p class="text-medium font-semibold  text-gray-900"> {{ $contact_company_name }}
                                    </p>
                                    <p> {{ $contact_name }} </p>

                                    <p class="capitalize text-sm">{{ $contact_address }}</p>
                                    <p class="capitalize text-sm">{{ $contact_postcode }} {{ $contact_city }}</p>
                                    <p class="capitalize text-sm">{{ $contact_state }}
                                        </p>
                                    <p class="capitalize text-sm">{{ $contact_country }}</p>
                                    </p>

                                    <p class="text-sm">{{ $contact_phone_no }}</p>
                                    <p class="text-sm"> {{ $contact_email }} </p>
                                </div>

                                <div class="">
                                    <button type="button" wire:click="editUserList(true)"
                                        class="mt-2 rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Edit
                                        User</button>

                                    <button type="button" wire:click="showUserList(true)"
                                        class="mt-2 rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Choose
                                        a different customer</button>

                                    @if ($showUserList)
                                        <button type="button" wire:click="showUserList(false)"
                                            class="inline-flex justify-center rounded-md bg-red-600 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Cancel</button>
                                    @endif
                                    <!-- <button type="button" wire:click="addUserQuotation(true)"
                                            class="mt-2 rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Add New User</button> -->

                                </div>
                            @endif

                            @if ($errors->has('contact_id'))
                                <div class="text-red-500 text-sm">
                                    {{ $errors->first('contact_id') }}</div>
                            @endif

                            @if ($showUserList)
                                <nav class="mt-2 h-60 overflow-y-auto border rounded-md"
                                    aria-label="DirectoryProduct">
                                    <div class="relative">
                                        <div
                                            class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                            <input wire:model="searchContact"
                                                class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                placeholder="Search Contact" type="search">
                                        </div>

                                        <ul role="list" class="divide-y divide-gray-100">
                                            @foreach ($this->listsForFields['contact'] as $contactType => $contacts)
                                                <li class="flex justify-between gap-x-4 px-3 py-2">
                                                    <div>
                                                        <p
                                                            class="text-lg font-bold leading-6 text-gray-900 capitalize">
                                                            {{ $contactType }}</p>
                                                        <!-- <optgroup label="{{ $contactType }}"> -->
                                                        @forelse ($contacts as $contactId => $contactName)
                                                            <p wire:click="selectedUser({{ $contactId }})"
                                                                class="text-sm text-gray-500 capitalize">
                                                                {{ $contactName }}</p>
                                                        @empty
                                                            <p class="text-sm text-gray-500 capitalize italic">No data
                                                            </p>
                                                        @endforelse
                                                        <!-- </optgroup> -->
                                                    </div>
                                                </li>
                                            @endforeach
                                            <li class="flex justify-center py-2">
                                                <div class="bg-blueGray-800 text-white p-1 rounded-lg text-sm">
                                                    <!-- <p class="text-sm font-semibold leading-6 text-gray-900 capitalize">{{ $contactType }}</p> -->
                                                    <!-- <optgroup label="{{ $contactType }}"> -->
                                                    <p wire:click="addUserInvoice(true)">Create a new contact</p>
                                                    <!-- </optgroup> -->
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </nav>
                            @endif

                            @if ($addUser)
                                <div class="relative z-10" aria-labelledby="modal-title" role="dialog"
                                    aria-modal="true">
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
                                                                    @if ($errors->has('customer_type'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_type') }}</div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-3 col-span-3">
                                                                    <label for="customer_company_name"
                                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                            class="text-red-500">*</span> Name</label>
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

                                                                <div class="sm:col-span-3 col-span-3">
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

                                                                <div class="sm:col-span-3 col-span-3">
                                                                    <label for="customer_name"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Person In Charge</label>
                                                                    <div class="mt-2">
                                                                        <input type="text" name="customer_name"
                                                                            id="customer_name"
                                                                            autocomplete="customer_name"
                                                                            wire:model.defer="customer_name"
                                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                    </div>
                                                                    @if ($errors->has('customer_name'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_name') }}</div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-3 col-span-3">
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

                                                                <div class="sm:col-span-4 col-span-4">
                                                                    <label for="customer_company_email"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Email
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

                                                                <div class="sm:col-span-2 sm:col-start-1 col-span-3">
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

                                                                <div class="sm:col-span-2 col-span-3">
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

                                                                <div class="sm:col-span-2 col-span-3">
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

                                                                <div class="sm:col-span-2 col-span-3">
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
                                                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                                        <button type="button" wire:click="saveUserInvoice"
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

                            @if ($editUserList)
                                <div class="relative z-10" aria-labelledby="modal-title" role="dialog"
                                    aria-modal="true">
                                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                        <div
                                            class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                            <div
                                                class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                                <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                                    <button type="button"
                                                        class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                        wire:click="editUserList(false)">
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
                                                                Edit Customer Details</h2>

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
                                                                    @if ($errors->has('customer_type'))
                                                                        <div class="text-red-500 text-sm">
                                                                            {{ $errors->first('customer_type') }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="sm:col-span-2 col-span-3">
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

                                                                <div class="sm:col-span-2 col-span-3">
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

                                                                <div class="sm:col-span-2 col-span-3">
                                                                    <label for="customer_name"
                                                                        class="block text-sm font-medium leading-6 text-gray-900">Person In Charge</label>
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

                                                                <div class="sm:col-span-2 col-span-3">
                                                                    <label for="customer_company_phone_no"
                                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                            class="text-red-500">*</span> Phone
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

                                                                <div class="sm:col-span-4 col-span-4">
                                                                    <label for="customer_company_email"
                                                                        class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                            class="text-red-500">*</span> Email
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

                                                                <div class="sm:col-span-2 sm:col-start-1 col-span-3">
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

                                                                <div class="sm:col-span-2 col-span-3">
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

                                                                <div class="sm:col-span-2 col-span-3">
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

                                                                <div class="sm:col-span-2 col-span-3">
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
                                                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                                        <button type="button" wire:click="updateUserInvoice"
                                                            class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Save</button>
                                                        <button type="button"
                                                            class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                                            wire:click="editUserList(false)">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-8 flow-root">
                    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                            <div>
                                <div class="overflow-hidden">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th scope="col"
                                                    class="w-4/12 pl-4 pr-3 sm:pl-6 py-3.5 text-left text-sm font-semibold text-gray-900 hidden lg:table-cell">
                                                    Item</th>
                                                <th scope="col"
                                                    class="hidden w-2/12 px-1 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                    Account</th>
                                                <th scope="col"
                                                    class="hidden w-1/12 px-1 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                    Quantity</th>
                                                <th scope="col"
                                                    class="hidden w-2/12 px-1 py-3.5 text-center text-sm font-semibold text-gray-900 lg:table-cell">
                                                    Price</th>
                                                <th scope="col"
                                                    class="hidden px-1 py-3.5 text-center text-sm font-semibold text-gray-900 lg:table-cell">
                                                    Amount</th>
                                                <th scope="col"
                                                    class="hidden w-2/12 px-1 py-3.5 text-center text-sm font-semibold text-gray-900 lg:table-cell">
                                                    Discount</th>
                                                <th scope="col"
                                                    class="relative py-3.5 pl-3 pr-4 sm:pr-6 hidden lg:table-cell">
                                                    <span class="sr-only">Edit</span>
                                                </th>
                                            </tr>

                                            <tr class="lg:hidden">
                                                <th scope="col"
                                                    class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Item</th>
                                                <th scope="col"
                                                    class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Details</th>
                                                <th scope="col"
                                                    class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    {{-- <span class="sr-only">Edit</span> --}}</th>
                                                <th scope="col"
                                                    class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    {{-- <span class="sr-only">Edit</span> --}}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white">
                                            @foreach ($listProductArr as $key => $listProduct)
                                                <tr wire:key="{{ $key }}">
                                                    <td
                                                        class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 capitalize align-top">
                                                        {{ $listProduct['name'] }}

                                                        <p class="text-gray-500 py-2 hidden lg:table-cell w-6/12">
                                                            @if ($editingProductData && $editingKey == $key)
                                                                <textarea wire:model="description" rows="15"
                                                                    class="whitespace-nowrap overflow-y-auto w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                                                            @else
                                                                {!! nl2br(e($listProduct['description'])) !!}
                                                            @endif
                                                        </p>
                                                    </td>

                                                    <td colspan="2"
                                                        class="whitespace-nowrap lg:hidden w-full max-w-0 px-1 py-4 text-sm text-gray-500 text-left align-top sm:w-auto sm:max-w-none space-y-2">
                                                        <div class="whitespace-nowrap">
                                                            <span class="text-gray-800 font-medium">Description
                                                                :</span>
                                                            @if ($editingProductData && $editingKey == $key)
                                                                <textarea wire:model="description" rows="8"
                                                                    class="whitespace-nowrap block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                                                            @else
                                                                <div
                                                                    class="whitespace-nowrap h-40 w-full overflow-y-auto rounded-md border p-2">
                                                                    {!! nl2br(e($listProduct['description'])) !!}
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <div>
                                                            <span class="text-gray-800 font-medium">Account :</span>
                                                            @if ($editingProductData && $editingKey == $key)
                                                                <div x-data="{ isOpen: @entangle('isOpenDropdown').defer }"
                                                                    @click.away="isOpen = false">
                                                                    <input wire:model="searchAccount"
                                                                        x-on:click="isOpen = !isOpen"
                                                                        class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                        placeholder="Search Account" type="search">

                                                                    <div x-show="isOpen"
                                                                        class="mt-2 h-60 overflow-y-auto border rounded-md"
                                                                        aria-label="DirectoryAccount">
                                                                        @foreach ($this->listsForFields['account'] as $accountType => $accounts)
                                                                            <div class="relative">
                                                                                <div
                                                                                    class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                                                    <p
                                                                                        class="text-lg font-bold leading-6 text-gray-900 capitalize">
                                                                                        {{ $accountType }}</p>
                                                                                </div>
                                                                                <ul role="list" class="px-3">
                                                                                    @forelse ($accounts as $accountId => $accountName)
                                                                                        <li class="py-1">
                                                                                            <p wire:click="selectedAccount({{ $accountId }}, '{{ $accountName }}'); isOpen = false;"
                                                                                                class="text-sm text-gray-500 capitalize">
                                                                                                {{ $accountName }}
                                                                                            </p>
                                                                                        </li>
                                                                                    @empty
                                                                                        <li
                                                                                            class="text-sm text-gray-500 capitalize">
                                                                                            No data</li>
                                                                                    @endforelse
                                                                                </ul>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            @else
                                                                {{ $listProduct['account_name'] }}
                                                            @endif
                                                        </div>

                                                        <div>
                                                            <span class="text-gray-800 font-medium">Quantity :</span>
                                                            @if ($editingProductData && $editingKey == $key)
                                                                <input wire:model="quantity" type="number"
                                                                    step="1"
                                                                    class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                            @else
                                                                {{ $listProduct['quantity'] }}
                                                            @endif
                                                        </div>

                                                        <div class="whitespace-nowrap ">
                                                            <span class="text-gray-800 font-medium">Price : RM</span>
                                                            @if ($editingProductData && $editingKey == $key)
                                                                <input wire:model="price" type="number"
                                                                    step="0.01"
                                                                    class="whitespace-nowrap  block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                            @else
                                                                {{ number_format($listProduct['price'], 2) }}
                                                            @endif
                                                        </div>

                                                        <div class="whitespace-nowrap ">
                                                            <span class="text-gray-800 font-medium">Amount : RM</span>
                                                            @if ($editingProductData && $editingKey == $key)
                                                                {{ number_format($amount, 2) }}
                                                            @else
                                                                {{ number_format($listProduct['amount'], 2) }}
                                                            @endif
                                                        </div>

                                                        <div class="whitespace-nowrap ">
                                                            <span class="text-gray-800 font-medium">Discount : </span>
                                                            @if ($editingProductData && $editingKey == $key)
                                                                <input wire:model="discount" type="number"
                                                                    step="0.01"
                                                                    class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                            @else
                                                                {{ number_format($listProduct['discount'], 2) }}
                                                            @endif
                                                        </div>
                                                    </td>

                                                    <td
                                                        class="hidden lg:table-cell px-1 py-4 text-sm text-gray-500 text-left align-top">
                                                        @if ($editingProductData && $editingKey == $key)
                                                            <div x-data="{ isOpen: @entangle('isOpenDropdown').defer }"
                                                                @click.away="isOpen = false">
                                                                <input wire:model="searchAccount"
                                                                    x-on:click="isOpen = !isOpen"
                                                                    class="block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                                                    placeholder="Search Account" type="search">

                                                                <div x-show="isOpen"
                                                                    class="mt-2 h-60 overflow-y-auto border rounded-md"
                                                                    aria-label="DirectoryAccount">
                                                                    @foreach ($this->listsForFields['account'] as $accountType => $accounts)
                                                                        <div class="relative">
                                                                            <div
                                                                                class="sticky top-0 z-10 border-y border-b-gray-200 border-t-gray-100 bg-gray-50 px-3 py-2 text-sm font-semibold leading-6 text-gray-900">
                                                                                <p
                                                                                    class="text-lg font-bold leading-6 text-gray-900 capitalize">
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
                                                                                    <li
                                                                                        class="text-sm text-gray-500 capitalize">
                                                                                        No data</li>
                                                                                @endforelse
                                                                            </ul>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @else
                                                            {{ $listProduct['account_name'] }}
                                                        @endif
                                                    </td>


                                                    <td
                                                        class="hidden lg:table-cell px-3 py-4 text-sm text-gray-500 text-left align-top">
                                                        @if ($editingProductData && $editingKey == $key)
                                                            <input wire:model="quantity" type="number"
                                                                step="1"
                                                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @else
                                                            {{ $listProduct['quantity'] }}
                                                        @endif
                                                    </td>

                                                    <td
                                                        class="hidden lg:table-cell px-3 py-4 text-sm text-gray-500 text-center align-top">
                                                        @if ($editingProductData && $editingKey == $key)
                                                            <input wire:model="price" type="number"
                                                                step="0.01"
                                                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @else
                                                            {{ number_format($listProduct['price'], 2) }}
                                                        @endif
                                                    </td>

                                                    <td
                                                        class="hidden lg:table-cell px-3 py-4 text-sm text-gray-500 text-center align-top">
                                                        @if ($editingProductData && $editingKey == $key)
                                                            {{ number_format($amount, 2) }}
                                                        @else
                                                            {{ number_format($listProduct['amount'], 2) }}
                                                        @endif
                                                    </td>

                                                    <td
                                                        class="hidden lg:table-cell px-3 py-4 text-sm text-gray-500 text-center align-top">
                                                        @if ($editingProductData && $editingKey == $key)
                                                            <input wire:model="discount" type="number"
                                                                step="0.01"
                                                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                        @else
                                                            {{ number_format($listProduct['discount'], 2) }}
                                                        @endif
                                                    </td>

                                                    <td
                                                        class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 align-top">

                                                        @if ($editingProductData && $editingKey == $key)
                                                            <button type="button"
                                                                wire:click="updateSelectedRow({{ $key }})"
                                                                class="text-green-700 hover:text-green-700">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    fill="none" viewBox="0 0 24 24"
                                                                    stroke-width="1.5" stroke="currentColor"
                                                                    class="w-5 h-5">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M9 3.75H6.912a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859M12 3v8.25m0 0l-3-3m3 3l3-3" />
                                                                </svg>
                                                            </button>

                                                            <button type="button" wire:click="closeEditProduct"
                                                                class="text-red-600 hover:text-red-600">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    fill="none" viewBox="0 0 24 24"
                                                                    stroke-width="1.5" stroke="currentColor"
                                                                    class="w-6 h-6">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                wire:click="editProductData({{ $key }})"
                                                                class="text-green-700 hover:text-green-700">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" fill="currentColor"
                                                                    class="w-5 h-5">
                                                                    <path
                                                                        d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z" />
                                                                </svg>
                                                            </button>

                                                            <button type="button"
                                                                wire:click="deleteProductData({{ $key }})"
                                                                class="text-red-500 hover:text-red-500">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    fill="none" viewBox="0 0 24 24"
                                                                    stroke-width="1.5" stroke="currentColor"
                                                                    class="w-5 h-5">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                                </svg>
                                                            </button>
                                                        @endif

                                                    </td>
                                                </tr>
                                            @endforeach

                                            <tr>
                                                <td colspan="3"
                                                    class="px-3 py-3.5 text-left text-sm text-gray-900">
                                                    <div class="flex space-x-2 pb-2">
                                                        @if (!$editingProductData)
                                                            <button type="button" wire:click="addProduct(true)"
                                                                class="rounded-md bg-blueGray-800 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Add
                                                                Item</button>

                                                            @if ($showProduct)
                                                                <button type="button"
                                                                    wire:click="addProduct(false)"
                                                                    class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-1 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Cancel</button>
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
                                                                            wire:click="selectedProduct({{ $product->id }})">
                                                                            <div class="w-9/12">
                                                                                <p
                                                                                    class="text-sm font-semibold leading-6 text-gray-900 capitalize">
                                                                                    {{ $product->name }}</p>
                                                                                <p
                                                                                    class="text-xs leading-6 text-gray-500 capitalize">
                                                                                    {{ $product->description }}</p>
                                                                            </div>
                                                                            <p
                                                                                class="whitespace-nowrap mt-1 text-sm leading-5 text-gray-500">
                                                                                RM
                                                                                {{ number_format($product->price) }}
                                                                            </p>
                                                                        </li>
                                                                    @endforeach
                                                                    <li class="flex justify-center py-2"
                                                                        wire:click="addItem(true)">
                                                                        <div
                                                                            class="bg-blueGray-800 text-white px-2 py-1 rounded-lg text-sm font-semibold">
                                                                            <p>Create a new item</p>
                                                                        </div>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </nav>
                                                    @endif
                                                    @if ($addItemProduct)
                                                        <div class="relative z-10" aria-labelledby="modal-title"
                                                            role="dialog" aria-modal="true">
                                                            <div
                                                                class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity">
                                                            </div>

                                                            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                                                <div
                                                                    class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                                                    <div
                                                                        class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                                                                        <div
                                                                            class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                                                            <button type="button"
                                                                                class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                                                wire:click="addItem(false)">
                                                                                <span class="sr-only">Close</span>
                                                                                <svg class="h-6 w-6" fill="none"
                                                                                    viewBox="0 0 24 24"
                                                                                    stroke-width="1.5"
                                                                                    stroke="currentColor"
                                                                                    aria-hidden="true">
                                                                                    <path stroke-linecap="round"
                                                                                        stroke-linejoin="round"
                                                                                        d="M6 18L18 6M6 6l12 12" />
                                                                                </svg>
                                                                            </button>
                                                                        </div>
                                                                        <div>
                                                                            <div class="space-y-12">
                                                                                <div
                                                                                    class="border-b border-gray-900/10 pb-4">
                                                                                    <h2
                                                                                        class="text-base font-semibold leading-7 text-gray-900 border-b border-gray-900/10">
                                                                                        New Product Item Details</h2>

                                                                                    <div
                                                                                        class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4">
                                                                                        <div class="sm:col-span-2">
                                                                                            <label for="item_name"
                                                                                                class="block text-sm font-medium leading-6 text-gray-900">
                                                                                                <span
                                                                                                    class="text-red-500">*</span>
                                                                                                Name </label>
                                                                                            <div class="mt-2">
                                                                                                <input type="text"
                                                                                                    name="item_name"
                                                                                                    id="item_name"
                                                                                                    wire:model.defer="item_name"
                                                                                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                                            </div>
                                                                                            @if ($errors->has('item_name'))
                                                                                                <div
                                                                                                    class="text-red-500 text-sm">
                                                                                                    {{ $errors->first('item_name') }}
                                                                                                </div>
                                                                                            @endif
                                                                                        </div>

                                                                                        <div class="sm:col-span-2">
                                                                                            <label for="item_price"
                                                                                                class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                                                    class="text-red-500">*</span>
                                                                                                Amount</label>
                                                                                            <div class="mt-2">
                                                                                                <input type="number"
                                                                                                    name="item_price"
                                                                                                    id="item_price"
                                                                                                    wire:model="item_price"
                                                                                                    step="0.01"
                                                                                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                                            </div>
                                                                                            @if ($errors->has('item_price'))
                                                                                                <div
                                                                                                    class="text-red-500 text-sm">
                                                                                                    {{ $errors->first('item_price') }}
                                                                                                </div>
                                                                                            @endif
                                                                                        </div>

                                                                                        <div class="sm:col-span-4">
                                                                                            <label
                                                                                                for="item_description"
                                                                                                class="block text-sm font-medium leading-6 text-gray-900"><span
                                                                                                    class="text-red-500">*</span>
                                                                                                Description</label>
                                                                                            <div class="mt-2">
                                                                                                <textarea wire:model.defer="item_description" rows="4"
                                                                                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                                                                                            </div>
                                                                                            @if ($errors->has('item_description'))
                                                                                                <div
                                                                                                    class="text-red-500 text-sm">
                                                                                                    {{ $errors->first('item_description') }}
                                                                                                </div>
                                                                                            @endif
                                                                                        </div>

                                                                                        <div class="sm:col-span-4 ">
                                                                                            <div
                                                                                                class="relative flex gap-x-3">
                                                                                                <div
                                                                                                    class="flex h-6 items-center">
                                                                                                    <input
                                                                                                        class="block rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                                                                                        type="checkbox"
                                                                                                        name="sellthis"
                                                                                                        wire:model="sellthis">
                                                                                                </div>
                                                                                                <div
                                                                                                    class="text-sm leading-6">
                                                                                                    <label
                                                                                                        for="offers"
                                                                                                        class="font-medium text-gray-900">{{ trans('cruds.item.fields.sell_this') }}</label>
                                                                                                    <p
                                                                                                        class="text-xs text-gray-500">
                                                                                                        Allow this
                                                                                                        product or
                                                                                                        service to be
                                                                                                        added to
                                                                                                        Invoices.</p>
                                                                                                </div>
                                                                                            </div>

                                                                                            @if ($sellthis)
                                                                                                <div class="mt-2">
                                                                                                    <select
                                                                                                        id="sellthis"
                                                                                                        name="sellthis"
                                                                                                        autocomplete="sellthis"
                                                                                                        wire:model="item_income_account_id"
                                                                                                        class="block w-full capitalize rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                                                        <option
                                                                                                            value="null"
                                                                                                            disabled>
                                                                                                            {{ trans('global.pleaseSelect') }}...
                                                                                                        </option>
                                                                                                        @foreach ($this->listsForFields['income_account'] as $key => $value)
                                                                                                            <option
                                                                                                                value="{{ $key }}"
                                                                                                                class="capitalize">
                                                                                                                {{ $value }}
                                                                                                            </option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                            @endif

                                                                                            @if ($errors->has('item_income_account_id'))
                                                                                                <div
                                                                                                    class="text-red-500 text-sm">
                                                                                                    {{ $errors->first('item_income_account_id') }}
                                                                                                </div>
                                                                                            @endif
                                                                                        </div>

                                                                                        <div class="sm:col-span-4 ">
                                                                                            <div
                                                                                                class="relative flex gap-x-3">
                                                                                                <div
                                                                                                    class="flex h-6 items-center">
                                                                                                    <input
                                                                                                        class="block rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                                                                                                        type="checkbox"
                                                                                                        name="buythis"
                                                                                                        wire:model="buythis">
                                                                                                </div>
                                                                                                <div
                                                                                                    class="text-sm leading-6">
                                                                                                    <label
                                                                                                        for="offers"
                                                                                                        class="font-medium text-gray-900">{{ trans('cruds.item.fields.buy_this') }}</label>
                                                                                                    <p
                                                                                                        class="text-xs text-gray-500">
                                                                                                        Allow this
                                                                                                        product or
                                                                                                        service to be
                                                                                                        added to Bills.
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>

                                                                                            @if ($buythis)
                                                                                                <div class="mt-2">
                                                                                                    <select
                                                                                                        id="buythis"
                                                                                                        name="buythis"
                                                                                                        autocomplete="buythis"
                                                                                                        wire:model="item_expense_account_id"
                                                                                                        class="block w-full capitalize rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                                                                                        <option
                                                                                                            value="null"
                                                                                                            disabled>
                                                                                                            {{ trans('global.pleaseSelect') }}...
                                                                                                        </option>
                                                                                                        @foreach ($this->listsForFields['expense_account'] as $key => $value)
                                                                                                            <option
                                                                                                                value="{{ $key }}"
                                                                                                                class="capitalize">
                                                                                                                {{ $value }}
                                                                                                            </option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                            @endif

                                                                                            @if ($errors->has('item_expense_account_id'))
                                                                                                <div
                                                                                                    class="text-red-500 text-sm">
                                                                                                    {{ $errors->first('item_expense_account_id') }}
                                                                                                </div>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                                                            <button type="button"
                                                                                wire:click="saveProductItem"
                                                                                class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Save</button>
                                                                            <button type="button"
                                                                                class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                                                                wire:click="addItem(false)">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="5"
                                                    class="hidden px-3 pt-4 text-right text-sm text-gray-500 lg:table-cell">
                                                    Sub Total
                                                </td>
                                                <td colspan="2"
                                                    class="hidden px-3 pt-4 text-left text-sm text-gray-500 lg:table-cell">
                                                    RM {{ number_format($total_price, 2) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="5"
                                                    class="hidden px-3 text-right text-sm text-gray-500 lg:table-cell">
                                                    Discount Given
                                                </td>
                                                <td colspan="2"
                                                    class="hidden px-3 text-left text-sm text-gray-500 lg:table-cell">
                                                    RM {{ number_format($total_discount, 2) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="5"
                                                    class="hidden px-3 pb-4 text-right text-sm font-semibold text-gray-900 lg:table-cell">
                                                    TOTAL
                                                </td>
                                                <td
                                                    class="hidden px-3 pb-4 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                    RM {{ number_format($total_amount, 2) }}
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
                                                <td
                                                    class="md:hidden border-t p-2 text-sm text-gray-500 align-top whitespace-nowrap ">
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
                                                    RM {{ number_format($total_amount, 2) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                @if ($errors->has('total_amount'))
                                    <div class="text-red-500 text-sm">
                                        {{ $errors->first('total_amount') }}</div>
                                @endif

                                @if ($errors->has('listProductArr'))
                                    <div class="text-red-500 text-sm">
                                        {{ $errors->first('listProductArr') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t py-2">
                    <label for="price" class="block text-sm font-medium leading-6 text-gray-900">Notes /
                        Terms</label>
                    <div class="mt-2">
                        <textarea wire:model="invoice.description" rows="4" maxlength="500"
                            placeholder="Enter notes or terms of service that are visible to your customer"
                            class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                    </div>
                </div>
            </div>

            {{-- <div class=" border-gray-900/10 pb-2 border rounded-lg p-4 ">
                <div class="border-b">
                    <h2 class="text-sm font-semibold leading-7 text-gray-900">Footer</h2>
                </div>

                <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="col-span-full border-b">
                        <div class="">

                            <div class="mt-2">
                                <textarea wire:model="invoice.remarks" rows="4"
                                    placeholder="Enter a footer for this estimate (e.g. tax information, thank you note)"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-2">
            {{-- <button type="button" wire:click="saveDraft"
                class="rounded-md border border-blueGray-800 text-blueGray-800 px-3 py-2 text-sm font-semiboldshadow-sm hover:bg-blueGray-800 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Preview</button> --}}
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