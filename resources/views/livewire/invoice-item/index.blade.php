<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('invoice_item_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="InvoiceItem" format="csv" />
                <livewire:excel-export model="InvoiceItem" format="xlsx" />
                <livewire:excel-export model="InvoiceItem" format="pdf" />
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
                            {{ trans('cruds.invoiceItem.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.invoiceItem.fields.invoice') }}
                            @include('components.table.sort', ['field' => 'invoice.invoice_number'])
                        </th>
                        <th>
                            {{ trans('cruds.invoiceItem.fields.account') }}
                            @include('components.table.sort', ['field' => 'account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.invoiceItem.fields.product') }}
                            @include('components.table.sort', ['field' => 'product.name'])
                        </th>
                        <th>
                            {{ trans('cruds.invoiceItem.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.invoiceItem.fields.quantity') }}
                            @include('components.table.sort', ['field' => 'quantity'])
                        </th>
                        <th>
                            {{ trans('cruds.invoiceItem.fields.price') }}
                            @include('components.table.sort', ['field' => 'price'])
                        </th>
                        <th>
                            {{ trans('cruds.invoiceItem.fields.tax') }}
                            @include('components.table.sort', ['field' => 'tax.tax_name'])
                        </th>
                        <th>
                            {{ trans('cruds.invoiceItem.fields.total') }}
                            @include('components.table.sort', ['field' => 'total'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoiceItems as $invoiceItem)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $invoiceItem->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $invoiceItem->id }}
                            </td>
                            <td>
                                @if($invoiceItem->invoice)
                                    <span class="badge badge-relationship">{{ $invoiceItem->invoice->invoice_number ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($invoiceItem->account)
                                    <span class="badge badge-relationship">{{ $invoiceItem->account->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($invoiceItem->product)
                                    <span class="badge badge-relationship">{{ $invoiceItem->product->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $invoiceItem->description }}
                            </td>
                            <td>
                                {{ $invoiceItem->quantity }}
                            </td>
                            <td>
                                {{ $invoiceItem->price }}
                            </td>
                            <td>
                                @if($invoiceItem->tax)
                                    <span class="badge badge-relationship">{{ $invoiceItem->tax->tax_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $invoiceItem->total }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('invoice_item_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.invoice-items.show', $invoiceItem) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('invoice_item_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.invoice-items.edit', $invoiceItem) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('invoice_item_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $invoiceItem->id }})" wire:loading.attr="disabled">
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
            {{ $invoiceItems->links() }}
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