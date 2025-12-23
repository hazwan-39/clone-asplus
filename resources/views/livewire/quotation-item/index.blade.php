<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('quotation_item_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="QuotationItem" format="csv" />
                <livewire:excel-export model="QuotationItem" format="xlsx" />
                <livewire:excel-export model="QuotationItem" format="pdf" />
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
                            {{ trans('cruds.quotationItem.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.quotationItem.fields.quotation') }}
                            @include('components.table.sort', ['field' => 'quotation.quotation_number'])
                        </th>
                        <th>
                            {{ trans('cruds.quotationItem.fields.product') }}
                            @include('components.table.sort', ['field' => 'product.name'])
                        </th>
                        <th>
                            {{ trans('cruds.quotationItem.fields.account') }}
                            @include('components.table.sort', ['field' => 'account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.quotationItem.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.quotationItem.fields.quantity') }}
                            @include('components.table.sort', ['field' => 'quantity'])
                        </th>
                        <th>
                            {{ trans('cruds.quotationItem.fields.price') }}
                            @include('components.table.sort', ['field' => 'price'])
                        </th>
                        <th>
                            {{ trans('cruds.quotationItem.fields.total_amount') }}
                            @include('components.table.sort', ['field' => 'total_amount'])
                        </th>
                        <th>
                            {{ trans('cruds.quotationItem.fields.tax') }}
                            @include('components.table.sort', ['field' => 'tax.tax_name'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotationItems as $quotationItem)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $quotationItem->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $quotationItem->id }}
                            </td>
                            <td>
                                @if($quotationItem->quotation)
                                    <span class="badge badge-relationship">{{ $quotationItem->quotation->quotation_number ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($quotationItem->product)
                                    <span class="badge badge-relationship">{{ $quotationItem->product->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($quotationItem->account)
                                    <span class="badge badge-relationship">{{ $quotationItem->account->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $quotationItem->description }}
                            </td>
                            <td>
                                {{ $quotationItem->quantity }}
                            </td>
                            <td>
                                {{ $quotationItem->price }}
                            </td>
                            <td>
                                {{ $quotationItem->total_amount }}
                            </td>
                            <td>
                                @if($quotationItem->tax)
                                    <span class="badge badge-relationship">{{ $quotationItem->tax->tax_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('quotation_item_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.quotation-items.show', $quotationItem) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('quotation_item_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.quotation-items.edit', $quotationItem) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('quotation_item_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $quotationItem->id }})" wire:loading.attr="disabled">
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
            {{ $quotationItems->links() }}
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