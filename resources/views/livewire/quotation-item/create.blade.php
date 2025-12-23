<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('quotationItem.quotation_id') ? 'invalid' : '' }}">
        <label class="form-label" for="quotation">{{ trans('cruds.quotationItem.fields.quotation') }}</label>
        <x-select-list class="form-control" id="quotation" name="quotation" :options="$this->listsForFields['quotation']" wire:model="quotationItem.quotation_id" />
        <div class="validation-message">
            {{ $errors->first('quotationItem.quotation_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotationItem.fields.quotation_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotationItem.product_id') ? 'invalid' : '' }}">
        <label class="form-label" for="product">{{ trans('cruds.quotationItem.fields.product') }}</label>
        <x-select-list class="form-control" id="product" name="product" :options="$this->listsForFields['product']" wire:model="quotationItem.product_id" />
        <div class="validation-message">
            {{ $errors->first('quotationItem.product_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotationItem.fields.product_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotationItem.account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="account">{{ trans('cruds.quotationItem.fields.account') }}</label>
        <x-select-list class="form-control" id="account" name="account" :options="$this->listsForFields['account']" wire:model="quotationItem.account_id" />
        <div class="validation-message">
            {{ $errors->first('quotationItem.account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotationItem.fields.account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotationItem.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.quotationItem.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="quotationItem.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('quotationItem.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotationItem.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotationItem.quantity') ? 'invalid' : '' }}">
        <label class="form-label" for="quantity">{{ trans('cruds.quotationItem.fields.quantity') }}</label>
        <input class="form-control" type="number" name="quantity" id="quantity" wire:model.defer="quotationItem.quantity" step="1">
        <div class="validation-message">
            {{ $errors->first('quotationItem.quantity') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotationItem.fields.quantity_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotationItem.price') ? 'invalid' : '' }}">
        <label class="form-label" for="price">{{ trans('cruds.quotationItem.fields.price') }}</label>
        <input class="form-control" type="number" name="price" id="price" wire:model.defer="quotationItem.price" step="0.01">
        <div class="validation-message">
            {{ $errors->first('quotationItem.price') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotationItem.fields.price_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotationItem.total_amount') ? 'invalid' : '' }}">
        <label class="form-label" for="total_amount">{{ trans('cruds.quotationItem.fields.total_amount') }}</label>
        <input class="form-control" type="number" name="total_amount" id="total_amount" wire:model.defer="quotationItem.total_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('quotationItem.total_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotationItem.fields.total_amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('quotationItem.tax_id') ? 'invalid' : '' }}">
        <label class="form-label" for="tax">{{ trans('cruds.quotationItem.fields.tax') }}</label>
        <x-select-list class="form-control" id="tax" name="tax" :options="$this->listsForFields['tax']" wire:model="quotationItem.tax_id" />
        <div class="validation-message">
            {{ $errors->first('quotationItem.tax_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.quotationItem.fields.tax_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.quotation-items.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>