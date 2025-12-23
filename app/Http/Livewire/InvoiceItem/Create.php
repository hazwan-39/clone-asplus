<?php

namespace App\Http\Livewire\InvoiceItem;

use App\Models\Account;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Item;
use App\Models\Tax;
use Livewire\Component;

class Create extends Component
{
    public InvoiceItem $invoiceItem;

    public array $listsForFields = [];

    public function mount(InvoiceItem $invoiceItem)
    {
        $this->invoiceItem = $invoiceItem;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.invoice-item.create');
    }

    public function submit()
    {
        $this->validate();

        $this->invoiceItem->save();

        return redirect()->route('admin.invoice-items.index');
    }

    protected function rules(): array
    {
        return [
            'invoiceItem.invoice_id' => [
                'integer',
                'exists:invoices,id',
                'nullable',
            ],
            'invoiceItem.account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'invoiceItem.product_id' => [
                'integer',
                'exists:items,id',
                'nullable',
            ],
            'invoiceItem.description' => [
                'string',
                'nullable',
            ],
            'invoiceItem.quantity' => [
                'integer',
                'min:-2147483648',
                'max:2147483647',
                'nullable',
            ],
            'invoiceItem.price' => [
                'numeric',
                'nullable',
            ],
            'invoiceItem.tax_id' => [
                'integer',
                'exists:taxes,id',
                'nullable',
            ],
            'invoiceItem.total' => [
                'numeric',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['invoice'] = Invoice::pluck('invoice_number', 'id')->toArray();
        $this->listsForFields['account'] = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['product'] = Item::pluck('name', 'id')->toArray();
        $this->listsForFields['tax']     = Tax::pluck('tax_name', 'id')->toArray();
    }
}
