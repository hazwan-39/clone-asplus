<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('transaction.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.transaction.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="transaction.code" step="1">
        <div class="validation-message">
            {{ $errors->first('transaction.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('transaction.date') ? 'invalid' : '' }}">
        <label class="form-label required" for="date">{{ trans('cruds.transaction.fields.date') }}</label>
        <x-date-picker class="form-control" required wire:model="transaction.date" id="date" name="date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('transaction.date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('transaction.account_id') ? 'invalid' : '' }}">
        <label class="form-label required" for="account">{{ trans('cruds.transaction.fields.account') }}</label>
        <x-select-list class="form-control" required id="account" name="account" :options="$this->listsForFields['account']" wire:model="transaction.account_id" />
        <div class="validation-message">
            {{ $errors->first('transaction.account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('transaction.description') ? 'invalid' : '' }}">
        <label class="form-label required" for="description">{{ trans('cruds.transaction.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" required wire:model.defer="transaction.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('transaction.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('transaction.amount') ? 'invalid' : '' }}">
        <label class="form-label required" for="amount">{{ trans('cruds.transaction.fields.amount') }}</label>
        <input class="form-control" type="number" name="amount" id="amount" required wire:model.defer="transaction.amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('transaction.amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('transaction.payment_account_id') ? 'invalid' : '' }}">
        <label class="form-label required" for="payment_account">{{ trans('cruds.transaction.fields.payment_account') }}</label>
        <x-select-list class="form-control" required id="payment_account" name="payment_account" :options="$this->listsForFields['payment_account']" wire:model="transaction.payment_account_id" />
        <div class="validation-message">
            {{ $errors->first('transaction.payment_account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.payment_account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('transaction.total_amount') ? 'invalid' : '' }}">
        <label class="form-label" for="total_amount">{{ trans('cruds.transaction.fields.total_amount') }}</label>
        <input class="form-control" type="number" name="total_amount" id="total_amount" wire:model.defer="transaction.total_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('transaction.total_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.total_amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('transaction.transaction_type') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.transaction.fields.transaction_type') }}</label>
        <select class="form-control" wire:model="transaction.transaction_type">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['transaction_type'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('transaction.transaction_type') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.transaction_type_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.transaction_file') ? 'invalid' : '' }}">
        <label class="form-label" for="file">{{ trans('cruds.transaction.fields.file') }}</label>
        <x-dropzone id="file" name="file" action="{{ route('admin.transactions.storeMedia') }}" collection-name="transaction_file" max-file-size="2" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.transaction_file') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.transaction.fields.file_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>