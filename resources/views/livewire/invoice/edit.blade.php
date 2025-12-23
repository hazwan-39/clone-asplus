<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('invoice.invoice_number') ? 'invalid' : '' }}">
        <label class="form-label" for="invoice_number">{{ trans('cruds.invoice.fields.invoice_number') }}</label>
        <input class="form-control" type="text" name="invoice_number" id="invoice_number" wire:model.defer="invoice.invoice_number">
        <div class="validation-message">
            {{ $errors->first('invoice.invoice_number') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.invoice_number_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoice.issue_date') ? 'invalid' : '' }}">
        <label class="form-label" for="issue_date">{{ trans('cruds.invoice.fields.issue_date') }}</label>
        <x-date-picker class="form-control" wire:model="invoice.issue_date" id="issue_date" name="issue_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('invoice.issue_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.issue_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoice.customer_id') ? 'invalid' : '' }}">
        <label class="form-label required" for="customer">{{ trans('cruds.invoice.fields.customer') }}</label>
        <x-select-list class="form-control" required id="customer" name="customer" :options="$this->listsForFields['customer']" wire:model="invoice.customer_id" />
        <div class="validation-message">
            {{ $errors->first('invoice.customer_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.customer_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoice.due_date') ? 'invalid' : '' }}">
        <label class="form-label required" for="due_date">{{ trans('cruds.invoice.fields.due_date') }}</label>
        <x-date-picker class="form-control" required wire:model="invoice.due_date" id="due_date" name="due_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('invoice.due_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.due_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoice.payment_term_id') ? 'invalid' : '' }}">
        <label class="form-label" for="payment_term">{{ trans('cruds.invoice.fields.payment_term') }}</label>
        <x-select-list class="form-control" id="payment_term" name="payment_term" :options="$this->listsForFields['payment_term']" wire:model="invoice.payment_term_id" />
        <div class="validation-message">
            {{ $errors->first('invoice.payment_term_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.payment_term_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoice.subtotal') ? 'invalid' : '' }}">
        <label class="form-label" for="subtotal">{{ trans('cruds.invoice.fields.subtotal') }}</label>
        <input class="form-control" type="number" name="subtotal" id="subtotal" wire:model.defer="invoice.subtotal" step="0.01">
        <div class="validation-message">
            {{ $errors->first('invoice.subtotal') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.subtotal_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoice.total_amount') ? 'invalid' : '' }}">
        <label class="form-label" for="total_amount">{{ trans('cruds.invoice.fields.total_amount') }}</label>
        <input class="form-control" type="number" name="total_amount" id="total_amount" wire:model.defer="invoice.total_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('invoice.total_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.total_amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoice.remarks') ? 'invalid' : '' }}">
        <label class="form-label" for="remarks">{{ trans('cruds.invoice.fields.remarks') }}</label>
        <textarea class="form-control" name="remarks" id="remarks" wire:model.defer="invoice.remarks" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('invoice.remarks') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.remarks_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.invoice_file') ? 'invalid' : '' }}">
        <label class="form-label" for="file">{{ trans('cruds.invoice.fields.file') }}</label>
        <x-dropzone id="file" name="file" action="{{ route('admin.invoices.storeMedia') }}" collection-name="invoice_file" max-file-size="2" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.invoice_file') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.file_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoice.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.invoice.fields.status') }}</label>
        <select class="form-control" wire:model="invoice.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('invoice.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoice.fields.status_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>