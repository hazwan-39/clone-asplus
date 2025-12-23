<?php

namespace App\Http\Livewire\PurchaseOrder;

use App\Models\Contact;
use App\Models\PurchaseOrder;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public PurchaseOrder $purchaseOrder;

    public function mount(PurchaseOrder $purchaseOrder)
    {
        $this->purchaseOrder = $purchaseOrder;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.purchase-order.create');
    }

    public function submit()
    {
        $this->validate();

        $this->purchaseOrder->save();

        return redirect()->route('admin.purchase-orders.index');
    }

    protected function rules(): array
    {
        return [
            'purchaseOrder.code' => [
                'nullable',
            ],
            'purchaseOrder.supplier_id' => [
                'integer',
                'exists:contacts,id',
                'nullable',
            ],
            'purchaseOrder.order_number' => [
                'string',
                'nullable',
            ],
            'purchaseOrder.order_date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'purchaseOrder.expected_delivery_date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'purchaseOrder.total_amount' => [
                'numeric',
                'nullable',
            ],
            'purchaseOrder.status' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
            'purchaseOrder.title' => [
                'string',
                'nullable',
            ],
            'purchaseOrder.notes' => [
                'string',
                'nullable',
            ],
            'purchaseOrder.terms' => [
                'string',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['supplier'] = Contact::pluck('company_name', 'id')->toArray();
        $this->listsForFields['status']   = $this->purchaseOrder::STATUS_SELECT;
    }
}
