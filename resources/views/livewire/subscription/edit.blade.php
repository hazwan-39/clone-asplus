{{-- <form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('subscription.user_id') ? 'invalid' : '' }}">
        <label class="form-label" for="user">{{ trans('cruds.subscription.fields.user') }}</label>
        <x-select-list class="form-control" id="user" name="user" :options="$this->listsForFields['user']" wire:model="subscription.user_id" />
        <div class="validation-message">
            {{ $errors->first('subscription.user_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.subscription.fields.user_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('subscription.package_id') ? 'invalid' : '' }}">
        <label class="form-label" for="package">{{ trans('cruds.subscription.fields.package') }}</label>
        <x-select-list class="form-control" id="package" name="package" :options="$this->listsForFields['package']" wire:model="subscription.package_id" />
        <div class="validation-message">
            {{ $errors->first('subscription.package_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.subscription.fields.package_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('subscription.start_date') ? 'invalid' : '' }}">
        <label class="form-label" for="start_date">{{ trans('cruds.subscription.fields.start_date') }}</label>
        <x-date-picker class="form-control" wire:model="subscription.start_date" id="start_date" name="start_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('subscription.start_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.subscription.fields.start_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('subscription.end_date') ? 'invalid' : '' }}">
        <label class="form-label" for="end_date">{{ trans('cruds.subscription.fields.end_date') }}</label>
        <x-date-picker class="form-control" wire:model="subscription.end_date" id="end_date" name="end_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('subscription.end_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.subscription.fields.end_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('subscription.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.subscription.fields.status') }}</label>
        <select class="form-control" wire:model="subscription.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('subscription.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.subscription.fields.status_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form> --}}

<form wire:submit.prevent="submit" class="pt-3">
    <div class="space-y-12">
        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Company</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Company Details</p>
            </div>

            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">

                <div class="sm:col-span-4">
                    <label for="company_id" class="block text-sm font-medium leading-6 text-gray-900">Company Name</label>
                    <div class="mt-2">
                        <select id="company_id" name="company_id" autocomplete="company_id" wire:model="subscription.company_id" disabled
                            class="font-medium capitalize block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus-1ring-inset focus:ring-blueGray-800 text-sm">
                            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                            @foreach ($this->listsForFields['company'] as $key => $value)
                                 <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if($errors->has('subscription.company_id'))
                        <div class="text-red-500 text-sm">
                            {{ $errors->first('subscription.company_id') }}
                        </div>
                    @endif
                </div>

                <div class="sm:col-span-4">
                    <label for="user_id" class="block text-sm font-medium leading-6 text-gray-900">Person In Charge</label>
                    <div class="mt-2">
                        <select id="user_id" name="user_id" autocomplete="user_id" wire:model="subscription.user_id" disabled
                            class="font-medium capitalize block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus-1ring-inset focus:ring-blueGray-800 text-sm">
                            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                            @foreach ($this->listsForFields['user'] as $key => $value)
                                 <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if($errors->has('subscription.user_id'))
                        <div class="text-red-500 text-sm">
                            {{ $errors->first('subscription.user_id') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Package Type</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Package Details</p>
            </div>

            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">

                <div class="sm:col-span-4">
                    <label for="package_id" class="block text-sm font-medium leading-6 text-gray-900">Package</label>
                    <div class="mt-2">
                        <select id="package_id" name="package_id" autocomplete="package_id" wire:model="subscription.package_id"
                            class="font-medium capitalize block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus-1ring-inset focus:ring-blueGray-800 text-sm">
                            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                            @foreach ($this->listsForFields['package'] as $key => $value)
                                 <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>
                     @if($errors->has('subscription.package_id'))
                        <div class="text-red-500 text-sm">
                            {{ $errors->first('subscription.package_id') }}
                        </div>
                    @endif
                </div>

                <div class="sm:col-span-full col-span-full">
                    <label for="package_type" class="block text-sm font-medium leading-6 text-gray-900">Subscription Type</label>
                    <div class="flex gap-x-2">
                        <label class="inline-flex items-center text-sm">
                            <input type="radio" name="package_type" value="monthly" wire:model="subscription.package_type">
                            <span class="ml-2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 text-sm leading-6">Monthly</span>
                        </label>

                        <label class="inline-flex items-center mr-4 text-sm">
                            <input type="radio" name="package_type" value="annually" wire:model="subscription.package_type">
                            <span class="ml-2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 text-sm leading-6">Annually</span>
                        </label>
                    </div>
                     @if($errors->has('subscription.package_type'))
                        <div class="text-red-500 text-sm">
                            {{ $errors->first('subscription.package_type') }}
                        </div>
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <label for="start_date" class="block text-sm font-medium leading-6 text-gray-900"><span
                            class="text-red-500">*</span> Start Date</label>
                    <div class="mt-2">
                        <input type="date" wire:model="subscription.start_date"
                            class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                    </div>
                    @if($errors->has('subscription.start_date'))
                        <div class="text-red-500 text-sm">
                            {{ $errors->first('subscription.start_date') }}
                        </div>
                    @endif
                </div>

                 <div class="sm:col-span-2">
                    <label for="end_date" class="block text-sm font-medium leading-6 text-gray-900"><span
                            class="text-red-500">*</span> End Date</label>
                    <div class="mt-2">
                        <input type="date" wire:model="subscription.end_date"
                            class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                    </div>
                    @if($errors->has('subscription.end_date'))
                        <div class="text-red-500 text-sm">
                            {{ $errors->first('subscription.end_date') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-4">
        <a href="{{ route('admin.subscriptions.index') }}"
            class="rounded-md border border-blueGray-800 px-3 py-2 text-sm font-semibold text-blueGray-800 shadow-sm">
            {{ trans('global.cancel') }}
        </a>
        <button type="submit"
            class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-600">Save</button>
    </div>
</form>
