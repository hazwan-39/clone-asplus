<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('paymentTerm.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.paymentTerm.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="paymentTerm.code" step="1">
        <div class="validation-message">
            {{ $errors->first('paymentTerm.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.paymentTerm.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('paymentTerm.name') ? 'invalid' : '' }}">
        <label class="form-label required" for="name">{{ trans('cruds.paymentTerm.fields.name') }}</label>
        <input class="form-control" type="text" name="name" id="name" required wire:model.defer="paymentTerm.name">
        <div class="validation-message">
            {{ $errors->first('paymentTerm.name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.paymentTerm.fields.name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('paymentTerm.days_until_due') ? 'invalid' : '' }}">
        <label class="form-label required" for="days_until_due">{{ trans('cruds.paymentTerm.fields.days_until_due') }}</label>
        <input class="form-control" type="number" name="days_until_due" id="days_until_due" required wire:model.defer="paymentTerm.days_until_due" step="1">
        <div class="validation-message">
            {{ $errors->first('paymentTerm.days_until_due') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.paymentTerm.fields.days_until_due_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('paymentTerm.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.paymentTerm.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="paymentTerm.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('paymentTerm.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.paymentTerm.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('paymentTerm.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.paymentTerm.fields.status') }}</label>
        <select class="form-control" wire:model="paymentTerm.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('paymentTerm.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.paymentTerm.fields.status_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.payment-terms.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>