<form wire:submit.prevent="submit" class="pt-3">
    <div class="space-y-12">
        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">User Information</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">User Details</p>
            </div>

            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="sm:col-span-3">
                <label for="name" class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.user.fields.name') }}</label>
                <div class="mt-2">
                    <input type="text" name="name" id="name" wire:model.defer="user.name" autocomplete="given-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                </div>
                @if($errors->has('user.name'))
                    <div class="text-red-500 text-sm">{{ $errors->first('user.name') }}</div>
                @endif
                </div>

                <div class="sm:col-span-4">
                <label for="email" class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.user.fields.email') }}</label>
                <div class="mt-2">
                    <input type="email" name="email" id="email" wire:model.defer="user.email" autocomplete="email" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                </div>
                @if($errors->has('user.email'))
                    <div class="text-red-500 text-sm">{{ $errors->first('user.email') }}</div>
                @endif
                </div>

                <div class="sm:col-span-4">
                <label for="password" class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.user.fields.password') }}</label>
                <div class="mt-2">
                    <input type="password" name="password" id="password" wire:model.defer="password" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                </div>
                @if($errors->has('password'))
                    <div class="text-red-500 text-sm">{{ $errors->first('password') }}</div>
                @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Company Information</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Company Details</p>
            </div>
            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="sm:col-span-3">
                    <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Company Name</label>
                    <div class="mt-2">
                        <input type="text" name="name" id="name" wire:model.defer="company.name"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.name'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.name') }}</div>
                    @endif
                </div>

                <div class="sm:col-span-3">
                    <label for="registration_no" class="block text-sm font-medium leading-6 text-gray-900">SSM
                        Number</label>
                    <div class="mt-2">
                        <input type="text" name="registration_no" id="registration_no"
                            wire:model.defer="company.registration_no"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.registration_no'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.registration_no') }}</div>
                    @endif
                </div>

                <div class="sm:col-span-3">
                    <label for="phone_no" class="block text-sm font-medium leading-6 text-gray-900">Phone Number</label>
                    <div class="mt-2">
                        <input type="number" name="phone_no" id="phone_no" wire:model.defer="company.phone_no"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.phone_no'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.phone_no') }}</div>
                    @endif
                </div>

                    <div class="sm:col-span-3">
                    <label for="website" class="block text-sm font-medium leading-6 text-gray-900">Website</label>
                    <div class="mt-2">
                        <input type="text" name="website" id="website"  wire:model.defer="company.website"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.website'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.website') }}</div>
                    @endif
                </div>

                <div class="sm:col-span-3">
                    <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email
                        address</label>
                    <div class="mt-2">
                        <input id="email" name="email" type="text" autocomplete="email" wire:model.defer="company.email"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.email'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.email') }}</div>
                    @endif
                </div>

                <div class="sm:col-span-full col-span-full">
                    <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Country</label>
                    <div class="mt-2">
                        <select id="country" name="country" autocomplete="country-name" wire:model.defer="company.country"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                            <option>United States</option>
                            <option>Canada</option>
                            <option>Mexico</option>
                        </select>
                    </div>
                    @if($errors->has('company.country'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.country') }}</div>
                    @endif
                </div>

                <div class="col-span-full">
                    <label for="address" class="block text-sm font-medium leading-6 text-gray-900">Street
                        address</label>
                    <div class="mt-2">
                        <input type="text" name="address" id="address" autocomplete="address" wire:model.defer="company.address"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.address'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.address') }}</div>
                    @endif
                </div>

                <div class="sm:col-span-2 sm:col-start-1">
                    <label for="city" class="block text-sm font-medium leading-6 text-gray-900">City</label>
                    <div class="mt-2">
                        <input type="text" name="city" id="city" autocomplete="city" wire:model.defer="company.city"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.city'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.city') }}</div>
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <label for="state" class="block text-sm font-medium leading-6 text-gray-900">State /
                        Province</label>
                    <div class="mt-2">
                        <input type="text" name="state" id="state" autocomplete="state"  wire:model.defer="company.state"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.state'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.state') }}</div>
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <label for="poscode" class="block text-sm font-medium leading-6 text-gray-900">ZIP /
                        Postal code</label>
                    <div class="mt-2">
                        <input type="number" name="poscode" id="poscode" autocomplete="poscode" wire:model.defer="company.poscode" step="1"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @if($errors->has('company.poscode'))
                        <div class="text-red-500 text-sm">{{ $errors->first('company.poscode') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

  <div class="mt-6 flex items-center justify-end gap-4">
    <a href="{{ route('admin.users.index') }}" class="rounded-md border border-blueGray-800 px-3 py-2 text-sm font-semibold text-blueGray-800 shadow-sm">
        {{ trans('global.cancel') }}
    </a>
    <button type="submit" class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-600">Save</button>
  </div>
</form>
