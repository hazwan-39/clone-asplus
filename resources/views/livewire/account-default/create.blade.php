<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Create Chart of Account</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span
                                class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Account Type</label>
                        <div class="mt-2">
                            <select id="account_type_id" name="account_type_id" autocomplete="account_type_id" wire:model="accountDefault.account_type_id" 
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                                <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                                @foreach($this->listsForFields['account_type'] as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($errors->has('accountDefault.account_type_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountDefault.account_type_id') }}</div>
                        @endif
                    </div>

                    {{-- @if($account['account_type_id']) --}}
                    <div class="sm:col-span-2">
                        <label for="type" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Detail Type</label>
                        <div class="mt-2">
                            <select id="type" name="type" autocomplete="type" wire:model="accountDefault.type_id"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                                <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                                @foreach($this->listsForFields['type'] as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($errors->has('accountDefault.type_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountDefault.type_id') }}</div>
                        @endif
                    </div>
                    {{-- @endif --}}

                    <div class="sm:col-span-2">
                        <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Code</label>
                        <div class="mt-2">
                            <input type="text" name="code" id="code" autocomplete="code" wire:model.defer="accountDefault.code"
                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                        </div>
                        @if($errors->has('accountDefault.code'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountDefault.code') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" autocomplete="name" wire:model.defer="accountDefault.name"
                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                        </div>
                        @if($errors->has('accountDefault.name'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountDefault.name') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                        <div class="mt-2">
                            <textarea name="description" id="description" wire:model.defer="accountDefault.description" rows="4" class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6"></textarea>
                        </div>
                        @if($errors->has('accountDefault.description'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountDefault.description') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4 ">
                        <div class="flex mt-2 items-center space-x-4">
                            <input class="block rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6" type="checkbox" name="subaccount" wire:model="subaccount">
                            <label class="block text-sm font-medium leading-6 text-gray-900" for="subaccount">Is sub-account</label>
                        </div>

                        @if($subaccount)
                            <div class="mt-2">
                                <select id="parent_account_id" name="parent_account_id" autocomplete="parent_account_id" wire:model="accountDefault.parent_account_id"
                                    class="block w-full capitalize rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                                    <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                                    <optgroup label="{{ $accounttype->name ?? ''}}">
                                        @foreach($this->listsForFields['parent_account'] as $key => $value)
                                            <option value="{{ $key }}" class="capitalize">{{ $value }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                        @endif
                        
                        @if($errors->has('accountDefault.parent_account_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountDefault.parent_account_id') }}</div>
                        @endif
                    </div>                                        
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="{{ route('admin.account-defaults.index') }}" class="rounded-md border border-blueGray-800 px-3 py-2 text-sm font-semibold text-blueGray-800 shadow-sm">
                {{ trans('global.cancel') }}
            </a>
            <button type="submit"
                class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Save</button>
        </div>
    </form>
</div>