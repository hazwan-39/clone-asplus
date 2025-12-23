<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('account_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="Account" format="csv" />
                <livewire:excel-export model="Account" format="xlsx" />
                <livewire:excel-export model="Account" format="pdf" />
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
                            {{ trans('cruds.account.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.account_type') }}
                            @include('components.table.sort', ['field' => 'account_type.name'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.type') }}
                            @include('components.table.sort', ['field' => 'type.name'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.parent_account') }}
                            @include('components.table.sort', ['field' => 'parent_account.name'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.name') }}
                            @include('components.table.sort', ['field' => 'name'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.description') }}
                            @include('components.table.sort', ['field' => 'description'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.balance') }}
                            @include('components.table.sort', ['field' => 'balance'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.is_default') }}
                            @include('components.table.sort', ['field' => 'is_default'])
                        </th>
                        <th>
                            {{ trans('cruds.account.fields.is_active') }}
                            @include('components.table.sort', ['field' => 'is_active'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $account->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $account->id }}
                            </td>
                            <td>
                                {{ $account->code }}
                            </td>
                            <td>
                                @if($account->accountType)
                                    <span class="badge badge-relationship">{{ $account->accountType->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($account->type)
                                    <span class="badge badge-relationship">{{ $account->type->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($account->parentAccount)
                                    <span class="badge badge-relationship">{{ $account->parentAccount->name ?? '' }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $account->name }}
                            </td>
                            <td>
                                {{ $account->description }}
                            </td>
                            <td>
                                {{ $account->balance }}
                            </td>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $account->is_default ? 'checked' : '' }}>
                            </td>
                            <td>
                                {{ $account->is_active_label }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('account_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.accounts.show', $account) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('account_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.accounts.edit', $account) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('account_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $account->id }})" wire:loading.attr="disabled">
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
            {{ $accounts->links() }}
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