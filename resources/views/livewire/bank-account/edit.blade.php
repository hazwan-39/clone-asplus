<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('bankAccount.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.bankAccount.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="bankAccount.code" step="1">
        <div class="validation-message">
            {{ $errors->first('bankAccount.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankAccount.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankAccount.account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="account">{{ trans('cruds.bankAccount.fields.account') }}</label>
        <x-select-list class="form-control" id="account" name="account" :options="$this->listsForFields['account']" wire:model="bankAccount.account_id" />
        <div class="validation-message">
            {{ $errors->first('bankAccount.account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankAccount.fields.account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankAccount.bank_name') ? 'invalid' : '' }}">
        <label class="form-label required" for="bank_name">{{ trans('cruds.bankAccount.fields.bank_name') }}</label>
        <input class="form-control" type="text" name="bank_name" id="bank_name" required wire:model.defer="bankAccount.bank_name">
        <div class="validation-message">
            {{ $errors->first('bankAccount.bank_name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankAccount.fields.bank_name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankAccount.account_number') ? 'invalid' : '' }}">
        <label class="form-label" for="account_number">{{ trans('cruds.bankAccount.fields.account_number') }}</label>
        <input class="form-control" type="number" name="account_number" id="account_number" wire:model.defer="bankAccount.account_number" step="1">
        <div class="validation-message">
            {{ $errors->first('bankAccount.account_number') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankAccount.fields.account_number_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankAccount.account_holder_name') ? 'invalid' : '' }}">
        <label class="form-label" for="account_holder_name">{{ trans('cruds.bankAccount.fields.account_holder_name') }}</label>
        <input class="form-control" type="text" name="account_holder_name" id="account_holder_name" wire:model.defer="bankAccount.account_holder_name">
        <div class="validation-message">
            {{ $errors->first('bankAccount.account_holder_name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankAccount.fields.account_holder_name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankAccount.opening_balance') ? 'invalid' : '' }}">
        <label class="form-label" for="opening_balance">{{ trans('cruds.bankAccount.fields.opening_balance') }}</label>
        <input class="form-control" type="number" name="opening_balance" id="opening_balance" wire:model.defer="bankAccount.opening_balance" step="0.01">
        <div class="validation-message">
            {{ $errors->first('bankAccount.opening_balance') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankAccount.fields.opening_balance_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankAccount.current_balance') ? 'invalid' : '' }}">
        <label class="form-label" for="current_balance">{{ trans('cruds.bankAccount.fields.current_balance') }}</label>
        <input class="form-control" type="number" name="current_balance" id="current_balance" wire:model.defer="bankAccount.current_balance" step="0.01">
        <div class="validation-message">
            {{ $errors->first('bankAccount.current_balance') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankAccount.fields.current_balance_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>