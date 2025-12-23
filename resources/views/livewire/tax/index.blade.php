<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('tax_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="Tax" format="csv" />
                <livewire:excel-export model="Tax" format="xlsx" />
                <livewire:excel-export model="Tax" format="pdf" />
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
                            {{ trans('cruds.tax.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.tax.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.tax.fields.tax_name') }}
                            @include('components.table.sort', ['field' => 'tax_name'])
                        </th>
                        <th>
                            {{ trans('cruds.tax.fields.tax_rate') }}
                            @include('components.table.sort', ['field' => 'tax_rate'])
                        </th>
                        <th>
                            {{ trans('cruds.tax.fields.tax_type') }}
                            @include('components.table.sort', ['field' => 'tax_type'])
                        </th>
                        <th>
                            {{ trans('cruds.tax.fields.is_compound') }}
                            @include('components.table.sort', ['field' => 'is_compound'])
                        </th>
                        <th>
                            {{ trans('cruds.tax.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.tax.fields.status') }}
                            @include('components.table.sort', ['field' => 'status'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($taxes as $tax)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $tax->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $tax->id }}
                            </td>
                            <td>
                                {{ $tax->code }}
                            </td>
                            <td>
                                {{ $tax->tax_name }}
                            </td>
                            <td>
                                {{ $tax->tax_rate }}
                            </td>
                            <td>
                                {{ $tax->tax_type_label }}
                            </td>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $tax->is_compound ? 'checked' : '' }}>
                            </td>
                            <td>
                                {{ $tax->description }}
                            </td>
                            <td>
                                {{ $tax->status_label }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('tax_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.taxes.show', $tax) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('tax_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.taxes.edit', $tax) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('tax_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $tax->id }})" wire:loading.attr="disabled">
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
            {{ $taxes->links() }}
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