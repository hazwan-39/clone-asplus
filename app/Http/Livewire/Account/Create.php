<?php

namespace App\Http\Livewire\Account;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\AccountType;
use Livewire\Component;

class Create extends Component
{
    public Account $account;

    public array $listsForFields = [];

    public function mount(Account $account)
    {
        $this->account             = $account;
        $this->account->is_default = false;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.account.create');
    }

    public function submit()
    {
        $this->validate();

        $this->account->save();

        return redirect()->route('admin.accounts.index');
    }

    protected function rules(): array
    {
        return [
            'account.code' => [
                'nullable',
            ],
            'account.account_type_id' => [
                'integer',
                'exists:account_types,id',
                'nullable',
            ],
            'account.type_id' => [
                'integer',
                'exists:account_categories,id',
                'nullable',
            ],
            'account.parent_account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'account.name' => [
                'string',
                'required',
            ],
            'account.description' => [
                'string',
                'nullable',
            ],
            'account.balance' => [
                'numeric',
                'nullable',
            ],
            'account.is_default' => [
                'boolean',
            ],
            'account.is_active' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['is_active'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['account_type']   = AccountType::pluck('name', 'id')->toArray();
        $this->listsForFields['type']           = AccountCategory::pluck('name', 'id')->toArray();
        $this->listsForFields['parent_account'] = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['is_active']      = $this->account::IS_ACTIVE_SELECT;
    }
}
