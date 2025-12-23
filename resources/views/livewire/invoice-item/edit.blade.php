<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('invoiceItem.invoice_id') ? 'invalid' : '' }}">
        <label class="form-label" for="invoice">{{ trans('cruds.invoiceItem.fields.invoice') }}</label>
        <x-select-list class="form-control" id="invoice" name="invoice" :options="$this->listsForFields['invoice']" wire:model="invoiceItem.invoice_id" />
        <div class="validation-message">
            {{ $errors->first('invoiceItem.invoice_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoiceItem.fields.invoice_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoiceItem.account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="account">{{ trans('cruds.invoiceItem.fields.account') }}</label>
        <x-select-list class="form-control" id="account" name="account" :options="$this->listsForFields['account']" wire:model="invoiceItem.account_id" />
        <div class="validation-message">
            {{ $errors->first('invoiceItem.account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoiceItem.fields.account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoiceItem.product_id') ? 'invalid' : '' }}">
        <label class="form-label" for="product">{{ trans('cruds.invoiceItem.fields.product') }}</label>
        <x-select-list class="form-control" id="product" name="product" :options="$this->listsForFields['product']" wire:model="invoiceItem.product_id" />
        <div class="validation-message">
            {{ $errors->first('invoiceItem.product_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoiceItem.fields.product_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoiceItem.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.invoiceItem.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="invoiceItem.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('invoiceItem.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoiceItem.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoiceItem.quantity') ? 'invalid' : '' }}">
        <label class="form-label" for="quantity">{{ trans('cruds.invoiceItem.fields.quantity') }}</label>
        <input class="form-control" type="number" name="quantity" id="quantity" wire:model.defer="invoiceItem.quantity" step="1">
        <div class="validation-message">
            {{ $errors->first('invoiceItem.quantity') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoiceItem.fields.quantity_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoiceItem.price') ? 'invalid' : '' }}">
        <label class="form-label" for="price">{{ trans('cruds.invoiceItem.fields.price') }}</label>
        <input class="form-control" type="number" name="price" id="price" wire:model.defer="invoiceItem.price" step="0.01">
        <div class="validation-message">
            {{ $errors->first('invoiceItem.price') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoiceItem.fields.price_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoiceItem.tax_id') ? 'invalid' : '' }}">
        <label class="form-label" for="tax">{{ trans('cruds.invoiceItem.fields.tax') }}</label>
        <x-select-list class="form-control" id="tax" name="tax" :options="$this->listsForFields['tax']" wire:model="invoiceItem.tax_id" />
        <div class="validation-message">
            {{ $errors->first('invoiceItem.tax_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoiceItem.fields.tax_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('invoiceItem.total') ? 'invalid' : '' }}">
        <label class="form-label" for="total">{{ trans('cruds.invoiceItem.fields.total') }}</label>
        <input class="form-control" type="number" name="total" id="total" wire:model.defer="invoiceItem.total" step="0.01">
        <div class="validation-message">
            {{ $errors->first('invoiceItem.total') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.invoiceItem.fields.total_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.invoice-items.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>