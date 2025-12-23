<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('asset_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="Asset" format="csv" />
                <livewire:excel-export model="Asset" format="xlsx" />
                <livewire:excel-export model="Asset" format="pdf" />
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
                            {{ trans('cruds.asset.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.name') }}
                            @include('components.table.sort', ['field' => 'name'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.asset_type') }}
                            @include('components.table.sort', ['field' => 'asset_type.name'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.purchase_date') }}
                            @include('components.table.sort', ['field' => 'purchase_date'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.purchase_price') }}
                            @include('components.table.sort', ['field' => 'purchase_price'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.current_value') }}
                            @include('components.table.sort', ['field' => 'current_value'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.depreciation_method') }}
                            @include('components.table.sort', ['field' => 'depreciation_method'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.useful_life') }}
                            @include('components.table.sort', ['field' => 'useful_life'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.location') }}
                            @include('components.table.sort', ['field' => 'location'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.asset.fields.is_active') }}
                            @include('components.table.sort', ['field' => 'is_active'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $asset->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $asset->id }}
                            </td>
                            <td>
                                {{ $asset->code }}
                            </td>
                            <td>
                                {{ $asset->name }}
                            </td>
                            <td>
                                @if($asset->assetType)
                                    <span class="badge badge-relationship">{{ $asset->assetType->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $asset->purchase_date }}
                            </td>
                            <td>
                                {{ $asset->purchase_price }}
                            </td>
                            <td>
                                {{ $asset->current_value }}
                            </td>
                            <td>
                                {{ $asset->depreciation_method_label }}
                            </td>
                            <td>
                                {{ $asset->useful_life_label }}
                            </td>
                            <td>
                                {{ $asset->location }}
                            </td>
                            <td>
                                {{ $asset->description }}
                            </td>
                            <td>
                                {{ $asset->is_active_label }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('asset_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.assets.show', $asset) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('asset_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.assets.edit', $asset) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('asset_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $asset->id }})" wire:loading.attr="disabled">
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
            {{ $assets->links() }}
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