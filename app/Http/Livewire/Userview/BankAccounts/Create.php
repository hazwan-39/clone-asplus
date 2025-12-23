<?php

namespace App\Http\Livewire\Userview\BankAccounts;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Livewire\Component;

class Create extends Component
{
    public BankAccount $bankAccount;

    public $account;

    public array $listsForFields = [];
    
    protected $bankList = [];

    public $isBankDropdownOpen = false;

    public $searchBank, $bank_name_selected;

    public function mount(BankAccount $bankAccount)
    {
        $this->bankAccount = $bankAccount;
        $this->initListsForFields();
    }

    public function selectedBank($bank_id, $bank_name)
    {
        $this->bankAccount->bank_id = $bank_id;
        $this->bank_name_selected = $bank_name;
        $this->searchBank = $bank_name;
        $this->isBankDropdownOpen = false;
    }

    public function updatedSearchBank()
    {
        $bank = Bank::query()
            ->where('bank_name', 'like', '%' . $this->searchBank . '%')
            ->orderBy('bank_name', 'asc')
            ->pluck('bank_name', 'id')
            ->toArray();

        $this->listsForFields['banks'] = $bank;
        $this->bankList = $bank;
    }

    public function createOpeningBalance()
    {
       $journal = JournalEntry::where('is_openbalance', '1')->with(['contact', 'team'])->first();

       if ($journal)
       {
            $journal_item = JournalEntryItem::where('is_openbalance', '1')->where('account_id', $this->account->id)->first();

            if (!$journal_item) {
                JournalEntryItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $this->account->id,
                    'description' => $journal->description,
                    'debit_amount' => 0.00,
                    'credit_amount' => 0.00,
                    'team_id' => auth()->user()->team_id,
                    'is_openbalance' => '1', // Don't use quotes for boolean values
                ]);
            }
       }
    }

    public function submit()
    {
        $this->validate();

        $this->bankAccount['bank_name'] = $this->searchBank;
        $this->bankAccount->save();

        $this->account = Account::create([
            'account_type_id' => 1,
            'type_id' => 1,
            'name' => $this->bankAccount['account_holder_name'],
            'description' => 'Auto-generated from Bank Account',
            'bank_account_id' => $this->bankAccount->id,
        ]);

        $this->bankAccount['account_id'] = $this->account->id;
        $this->bankAccount->save();

        $this->createOpeningBalance();

        session()->flash('success', 'Bank Account added!');
        return redirect()->route('user.bank-accounts.index');
    }

    protected function rules(): array
    {
        return [
            // 'bankAccount.code' => [
            //     'nullable',
            // ],
            // 'bankAccount.account_id' => [
            //     'integer',
            //     'exists:accounts,id',
            //     'nullable',
            // ],
            'bankAccount.account_category_id' => [
                'required',
                'integer',
                'exists:account_categories,id',
            ],
            'bankAccount.bank_id' => [
                'required',
                'integer',
                'exists:banks,id',
            ],
            'bankAccount.account_number' => [
                // 'required',
                'numeric',
                // 'min:-2147483648',
                // 'max:2147483647',
            ],
            'bankAccount.account_holder_name' => [
                'required',
                'string',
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

    protected function messages()
    {
        return [
            'bankAccount.account_category_id.required' => 'The type is required.',
            'bankAccount.account_category_id.integer' => 'The type must be an integer.',
            'bankAccount.account_category_id.exists' => 'The selected type is invalid.',
            'bankAccount.bank_name.required' => 'The account name is required.',
            'bankAccount.bank_name.string' => 'The account name must be a string.',
            // 'bankAccount.account_number.required' => 'The account number is required.',
            'bankAccount.account_number.numeric' => 'The account number must be a number.',
            // 'bankAccount.account_number.min' => 'The account number must be at least -2,147,483,648.',
            // 'bankAccount.account_number.max' => 'The account number must be at most 2,147,483,647.',
            'bankAccount.account_holder_name.required' => 'The account name is required.',
            'bankAccount.account_holder_name.string' => 'The account name must be a string.',
            'bankAccount.opening_balance.numeric' => 'The opening balance must be a number.',
            'bankAccount.current_balance.numeric' => 'The current balance must be a number.',
            'bankAccount.bank_id.required' => 'The bank name is required.',
            'bankAccount.bank_id.integer' => 'The bank name must be an integer.',
            'bankAccount.bank_id.exists' => 'The selected bank name does not exist.',
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['accountCategory'] = AccountCategory::where('id', 1)->first();
        $this->bankAccount['account_category_id'] = $this->listsForFields['accountCategory']->id;

        $banksList = Bank::orderBy('bank_name', 'desc')->get();
        $tmpBanks = [];
        foreach($banksList as $bl){
            $tmpBanks[$bl->id] = $bl->bank_name;
        }
        asort($tmpBanks);
        $this->listsForFields['banks'] = $tmpBanks;
        $this->bankList = $tmpBanks;
    }

    public function render()
    {
        return view('livewire.userview.bank-accounts.create');
    }

}