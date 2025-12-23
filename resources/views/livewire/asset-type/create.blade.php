<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('assetType.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.assetType.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="assetType.code" step="1">
        <div class="validation-message">
            {{ $errors->first('assetType.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetType.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('assetType.name') ? 'invalid' : '' }}">
        <label class="form-label" for="name">{{ trans('cruds.assetType.fields.name') }}</label>
        <input class="form-control" type="text" name="name" id="name" wire:model.defer="assetType.name">
        <div class="validation-message">
            {{ $errors->first('assetType.name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetType.fields.name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('assetType.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.assetType.fields.description') }}</label>
        <input class="form-control" type="text" name="description" id="description" wire:model.defer="assetType.description">
        <div class="validation-message">
            {{ $errors->first('assetType.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetType.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('assetType.is_active') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.assetType.fields.is_active') }}</label>
        <select class="form-control" wire:model="assetType.is_active">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['is_active'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('assetType.is_active') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.assetType.fields.is_active_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.asset-types.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>