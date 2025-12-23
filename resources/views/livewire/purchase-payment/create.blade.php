<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('purchasePayment.purchase_order_id') ? 'invalid' : '' }}">
        <label class="form-label" for="purchase_order">{{ trans('cruds.purchasePayment.fields.purchase_order') }}</label>
        <x-select-list class="form-control" id="purchase_order" name="purchase_order" :options="$this->listsForFields['purchase_order']" wire:model="purchasePayment.purchase_order_id" />
        <div class="validation-message">
            {{ $errors->first('purchasePayment.purchase_order_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchasePayment.fields.purchase_order_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchasePayment.payment_date') ? 'invalid' : '' }}">
        <label class="form-label" for="payment_date">{{ trans('cruds.purchasePayment.fields.payment_date') }}</label>
        <x-date-picker class="form-control" wire:model="purchasePayment.payment_date" id="payment_date" name="payment_date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('purchasePayment.payment_date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchasePayment.fields.payment_date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchasePayment.payment_amount') ? 'invalid' : '' }}">
        <label class="form-label" for="payment_amount">{{ trans('cruds.purchasePayment.fields.payment_amount') }}</label>
        <input class="form-control" type="number" name="payment_amount" id="payment_amount" wire:model.defer="purchasePayment.payment_amount" step="0.01">
        <div class="validation-message">
            {{ $errors->first('purchasePayment.payment_amount') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchasePayment.fields.payment_amount_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchasePayment.payment_method') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.purchasePayment.fields.payment_method') }}</label>
        <select class="form-control" wire:model="purchasePayment.payment_method">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['payment_method'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('purchasePayment.payment_method') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchasePayment.fields.payment_method_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchasePayment.payment_reference') ? 'invalid' : '' }}">
        <label class="form-label" for="payment_reference">{{ trans('cruds.purchasePayment.fields.payment_reference') }}</label>
        <input class="form-control" type="text" name="payment_reference" id="payment_reference" wire:model.defer="purchasePayment.payment_reference">
        <div class="validation-message">
            {{ $errors->first('purchasePayment.payment_reference') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchasePayment.fields.payment_reference_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchasePayment.payment_account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="payment_account">{{ trans('cruds.purchasePayment.fields.payment_account') }}</label>
        <x-select-list class="form-control" id="payment_account" name="payment_account" :options="$this->listsForFields['payment_account']" wire:model="purchasePayment.payment_account_id" />
        <div class="validation-message">
            {{ $errors->first('purchasePayment.payment_account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchasePayment.fields.payment_account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchasePayment.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.purchasePayment.fields.status') }}</label>
        <select class="form-control" wire:model="purchasePayment.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('purchasePayment.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchasePayment.fields.status_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('purchasePayment.remarks') ? 'invalid' : '' }}">
        <label class="form-label" for="remarks">{{ trans('cruds.purchasePayment.fields.remarks') }}</label>
        <textarea class="form-control" name="remarks" id="remarks" wire:model.defer="purchasePayment.remarks" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('purchasePayment.remarks') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.purchasePayment.fields.remarks_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.purchase-payments.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>