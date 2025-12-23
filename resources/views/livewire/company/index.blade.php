<div class="mt-8">
    <div class="flex justify-end">
        <div class="w-full max-w-lg lg:max-w-xs">
            <div class="relative text-gray-400 focus-within:text-gray-600">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input wire:model="search" class="block w-full rounded-md border bg-white py-1.5 pl-10 pr-3 text-gray-900 focus:ring-2 focus:ring-white focus:ring-offset-2 sm:text-sm sm:leading-6" placeholder="Search Company" type="search">
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <div class="inline-block min-w-full py-2 align-middle">
            <div class="overflow-hidden shadow border rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-4 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">No.</th>
                        <th scope="col" class="py-4 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Company Name</th>
                        {{-- <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Name</th> --}}
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Email</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Phone No.</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Package Subscribe</th>
                        <th scope="col" class="relative py-4 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Edit</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($companies as $key => $company)
                            <tr class="align-top">
                                <td class="py-4 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">{{ $companies->firstItem() + $key }}</td>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                    <p class="uppercase">{{ $company->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $company->ssm_number }}</p>
                                    {{-- <p class="text-xs text-gray-500">Member since {{ \Carbon\Carbon::parse($company->created_at)->format('d M Y g:i A') }}</p> --}}
                                </td>
                                {{-- <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 capitalize">
                                    {{ $company->team_id ? $company->team->owner->name : '-' }}
                                </td> --}}
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $company->email ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $company->phone_number ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                   <span class="border bg-blueGray-300 px-2 py-1 rounded-lg text-blueGray-800 font-medium">Premium</span>
                                   {{-- <p class="text-xs text-gray-500 mt-2">Expired on {{ \Carbon\Carbon::parse($company->created_at)->format('d M Y') }}</p> --}}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 align-top">
                                    <div class="flex justify-end gap-2">
                                        <a class="" href="{{ route('admin.companies.edit', encrypt($company->id)) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty

                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="">
                <div class="pt-3">
                    {{ $companies->links() }}
                </div>
            </div>
        </div>
    </div>
</div>