<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('asset.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.asset.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="asset.code" step="1">
        <div class="validation-message">
            {{ $errors->first('asset.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.name') ? 'invalid' : '' }}">
        <label class="form-label" for="name">{{ trans('cruds.asset.fields.name') }}</label>
        <input class="form-control" type="text" name="name" id="name" wire:model.defer="asset.name">
        <div class="validation-message">
            {{ $errors->first('asset.name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.asset_type_id') ? 'invalid' : '' }}">
        <label class="form-label" for="asset_type">{{ trans('cruds.asset.fields.asset_type') }}</label>
        <x-select-list class="form-control" id="asset_type" name="asset_type" :options="$this->listsForFields['asset_type']" wire:model="asset.asset_type_id" />
        <div class="validation-message">
            {{ $errors->first('asset.asset_type_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.asset_type_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.purchase_date') ? 'invalid' : '' }}">
        <label class="form-label" for="purchase_date">{{ trans('cruds.asset.fields.purchase_date') }}</label>
        <x-date-picker class="form-control" wire:model="asset.purchase_date" id="purchase_date" name="purchase_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('asset.purchase_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.purchase_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.purchase_price') ? 'invalid' : '' }}">
        <label class="form-label" for="purchase_price">{{ trans('cruds.asset.fields.purchase_price') }}</label>
        <input class="form-control" type="number" name="purchase_price" id="purchase_price" wire:model.defer="asset.purchase_price" step="0.01">
        <div class="validation-message">
            {{ $errors->first('asset.purchase_price') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.purchase_price_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.current_value') ? 'invalid' : '' }}">
        <label class="form-label" for="current_value">{{ trans('cruds.asset.fields.current_value') }}</label>
        <input class="form-control" type="number" name="current_value" id="current_value" wire:model.defer="asset.current_value" step="0.01">
        <div class="validation-message">
            {{ $errors->first('asset.current_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.current_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.depreciation_method') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.asset.fields.depreciation_method') }}</label>
        <select class="form-control" wire:model="asset.depreciation_method">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['depreciation_method'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('asset.depreciation_method') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.depreciation_method_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.useful_life') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.asset.fields.useful_life') }}</label>
        <select class="form-control" wire:model="asset.useful_life">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['useful_life'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('asset.useful_life') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.useful_life_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.location') ? 'invalid' : '' }}">
        <label class="form-label" for="location">{{ trans('cruds.asset.fields.location') }}</label>
        <input class="form-control" type="text" name="location" id="location" wire:model.defer="asset.location">
        <div class="validation-message">
            {{ $errors->first('asset.location') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.location_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.asset.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="asset.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('asset.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('asset.is_active') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.asset.fields.is_active') }}</label>
        <select class="form-control" wire:model="asset.is_active">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['is_active'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('asset.is_active') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.asset.fields.is_active_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>