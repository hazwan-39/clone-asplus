<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('account.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.account.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="account.code" step="1">
        <div class="validation-message">
            {{ $errors->first('account.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('account.account_type_id') ? 'invalid' : '' }}">
        <label class="form-label" for="account_type">{{ trans('cruds.account.fields.account_type') }}</label>
        <x-select-list class="form-control" id="account_type" name="account_type" :options="$this->listsForFields['account_type']" wire:model="account.account_type_id" />
        <div class="validation-message">
            {{ $errors->first('account.account_type_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.account_type_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('account.type_id') ? 'invalid' : '' }}">
        <label class="form-label" for="type">{{ trans('cruds.account.fields.type') }}</label>
        <x-select-list class="form-control" id="type" name="type" :options="$this->listsForFields['type']" wire:model="account.type_id" />
        <div class="validation-message">
            {{ $errors->first('account.type_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.type_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('account.parent_account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="parent_account">{{ trans('cruds.account.fields.parent_account') }}</label>
        <x-select-list class="form-control" id="parent_account" name="parent_account" :options="$this->listsForFields['parent_account']" wire:model="account.parent_account_id" />
        <div class="validation-message">
            {{ $errors->first('account.parent_account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.parent_account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('account.name') ? 'invalid' : '' }}">
        <label class="form-label required" for="name">{{ trans('cruds.account.fields.name') }}</label>
        <input class="form-control" type="text" name="name" id="name" required wire:model.defer="account.name">
        <div class="validation-message">
            {{ $errors->first('account.name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('account.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.account.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="account.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('account.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('account.balance') ? 'invalid' : '' }}">
        <label class="form-label" for="balance">{{ trans('cruds.account.fields.balance') }}</label>
        <input class="form-control" type="number" name="balance" id="balance" wire:model.defer="account.balance" step="0.01">
        <div class="validation-message">
            {{ $errors->first('account.balance') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.balance_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('account.is_default') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="is_default" id="is_default" wire:model.defer="account.is_default">
        <label class="form-label inline ml-1" for="is_default">{{ trans('cruds.account.fields.is_default') }}</label>
        <div class="validation-message">
            {{ $errors->first('account.is_default') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.is_default_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('account.is_active') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.account.fields.is_active') }}</label>
        <select class="form-control" wire:model="account.is_active">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['is_active'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('account.is_active') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.account.fields.is_active_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>