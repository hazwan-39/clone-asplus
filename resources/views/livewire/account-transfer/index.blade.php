<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('account_transfer_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="AccountTransfer" format="csv" />
                <livewire:excel-export model="AccountTransfer" format="xlsx" />
                <livewire:excel-export model="AccountTransfer" format="pdf" />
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
                            {{ trans('cruds.accountTransfer.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.accountTransfer.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.accountTransfer.fields.from_account') }}
                            @include('components.table.sort', ['field' => 'from_account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.accountTransfer.fields.to_account') }}
                            @include('components.table.sort', ['field' => 'to_account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.accountTransfer.fields.transfer_date') }}
                            @include('components.table.sort', ['field' => 'transfer_date'])
                        </th>
                        <th>
                            {{ trans('cruds.accountTransfer.fields.amount') }}
                            @include('components.table.sort', ['field' => 'amount'])
                        </th>
                        <th>
                            {{ trans('cruds.accountTransfer.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.accountTransfer.fields.status') }}
                            @include('components.table.sort', ['field' => 'status'])
                        </th>
                        <th>
                            {{ trans('cruds.accountTransfer.fields.related_journal_entry') }}
                            @include('components.table.sort', ['field' => 'related_journal_entry.reference_number'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accountTransfers as $accountTransfer)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $accountTransfer->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $accountTransfer->id }}
                            </td>
                            <td>
                                {{ $accountTransfer->code }}
                            </td>
                            <td>
                                @if($accountTransfer->fromAccount)
                                    <span class="badge badge-relationship">{{ $accountTransfer->fromAccount->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($accountTransfer->toAccount)
                                    <span class="badge badge-relationship">{{ $accountTransfer->toAccount->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $accountTransfer->transfer_date }}
                            </td>
                            <td>
                                {{ $accountTransfer->amount }}
                            </td>
                            <td>
                                {{ $accountTransfer->description }}
                            </td>
                            <td>
                                {{ $accountTransfer->status_label }}
                            </td>
                            <td>
                                @if($accountTransfer->relatedJournalEntry)
                                    <span class="badge badge-relationship">{{ $accountTransfer->relatedJournalEntry->reference_number ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('account_transfer_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.account-transfers.show', $accountTransfer) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('account_transfer_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.account-transfers.edit', $accountTransfer) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('account_transfer_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $accountTransfer->id }})" wire:loading.attr="disabled">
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
            {{ $accountTransfers->links() }}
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