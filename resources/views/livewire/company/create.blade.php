<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('company.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.company.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="company.code" step="1">
        <div class="validation-message">
            {{ $errors->first('company.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.name') ? 'invalid' : '' }}">
        <label class="form-label" for="name">{{ trans('cruds.company.fields.name') }}</label>
        <input class="form-control" type="text" name="name" id="name" wire:model.defer="company.name">
        <div class="validation-message">
            {{ $errors->first('company.name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.registration_no') ? 'invalid' : '' }}">
        <label class="form-label" for="registration_no">{{ trans('cruds.company.fields.registration_no') }}</label>
        <input class="form-control" type="text" name="registration_no" id="registration_no" wire:model.defer="company.registration_no">
        <div class="validation-message">
            {{ $errors->first('company.registration_no') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.registration_no_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.email') ? 'invalid' : '' }}">
        <label class="form-label" for="email">{{ trans('cruds.company.fields.email') }}</label>
        <input class="form-control" type="email" name="email" id="email" wire:model.defer="company.email">
        <div class="validation-message">
            {{ $errors->first('company.email') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.email_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.phone_no') ? 'invalid' : '' }}">
        <label class="form-label" for="phone_no">{{ trans('cruds.company.fields.phone_no') }}</label>
        <input class="form-control" type="text" name="phone_no" id="phone_no" wire:model.defer="company.phone_no">
        <div class="validation-message">
            {{ $errors->first('company.phone_no') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.phone_no_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.website') ? 'invalid' : '' }}">
        <label class="form-label" for="website">{{ trans('cruds.company.fields.website') }}</label>
        <input class="form-control" type="text" name="website" id="website" wire:model.defer="company.website">
        <div class="validation-message">
            {{ $errors->first('company.website') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.website_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.company_logo') ? 'invalid' : '' }}">
        <label class="form-label" for="logo">{{ trans('cruds.company.fields.logo') }}</label>
        <x-dropzone id="logo" name="logo" action="{{ route('admin.companies.storeMedia') }}" collection-name="company_logo" max-file-size="2" max-width="4096" max-height="4096" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.company_logo') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.logo_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.address') ? 'invalid' : '' }}">
        <label class="form-label" for="address">{{ trans('cruds.company.fields.address') }}</label>
        <textarea class="form-control" name="address" id="address" wire:model.defer="company.address" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('company.address') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.address_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.city') ? 'invalid' : '' }}">
        <label class="form-label" for="city">{{ trans('cruds.company.fields.city') }}</label>
        <input class="form-control" type="text" name="city" id="city" wire:model.defer="company.city">
        <div class="validation-message">
            {{ $errors->first('company.city') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.city_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.state') ? 'invalid' : '' }}">
        <label class="form-label" for="state">{{ trans('cruds.company.fields.state') }}</label>
        <input class="form-control" type="text" name="state" id="state" wire:model.defer="company.state">
        <div class="validation-message">
            {{ $errors->first('company.state') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.state_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.poscode') ? 'invalid' : '' }}">
        <label class="form-label" for="poscode">{{ trans('cruds.company.fields.poscode') }}</label>
        <input class="form-control" type="number" name="poscode" id="poscode" wire:model.defer="company.poscode" step="1">
        <div class="validation-message">
            {{ $errors->first('company.poscode') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.poscode_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.country') ? 'invalid' : '' }}">
        <label class="form-label" for="country">{{ trans('cruds.company.fields.country') }}</label>
        <input class="form-control" type="text" name="country" id="country" wire:model.defer="company.country">
        <div class="validation-message">
            {{ $errors->first('company.country') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.country_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.is_billing') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="is_billing" id="is_billing" wire:model.defer="company.is_billing">
        <label class="form-label inline ml-1" for="is_billing">{{ trans('cruds.company.fields.is_billing') }}</label>
        <div class="validation-message">
            {{ $errors->first('company.is_billing') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.is_billing_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.is_shipping') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="is_shipping" id="is_shipping" wire:model.defer="company.is_shipping">
        <label class="form-label inline ml-1" for="is_shipping">{{ trans('cruds.company.fields.is_shipping') }}</label>
        <div class="validation-message">
            {{ $errors->first('company.is_shipping') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.is_shipping_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('company.financial_year_end') ? 'invalid' : '' }}">
        <label class="form-label" for="financial_year_end">{{ trans('cruds.company.fields.financial_year_end') }}</label>
        <x-date-picker class="form-control" wire:model="company.financial_year_end" id="financial_year_end" name="financial_year_end" picker="date" />
        <div class="validation-message">
            {{ $errors->first('company.financial_year_end') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.company.fields.financial_year_end_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.companies.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>