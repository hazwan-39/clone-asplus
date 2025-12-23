<div class="-mx-4 mt-4 sm:-mx-0">
    <div class="space-y-4 pb-4">
        <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-3">
            <div class="">
                <label for="account_type_id" class="block text-sm font-medium leading-6 text-gray-900"> Search :</label>
                <div class="mt-2">
                    <div class="relative text-gray-400 focus-within:text-gray-600">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input wire:model="search" class="block w-full rounded-md border-0 pl-10 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm " placeholder="Search" type="search">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <table class="min-w-full divide-y divide-gray-300">
      <thead class="bg-blueGray-100">
        <tr>
          <th scope="col" class="w-1/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> No</th>
          <th scope="col" class="w-6/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Name</th>
          <th scope="col" class="w-1/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Price</th>
          <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
            <span class="sr-only">Edit</span>
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 bg-white">
        @forelse($items as $key => $item)
            <tr>
                <td class="px-3 py-4 text-sm text-gray-500 align-top">{{ $items->firstItem() + $key  }}</td>
                <td class="w-full max-w-0 py-4 px-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top capitalize">
                    {{ $item->name ?? '-' }}
                    <p class="text-gray-500 font-light">{{ $item->description }}</p>
                    <dl class="font-normal lg:hidden">
                    <dt class="sr-only sm:hidden">amount</dt>
                    <dd class="mt-1 truncate text-gray-500">Amount : RM {{  number_format($item->amount, 2) }}</dd>
                    </dl>
                </td>
                <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                    <div class="flex justify-between">
                        <span> RM </span>
                        <span> {{  number_format($item->price, 2) }}</span>
                    </div>
                </td>
                <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0 align-top">
                    <a href="{{ route("user.sales.items.edit", $item) }}"
                        class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                    <a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-3 py-6 text-center text-sm font-medium">No entries found.</td>
            </tr>
        @endforelse
      </tbody>
    </table>

    <div class="">
        <div class="pt-3">
            {{ $items->links() }}
        </div>
    </div>
  </div>
