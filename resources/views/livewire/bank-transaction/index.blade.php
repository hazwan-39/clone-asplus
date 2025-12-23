<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('bank_transaction_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="BankTransaction" format="csv" />
                <livewire:excel-export model="BankTransaction" format="xlsx" />
                <livewire:excel-export model="BankTransaction" format="pdf" />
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
                            {{ trans('cruds.bankTransaction.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.bankTransaction.fields.bank_account') }}
                            @include('components.table.sort', ['field' => 'bank_account.bank_name'])
                        </th>
                        <th>
                            {{ trans('cruds.bankTransaction.fields.transaction_date') }}
                            @include('components.table.sort', ['field' => 'transaction_date'])
                        </th>
                        <th>
                            {{ trans('cruds.bankTransaction.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.bankTransaction.fields.amount') }}
                            @include('components.table.sort', ['field' => 'amount'])
                        </th>
                        <th>
                            {{ trans('cruds.bankTransaction.fields.transaction_type') }}
                            @include('components.table.sort', ['field' => 'transaction_type'])
                        </th>
                        <th>
                            {{ trans('cruds.bankTransaction.fields.related_journal_entry') }}
                            @include('components.table.sort', ['field' => 'related_journal_entry.reference_number'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bankTransactions as $bankTransaction)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $bankTransaction->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $bankTransaction->id }}
                            </td>
                            <td>
                                @if($bankTransaction->bankAccount)
                                    <span class="badge badge-relationship">{{ $bankTransaction->bankAccount->bank_name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $bankTransaction->transaction_date }}
                            </td>
                            <td>
                                {{ $bankTransaction->description }}
                            </td>
                            <td>
                                {{ $bankTransaction->amount }}
                            </td>
                            <td>
                                {{ $bankTransaction->transaction_type_label }}
                            </td>
                            <td>
                                @if($bankTransaction->relatedJournalEntry)
                                    <span class="badge badge-relationship">{{ $bankTransaction->relatedJournalEntry->reference_number ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('bank_transaction_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.bank-transactions.show', $bankTransaction) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('bank_transaction_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.bank-transactions.edit', $bankTransaction) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('bank_transaction_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $bankTransaction->id }})" wire:loading.attr="disabled">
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
            {{ $bankTransactions->links() }}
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