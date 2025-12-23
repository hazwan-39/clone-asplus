<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('purchaseOrderItem.purchase_order_id') ? 'invalid' : '' }}">
        <label class="form-label" for="purchase_order">{{ trans('cruds.purchaseOrderItem.fields.purchase_order') }}</label>
        <x-select-list class="form-control" id="purchase_order" name="purchase_order" :options="$this->listsForFields['purchase_order']" wire:model="purchaseOrderItem.purchase_order_id" />
        <div class="validation-message">
            {{ $errors->first('purchaseOrderItem.purchase_order_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrderItem.fields.purchase_order_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrderItem.product_id') ? 'invalid' : '' }}">
        <label class="form-label" for="product">{{ trans('cruds.purchaseOrderItem.fields.product') }}</label>
        <x-select-list class="form-control" id="product" name="product" :options="$this->listsForFields['product']" wire:model="purchaseOrderItem.product_id" />
        <div class="validation-message">
            {{ $errors->first('purchaseOrderItem.product_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrderItem.fields.product_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrderItem.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.purchaseOrderItem.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="purchaseOrderItem.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('purchaseOrderItem.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrderItem.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrderItem.quantity') ? 'invalid' : '' }}">
        <label class="form-label" for="quantity">{{ trans('cruds.purchaseOrderItem.fields.quantity') }}</label>
        <input class="form-control" type="number" name="quantity" id="quantity" wire:model.defer="purchaseOrderItem.quantity" step="1">
        <div class="validation-message">
            {{ $errors->first('purchaseOrderItem.quantity') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrderItem.fields.quantity_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrderItem.price_per_unit') ? 'invalid' : '' }}">
        <label class="form-label" for="price_per_unit">{{ trans('cruds.purchaseOrderItem.fields.price_per_unit') }}</label>
        <input class="form-control" type="number" name="price_per_unit" id="price_per_unit" wire:model.defer="purchaseOrderItem.price_per_unit" step="0.01">
        <div class="validation-message">
            {{ $errors->first('purchaseOrderItem.price_per_unit') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrderItem.fields.price_per_unit_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrderItem.tax_id') ? 'invalid' : '' }}">
        <label class="form-label" for="tax">{{ trans('cruds.purchaseOrderItem.fields.tax') }}</label>
        <x-select-list class="form-control" id="tax" name="tax" :options="$this->listsForFields['tax']" wire:model="purchaseOrderItem.tax_id" />
        <div class="validation-message">
            {{ $errors->first('purchaseOrderItem.tax_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrderItem.fields.tax_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrderItem.total') ? 'invalid' : '' }}">
        <label class="form-label" for="total">{{ trans('cruds.purchaseOrderItem.fields.total') }}</label>
        <input class="form-control" type="number" name="total" id="total" wire:model.defer="purchaseOrderItem.total" step="0.01">
        <div class="validation-message">
            {{ $errors->first('purchaseOrderItem.total') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrderItem.fields.total_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.purchase-order-items.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>