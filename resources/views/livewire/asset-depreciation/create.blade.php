<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('assetDepreciation.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.assetDepreciation.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="assetDepreciation.code" step="1">
        <div class="validation-message">
            {{ $errors->first('assetDepreciation.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetDepreciation.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('assetDepreciation.asset_id') ? 'invalid' : '' }}">
        <label class="form-label" for="asset">{{ trans('cruds.assetDepreciation.fields.asset') }}</label>
        <x-select-list class="form-control" id="asset" name="asset" :options="$this->listsForFields['asset']" wire:model="assetDepreciation.asset_id" />
        <div class="validation-message">
            {{ $errors->first('assetDepreciation.asset_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetDepreciation.fields.asset_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('assetDepreciation.date') ? 'invalid' : '' }}">
        <label class="form-label" for="date">{{ trans('cruds.assetDepreciation.fields.date') }}</label>
        <x-date-picker class="form-control" wire:model="assetDepreciation.date" id="date" name="date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('assetDepreciation.date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetDepreciation.fields.date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('assetDepreciation.amount') ? 'invalid' : '' }}">
        <label class="form-label" for="amount">{{ trans('cruds.assetDepreciation.fields.amount') }}</label>
        <input class="form-control" type="number" name="amount" id="amount" wire:model.defer="assetDepreciation.amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('assetDepreciation.amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetDepreciation.fields.amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('assetDepreciation.cumulative_depreciation') ? 'invalid' : '' }}">
        <label class="form-label" for="cumulative_depreciation">{{ trans('cruds.assetDepreciation.fields.cumulative_depreciation') }}</label>
        <input class="form-control" type="number" name="cumulative_depreciation" id="cumulative_depreciation" wire:model.defer="assetDepreciation.cumulative_depreciation" step="0.01">
        <div class="validation-message">
            {{ $errors->first('assetDepreciation.cumulative_depreciation') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetDepreciation.fields.cumulative_depreciation_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('assetDepreciation.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.assetDepreciation.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="assetDepreciation.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('assetDepreciation.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetDepreciation.fields.description_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.asset-depreciations.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>