<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('journal_entry_item_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="JournalEntryItem" format="csv" />
                <livewire:excel-export model="JournalEntryItem" format="xlsx" />
                <livewire:excel-export model="JournalEntryItem" format="pdf" />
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
                            {{ trans('cruds.journalEntryItem.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntryItem.fields.journal_entry') }}
                            @include('components.table.sort', ['field' => 'journal_entry.reference_number'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntryItem.fields.account') }}
                            @include('components.table.sort', ['field' => 'account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntryItem.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntryItem.fields.debit_amount') }}
                            @include('components.table.sort', ['field' => 'debit_amount'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntryItem.fields.credit_amount') }}
                            @include('components.table.sort', ['field' => 'credit_amount'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($journalEntryItems as $journalEntryItem)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $journalEntryItem->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $journalEntryItem->id }}
                            </td>
                            <td>
                                @if($journalEntryItem->journalEntry)
                                    <span class="badge badge-relationship">{{ $journalEntryItem->journalEntry->reference_number ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($journalEntryItem->account)
                                    <span class="badge badge-relationship">{{ $journalEntryItem->account->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $journalEntryItem->description }}
                            </td>
                            <td>
                                {{ $journalEntryItem->debit_amount }}
                            </td>
                            <td>
                                {{ $journalEntryItem->credit_amount }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('journal_entry_item_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.journal-entry-items.show', $journalEntryItem) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('journal_entry_item_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.journal-entry-items.edit', $journalEntryItem) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('journal_entry_item_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $journalEntryItem->id }})" wire:loading.attr="disabled">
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
            {{ $journalEntryItems->links() }}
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