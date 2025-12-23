<?php

namespace App\Http\Livewire\Userview\Account;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\AccountType;
use App\Models\BankAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Livewire\Component;


class Edit extends Component
{
    public Account $account;

    public array $listsForFields = [];

    public $searchAccountType, $searchAccountDetail, $searchAccountParent;

    public $account_type_id, $subaccount = false;

    public $isAccountTypeOpenDropdown = false, $isAccountDetailOpenDropdown = false, $isAccountParentOpenDropdown = false;

    public function mount(Account $account)
    {
        $this->account             = $account;
        $this->searchAccountType = $this->account->accountType->name;
        $this->searchAccountDetail = $this->account->type->name;

        if ($this->account->parent_account_id)
        {
            $this->subaccount = true;
            $this->searchAccountParent = $this->account->parentAccount->name;
        }

        $this->initListsForFields();
    }

    public function selectedAccountType($accounttype_id, $accounttype_name)
    {
        $this->account->account_type_id = $accounttype_id;
        $this->account_type_selected = $accounttype_name;
        $this->searchAccountType = $accounttype_name;
        $this->isAccountTypeOpenDropdown = false;
        $this->listsForFields['type'] = AccountCategory::where('account_type_id', $accounttype_id)->pluck('name','id')->toArray();
        $this->listsForFields['parent_account'] = Account::where('account_type_id', $accounttype_id)->pluck('name', 'id')->toArray();
    }

    public function updatedSearchAccountType()
    {
        // Retrieve all account types
        $accountTypesQuery = AccountType::query();

        if ($this->searchAccountType) {
            $accountTypesQuery->where('name', 'like', '%' . $this->searchAccountType . '%');
        }

        $this->listsForFields['account_type'] = $accountTypesQuery->pluck('name', 'id')->toArray();
    }

    public function selectedAccountDetail($accountdetail_id, $accountdetail_name)
    {
        $this->account->type_id = $accountdetail_id;
        $this->account_detail_selected = $accountdetail_name;
        $this->searchAccountDetail = $accountdetail_name;
        $this->isAccountDetailOpenDropdown = false;
    }

    public function updatedSearchAccountDetail()
    {
        // Retrieve all account categories
        $accountCategoriesQuery = AccountCategory::query();

        if ($this->searchAccountDetail) {
            $accountCategoriesQuery->where('name', 'like', '%' . $this->searchAccountDetail . '%');
        }

        if ($this->account_type_id)
        {
            $accountCategoriesQuery->where('account_type_id', $this->account_type_id);
        }

        $this->listsForFields['type'] = $accountCategoriesQuery->pluck('name', 'id')->toArray();
    }

    public function selectedAccountParent($accountparent_id, $accountparent_name)
    {
        $this->account->parent_account_id = $accountparent_id;
        $this->account_parent_selected = $accountparent_name;
        $this->searchAccountParent = $accountparent_name;
        $this->isAccountParentOpenDropdown = false;
    }

    public function updatedSearchAccountParent()
    {
        // Retrieve all parent accounts
        $parentAccountsQuery = Account::query();

        if ($this->searchAccountParent) {
            $parentAccountsQuery->where('name', 'like', '%' . $this->searchAccountParent . '%');
        }

        if ($this->account_type_id)
        {
            $parentAccountsQuery->where('account_type_id', $this->account_type_id);
        }

        $this->listsForFields['parent_account'] = $parentAccountsQuery->pluck('name', 'id')->toArray();
    }

    public function submit()
    {
        $this->validate();

        if ($this->subaccount == false)
        {
            $this->account['parent_account_id'] = null;
        }

        if ($this->subaccount) {
            $parent = Account::find($this->account->parent_account_id);
            $this->account->admin_name = $parent->admin_name;
        }

        $this->createOpeningBalance();

        if ($this->account['account_type_id'] == 1 && $this->account['type_id'] == 1) {
            BankAccount::updateOrCreate(
                ['account_id' => $this->account['id']],
                [
                    'account_holder_name' => $this->account['name'],
                    'account_id' => $this->account['id'],
                    'account_category_id' => $this->account['type_id'],
                ]
            );

            // Assuming $this->account is an Eloquent model, you can directly update the attribute
            $this->account->bank_account_id = BankAccount::where('account_id', $this->account['id'])->value('id');
        }

        $this->account->save();

        // Update the account_holder_name if bank_account_id exists
        if ($this->account->bank_account_id) {
            BankAccount::find($this->account->bank_account_id)->update([
                'account_holder_name' => $this->account['name'],
            ]);
        }

        session()->flash('success', 'Chart of Account updated!');
        return redirect()->route('user.accounting.accounts.index');
    }

    public function createOpeningBalance()
    {
        $journal = JournalEntry::where('is_openbalance', '1')->with(['contact', 'team'])->first();

        if ($journal && in_array($this->account->account_type_id, [1, 2, 3, 4, 5])) {
            JournalEntryItem::updateOrCreate(
                [
                    'is_openbalance' => '1',
                    'account_id' => $this->account->id,
                ],
                [
                    'journal_entry_id' => $journal->id,
                    'description' => $journal->description,
                    'debit_amount' => 0.00,
                    'credit_amount' => 0.00,
                    'team_id' => auth()->user()->team_id,
                    'is_openbalance' => '1', // Don't use quotes for boolean values
                ]
            );
        }
    }

    protected function rules(): array
    {
        $rules = [
            // 'account.code' => [
            //     'required',
            // ],
            'account.account_type_id' => [
                'required',
                'integer',
                'exists:account_types,id',
            ],
            'account.type_id' => [
                'required',
                'integer',
                'exists:account_categories,id',
            ],
            'account.name' => [
                'string',
                'required',
            ],
            'account.description' => [
                'string',
                'nullable',
            ],
        ];

        if ($this->subaccount) {
            $rules['account.parent_account_id'] = [
                'required',
                'integer',
                'exists:accounts,id',
            ];
        }

        return $rules;
    }

    protected function messages()
    {
       return [
            'account.code.required' => 'The account code is required.',
            'account.account_type_id.required' => 'The account type is required.',
            'account.account_type_id.integer' => 'The account type must be an integer.',
            'account.account_type_id.exists' => 'The selected account type does not exist.',
            'account.type_id.required' => 'The account category is required.',
            'account.type_id.integer' => 'The account category must be an integer.',
            'account.type_id.exists' => 'The selected account category does not exist.',
            'account.parent_account_id.required' => 'The sub-account is required.',
            'account.parent_account_id.integer' => 'The sub-account must be an integer.',
            'account.parent_account_id.exists' => 'The selected sub-account does not exist.',
            'account.name.required' => 'The account name is required.',
            'account.name.string' => 'The account name must be a string.',
            'account.description.string' => 'The account description must be a string.',
        ];
    }


    protected function initListsForFields(): void
    {
        $this->listsForFields['account_type']   = AccountType::pluck('name', 'id')->toArray();
        $this->listsForFields['type']           =AccountCategory::where('account_type_id', $this->account->account_type_id)->pluck('name', 'id')->toArray();
        $this->listsForFields['parent_account'] = Account::where('account_type_id', $this->account->account_type_id)->pluck('name', 'id')->toArray();
    }

    public function render()
    {
        return view('livewire.userview.account.edit');
    }
}
