<?php

namespace App\Http\Livewire\BankAccount;

use App\Models\Account;
use App\Models\BankAccount;
use Livewire\Component;

class Create extends Component
{
    public BankAccount $bankAccount;

    public array $listsForFields = [];

    public function mount(BankAccount $bankAccount)
    {
        $this->bankAccount = $bankAccount;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.bank-account.create');
    }

    public function submit()
    {
        $this->validate();

        $this->bankAccount->save();

        return redirect()->route('admin.bank-accounts.index');
    }

    protected function rules(): array
    {
        return [
            'bankAccount.code' => [
                'nullable',
            ],
            'bankAccount.account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'bankAccount.bank_name' => [
                'string',
                'required',
            ],
            'bankAccount.account_number' => [
                'integer',
                'min:-2147483648',
                'max:2147483647',
                'nullable',
            ],
            'bankAccount.account_holder_name' => [
                'string',
                'nullable',
            ],
            'bankAccount.opening_balance' => [
                'numeric',
                'nullable',
            ],
            'bankAccount.current_balance' => [
                'numeric',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['account'] = Account::pluck('name', 'id')->toArray();
    }
}
