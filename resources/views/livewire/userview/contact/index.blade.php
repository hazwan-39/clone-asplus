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
        </div>
    </div>

    <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-blueGray-100">
            <tr>
                <th scope="col" class="w-1/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> No</th>
                <th scope="col"
                    class="w-3/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                    @if ($type == 'Employee')
                        Employee ID
                    @else
                        Name
                    @endif
                </th>
                <th scope="col" class="w-3/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                    @if ($type == 'Other')
                        Connection
                    @elseif ($type == 'Employee')
                        Name
                    @else
                        Person In Charge
                    @endif
                </th>
                <th scope="col"
                    class="w-2/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Email
                </th>
                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                    <span class="sr-only">Edit</span>
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @forelse($contacts as $key => $contact)
                <tr>
                    <td class="px-3 py-4 text-sm text-gray-500 align-top">{{ $contacts->firstItem() + $key }}</td>
                    <td class="w-full max-w-0 py-4 px-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top">

                        @if ($type == 'Employee')
                            {{ $contact->employee_id ?? '-' }}
                        @else
                            {{ $contact->company_name ?? '-' }}
                        @endif

                        <dl class="font-normal lg:hidden">
                            <dt class="sr-only">PIC</dt>
                            <dd class="mt-1 truncate text-gray-700">Connection : {{ $contact->name }}
                            </dd>
                            <dt class="sr-only sm:hidden">Email</dt>
                            <dd class="mt-1 truncate text-gray-500">Email : {{ $contact->email }}</dd>
                        </dl>
                    </td>
                    <td
                        class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                        {{ $contact->name }}
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                        {{ $contact->email }}
                    </td>
                    <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0 align-top">
                        <a href="{{ route('user.contact.contacts.edit', [$contact, $type]) }}"
                            class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                            </svg>
                        </a>
                        <a>
                            <button type="button" wire:click="showModalCustomer({{ $contact->id }})"
                                class="text-red-500 hover:text-red-500 flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5">
                                    <path fill-rule="evenodd"
                                        d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-3 py-6 text-center text-sm font-medium">No entries found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($showDeleteModal)
        <div class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div
                        class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                        <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                            <button type="button" wire:click="closeModalDelete()"
                                class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Delete
                                    this {{ $type}} : {{ $customer->name }}</h3>
                                <div class="mt-2">
                                    @if ($has_transaction)
                                        <p class="text-sm text-gray-500">You cannot to delete this {{ $type }} because it
                                            have a transaction.</p>
                                    @else
                                        <p class="text-sm text-gray-500">Are you sure you want to delete this {{ $type }}?
                                            This action cannot be undo.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                            @if (!$has_transaction)
                            <button type="button" wire:click="deleteContact({{ $contact_id }})"
                                class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Confirm
                                Delete</button>
                            @endif
                            <button type="button" wire:click="closeModalDelete()"
                                class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="">
        <div class="pt-3">
            {{ $contacts->links() }}
        </div>
    </div>
</div>
