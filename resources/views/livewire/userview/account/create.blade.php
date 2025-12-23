<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Create Chart of Account</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span
                                class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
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
                        @if($errors->has('account.account_type_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('account.account_type_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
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
                        @if($errors->has('account.type_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('account.type_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" autocomplete="name" wire:model.defer="account.name"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('account.name'))
                            <div class="text-red-500 text-sm">{{ $errors->first('account.name') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                        <div class="mt-2">
                            <textarea name="description" id="description" wire:model.defer="account.description" rows="4" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm"></textarea>
                        </div>
                        @if($errors->has('account.description'))
                            <div class="text-red-500 text-sm">{{ $errors->first('account.description') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4 ">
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

                        @if($errors->has('account.parent_account_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('account.parent_account_id') }}</div>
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
</div>
