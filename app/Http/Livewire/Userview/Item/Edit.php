<?php

namespace App\Http\Livewire\Userview\Item;

use App\Models\Account;
use App\Models\Item;
use App\Models\Tax;
use Livewire\Component;

class Edit extends Component
{
    public Item $item;

    public array $listsForFields = [];

    public $sellthis = false, $buythis = false;

    public function mount(Item $item)
    {
        $this->item            = $item;

        if ($this->item->income_account_id)
        {
            $this->sellthis = true;
        }

        if ($this->item->expense_account_id)
        {
            $this->buythis = true;
        }

        $this->initListsForFields();
    }

    public function submit()
    {
        $this->validate();

        if ($this->sellthis == false)
        {
            $this->item->sell_this = 0;
            $this->item->income_account_id = null;
        } else {
            $this->item->sell_this = 1;
        }

        if ($this->buythis == false)
        {
            $this->item->buy_this = 0;
            $this->item->expense_account_id = null;
        } else {
            $this->item->buy_this = 1;
        }

        $this->item->save();

        session()->flash('success', 'Products & Servic updated!');
        return redirect()->route('user.sales.items.index');
    }

    protected function rules(): array
    {
        $rules = [
            'item.name' => [
                'required',
                'string',
            ],
            'item.description' => [
                'required',
                'string',
            ],
            'item.price' => [
                'required',
                'numeric',
            ],
        ];

        if ($this->sellthis) {
            $rules['item.income_account_id'] = [
                'required',
                'integer',
                'exists:accounts,id',
            ];
        }

        if ($this->buythis) {
            $rules['item.expense_account_id'] = [
                'required',
                'integer',
                'exists:accounts,id',
            ];
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'item.name.required' => 'The item name is required.',
            'item.name.string' => 'The item name must be a string.',
            
            'item.description.required' => 'The item description is required.',
            'item.description.string' => 'The item description must be a string.',
            
            'item.price.required' => 'The item price is required.',
            'item.price.numeric' => 'The item price must be a number.',
            
            'item.income_account_id.required' => 'The income account is required.',
            'item.income_account_id.integer' => 'The income account must be an integer.',
            'item.income_account_id.exists' => 'The selected income account does not exist.',
            
            'item.expense_account_id.required' => 'The expense account is required.',
            'item.expense_account_id.integer' => 'The expense account must be an integer.',
            'item.expense_account_id.exists' => 'The selected expense account does not exist.',
        ];
    }


    protected function initListsForFields(): void
    {
        $this->listsForFields['income_account']  = Account::where('account_type_id', 6)->pluck('name', 'id')->toArray();
        $this->listsForFields['expense_account'] = Account::whereIn('account_type_id', [8,9])->pluck('name', 'id')->toArray();
        // $this->listsForFields['sales_tax']       = Tax::pluck('tax_name', 'id')->toArray();
        // $this->listsForFields['is_active']       = $this->item::IS_ACTIVE_SELECT;
    }

    public function render()
    {
        return view('livewire.userview.item.edit');
    }
}