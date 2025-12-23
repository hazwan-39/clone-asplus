<form wire:submit.prevent="submit" class="pt-3">
    <div class="space-y-12">
        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Package Type</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Package Details</p>
            </div>

            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">

               <div class="sm:col-span-full col-span-full">
                    <label for="subscription_type" class="block text-sm font-medium leading-6 text-gray-900">Subscription Type</label>
                    <div class="flex gap-x-2">
                        <label class="inline-flex items-center text-sm">
                            <input type="radio" name="subscription_type" value="paid" wire:model="subscription_type">
                            <span class="ml-2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 text-sm leading-6">Paid</span>
                        </label>

                        <label class="inline-flex items-center mr-4 text-sm">
                            <input type="radio" name="subscription_type" value="free" wire:model="subscription_type">
                            <span class="ml-2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 text-sm leading-6">Free</span>
                        </label>
                    </div>
                    @error('subscription_type')
                        <p class="text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-4">
                    <label for="name"
                        class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.package.title_singular') }}
                        {{ trans('cruds.package.fields.name') }}</label>
                    <div class="mt-2">
                        <input type="text" name="name" id="name" wire:model.defer="package.name"
                            autocomplete="given-name"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 text-sm">
                    </div>
                    @if($errors->has('package.name'))
                        <div class="text-red-500 text-sm">{{ $errors->first('package.name') }}
                        </div>
                    @endif
                </div>

                <div class="sm:col-span-3">
                    <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Max Employee</label>
                    <div class="mt-2">
                        <input type="number" wire:model="package.max_employee"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 text-sm">
                    </div>
                    @if($errors->has('package.max_employee'))
                        <div class="text-red-500 text-sm">{{ $errors->first('package.max_employee') }}
                        </div>
                    @endif
                </div>

                <div class="sm:col-span-3">
                    <label for="sort" class="block text-sm font-medium leading-6 text-gray-900">Position</label>
                    <div class="mt-2">
                        <input type="number" wire:model="package.sort"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 text-sm">
                    </div>
                    @if($errors->has('package.sort'))
                        <div class="text-red-500 text-sm">{{ $errors->first('package.sort') }}
                        </div>
                    @endif
                </div>

                <div class="sm:col-span-3">
                    <label for="storage_size" class="block text-sm font-medium leading-6 text-gray-900">Max Storage
                        Size</label>
                    <div class="mt-2">
                        <input type="number" wire:model="package.storage_size"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 text-sm">
                    </div>
                    @if($errors->has('package.storage_size'))
                        <div class="text-red-500 text-sm">{{ $errors->first('package.storage_size') }}</div>
                    @endif
                </div>

                <div class="sm:col-span-3">
                    <label for="storage_unit"
                        class="block text-sm font-medium leading-6 text-gray-900">Storage Unit</label>
                    <div class="mt-2">
                         <select id="storage_unit" name="storage_unit" autocomplete="storage_unit"
                             wire:model="package.storage_unit"
                             class="font-medium uppercase block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                             <option value="null" disabled>{{ trans('global.pleaseSelect') }}...
                             </option>
                             <option value="mb">mb</option>
                             <option value="gb">gb</option>
                         </select>
                    </div>
                    @if($errors->has('package.storage_unit'))
                        <div class="text-red-500 text-sm">{{ $errors->first('package.storage_unit') }}</div>
                    @endif
                </div>
            </div>
        </div>

        @if($subscription_type == 'paid')
            <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Payment Plan</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Payment Details</p>
                </div>
                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-3">
                        <label for="price" class="block text-sm font-medium leading-6 text-gray-900">Monthly Price</label>
                        <div class="mt-2">
                            <input type="number" name="package.price" id="package.price" wire:model="package.price"
                                    step="0.01"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                        @if($errors->has('package.price'))
                            <div class="text-red-500 text-sm">{{ $errors->first('package.price') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="annual_price" class="block text-sm font-medium leading-6 text-gray-900">Annual Price</label>
                        <div class="mt-2">
                            <input type="number" name="package.annual_price" id="package.annual_price" wire:model="package.annual_price"
                                    step="0.01"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                        @if($errors->has('package.annual_price'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('package.annual_price') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-full col-span-full">
                        <label class="inline-flex items-center">
                            <input type="checkbox" class="form-checkbox text-indigo-600" wire:model="discount">
                            <span class="ml-2">Have Discount ? </span>
                        </label>
                    </div>

                    @if ($discount)

                    <div class="sm:col-span-3">
                        <label for="price_discount" class="block text-sm font-medium leading-6 text-gray-900">Monthly Price After Discount</label>
                        <div class="mt-2">
                            <input type="number" name="package.price_discount" id="package.price_discount" wire:model="package.price_discount"
                                    step="0.01"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                        @if($errors->has('package.price_discount'))
                            <div class="text-red-500 text-sm">{{ $errors->first('package.price_discount') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="annual_price_discount" class="block text-sm font-medium leading-6 text-gray-900">Annual Price After Discount</label>
                        <div class="mt-2">
                            <input type="number" name="package.annual_price_discount" id="package.annual_price_discount" wire:model="package.annual_price_discount"
                                    step="0.01"
                                    class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                            </div>
                        @if($errors->has('package.annual_price_discount'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('package.annual_price_discount') }}</div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Module Package</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Module Details</p>

            @if($errors->has('selectedModules'))
                    <div class="text-red-500 text-sm">
                        {{ $errors->first('selectedModules') }}</div>
                @endif
            </div>
           <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-3 md:col-span-2">
                @foreach ($this->listsForFields['modules'] as $key => $value)
                    <label class="inline-flex items-center text-sm">
                        <input type="checkbox" class="form-checkbox text-indigo-600" wire:model="selectedModules.{{ $key }}">
                        <span class="ml-2">{{ $value }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-4">
        <a href="{{ route('admin.packages.index') }}"
            class="rounded-md border border-blueGray-800 px-3 py-2 text-sm font-semibold text-blueGray-800 shadow-sm">
            {{ trans('global.cancel') }}
        </a>
        <button type="submit"
            class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-600">Save</button>
    </div>
</form>
