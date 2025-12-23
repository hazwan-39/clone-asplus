<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-4">
            <div class="border-b border-gray-900/10 pb-10">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Create Cash & Bank Account</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span
                                class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="account_holder_name"
                            class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Bank Name</label>
                        <div class="mt-2">
                            <div x-data="{ isBankDropdownOpen: @entangle('isBankDropdownOpen').defer }" @click.away="isBankDropdownOpen = false">
                                <input wire:model="searchBank" x-on:click="isBankDropdownOpen = !isBankDropdownOpen"
                                    class="capitalize block w-full rounded-md border-0 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm "
                                    placeholder="Search Contact" type="search">

                                <div x-show="isBankDropdownOpen" class="mt-2 h-60 overflow-y-auto border rounded-md" aria-label="DirectoryProduct">
                                    <ul role="list" class="px-3">
                                        @forelse ($this->bankList as $key => $bank)
                                            <li class="py-1">
                                                <p wire:click="selectedBank({{ $key }}, '{{ $bank }}'); isBankDropdownOpen = false;"
                                                    class="text-sm text-gray-500 capitalize">{{ $bank }}</p>
                                            </li>
                                        @empty
                                            <li class="text-sm text-gray-500 capitalize">No data</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @if($errors->has('bankAccount.bank_id'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('bankAccount.bank_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="account_number" class="block text-sm font-medium leading-6 text-gray-900"> Account Number</label>
                        <div class="mt-2">
                            <input type="text" name="account_number" id="account_number"
                                autocomplete="account_number" wire:model.defer="bankAccount.account_number"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('bankAccount.account_number'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('bankAccount.account_number') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="bank_name"
                            class="block text-sm font-medium leading-6 text-gray-900"><span
                                class="text-red-500">*</span> Account Name</label>
                        <div class="mt-2">
                            <input type="text" name="account_holder_name" id="account_holder_name"
                                autocomplete="account_holder_name" wire:model.defer="bankAccount.account_holder_name"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('bankAccount.account_holder_name'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('bankAccount.account_holder_name') }}</div>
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