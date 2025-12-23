<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('purchase_order_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="PurchaseOrder" format="csv" />
                <livewire:excel-export model="PurchaseOrder" format="xlsx" />
                <livewire:excel-export model="PurchaseOrder" format="pdf" />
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
                            {{ trans('cruds.purchaseOrder.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.supplier') }}
                            @include('components.table.sort', ['field' => 'supplier.company_name'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.order_number') }}
                            @include('components.table.sort', ['field' => 'order_number'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.order_date') }}
                            @include('components.table.sort', ['field' => 'order_date'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.expected_delivery_date') }}
                            @include('components.table.sort', ['field' => 'expected_delivery_date'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.total_amount') }}
                            @include('components.table.sort', ['field' => 'total_amount'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.status') }}
                            @include('components.table.sort', ['field' => 'status'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.title') }}
                            @include('components.table.sort', ['field' => 'title'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.notes') }}
                            @include('components.table.sort', ['field' => 'notes'])
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrder.fields.terms') }}
                            @include('components.table.sort', ['field' => 'terms'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseOrders as $purchaseOrder)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $purchaseOrder->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $purchaseOrder->id }}
                            </td>
                            <td>
                                {{ $purchaseOrder->code }}
                            </td>
                            <td>
                                @if($purchaseOrder->supplier)
                                    <span class="badge badge-relationship">{{ $purchaseOrder->supplier->company_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $purchaseOrder->order_number }}
                            </td>
                            <td>
                                {{ $purchaseOrder->order_date }}
                            </td>
                            <td>
                                {{ $purchaseOrder->expected_delivery_date }}
                            </td>
                            <td>
                                {{ $purchaseOrder->total_amount }}
                            </td>
                            <td>
                                {{ $purchaseOrder->status_label }}
                            </td>
                            <td>
                                {{ $purchaseOrder->title }}
                            </td>
                            <td>
                                {{ $purchaseOrder->notes }}
                            </td>
                            <td>
                                {{ $purchaseOrder->terms }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('purchase_order_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.purchase-orders.show', $purchaseOrder) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('purchase_order_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.purchase-orders.edit', $purchaseOrder) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('purchase_order_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $purchaseOrder->id }})" wire:loading.attr="disabled">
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
            {{ $purchaseOrders->links() }}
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