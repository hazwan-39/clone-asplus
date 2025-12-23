<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Edit Account Type</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span
                                class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <div class="sm:col-span-2">
                        <label for="system_type_id" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> {{ trans('cruds.accountType.fields.system_type') }}</label>
                        <div class="mt-2">
                            <select id="system_type_id" name="system_type_id" autocomplete="system_type_id" wire:model="accountType.system_type_id"
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                                <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                                @foreach($this->listsForFields['system_type'] as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($errors->has('accountType.system_type_id'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountType.system_type_id') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="classification" class="block text-sm font-medium leading-6 text-gray-900">{{ trans('cruds.accountType.fields.classification') }}</label>
                        <div class="mt-2">
                            <select id="classification" name="classification" autocomplete="classification" wire:model="accountType.classification" 
                                class="block w-full rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                                <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
                                @foreach($this->listsForFields['classification'] as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($errors->has('accountType.classification'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountType.classification') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label for="code" class="block text-sm font-medium leading-6 text-gray-900">Code</label>
                        <div class="mt-2">
                            <input type="text" name="code" id="code" autocomplete="code" wire:model.defer="accountType.code"
                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                        </div>
                        @if($errors->has('accountType.code'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountType.code') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" autocomplete="name" wire:model.defer="accountType.name"
                                class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6">
                        </div>
                        @if($errors->has('accountType.name'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountType.name') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-4">
                        <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                        <div class="mt-2">
                            <textarea name="description" id="description" wire:model.defer="accountType.description" rows="4" class="block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 sm:text-sm sm:leading-6"></textarea>
                        </div>
                        @if($errors->has('accountType.description'))
                            <div class="text-red-500 text-sm">{{ $errors->first('accountType.description') }}</div>
                        @endif
                    </div>                                     
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="{{ route('admin.account-types.index') }}" class="rounded-md border border-blueGray-800 px-3 py-2 text-sm font-semibold text-blueGray-800 shadow-sm">
                {{ trans('global.cancel') }}
            </a>
            <button type="submit"
                class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Save</button>
        </div>
    </form>
</div>