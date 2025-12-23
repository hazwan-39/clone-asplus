<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('asset_depreciation_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="AssetDepreciation" format="csv" />
                <livewire:excel-export model="AssetDepreciation" format="xlsx" />
                <livewire:excel-export model="AssetDepreciation" format="pdf" />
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
                            {{ trans('cruds.assetDepreciation.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.assetDepreciation.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.assetDepreciation.fields.asset') }}
                            @include('components.table.sort', ['field' => 'asset.name'])
                        </th>
                        <th>
                            {{ trans('cruds.assetDepreciation.fields.date') }}
                            @include('components.table.sort', ['field' => 'date'])
                        </th>
                        <th>
                            {{ trans('cruds.assetDepreciation.fields.amount') }}
                            @include('components.table.sort', ['field' => 'amount'])
                        </th>
                        <th>
                            {{ trans('cruds.assetDepreciation.fields.cumulative_depreciation') }}
                            @include('components.table.sort', ['field' => 'cumulative_depreciation'])
                        </th>
                        <th>
                            {{ trans('cruds.assetDepreciation.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assetDepreciations as $assetDepreciation)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $assetDepreciation->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $assetDepreciation->id }}
                            </td>
                            <td>
                                {{ $assetDepreciation->code }}
                            </td>
                            <td>
                                @if($assetDepreciation->asset)
                                    <span class="badge badge-relationship">{{ $assetDepreciation->asset->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $assetDepreciation->date }}
                            </td>
                            <td>
                                {{ $assetDepreciation->amount }}
                            </td>
                            <td>
                                {{ $assetDepreciation->cumulative_depreciation }}
                            </td>
                            <td>
                                {{ $assetDepreciation->description }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('asset_depreciation_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.asset-depreciations.show', $assetDepreciation) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('asset_depreciation_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.asset-depreciations.edit', $assetDepreciation) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('asset_depreciation_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $assetDepreciation->id }})" wire:loading.attr="disabled">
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
            {{ $assetDepreciations->links() }}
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