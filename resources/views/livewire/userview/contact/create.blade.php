<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Edit Contact {{ $type }}</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share.</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    {{-- <div class="sm:col-span-4">
                        <label for="contact" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Contact {{ trans('cruds.contact.fields.type') }}</label>
                        <div class="mt-2">
                            <select id="contact" name="contact" autocomplete="contact-type" wire:model="contact.type"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:max-w-xs text-sm">
                                <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                                @foreach ($this->listsForFields['type'] as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if ($errors->has('contact.type'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.type') }}</div>
                        @endif
                    </div> --}}



                    @if ($type == 'Employee')
                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">
                            <span class="text-red-500">*</span> Full Name
                        </label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" autocomplete="name"
                                wire:model.defer="contact.name"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.name'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.name') }}</div>
                        @endif
                    </div>
                    @endif

                    <div class="sm:col-span-3">
                        <label for="company_name" class="block text-sm font-medium leading-6 text-gray-900">
                            @if ($type !== 'Employee')<span class="text-red-500">*</span>@endif
                            {{ $type == 'Employee' ? 'Job Title' : 'Name' }}</label>
                        <div class="mt-2">
                            <input type="text" name="company_name" id="company_name" autocomplete="company_name"
                                wire:model.defer="contact.company_name"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.company_name'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.company_name') }}</div>
                        @endif
                    </div>

                    @if ($type !== 'Employee')
                        <div class="sm:col-span-3">
                            <label for="registration-no"
                                class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.contact.fields.registration_no') }}</label>
                            <div class="mt-2">
                                <input type="text" name="registration-no" id="registration-no"
                                    autocomplete="registeration-no" wire:model.defer="contact.registration_no"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                            @if ($errors->has('contact.registration_no'))
                                <div class="text-red-500 text-sm">{{ $errors->first('contact.registration_no') }}</div>
                            @endif
                        </div>
                    @else
                        <div class="sm:col-span-3">
                            <label for="department" class="block text-sm font-medium leading-6 text-gray-900">
                                Department</label>
                            <div class="mt-2">
                                <input type="text" name="department" id="department" autocomplete="departmento"
                                    wire:model.defer="contact.department"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                            @if ($errors->has('contact.department'))
                                <div class="text-red-500 text-sm">{{ $errors->first('contact.department') }}</div>
                            @endif
                        </div>
                    @endif

                    @if ($type == 'Employee')
                        <div class="sm:col-span-3">
                            <label for="employee_id" class="block text-sm font-medium leading-6 text-gray-900">
                                Employee ID </label>
                            <div class="mt-2">
                                <input type="text" name="employee_id" id="employee_id" autocomplete="employee_id"
                                    wire:model.defer="contact.employee_id"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                            @if ($errors->has('contact.employee_id'))
                                <div class="text-red-500 text-sm">{{ $errors->first('contact.employee_id') }}</div>
                            @endif
                        </div>
                    @else

                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">
                            @if ($type == 'Other')
                                Connection
                            @elseif ($type == 'Employee')
                                <span class="text-red-500">*</span> Full Name
                            @else
                                Person In Charge
                            @endif
                        </label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" autocomplete="name"
                                wire:model.defer="contact.name"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.name'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.name') }}</div>
                        @endif
                    </div>
                    @endif

                    <div class="sm:col-span-3">
                        <label for="phone_no" class="block text-sm font-medium leading-6 text-gray-900">
                            Phone Number</label>
                        <div class="mt-2">
                            <input type="tel" name="phone_no" id="phone_no" autocomplete="phone_no"
                                wire:model.defer="contact.phone_no" oninput="this.value = extractNumbers(this.value)"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.phone_no'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.phone_no') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="email" class="block text-sm font-medium leading-6 text-gray-900">
                            Email
                            address</label>
                        <div class="mt-2">
                            <input id="email" name="email" type="email" autocomplete="email"
                                wire:model.defer="contact.email"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.email'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.email') }}</div>
                        @endif
                    </div>

                    <div class="col-span-full">
                        <label for="address" class="block text-sm font-medium leading-6 text-gray-900">Street
                            address</label>
                        <div class="mt-2">
                            <input type="text" name="address" id="address" autocomplete="address"
                                wire:model.defer="contact.address"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.address'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.address') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2 sm:col-start-1">
                        <label for="city" class="block text-sm font-medium leading-6 text-gray-900">City</label>
                        <div class="mt-2">
                            <input type="text" name="city" id="city" autocomplete="city"
                                wire:model.defer="contact.city"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.city'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.city') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="region" class="block text-sm font-medium leading-6 text-gray-900">State </label>
                        <div class="mt-2">
                            <input type="text" name="region" id="region" autocomplete="state"
                                wire:model.defer="contact.state"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.state'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.state') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="postal-code" class="block text-sm font-medium leading-6 text-gray-900">ZIP /
                            Postal
                            code</label>
                        <div class="mt-2">
                            <input type="number" name="postal-code" id="postal-code" autocomplete="postal-code"
                                wire:model.defer="contact.postcode" step="1"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('contact.postcode'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.postcode') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="country"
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
                        @if ($errors->has('contact.country'))
                            <div class="text-red-500 text-sm">{{ $errors->first('contact.country') }}</div>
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
