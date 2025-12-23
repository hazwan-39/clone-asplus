<?php

namespace App\Http\Livewire\Userview\Company;

use Livewire\Component;
use App\Models\Company;

class EditPrefix extends Component
{
    public Company $company;

    public function mount(Company $company)
    {
        $company = Company::find(auth()->user()->company_id);
        $this->company = $company;
    }

    public function submit()
    {
        $this->validate();
        $this->company->save();

        session()->flash('success', 'Prefix configuration successfully updated!');
        return redirect()->route('user.companies.edit-prefix', encrypt($this->company->team_id));
    }

    protected function rules(): array
    {
        return [
            'company.prefix_purchase_bill' => [
                'required',
            ],
            'company.prefix_purchase_order' => [
            ],
            'company.prefix_receipt' => [
                'required',
            ],
            'company.prefix_quotation' => [
                'required',
            ],
            'company.prefix_invoice' => [
                'required',
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'company.prefix_purchase_bill.required' => 'The prefix for the purchase bill is required.',
            'company.prefix_receipt.required' => 'The prefix for the receipt is required.',
            'company.prefix_quotation.required' => 'The prefix for the quotation is required.',
            'company.prefix_invoice.required' => 'The prefix for the invoice is required.',
        ];
    }

    public function render()
    {
        return view('livewire.userview.company.edit-prefix');
    }
}
