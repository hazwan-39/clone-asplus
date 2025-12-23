<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('item.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.item.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="item.code" step="1">
        <div class="validation-message">
            {{ $errors->first('item.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.name') ? 'invalid' : '' }}">
        <label class="form-label" for="name">{{ trans('cruds.item.fields.name') }}</label>
        <input class="form-control" type="text" name="name" id="name" wire:model.defer="item.name">
        <div class="validation-message">
            {{ $errors->first('item.name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.item.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="item.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('item.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.price') ? 'invalid' : '' }}">
        <label class="form-label" for="price">{{ trans('cruds.item.fields.price') }}</label>
        <input class="form-control" type="number" name="price" id="price" wire:model.defer="item.price" step="0.01">
        <div class="validation-message">
            {{ $errors->first('item.price') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.price_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.sell_this') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="sell_this" id="sell_this" wire:model.defer="item.sell_this">
        <label class="form-label inline ml-1" for="sell_this">{{ trans('cruds.item.fields.sell_this') }}</label>
        <div class="validation-message">
            {{ $errors->first('item.sell_this') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.sell_this_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.income_account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="income_account">{{ trans('cruds.item.fields.income_account') }}</label>
        <x-select-list class="form-control" id="income_account" name="income_account" :options="$this->listsForFields['income_account']" wire:model="item.income_account_id" />
        <div class="validation-message">
            {{ $errors->first('item.income_account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.income_account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.buy_this') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="buy_this" id="buy_this" wire:model.defer="item.buy_this">
        <label class="form-label inline ml-1" for="buy_this">{{ trans('cruds.item.fields.buy_this') }}</label>
        <div class="validation-message">
            {{ $errors->first('item.buy_this') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.buy_this_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.expense_account_id') ? 'invalid' : '' }}">
        <label class="form-label" for="expense_account">{{ trans('cruds.item.fields.expense_account') }}</label>
        <x-select-list class="form-control" id="expense_account" name="expense_account" :options="$this->listsForFields['expense_account']" wire:model="item.expense_account_id" />
        <div class="validation-message">
            {{ $errors->first('item.expense_account_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.expense_account_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.sales_tax_id') ? 'invalid' : '' }}">
        <label class="form-label" for="sales_tax">{{ trans('cruds.item.fields.sales_tax') }}</label>
        <x-select-list class="form-control" id="sales_tax" name="sales_tax" :options="$this->listsForFields['sales_tax']" wire:model="item.sales_tax_id" />
        <div class="validation-message">
            {{ $errors->first('item.sales_tax_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.sales_tax_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('item.is_active') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.item.fields.is_active') }}</label>
        <select class="form-control" wire:model="item.is_active">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['is_active'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('item.is_active') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.item.fields.is_active_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.items.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>