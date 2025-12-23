<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('purchase_order_item_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="PurchaseOrderItem" format="csv" />
                <livewire:excel-export model="PurchaseOrderItem" format="xlsx" />
                <livewire:excel-export model="PurchaseOrderItem" format="pdf" />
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
                            {{ trans('cruds.purchaseOrderItem.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderItem.fields.purchase_order') }}
                            @include('components.table.sort', ['field' => 'purchase_order.order_number'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderItem.fields.product') }}
                            @include('components.table.sort', ['field' => 'product.name'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderItem.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderItem.fields.quantity') }}
                            @include('components.table.sort', ['field' => 'quantity'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderItem.fields.price_per_unit') }}
                            @include('components.table.sort', ['field' => 'price_per_unit'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderItem.fields.tax') }}
                            @include('components.table.sort', ['field' => 'tax.tax_name'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderItem.fields.total') }}
                            @include('components.table.sort', ['field' => 'total'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseOrderItems as $purchaseOrderItem)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $purchaseOrderItem->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $purchaseOrderItem->id }}
                            </td>
                            <td>
                                @if($purchaseOrderItem->purchaseOrder)
                                    <span class="badge badge-relationship">{{ $purchaseOrderItem->purchaseOrder->order_number ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($purchaseOrderItem->product)
                                    <span class="badge badge-relationship">{{ $purchaseOrderItem->product->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $purchaseOrderItem->description }}
                            </td>
                            <td>
                                {{ $purchaseOrderItem->quantity }}
                            </td>
                            <td>
                                {{ $purchaseOrderItem->price_per_unit }}
                            </td>
                            <td>
                                @if($purchaseOrderItem->tax)
                                    <span class="badge badge-relationship">{{ $purchaseOrderItem->tax->tax_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $purchaseOrderItem->total }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('purchase_order_item_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.purchase-order-items.show', $purchaseOrderItem) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('purchase_order_item_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.purchase-order-items.edit', $purchaseOrderItem) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('purchase_order_item_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $purchaseOrderItem->id }})" wire:loading.attr="disabled">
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
            {{ $purchaseOrderItems->links() }}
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