<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('systemType.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.systemType.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="systemType.code" step="1">
        <div class="validation-message">
            {{ $errors->first('systemType.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.systemType.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('systemType.name') ? 'invalid' : '' }}">
        <label class="form-label" for="name">{{ trans('cruds.systemType.fields.name') }}</label>
        <input class="form-control" type="text" name="name" id="name" wire:model.defer="systemType.name">
        <div class="validation-message">
            {{ $errors->first('systemType.name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.systemType.fields.name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('systemType.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.systemType.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="systemType.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('systemType.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.systemType.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('systemType.normal_balance') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.systemType.fields.normal_balance') }}</label>
        <select class="form-control" wire:model="systemType.normal_balance">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['normal_balance'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('systemType.normal_balance') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.systemType.fields.normal_balance_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.system-types.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>