<?php

namespace App\Http\Livewire\PurchaseOrderItem;

use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Tax;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public PurchaseOrderItem $purchaseOrderItem;

    public function mount(PurchaseOrderItem $purchaseOrderItem)
    {
        $this->purchaseOrderItem = $purchaseOrderItem;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.purchase-order-item.create');
    }

    public function submit()
    {
        $this->validate();

        $this->purchaseOrderItem->save();

        return redirect()->route('admin.purchase-order-items.index');
    }

    protected function rules(): array
    {
        return [
            'purchaseOrderItem.purchase_order_id' => [
                'integer',
                'exists:purchase_orders,id',
                'nullable',
            ],
            'purchaseOrderItem.product_id' => [
                'integer',
                'exists:items,id',
                'nullable',
            ],
            'purchaseOrderItem.description' => [
                'string',
                'nullable',
            ],
            'purchaseOrderItem.quantity' => [
                'integer',
                'min:-2147483648',
                'max:2147483647',
                'nullable',
            ],
            'purchaseOrderItem.price_per_unit' => [
                'numeric',
                'nullable',
            ],
            'purchaseOrderItem.tax_id' => [
                'integer',
                'exists:taxes,id',
                'nullable',
            ],
            'purchaseOrderItem.total' => [
                'numeric',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['purchase_order'] = PurchaseOrder::pluck('order_number', 'id')->toArray();
        $this->listsForFields['product']        = Item::pluck('name', 'id')->toArray();
        $this->listsForFields['tax']            = Tax::pluck('tax_name', 'id')->toArray();
    }
}
