<?php

namespace App\Http\Livewire\Userview\BankAccounts;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Bank;
use App\Models\BankAccount;
use Livewire\Component;

class Edit extends Component
{
     public BankAccount $bankAccount;

    public array $listsForFields = [];
    
    protected $bankList = [];

    public $isBankDropdownOpen = false;

    public $searchBank, $bank_name_selected;

    public function mount(BankAccount $bankAccount)
    {
        $this->bankAccount = $bankAccount;
        $this->bankAccount->bank_id = $this->bankAccount->bank_id;
        $this->bank_name_selected = $this->bankAccount->bank_name;
        $this->searchBank = $this->bankAccount->bank_name;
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

    public function submit()
    {
        $this->validate();

        $this->bankAccount['bank_name'] = $this->searchBank;
        $this->bankAccount->save();

        $countLinked = Account::where('bank_account_id', $this->bankAccount->id)->count();
        if($countLinked == 0){
            $countLinked = Account::where('id', $this->bankAccount->account_id)->count();
            if($countLinked > 0){
               Account::where('id', $this->bankAccount->account_id)->update([
                    'name' => $this->bankAccount['account_holder_name'],
                    'bank_account_id' => $this->bankAccount->id
                ]);
            }
        }else{
            Account::where('bank_account_id', $this->bankAccount->id)->update([
                'name' => $this->bankAccount['account_holder_name'],
            ]);
        }

        session()->flash('success', 'Bank Account updated!');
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
            'bankAccount.bank_name.required' => 'The bank name is required.',
            'bankAccount.bank_name.string' => 'The bank name must be a string.',
            'bankAccount.account_number.required' => 'The account number is required.',
            'bankAccount.account_number.numeric' => 'The account number must be a number.',
            'bankAccount.account_number.min' => 'The account number must be at least -2,147,483,648.',
            'bankAccount.account_number.max' => 'The account number must be at most 2,147,483,647.',
            'bankAccount.account_holder_name.required' => 'The account holder name is required.',
            'bankAccount.account_holder_name.string' => 'The account holder name must be a string.',
            'bankAccount.opening_balance.numeric' => 'The opening balance must be a number.',
            'bankAccount.current_balance.numeric' => 'The current balance must be a number.',
            'bankAccount.bank_id.required' => 'The bank name is required.',
            'bankAccount.bank_id.integer' => 'The bank name must be an integer.',
            'bankAccount.bank_id.exists' => 'The selected bank name does not exist.',
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['accountCategory'] = AccountCategory::where('id', 1)->pluck('name', 'id')->toArray();
        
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
        return view('livewire.userview.bank-accounts.edit');
    }
}