<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('bankTransaction.bank_account_id') ? 'invalid' : '' }}">
        <label class="form-label required" for="bank_account">{{ trans('cruds.bankTransaction.fields.bank_account') }}</label>
        <x-select-list class="form-control" required id="bank_account" name="bank_account" :options="$this->listsForFields['bank_account']" wire:model="bankTransaction.bank_account_id" />
        <div class="validation-message">
            {{ $errors->first('bankTransaction.bank_account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankTransaction.fields.bank_account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankTransaction.transaction_date') ? 'invalid' : '' }}">
        <label class="form-label required" for="transaction_date">{{ trans('cruds.bankTransaction.fields.transaction_date') }}</label>
        <x-date-picker class="form-control" required wire:model="bankTransaction.transaction_date" id="transaction_date" name="transaction_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('bankTransaction.transaction_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankTransaction.fields.transaction_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankTransaction.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.bankTransaction.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="bankTransaction.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('bankTransaction.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankTransaction.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankTransaction.amount') ? 'invalid' : '' }}">
        <label class="form-label required" for="amount">{{ trans('cruds.bankTransaction.fields.amount') }}</label>
        <input class="form-control" type="number" name="amount" id="amount" required wire:model.defer="bankTransaction.amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('bankTransaction.amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankTransaction.fields.amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankTransaction.transaction_type') ? 'invalid' : '' }}">
        <label class="form-label required">{{ trans('cruds.bankTransaction.fields.transaction_type') }}</label>
        <select class="form-control" wire:model="bankTransaction.transaction_type">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['transaction_type'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('bankTransaction.transaction_type') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankTransaction.fields.transaction_type_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('bankTransaction.related_journal_entry_id') ? 'invalid' : '' }}">
        <label class="form-label" for="related_journal_entry">{{ trans('cruds.bankTransaction.fields.related_journal_entry') }}</label>
        <x-select-list class="form-control" id="related_journal_entry" name="related_journal_entry" :options="$this->listsForFields['related_journal_entry']" wire:model="bankTransaction.related_journal_entry_id" />
        <div class="validation-message">
            {{ $errors->first('bankTransaction.related_journal_entry_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.bankTransaction.fields.related_journal_entry_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.bank-transactions.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>