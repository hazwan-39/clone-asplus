<?php

namespace App\Http\Livewire\AccountDefault;

use App\Models\AccountCategory;
use App\Models\AccountDefault;
use App\Models\AccountType;
use Livewire\Component;

class Edit extends Component
{
    public AccountDefault $accountDefault;

    public array $listsForFields = [];

    public $subaccount = false, $accounttype = '';

    public function mount(AccountDefault $accountDefault)
    {
        $this->accountDefault = $accountDefault;
        $this->initListsForFields();
    }

    public function updatedAccountAccountTypeId($value)
    {
        $this->listsForFields['type'] = AccountCategory::where('account_type_id', $value)->pluck('name','id')->toArray();
        $this->accounttype = AccountType::find($value);
        $this->listsForFields['parent_account'] = AccountDefault::where('account_type_id', $value)->pluck('name', 'id')->toArray();
    }

    public function submit()
    {
        $this->validate();

        $this->accountDefault->save();

        session()->flash('success', 'Account added!');
        return redirect()->route('admin.account-defaults.index');
    }

    protected function rules(): array
    {
        $rules = [
            'accountDefault.code' => [
                'required',
            ],
            'accountDefault.account_type_id' => [
                'required',
                'integer',
                'exists:account_types,id',
            ],
            'accountDefault.type_id' => [
                'required',
                'integer',
                'exists:account_categories,id',
            ],
            'accountDefault.name' => [
                'string',
                'required',
            ],
            'accountDefault.description' => [
                'string',
                'nullable',
            ],
        ];

        if ($this->subaccount) {
            $rules['accountDefault.parent_account_id'] = [
                'required',
                'integer',
                'exists:account_defaults,id',
            ];
        }

        return $rules;
    }

    protected function messages()
    {
       return [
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
        $this->listsForFields['type']           = AccountCategory::pluck('name', 'id')->toArray();
        $this->listsForFields['parent_account'] = AccountDefault::pluck('name', 'id')->toArray();
    }

    public function render()
    {
        return view('livewire.account-default.edit');
    }
}
