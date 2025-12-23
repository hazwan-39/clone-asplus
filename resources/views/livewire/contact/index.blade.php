<div>
    <div class="card-controls sm:flex">
        <div class="w-full sm:w-1/2">
            Per page:
            <select wire:model="perPage" class="form-select w-full sm:w-1/6">
                @foreach($paginationOptions as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>

            @can('contact_delete')
                <button class="btn btn-rose ml-3 disabled:opacity-50 disabled:cursor-not-allowed" type="button" wire:click="confirm('deleteSelected')" wire:loading.attr="disabled" {{ $this->selectedCount ? '' : 'disabled' }}>
                    {{ __('Delete Selected') }}
                </button>
            @endcan

            @if(file_exists(app_path('Http/Livewire/ExcelExport.php')))
                <livewire:excel-export model="Contact" format="csv" />
                <livewire:excel-export model="Contact" format="xlsx" />
                <livewire:excel-export model="Contact" format="pdf" />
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
                            {{ trans('cruds.contact.fields.id') }}
                            @include('components.table.sort', ['field' => 'id'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.code') }}
                            @include('components.table.sort', ['field' => 'code'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.company_name') }}
                            @include('components.table.sort', ['field' => 'company_name'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.name') }}
                            @include('components.table.sort', ['field' => 'name'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.registration_no') }}
                            @include('components.table.sort', ['field' => 'registration_no'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.type') }}
                            @include('components.table.sort', ['field' => 'type'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.email') }}
                            @include('components.table.sort', ['field' => 'email'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.phone_no') }}
                            @include('components.table.sort', ['field' => 'phone_no'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.address') }}
                            @include('components.table.sort', ['field' => 'address'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.city') }}
                            @include('components.table.sort', ['field' => 'city'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.state') }}
                            @include('components.table.sort', ['field' => 'state'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.postcode') }}
                            @include('components.table.sort', ['field' => 'postcode'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.country') }}
                            @include('components.table.sort', ['field' => 'country'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.is_billing') }}
                            @include('components.table.sort', ['field' => 'is_billing'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.is_shipping') }}
                            @include('components.table.sort', ['field' => 'is_shipping'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.remark') }}
                            @include('components.table.sort', ['field' => 'remark'])
                        </th>
                        <th>
                            {{ trans('cruds.contact.fields.is_active') }}
                            @include('components.table.sort', ['field' => 'is_active'])
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            <td>
                                <input type="checkbox" value="{{ $contact->id }}" wire:model="selected">
                            </td>
                            <td>
                                {{ $contact->id }}
                            </td>
                            <td>
                                {{ $contact->code }}
                            </td>
                            <td>
                                {{ $contact->company_name }}
                            </td>
                            <td>
                                {{ $contact->name }}
                            </td>
                            <td>
                                {{ $contact->registration_no }}
                            </td>
                            <td>
                                {{ $contact->type_label }}
                            </td>
                            <td>
                                <a class="link-light-blue" href="mailto:{{ $contact->email }}">
                                    <i class="far fa-envelope fa-fw">
                                    </i>
                                    {{ $contact->email }}
                                </a>
                            </td>
                            <td>
                                {{ $contact->phone_no }}
                            </td>
                            <td>
                                {{ $contact->address }}
                            </td>
                            <td>
                                {{ $contact->city }}
                            </td>
                            <td>
                                {{ $contact->state }}
                            </td>
                            <td>
                                {{ $contact->postcode }}
                            </td>
                            <td>
                                {{ $contact->country }}
                            </td>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $contact->is_billing ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $contact->is_shipping ? 'checked' : '' }}>
                            </td>
                            <td>
                                {{ $contact->remark }}
                            </td>
                            <td>
                                {{ $contact->is_active_label }}
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @can('contact_show')
                                        <a class="btn btn-sm btn-info mr-2" href="{{ route('admin.contacts.show', $contact) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan
                                    @can('contact_edit')
                                        <a class="btn btn-sm btn-success mr-2" href="{{ route('admin.contacts.edit', $contact) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan
                                    @can('contact_delete')
                                        <button class="btn btn-sm btn-rose mr-2" type="button" wire:click="confirm('delete', {{ $contact->id }})" wire:loading.attr="disabled">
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
            {{ $contacts->links() }}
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