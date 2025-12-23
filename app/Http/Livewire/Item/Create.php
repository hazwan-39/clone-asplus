<?php

namespace App\Http\Livewire\Item;

use App\Models\Account;
use App\Models\Item;
use App\Models\Tax;
use Livewire\Component;

class Create extends Component
{
    public Item $item;

    public array $listsForFields = [];

    public function mount(Item $item)
    {
        $this->item            = $item;
        $this->item->sell_this = false;
        $this->item->buy_this  = false;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.item.create');
    }

    public function submit()
    {
        $this->validate();

        $this->item->save();

        return redirect()->route('admin.items.index');
    }

    protected function rules(): array
    {
        return [
            'item.code' => [
                'nullable',
            ],
            'item.name' => [
                'string',
                'nullable',
            ],
            'item.description' => [
                'string',
                'nullable',
            ],
            'item.price' => [
                'numeric',
                'nullable',
            ],
            'item.sell_this' => [
                'boolean',
            ],
            'item.income_account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'item.buy_this' => [
                'boolean',
            ],
            'item.expense_account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'item.sales_tax_id' => [
                'integer',
                'exists:taxes,id',
                'nullable',
            ],
            'item.is_active' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['is_active'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['income_account']  = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['expense_account'] = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['sales_tax']       = Tax::pluck('tax_name', 'id')->toArray();
        $this->listsForFields['is_active']       = $this->item::IS_ACTIVE_SELECT;
    }
}
