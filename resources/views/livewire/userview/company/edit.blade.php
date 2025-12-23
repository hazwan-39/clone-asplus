<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-12">
            <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Company Profile</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">This information will be
                        displayed publicly so be careful what you share.</p>
                </div>

                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Company
                            Name</label>
                        <div class="mt-2">
                            <input type="text" name="company_name" id="company_name" wire:model.defer="company.name"
                                class="uppercase block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.name'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.name') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="registration_no" class="block text-sm font-medium leading-6 text-gray-900">SSM
                            Number</label>
                        <div class="mt-2">
                            <input type="text" name="registration_no" id="registration_no"
                                wire:model.defer="company.registration_no"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.registration_no'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.registration_no') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="phone_no" class="block text-sm font-medium leading-6 text-gray-900">Phone
                            Number</label>
                        <div class="mt-2">
                            <input type="tel" name="company_phone_no" id="company_phone_no" autocomplete="phone_no"
                                wire:model.defer="company.phone_no" oninput="this.value = extractNumbers(this.value)"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('company.phone_no'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.phone_no') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email
                            address</label>
                        <div class="mt-2">
                            <input id="email" name="company_email" type="text"
                                wire:model.defer="company.email" autocomplete="email"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.email'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.email') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="company_industry_id"
                            class="block text-sm font-medium leading-6 text-gray-900">Industry</label>
                        <div class="mt-2">
                            <select name="company_industry_id" id="company_industry_id"
                                wire:model="industry_id"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                <option value="">Select Industry</option>
                                @foreach ($this->listsForFields['industries'] as $key => $country)
                                    <option value="{{ $key }}">{{ $country }}</option>
                                @endforeach
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        @if ($errors->has('industry_id'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('industry_id') }}
                            </div>
                        @endif
                    </div>

                    @if($industry_id == 'Others')
                    <div class="sm:col-span-3">
                        <label for="Other Industry" class="block text-sm font-medium leading-6 text-gray-900">Other Industry</label>
                        <div class="mt-2">
                            <input type="text" name="industry_name" id="industry_name"
                                wire:model="industry_name"
                                class="block capitalize w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('industry_name'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('industry_name') }}
                            </div>
                        @endif
                    </div>
                    @endif

                    <div class="sm:col-span-3">
                        <label for="website" class="block text-sm font-medium leading-6 text-gray-900">Website</label>
                        <div class="mt-2">
                            <input type="text" name="company_website" id="company_website"
                                wire:model.defer="company.website"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.website'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.website') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="website" class="block text-sm font-medium leading-6 text-gray-900">Financial Year End</label>
                        <div class="mt-2">
                            <select id="company.financial_end" name="company.financial_end" autocomplete="company.financial_end" wire:model="financial_end"
                                class="block w-full capitalize rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                @foreach ($this->listsForFields['monthly'] as $month)
                                    <option value="{{ $month }}">{{ $month }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if ($errors->has('financial_end'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('financial_end') }}
                            </div>
                        @endif
                    </div>

                    <div class="col-span-full">
                        <label for="company_address" class="block text-sm font-medium leading-6 text-gray-900">Street
                            address</label>
                        <div class="mt-2">
                            <input type="text" name="company_address" id="company_address"
                                autocomplete="company_address" wire:model.defer="company.address"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.address'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.address') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-2 sm:col-start-1">
                        <label for="company_city" class="block text-sm font-medium leading-6 text-gray-900">City</label>
                        <div class="mt-2">
                            <input type="text" name="company_city" id="company_city" autocomplete="address-level2"
                                wire:model.defer="company.city"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.city'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.city') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="company_state" class="block text-sm font-medium leading-6 text-gray-900">State
                            /
                            Province</label>
                        <div class="mt-2">
                            <input type="text" name="company_state" id="company_state"
                                autocomplete="address-level1" wire:model.defer="company.state"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.state'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.state') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="postal-code" class="block text-sm font-medium leading-6 text-gray-900">ZIP
                            /
                            Postal code</label>
                        <div class="mt-2">
                            <input type="text" name="postal-code" id="postal-code" autocomplete="postal-code"
                                wire:model.defer="company.poscode"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.poscode'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.poscode') }}
                            </div>
                        @endif
                    </div>


                    <div class="sm:col-span-3">
                        <label for="company_country"
                            class="block text-sm font-medium leading-6 text-gray-900">Country</label>
                        <div class="mt-2">
                            <div x-data="{ isCountryDropdownOpen: @entangle('isCountryDropdownOpen').defer }" @click.away="isCountryDropdownOpen = false">
                                <input wire:model="searchCountry"
                                    x-on:click="isCountryDropdownOpen = !isCountryDropdownOpen"
                                    class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                    placeholder="Search Country" type="search">

                                <div x-show="isCountryDropdownOpen"
                                    class="mt-2 h-60 overflow-y-auto border rounded-md" aria-label="DirectoryProduct">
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
                        @if ($errors->has('company.country'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.country') }}
                            </div>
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
