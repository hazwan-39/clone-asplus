<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('quotation_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="Quotation" format="csv" />
                <livewire:excel-export model="Quotation" format="xlsx" />
                <livewire:excel-export model="Quotation" format="pdf" />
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
                            {{ trans('cruds.quotation.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.quotation_number') }}
                            @include('components.table.sort', ['field' => 'quotation_number'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.customer') }}
                            @include('components.table.sort', ['field' => 'customer.company_name'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.issue_date') }}
                            @include('components.table.sort', ['field' => 'issue_date'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.expiry_date') }}
                            @include('components.table.sort', ['field' => 'expiry_date'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.payment_term') }}
                            @include('components.table.sort', ['field' => 'payment_term.name'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.status') }}
                            @include('components.table.sort', ['field' => 'status'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.total_amount') }}
                            @include('components.table.sort', ['field' => 'total_amount'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.file') }}
                        </th>
                        <th>
                            {{ trans('cruds.quotation.fields.remark') }}
                            @include('components.table.sort', ['field' => 'remark'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotations as $quotation)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $quotation->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $quotation->id }}
                            </td>
                            <td>
                                {{ $quotation->code }}
                            </td>
                            <td>
                                {{ $quotation->quotation_number }}
                            </td>
                            <td>
                                @if($quotation->customer)
                                    <span class="badge badge-relationship">{{ $quotation->customer->company_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $quotation->issue_date }}
                            </td>
                            <td>
                                {{ $quotation->expiry_date }}
                            </td>
                            <td>
                                @if($quotation->paymentTerm)
                                    <span class="badge badge-relationship">{{ $quotation->paymentTerm->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $quotation->status_label }}
                            </td>
                            <td>
                                {{ $quotation->total_amount }}
                            </td>
                            <td>
                                {{ $quotation->description }}
                            </td>
                            <td>
                                @foreach($quotation->file as $key => $entry)
                                    <a class="link-light-blue" href="{{ $entry['url'] }}">
                                        <i class="far fa-file">
                                        </i>
                                        {{ $entry['file_name'] }}
                                    </a>
                                @endforeach
                            </td>
                            <td>
                                {{ $quotation->remark }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('quotation_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.quotations.show', $quotation) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('quotation_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.quotations.edit', $quotation) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('quotation_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $quotation->id }})" wire:loading.attr="disabled">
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
            {{ $quotations->links() }}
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