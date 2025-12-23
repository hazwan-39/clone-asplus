<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('contact.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.contact.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="contact.code" step="1">
        <div class="validation-message">
            {{ $errors->first('contact.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.company_name') ? 'invalid' : '' }}">
        <label class="form-label" for="company_name">{{ trans('cruds.contact.fields.company_name') }}</label>
        <input class="form-control" type="text" name="company_name" id="company_name" wire:model.defer="contact.company_name">
        <div class="validation-message">
            {{ $errors->first('contact.company_name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.company_name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.name') ? 'invalid' : '' }}">
        <label class="form-label" for="name">{{ trans('cruds.contact.fields.name') }}</label>
        <input class="form-control" type="text" name="name" id="name" wire:model.defer="contact.name">
        <div class="validation-message">
            {{ $errors->first('contact.name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.registration_no') ? 'invalid' : '' }}">
        <label class="form-label" for="registration_no">{{ trans('cruds.contact.fields.registration_no') }}</label>
        <input class="form-control" type="text" name="registration_no" id="registration_no" wire:model.defer="contact.registration_no">
        <div class="validation-message">
            {{ $errors->first('contact.registration_no') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.registration_no_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.type') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.contact.fields.type') }}</label>
        <select class="form-control" wire:model="contact.type">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['type'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('contact.type') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.type_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.email') ? 'invalid' : '' }}">
        <label class="form-label" for="email">{{ trans('cruds.contact.fields.email') }}</label>
        <input class="form-control" type="email" name="email" id="email" wire:model.defer="contact.email">
        <div class="validation-message">
            {{ $errors->first('contact.email') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.email_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.phone_no') ? 'invalid' : '' }}">
        <label class="form-label" for="phone_no">{{ trans('cruds.contact.fields.phone_no') }}</label>
        <input class="form-control" type="text" name="phone_no" id="phone_no" wire:model.defer="contact.phone_no">
        <div class="validation-message">
            {{ $errors->first('contact.phone_no') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.phone_no_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.address') ? 'invalid' : '' }}">
        <label class="form-label" for="address">{{ trans('cruds.contact.fields.address') }}</label>
        <textarea class="form-control" name="address" id="address" wire:model.defer="contact.address" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('contact.address') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.address_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.city') ? 'invalid' : '' }}">
        <label class="form-label" for="city">{{ trans('cruds.contact.fields.city') }}</label>
        <input class="form-control" type="text" name="city" id="city" wire:model.defer="contact.city">
        <div class="validation-message">
            {{ $errors->first('contact.city') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.city_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.state') ? 'invalid' : '' }}">
        <label class="form-label" for="state">{{ trans('cruds.contact.fields.state') }}</label>
        <input class="form-control" type="text" name="state" id="state" wire:model.defer="contact.state">
        <div class="validation-message">
            {{ $errors->first('contact.state') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.state_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.postcode') ? 'invalid' : '' }}">
        <label class="form-label" for="postcode">{{ trans('cruds.contact.fields.postcode') }}</label>
        <input class="form-control" type="number" name="postcode" id="postcode" wire:model.defer="contact.postcode" step="1">
        <div class="validation-message">
            {{ $errors->first('contact.postcode') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.postcode_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.country') ? 'invalid' : '' }}">
        <label class="form-label" for="country">{{ trans('cruds.contact.fields.country') }}</label>
        <input class="form-control" type="text" name="country" id="country" wire:model.defer="contact.country">
        <div class="validation-message">
            {{ $errors->first('contact.country') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.country_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.is_billing') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="is_billing" id="is_billing" wire:model.defer="contact.is_billing">
        <label class="form-label inline ml-1" for="is_billing">{{ trans('cruds.contact.fields.is_billing') }}</label>
        <div class="validation-message">
            {{ $errors->first('contact.is_billing') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.is_billing_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.is_shipping') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="is_shipping" id="is_shipping" wire:model.defer="contact.is_shipping">
        <label class="form-label inline ml-1" for="is_shipping">{{ trans('cruds.contact.fields.is_shipping') }}</label>
        <div class="validation-message">
            {{ $errors->first('contact.is_shipping') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.is_shipping_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.remark') ? 'invalid' : '' }}">
        <label class="form-label" for="remark">{{ trans('cruds.contact.fields.remark') }}</label>
        <textarea class="form-control" name="remark" id="remark" wire:model.defer="contact.remark" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('contact.remark') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.remark_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('contact.is_active') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.contact.fields.is_active') }}</label>
        <select class="form-control" wire:model="contact.is_active">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['is_active'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('contact.is_active') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.contact.fields.is_active_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>