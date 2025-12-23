<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('invoice_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="Invoice" format="csv" />
                <livewire:excel-export model="Invoice" format="xlsx" />
                <livewire:excel-export model="Invoice" format="pdf" />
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
                            {{ trans('cruds.invoice.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.invoice_number') }}
                            @include('components.table.sort', ['field' => 'invoice_number'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.issue_date') }}
                            @include('components.table.sort', ['field' => 'issue_date'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.customer') }}
                            @include('components.table.sort', ['field' => 'customer.company_name'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.due_date') }}
                            @include('components.table.sort', ['field' => 'due_date'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.payment_term') }}
                            @include('components.table.sort', ['field' => 'payment_term.name'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.subtotal') }}
                            @include('components.table.sort', ['field' => 'subtotal'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.total_amount') }}
                            @include('components.table.sort', ['field' => 'total_amount'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.remarks') }}
                            @include('components.table.sort', ['field' => 'remarks'])
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.file') }}
                        </th>
                        <th>
                            {{ trans('cruds.invoice.fields.status') }}
                            @include('components.table.sort', ['field' => 'status'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $invoice->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $invoice->id }}
                            </td>
                            <td>
                                {{ $invoice->invoice_number }}
                            </td>
                            <td>
                                {{ $invoice->issue_date }}
                            </td>
                            <td>
                                @if($invoice->customer)
                                    <span class="badge badge-relationship">{{ $invoice->customer->company_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $invoice->due_date }}
                            </td>
                            <td>
                                @if($invoice->paymentTerm)
                                    <span class="badge badge-relationship">{{ $invoice->paymentTerm->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $invoice->subtotal }}
                            </td>
                            <td>
                                {{ $invoice->total_amount }}
                            </td>
                            <td>
                                {{ $invoice->remarks }}
                            </td>
                            <td>
                                @foreach($invoice->file as $key => $entry)
                                    <a class="link-light-blue" href="{{ $entry['url'] }}">
                                        <i class="far fa-file">
                                        </i>
                                        {{ $entry['file_name'] }}
                                    </a>
                                @endforeach
                            </td>
                            <td>
                                {{ $invoice->status_label }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('invoice_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.invoices.show', $invoice) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('invoice_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.invoices.edit', $invoice) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('invoice_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $invoice->id }})" wire:loading.attr="disabled">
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
            {{ $invoices->links() }}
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