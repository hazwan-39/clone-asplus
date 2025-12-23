<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('payment.invoice_id') ? 'invalid' : '' }}">
        <label class="form-label required" for="invoice">{{ trans('cruds.payment.fields.invoice') }}</label>
        <x-select-list class="form-control" required id="invoice" name="invoice" :options="$this->listsForFields['invoice']" wire:model="payment.invoice_id" />
        <div class="validation-message">
            {{ $errors->first('payment.invoice_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.invoice_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('payment.payment_date') ? 'invalid' : '' }}">
        <label class="form-label required" for="payment_date">{{ trans('cruds.payment.fields.payment_date') }}</label>
        <x-date-picker class="form-control" required wire:model="payment.payment_date" id="payment_date" name="payment_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('payment.payment_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.payment_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('payment.payment_amount') ? 'invalid' : '' }}">
        <label class="form-label required" for="payment_amount">{{ trans('cruds.payment.fields.payment_amount') }}</label>
        <input class="form-control" type="number" name="payment_amount" id="payment_amount" required wire:model.defer="payment.payment_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('payment.payment_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.payment_amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('payment.payment_method') ? 'invalid' : '' }}">
        <label class="form-label required">{{ trans('cruds.payment.fields.payment_method') }}</label>
        <select class="form-control" wire:model="payment.payment_method">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['payment_method'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('payment.payment_method') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.payment_method_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('payment.payment_reference') ? 'invalid' : '' }}">
        <label class="form-label required" for="payment_reference">{{ trans('cruds.payment.fields.payment_reference') }}</label>
        <input class="form-control" type="text" name="payment_reference" id="payment_reference" required wire:model.defer="payment.payment_reference">
        <div class="validation-message">
            {{ $errors->first('payment.payment_reference') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.payment_reference_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('payment.account_id') ? 'invalid' : '' }}">
        <label class="form-label required" for="account">{{ trans('cruds.payment.fields.account') }}</label>
        <x-select-list class="form-control" required id="account" name="account" :options="$this->listsForFields['account']" wire:model="payment.account_id" />
        <div class="validation-message">
            {{ $errors->first('payment.account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('payment.status') ? 'invalid' : '' }}">
        <label class="form-label required">{{ trans('cruds.payment.fields.status') }}</label>
        <select class="form-control" wire:model="payment.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('payment.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.status_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('payment.remark') ? 'invalid' : '' }}">
        <label class="form-label" for="remark">{{ trans('cruds.payment.fields.remark') }}</label>
        <textarea class="form-control" name="remark" id="remark" wire:model.defer="payment.remark" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('payment.remark') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.remark_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.payment_file') ? 'invalid' : '' }}">
        <label class="form-label" for="file">{{ trans('cruds.payment.fields.file') }}</label>
        <x-dropzone id="file" name="file" action="{{ route('admin.payments.storeMedia') }}" collection-name="payment_file" max-file-size="2" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.payment_file') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.payment.fields.file_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>