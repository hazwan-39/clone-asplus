<?php

namespace App\Http\Livewire\QuotationItem;

use App\Models\Account;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Tax;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public QuotationItem $quotationItem;

    public function mount(QuotationItem $quotationItem)
    {
        $this->quotationItem = $quotationItem;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.quotation-item.create');
    }

    public function submit()
    {
        $this->validate();

        $this->quotationItem->save();

        return redirect()->route('admin.quotation-items.index');
    }

    protected function rules(): array
    {
        return [
            'quotationItem.quotation_id' => [
                'integer',
                'exists:quotations,id',
                'nullable',
            ],
            'quotationItem.product_id' => [
                'integer',
                'exists:items,id',
                'nullable',
            ],
            'quotationItem.account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'quotationItem.description' => [
                'string',
                'nullable',
            ],
            'quotationItem.quantity' => [
                'integer',
                'min:-2147483648',
                'max:2147483647',
                'nullable',
            ],
            'quotationItem.price' => [
                'numeric',
                'nullable',
            ],
            'quotationItem.total_amount' => [
                'numeric',
                'nullable',
            ],
            'quotationItem.tax_id' => [
                'integer',
                'exists:taxes,id',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['quotation'] = Quotation::pluck('quotation_number', 'id')->toArray();
        $this->listsForFields['product']   = Item::pluck('name', 'id')->toArray();
        $this->listsForFields['account']   = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['tax']       = Tax::pluck('tax_name', 'id')->toArray();
    }
}
