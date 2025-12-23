<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('purchase_payment_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="PurchasePayment" format="csv" />
                <livewire:excel-export model="PurchasePayment" format="xlsx" />
                <livewire:excel-export model="PurchasePayment" format="pdf" />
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
                            {{ trans('cruds.purchasePayment.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.purchasePayment.fields.purchase_order') }}
                            @include('components.table.sort', ['field' => 'purchase_order.order_number'])
                        </th>
                        <th>
                            {{ trans('cruds.purchasePayment.fields.payment_date') }}
                            @include('components.table.sort', ['field' => 'payment_date'])
                        </th>
                        <th>
                            {{ trans('cruds.purchasePayment.fields.payment_amount') }}
                            @include('components.table.sort', ['field' => 'payment_amount'])
                        </th>
                        <th>
                            {{ trans('cruds.purchasePayment.fields.payment_method') }}
                            @include('components.table.sort', ['field' => 'payment_method'])
                        </th>
                        <th>
                            {{ trans('cruds.purchasePayment.fields.payment_reference') }}
                            @include('components.table.sort', ['field' => 'payment_reference'])
                        </th>
                        <th>
                            {{ trans('cruds.purchasePayment.fields.payment_account') }}
                            @include('components.table.sort', ['field' => 'payment_account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.purchasePayment.fields.status') }}
                            @include('components.table.sort', ['field' => 'status'])
                        </th>
                        <th>
                            {{ trans('cruds.purchasePayment.fields.remarks') }}
                            @include('components.table.sort', ['field' => 'remarks'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchasePayments as $purchasePayment)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $purchasePayment->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $purchasePayment->id }}
                            </td>
                            <td>
                                @if($purchasePayment->purchaseOrder)
                                    <span class="badge badge-relationship">{{ $purchasePayment->purchaseOrder->order_number ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $purchasePayment->payment_date }}
                            </td>
                            <td>
                                {{ $purchasePayment->payment_amount }}
                            </td>
                            <td>
                                {{ $purchasePayment->payment_method_label }}
                            </td>
                            <td>
                                {{ $purchasePayment->payment_reference }}
                            </td>
                            <td>
                                @if($purchasePayment->paymentAccount)
                                    <span class="badge badge-relationship">{{ $purchasePayment->paymentAccount->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $purchasePayment->status_label }}
                            </td>
                            <td>
                                {{ $purchasePayment->remarks }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('purchase_payment_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.purchase-payments.show', $purchasePayment) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('purchase_payment_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.purchase-payments.edit', $purchasePayment) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('purchase_payment_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $purchasePayment->id }})" wire:loading.attr="disabled">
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
            {{ $purchasePayments->links() }}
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