{{-- <div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('account_category_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="AccountCategory" format="csv" />
                <livewire:excel-export model="AccountCategory" format="xlsx" />
                <livewire:excel-export model="AccountCategory" format="pdf" />
            @endif




        </div>
        <div class="w-full sm:w-1/2 sm:text-right">
            Search:
            <input type="text" wire:model.debounce.300ms="search" class="w-full sm:w-1/3 inline-block" />
        </div>
    </div>
    <div wire:loading.delay>
        Loading...
    </div>

    <div class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-index w-full">
                <thead>
                    <tr>
                        <th class="w-9">
                        </th>
                        <th class="w-28">
                            {{ trans('cruds.accountCategory.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.accountCategory.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.accountCategory.fields.account_type') }}
                            @include('components.table.sort', ['field' => 'account_type.name'])
                        </th>
                        <th>
                            {{ trans('cruds.accountCategory.fields.name') }}
                            @include('components.table.sort', ['field' => 'name'])
                        </th>
                        <th>
                            {{ trans('cruds.accountCategory.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accountCategories as $accountCategory)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $accountCategory->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $accountCategory->id }}
                            </td>
                            <td>
                                {{ $accountCategory->code }}
                            </td>
                            <td>
                                @if($accountCategory->accountType)
                                    <span class="badge badge-relationship">{{ $accountCategory->accountType->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $accountCategory->name }}
                            </td>
                            <td>
                                {{ $accountCategory->description }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('account_category_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.account-categories.show', $accountCategory) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('account_category_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.account-categories.edit', $accountCategory) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('account_category_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $accountCategory->id }})" wire:loading.attr="disabled">
                                            {{ trans('global.delete') }}
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10">No entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-body">
        <div class="pt-3">
            @if($this->selectedCount)
                <p class="text-sm leading-5">
                    <span class="font-medium">
                        {{ $this->selectedCount }}
                    </span>
                    {{ __('Entries selected') }}
                </p>
            @endif
            {{ $accountCategories->links() }}
        </div>
    </div>
</div>

@push('scripts')
    <script>
        Livewire.on('confirm', e => {
    if (!confirm("{{ trans('global.areYouSure') }}")) {
        return
    }
@this[e.callback](...e.argv)
})
    </script>
@endpush --}}
<div class="mt-8">
    <div class="flex justify-end">
        <div class="w-full max-w-lg lg:max-w-xs">
            <div class="relative text-gray-400 focus-within:text-gray-600">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input wire:model="search" class="block w-full rounded-md border bg-white py-1.5 pl-10 pr-3 text-gray-900 focus:ring-2 focus:ring-white focus:ring-offset-2 sm:text-sm sm:leading-6" placeholder="Search" type="search">
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <div class="inline-block min-w-full py-2 align-middle">
            <div class="overflow-hidden shadow border rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                    <tr>
                        {{-- <th scope="col" class="py-4 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">No.</th> --}}
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Code</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Name Account</th>
                        <th scope="col" class="px-3 py-4 text-left text-sm font-semibold text-gray-900">Type</th>
                        <th scope="col" class="relative py-4 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Edit</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($accountCategories as $accountCategory)
                            <tr class="align-top">
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 capitalize">
                                    {{ $accountCategory->code }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 capitalize">
                                    {{ $accountCategory->name }}
                                </td>
                                 <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 capitalize">
                                    {{ $accountCategory->accountType->name ?? '' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 align-top">
                                    <div class="flex justify-end gap-2">
                                        <a class="" href="{{ route('admin.account-categories.edit', $accountCategory) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="align-top">
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 capitalize text-center" colspan="4">
                                   No entries found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="">
                <div class="pt-3">
                    {{ $accountCategories->links() }}
                </div>
            </div>
        </div>
    </div>
</div>