<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('purchaseOrder.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.purchaseOrder.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="purchaseOrder.code" step="1">
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.supplier_id') ? 'invalid' : '' }}">
        <label class="form-label" for="supplier">{{ trans('cruds.purchaseOrder.fields.supplier') }}</label>
        <x-select-list class="form-control" id="supplier" name="supplier" :options="$this->listsForFields['supplier']" wire:model="purchaseOrder.supplier_id" />
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.supplier_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.supplier_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.order_number') ? 'invalid' : '' }}">
        <label class="form-label" for="order_number">{{ trans('cruds.purchaseOrder.fields.order_number') }}</label>
        <input class="form-control" type="text" name="order_number" id="order_number" wire:model.defer="purchaseOrder.order_number">
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.order_number') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.order_number_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.order_date') ? 'invalid' : '' }}">
        <label class="form-label" for="order_date">{{ trans('cruds.purchaseOrder.fields.order_date') }}</label>
        <x-date-picker class="form-control" wire:model="purchaseOrder.order_date" id="order_date" name="order_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.order_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.order_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.expected_delivery_date') ? 'invalid' : '' }}">
        <label class="form-label" for="expected_delivery_date">{{ trans('cruds.purchaseOrder.fields.expected_delivery_date') }}</label>
        <x-date-picker class="form-control" wire:model="purchaseOrder.expected_delivery_date" id="expected_delivery_date" name="expected_delivery_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.expected_delivery_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.expected_delivery_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.total_amount') ? 'invalid' : '' }}">
        <label class="form-label" for="total_amount">{{ trans('cruds.purchaseOrder.fields.total_amount') }}</label>
        <input class="form-control" type="number" name="total_amount" id="total_amount" wire:model.defer="purchaseOrder.total_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.total_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.total_amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.purchaseOrder.fields.status') }}</label>
        <select class="form-control" wire:model="purchaseOrder.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.status_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.title') ? 'invalid' : '' }}">
        <label class="form-label" for="title">{{ trans('cruds.purchaseOrder.fields.title') }}</label>
        <input class="form-control" type="text" name="title" id="title" wire:model.defer="purchaseOrder.title">
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.title') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.title_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.notes') ? 'invalid' : '' }}">
        <label class="form-label" for="notes">{{ trans('cruds.purchaseOrder.fields.notes') }}</label>
        <textarea class="form-control" name="notes" id="notes" wire:model.defer="purchaseOrder.notes" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.notes') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.notes_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchaseOrder.terms') ? 'invalid' : '' }}">
        <label class="form-label" for="terms">{{ trans('cruds.purchaseOrder.fields.terms') }}</label>
        <textarea class="form-control" name="terms" id="terms" wire:model.defer="purchaseOrder.terms" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('purchaseOrder.terms') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchaseOrder.fields.terms_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.purchase-orders.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>