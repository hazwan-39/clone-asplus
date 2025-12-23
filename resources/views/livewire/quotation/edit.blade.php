<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('quotation.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.quotation.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="quotation.code" step="1">
        <div class="validation-message">
            {{ $errors->first('quotation.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.quotation_number') ? 'invalid' : '' }}">
        <label class="form-label" for="quotation_number">{{ trans('cruds.quotation.fields.quotation_number') }}</label>
        <input class="form-control" type="text" name="quotation_number" id="quotation_number" wire:model.defer="quotation.quotation_number">
        <div class="validation-message">
            {{ $errors->first('quotation.quotation_number') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.quotation_number_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.customer_id') ? 'invalid' : '' }}">
        <label class="form-label" for="customer">{{ trans('cruds.quotation.fields.customer') }}</label>
        <x-select-list class="form-control" id="customer" name="customer" :options="$this->listsForFields['customer']" wire:model="quotation.customer_id" />
        <div class="validation-message">
            {{ $errors->first('quotation.customer_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.customer_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.issue_date') ? 'invalid' : '' }}">
        <label class="form-label" for="issue_date">{{ trans('cruds.quotation.fields.issue_date') }}</label>
        <x-date-picker class="form-control" wire:model="quotation.issue_date" id="issue_date" name="issue_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('quotation.issue_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.issue_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.expiry_date') ? 'invalid' : '' }}">
        <label class="form-label" for="expiry_date">{{ trans('cruds.quotation.fields.expiry_date') }}</label>
        <x-date-picker class="form-control" wire:model="quotation.expiry_date" id="expiry_date" name="expiry_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('quotation.expiry_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.expiry_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.payment_term_id') ? 'invalid' : '' }}">
        <label class="form-label" for="payment_term">{{ trans('cruds.quotation.fields.payment_term') }}</label>
        <x-select-list class="form-control" id="payment_term" name="payment_term" :options="$this->listsForFields['payment_term']" wire:model="quotation.payment_term_id" />
        <div class="validation-message">
            {{ $errors->first('quotation.payment_term_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.payment_term_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.quotation.fields.status') }}</label>
        <select class="form-control" wire:model="quotation.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('quotation.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.status_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.total_amount') ? 'invalid' : '' }}">
        <label class="form-label" for="total_amount">{{ trans('cruds.quotation.fields.total_amount') }}</label>
        <input class="form-control" type="number" name="total_amount" id="total_amount" wire:model.defer="quotation.total_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('quotation.total_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.total_amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.quotation.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="quotation.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('quotation.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.quotation_file') ? 'invalid' : '' }}">
        <label class="form-label" for="file">{{ trans('cruds.quotation.fields.file') }}</label>
        <x-dropzone id="file" name="file" action="{{ route('admin.quotations.storeMedia') }}" collection-name="quotation_file" max-file-size="2" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.quotation_file') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.file_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotation.remark') ? 'invalid' : '' }}">
        <label class="form-label" for="remark">{{ trans('cruds.quotation.fields.remark') }}</label>
        <textarea class="form-control" name="remark" id="remark" wire:model.defer="quotation.remark" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('quotation.remark') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotation.fields.remark_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.quotations.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>