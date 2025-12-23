<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-4">
            <div class="border-b border-gray-900/10 pb-10">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Create {{ trans('cruds.item.title_singular') }}</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span
                                class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="name"
                            class="block text-sm font-medium leading-6 text-gray-900"> <span
                                class="text-red-500">*</span> Name </label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" wire:model.defer="item.name"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('item.name'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('item.name') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="price" class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Amount</label>
                        <div class="mt-2">
                            <input type="number" name="item.price" id="item.price" wire:model="item.price"
                                step="0.01"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('item.price'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('item.price') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="description"
                            class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Description</label>
                        <div class="mt-2">
                            <textarea wire:model.defer="item.description" rows="4"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"></textarea>
                        </div>
                        @if($errors->has('item.description'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('item.description') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4 ">
                        <div class="relative flex gap-x-3">
                            <div class="flex h-6 items-center">
                                <input class="block rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm" type="checkbox" name="sellthis" wire:model="sellthis">
                            </div>
                            <div class="text-sm leading-6">
                                <label for="offers" class="font-medium text-gray-900">{{ trans('cruds.item.fields.sell_this') }}</label>
                                <p class="text-xs text-gray-500">Allow this product or service to be added to Invoices.</p>
                            </div>
                        </div>

                        @if($sellthis)
                            <div class="mt-2">
                                <select id="sellthis" name="sellthis" autocomplete="sellthis" wire:model="item.income_account_id"
                                    class="block w-full capitalize rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                    <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                                    {{-- <optgroup label="{{ $accounttype->name ?? ''}}"> --}}
                                        @foreach($this->listsForFields['income_account'] as $key => $value)
                                            <option value="{{ $key }}" class="capitalize">{{ $value }}</option>
                                        @endforeach
                                    {{-- </optgroup> --}}
                                </select>
                            </div>
                        @endif

                        @if($errors->has('item.income_account_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('item.income_account_id') }}</div>
                        @endif
                    </div>  

                    <div class="sm:col-span-4 ">
                        <div class="relative flex gap-x-3">
                            <div class="flex h-6 items-center">
                            <input class="block rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm" type="checkbox" name="buythis" wire:model="buythis">
                            </div>
                            <div class="text-sm leading-6">
                                <label for="offers" class="font-medium text-gray-900">{{ trans('cruds.item.fields.buy_this') }}</label>
                                <p class="text-xs text-gray-500">Allow this product or service to be added to Bills.</p>
                            </div>
                        </div>

                        @if($buythis)
                            <div class="mt-2">
                                <select id="buythis" name="buythis" autocomplete="buythis" wire:model="item.expense_account_id"
                                    class="block w-full capitalize rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                                    <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                                    {{-- <optgroup label="{{ $accounttype->name ?? ''}}"> --}}
                                        @foreach($this->listsForFields['expense_account'] as $key => $value)
                                            <option value="{{ $key }}" class="capitalize">{{ $value }}</option>
                                        @endforeach
                                    {{-- </optgroup> --}}
                                </select>
                            </div>
                        @endif
                        
                        @if($errors->has('item.expense_account_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('item.expense_account_id') }}</div>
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