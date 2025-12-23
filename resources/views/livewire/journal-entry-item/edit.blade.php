<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('journalEntryItem.journal_entry_id') ? 'invalid' : '' }}">
        <label class="form-label" for="journal_entry">{{ trans('cruds.journalEntryItem.fields.journal_entry') }}</label>
        <x-select-list class="form-control" id="journal_entry" name="journal_entry" :options="$this->listsForFields['journal_entry']" wire:model="journalEntryItem.journal_entry_id" />
        <div class="validation-message">
            {{ $errors->first('journalEntryItem.journal_entry_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntryItem.fields.journal_entry_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntryItem.account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="account">{{ trans('cruds.journalEntryItem.fields.account') }}</label>
        <x-select-list class="form-control" id="account" name="account" :options="$this->listsForFields['account']" wire:model="journalEntryItem.account_id" />
        <div class="validation-message">
            {{ $errors->first('journalEntryItem.account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntryItem.fields.account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntryItem.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.journalEntryItem.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="journalEntryItem.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('journalEntryItem.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntryItem.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntryItem.debit_amount') ? 'invalid' : '' }}">
        <label class="form-label" for="debit_amount">{{ trans('cruds.journalEntryItem.fields.debit_amount') }}</label>
        <input class="form-control" type="number" name="debit_amount" id="debit_amount" wire:model.defer="journalEntryItem.debit_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('journalEntryItem.debit_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntryItem.fields.debit_amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntryItem.credit_amount') ? 'invalid' : '' }}">
        <label class="form-label" for="credit_amount">{{ trans('cruds.journalEntryItem.fields.credit_amount') }}</label>
        <input class="form-control" type="number" name="credit_amount" id="credit_amount" wire:model.defer="journalEntryItem.credit_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('journalEntryItem.credit_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntryItem.fields.credit_amount_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.journal-entry-items.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>