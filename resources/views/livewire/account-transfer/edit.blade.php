<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('accountTransfer.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.accountTransfer.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="accountTransfer.code" step="1">
        <div class="validation-message">
            {{ $errors->first('accountTransfer.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.accountTransfer.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('accountTransfer.from_account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="from_account">{{ trans('cruds.accountTransfer.fields.from_account') }}</label>
        <x-select-list class="form-control" id="from_account" name="from_account" :options="$this->listsForFields['from_account']" wire:model="accountTransfer.from_account_id" />
        <div class="validation-message">
            {{ $errors->first('accountTransfer.from_account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.accountTransfer.fields.from_account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('accountTransfer.to_account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="to_account">{{ trans('cruds.accountTransfer.fields.to_account') }}</label>
        <x-select-list class="form-control" id="to_account" name="to_account" :options="$this->listsForFields['to_account']" wire:model="accountTransfer.to_account_id" />
        <div class="validation-message">
            {{ $errors->first('accountTransfer.to_account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.accountTransfer.fields.to_account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('accountTransfer.transfer_date') ? 'invalid' : '' }}">
        <label class="form-label" for="transfer_date">{{ trans('cruds.accountTransfer.fields.transfer_date') }}</label>
        <x-date-picker class="form-control" wire:model="accountTransfer.transfer_date" id="transfer_date" name="transfer_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('accountTransfer.transfer_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.accountTransfer.fields.transfer_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('accountTransfer.amount') ? 'invalid' : '' }}">
        <label class="form-label" for="amount">{{ trans('cruds.accountTransfer.fields.amount') }}</label>
        <input class="form-control" type="number" name="amount" id="amount" wire:model.defer="accountTransfer.amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('accountTransfer.amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.accountTransfer.fields.amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('accountTransfer.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.accountTransfer.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="accountTransfer.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('accountTransfer.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.accountTransfer.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('accountTransfer.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.accountTransfer.fields.status') }}</label>
        <select class="form-control" wire:model="accountTransfer.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('accountTransfer.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.accountTransfer.fields.status_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('accountTransfer.related_journal_entry_id') ? 'invalid' : '' }}">
        <label class="form-label" for="related_journal_entry">{{ trans('cruds.accountTransfer.fields.related_journal_entry') }}</label>
        <x-select-list class="form-control" id="related_journal_entry" name="related_journal_entry" :options="$this->listsForFields['related_journal_entry']" wire:model="accountTransfer.related_journal_entry_id" />
        <div class="validation-message">
            {{ $errors->first('accountTransfer.related_journal_entry_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.accountTransfer.fields.related_journal_entry_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.account-transfers.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>