<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('item_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="Item" format="csv" />
                <livewire:excel-export model="Item" format="xlsx" />
                <livewire:excel-export model="Item" format="pdf" />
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
                            {{ trans('cruds.item.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.name') }}
                            @include('components.table.sort', ['field' => 'name'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.price') }}
                            @include('components.table.sort', ['field' => 'price'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.sell_this') }}
                            @include('components.table.sort', ['field' => 'sell_this'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.income_account') }}
                            @include('components.table.sort', ['field' => 'income_account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.buy_this') }}
                            @include('components.table.sort', ['field' => 'buy_this'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.expense_account') }}
                            @include('components.table.sort', ['field' => 'expense_account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.sales_tax') }}
                            @include('components.table.sort', ['field' => 'sales_tax.tax_name'])
                        </th>
                        <th>
                            {{ trans('cruds.item.fields.is_active') }}
                            @include('components.table.sort', ['field' => 'is_active'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $item->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $item->id }}
                            </td>
                            <td>
                                {{ $item->code }}
                            </td>
                            <td>
                                {{ $item->name }}
                            </td>
                            <td>
                                {{ $item->description }}
                            </td>
                            <td>
                                {{ $item->price }}
                            </td>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $item->sell_this ? 'checked' : '' }}>
                            </td>
                            <td>
                                @if($item->incomeAccount)
                                    <span class="badge badge-relationship">{{ $item->incomeAccount->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $item->buy_this ? 'checked' : '' }}>
                            </td>
                            <td>
                                @if($item->expenseAccount)
                                    <span class="badge badge-relationship">{{ $item->expenseAccount->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($item->salesTax)
                                    <span class="badge badge-relationship">{{ $item->salesTax->tax_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->is_active_label }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('item_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.items.show', $item) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('item_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.items.edit', $item) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('item_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $item->id }})" wire:loading.attr="disabled">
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
            {{ $items->links() }}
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
@endpush