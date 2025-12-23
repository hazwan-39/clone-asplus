<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('journal_entry_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="JournalEntry" format="csv" />
                <livewire:excel-export model="JournalEntry" format="xlsx" />
                <livewire:excel-export model="JournalEntry" format="pdf" />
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
                            {{ trans('cruds.journalEntry.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntry.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntry.fields.date') }}
                            @include('components.table.sort', ['field' => 'date'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntry.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntry.fields.reference_number') }}
                            @include('components.table.sort', ['field' => 'reference_number'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntry.fields.contact') }}
                            @include('components.table.sort', ['field' => 'contact.company_name'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntry.fields.file') }}
                        </th>
                        <th>
                            {{ trans('cruds.journalEntry.fields.remark') }}
                            @include('components.table.sort', ['field' => 'remark'])
                        </th>
                        <th>
                            {{ trans('cruds.journalEntry.fields.status') }}
                            @include('components.table.sort', ['field' => 'status'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($journalEntries as $journalEntry)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $journalEntry->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $journalEntry->id }}
                            </td>
                            <td>
                                {{ $journalEntry->code }}
                            </td>
                            <td>
                                {{ $journalEntry->date }}
                            </td>
                            <td>
                                {{ $journalEntry->description }}
                            </td>
                            <td>
                                {{ $journalEntry->reference_number }}
                            </td>
                            <td>
                                @if($journalEntry->contact)
                                    <span class="badge badge-relationship">{{ $journalEntry->contact->company_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @foreach($journalEntry->file as $key => $entry)
                                    <a class="link-light-blue" href="{{ $entry['url'] }}">
                                        <i class="far fa-file">
                                        </i>
                                        {{ $entry['file_name'] }}
                                    </a>
                                @endforeach
                            </td>
                            <td>
                                {{ $journalEntry->remark }}
                            </td>
                            <td>
                                {{ $journalEntry->status_label }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('journal_entry_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.journal-entries.show', $journalEntry) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('journal_entry_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.journal-entries.edit', $journalEntry) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('journal_entry_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $journalEntry->id }})" wire:loading.attr="disabled">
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
            {{ $journalEntries->links() }}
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