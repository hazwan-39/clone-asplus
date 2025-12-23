<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('tax.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.tax.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="tax.code" step="1">
        <div class="validation-message">
            {{ $errors->first('tax.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.tax.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('tax.tax_name') ? 'invalid' : '' }}">
        <label class="form-label" for="tax_name">{{ trans('cruds.tax.fields.tax_name') }}</label>
        <input class="form-control" type="text" name="tax_name" id="tax_name" wire:model.defer="tax.tax_name">
        <div class="validation-message">
            {{ $errors->first('tax.tax_name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.tax.fields.tax_name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('tax.tax_rate') ? 'invalid' : '' }}">
        <label class="form-label" for="tax_rate">{{ trans('cruds.tax.fields.tax_rate') }}</label>
        <input class="form-control" type="number" name="tax_rate" id="tax_rate" wire:model.defer="tax.tax_rate" step="1">
        <div class="validation-message">
            {{ $errors->first('tax.tax_rate') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.tax.fields.tax_rate_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('tax.tax_type') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.tax.fields.tax_type') }}</label>
        <select class="form-control" wire:model="tax.tax_type">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['tax_type'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('tax.tax_type') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.tax.fields.tax_type_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('tax.is_compound') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="is_compound" id="is_compound" wire:model.defer="tax.is_compound">
        <label class="form-label inline ml-1" for="is_compound">{{ trans('cruds.tax.fields.is_compound') }}</label>
        <div class="validation-message">
            {{ $errors->first('tax.is_compound') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.tax.fields.is_compound_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('tax.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.tax.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="tax.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('tax.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.tax.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('tax.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.tax.fields.status') }}</label>
        <select class="form-control" wire:model="tax.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('tax.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.tax.fields.status_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.taxes.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>