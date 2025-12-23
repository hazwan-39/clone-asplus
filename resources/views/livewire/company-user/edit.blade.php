<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('companyUser.company_id') ? 'invalid' : '' }}">
        <label class="form-label" for="company">{{ trans('cruds.companyUser.fields.company') }}</label>
        <x-select-list class="form-control" id="company" name="company" :options="$this->listsForFields['company']" wire:model="companyUser.company_id" />
        <div class="validation-message">
            {{ $errors->first('companyUser.company_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.companyUser.fields.company_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('companyUser.user_id') ? 'invalid' : '' }}">
        <label class="form-label" for="user">{{ trans('cruds.companyUser.fields.user') }}</label>
        <x-select-list class="form-control" id="user" name="user" :options="$this->listsForFields['user']" wire:model="companyUser.user_id" />
        <div class="validation-message">
            {{ $errors->first('companyUser.user_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.companyUser.fields.user_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('companyUser.role_id') ? 'invalid' : '' }}">
        <label class="form-label" for="role">{{ trans('cruds.companyUser.fields.role') }}</label>
        <x-select-list class="form-control" id="role" name="role" :options="$this->listsForFields['role']" wire:model="companyUser.role_id" />
        <div class="validation-message">
            {{ $errors->first('companyUser.role_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.companyUser.fields.role_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.company-users.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>