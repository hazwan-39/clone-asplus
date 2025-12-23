<?php

namespace App\Http\Livewire\PaymentTerm;

use App\Models\PaymentTerm;
use Livewire\Component;

class Create extends Component
{
    public PaymentTerm $paymentTerm;

    public array $listsForFields = [];

    public function mount(PaymentTerm $paymentTerm)
    {
        $this->paymentTerm = $paymentTerm;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.payment-term.create');
    }

    public function submit()
    {
        $this->validate();

        $this->paymentTerm->save();

        return redirect()->route('admin.payment-terms.index');
    }

    protected function rules(): array
    {
        return [
            'paymentTerm.code' => [
                'nullable',
            ],
            'paymentTerm.name' => [
                'string',
                'required',
            ],
            'paymentTerm.days_until_due' => [
                'integer',
                'min:-2147483648',
                'max:2147483647',
                'required',
            ],
            'paymentTerm.description' => [
                'string',
                'nullable',
            ],
            'paymentTerm.status' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['status'] = $this->paymentTerm::STATUS_SELECT;
    }
}
