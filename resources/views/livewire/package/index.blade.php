<div class="mt-8">
    <div class="flex justify-end">
        <div class="w-full max-w-lg lg:max-w-xs">
            <div class="relative text-gray-400 focus-within:text-gray-600">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input wire:model="search" class="block w-full rounded-md border bg-white py-1.5 pl-10 pr-3 text-gray-900 focus:ring-2 focus:ring-white focus:ring-offset-2 sm:text-sm sm:leading-6" placeholder="Search User" type="search">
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
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Name</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Monthly Price</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Annual Price</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">File Storage</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Max Employee</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Modules</th>
                        <th scope="col" class="relative py-4 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Edit</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($packages as $key => $package)
                            <tr class="align-top">
                                <td class="py-4 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">{{ $packages->firstItem() + $key }}</td>
                                <td class="whitespace-nowrap py-4 text-sm font-medium text-gray-900 px-3">
                                    <p class="capitalize">{{ $package->name }}</p>
                                </td>
                                <td class="whitespace-nowrap py-4 text-sm font-medium text-gray-900 px-3">
                                    <span class="{{$package->status == 'active' ? 'bg-green-500' : 'bg-red-500'}} text-white rounded-full p-2 capitalize">{{ $package->status }}</span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $package->price }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                     {{ $package->annual_price }}
                                </td>
                                <td class="px-3 py-4 text-sm text-gray-500 uppercase">
                                     {{ $package->storage_size }} {{ $package->storage_unit }}
                                </td>
                                <td class="px-3 py-4 text-sm text-gray-500 uppercase">
                                     {{ $package->max_employee }}
                                </td>
                               <td class="px-3 py-4 text-sm text-gray-500">
                                    <div class="grid grid-cols-1 gap-x-2 md:grid-cols-3">
                                        @php
                                            $decodedModules = json_decode($package->modules, true);
                                        @endphp

                                        @foreach ($this->listsForFields['modules'] as $key => $value)
                                            @if (array_key_exists($key, $decodedModules) && is_array($decodedModules[$key]) && array_key_exists('id', $decodedModules[$key]) && $decodedModules[$key]['id'] === true)
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 text-green-400">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                    {{ $value }}
                                                </div>
                                            @else
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 text-red-500">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                    {{ $value }}
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                </td>
                                <td class="px-3 py-4 text-sm text-gray-500 align-top">
                                    <div class="flex justify-end gap-2">
                                        <a class="" href="{{ route('admin.packages.edit', $package->id) }}">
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
                    {{ $packages->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
