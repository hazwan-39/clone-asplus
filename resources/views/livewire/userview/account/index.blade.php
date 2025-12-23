<div class="-mx-4 mt-4 sm:-mx-0">
    <div class="space-y-4 pb-4">
        <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-3">
            <div class="">
                <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"> Search :</label>
                <div class="mt-2">
                    <div class="relative text-gray-400 focus-within:text-gray-600">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input wire:model="search"
                            class="block w-full rounded-md border-0 pl-10 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm"
                            placeholder="Search" type="search">
                    </div>
                </div>
            </div>

            <div class="">
                <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"> Type </label>
                <div class="mt-2">
                    <select id="account_type_id" name="account_type_id" autocomplete="account_type_id" wire:model="type"
                        class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                        @foreach ($this->listsForFields['account_type'] as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="">
                <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"> Detail Type
                </label>
                <div class="mt-2">
                    <select id="type" name="type" autocomplete="type" wire:model="detail_type"
                        class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                        @foreach ($this->listsForFields['type'] as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button wire:click="resetSearch" type="button"
                class="rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Reset</button>
        </div>
    </div>

    <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-blueGray-100">
            <tr>
                {{-- <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Code</th> --}}
                <th scope="col" class="w-6/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Name
                    Account</th>
                <th scope="col"
                    class="w-3/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell"> Type
                </th>
                <th scope="col"
                    class="w-3/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                    Detail Type</th>
                <th scope="col" class="w-2/12 relative py-3.5 pl-3 pr-4 sm:pr-0">
                    <span class="sr-only">Edit</span>
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @forelse($accounts as $account)
                <!-- Display Parent Account -->
                @if ($account->isParentAccount() && !$search)
                    <!-- Display Parent Account -->
                    <tr class="bg-gray-50">
                        {{-- <td class="px-3 py-4 text-sm text-gray-500 align-top">{{ $account->code }}</td> --}}
                        <td
                            class="w-full max-w-0 py-4 px-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top">
                            {{ $account->name ?? '-' }}
                            <dl class="font-normal lg:hidden">
                                <dt class="sr-only">type</dt>
                                <dd class="mt-1 truncate text-gray-700">Type : {{ $account->accountType->name ?? '' }}
                                </dd>
                                <dt class="sr-only sm:hidden">detail type</dt>
                                <dd class="mt-1 truncate text-gray-500">Detail Type : {{ $account->type->name ?? '' }}
                                </dd>
                            </dl>
                        </td>
                        <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                            {{ $account->accountType->name ?? '' }}
                        </td>
                        <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                            {{ $account->type->name ?? '' }}
                        </td>
                        <td class="py-4 text-sm font-medium align-top">
                            <a href="{{ route('user.accounting.accounts.edit', $account) }}"
                                class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                            </a>
                        </td>
                    </tr>

                    <!-- Loop through subaccounts for the current parent account -->
                    @foreach ($account->subaccounts as $subaccount)
                        <!-- Display Subaccount -->
                        <tr>
                            {{-- <td class="px-3 py-4 text-sm text-gray-500 align-top text-right">{{ $subaccount->code }}</td> --}}
                            <td
                                class="w-full max-w-0 py-4 px-6 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top">
                                {{ $subaccount->name ?? '-' }}
                                <dl class="font-normal lg:hidden">
                                    <dt class="sr-only">type</dt>
                                    <dd class="mt-1 truncate text-gray-700">Type :
                                        {{ $subaccount->accountType->name ?? '' }}</dd>
                                    <dt class="sr-only sm:hidden">detail type</dt>
                                    <dd class="mt-1 truncate text-gray-500">Detail Type :
                                        {{ $subaccount->type->name ?? '' }}</dd>
                                    <dd class="mt-1 truncate text-gray-500 italic">Sub account</dd>
                                </dl>
                            </td>
                            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                                {{ $subaccount->accountType->name ?? '' }}
                            </td>
                            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                                {{ $subaccount->type->name ?? '' }}
                            </td>
                            <td class="py-4 text-sm font-medium align-top">
                                <a href="{{ route('user.accounting.accounts.edit', $subaccount) }}"
                                    class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                    {{-- Edit --}}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @elseif (!$account->parent_account_id && !$search)
                    <tr class="bg-gray-50">
                        {{-- <td class="px-3 py-4 text-sm text-gray-500 align-top">{{ $account->code }}</td> --}}
                        <td
                            class="w-full max-w-0 py-4 px-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top">
                            {{ $account->name ?? '-' }}
                            <dl class="font-normal lg:hidden">
                                <dt class="sr-only">type</dt>
                                <dd class="mt-1 truncate text-gray-700">Type : {{ $account->accountType->name ?? '' }}
                                </dd>
                                <dt class="sr-only sm:hidden">detail type</dt>
                                <dd class="mt-1 truncate text-gray-500">Detail Type : {{ $account->type->name ?? '' }}
                                </dd>
                            </dl>
                        </td>
                        <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                            {{ $account->accountType->name ?? '' }}
                        </td>
                        <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                            {{ $account->type->name ?? '' }}
                        </td>
                        <td class="py-4 text-sm font-medium align-top">
                            <a href="{{ route('user.accounting.accounts.edit', $account) }}"
                                class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @elseif($search)
                    <tr class="bg-gray-50">
                        {{-- <td class="px-3 py-4 text-sm text-gray-500 align-top">{{ $account->code }}</td> --}}
                        <td
                            class="w-full max-w-0 py-4 px-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top">
                            {{ $account->name ?? '-' }}
                            <dl class="font-normal lg:hidden">
                                <dt class="sr-only">type</dt>
                                <dd class="mt-1 truncate text-gray-700">Type : {{ $account->accountType->name ?? '' }}
                                </dd>
                                <dt class="sr-only sm:hidden">detail type</dt>
                                <dd class="mt-1 truncate text-gray-500">Detail Type : {{ $account->type->name ?? '' }}
                                </dd>
                            </dl>
                        </td>
                        <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                            {{ $account->accountType->name ?? '' }}
                        </td>
                        <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                            {{ $account->type->name ?? '' }}
                        </td>
                        <td class="py-4 text-sm font-medium align-top">
                            <a href="{{ route('user.accounting.accounts.edit', $account) }}"
                                class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-6 text-center text-sm font-medium">No entries found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="">
        <div class="pt-3">
            {{ $accounts->links() }}
        </div>
    </div>
</div>
