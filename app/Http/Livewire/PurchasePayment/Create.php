<?php

namespace App\Http\Livewire\PurchasePayment;

use App\Models\Account;
use App\Models\PurchaseOrder;
use App\Models\PurchasePayment;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public PurchasePayment $purchasePayment;

    public function mount(PurchasePayment $purchasePayment)
    {
        $this->purchasePayment = $purchasePayment;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.purchase-payment.create');
    }

    public function submit()
    {
        $this->validate();

        $this->purchasePayment->save();

        return redirect()->route('admin.purchase-payments.index');
    }

    protected function rules(): array
    {
        return [
            'purchasePayment.purchase_order_id' => [
                'integer',
                'exists:purchase_orders,id',
                'nullable',
            ],
            'purchasePayment.payment_date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'purchasePayment.payment_amount' => [
                'numeric',
                'nullable',
            ],
            'purchasePayment.payment_method' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['payment_method'])),
            ],
            'purchasePayment.payment_reference' => [
                'string',
                'nullable',
            ],
            'purchasePayment.payment_account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'purchasePayment.status' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
            'purchasePayment.remarks' => [
                'string',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['purchase_order']  = PurchaseOrder::pluck('order_number', 'id')->toArray();
        $this->listsForFields['payment_method']  = $this->purchasePayment::PAYMENT_METHOD_SELECT;
        $this->listsForFields['payment_account'] = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['status']          = $this->purchasePayment::STATUS_SELECT;
    }
}
