<?php

namespace App\Http\Livewire\AccountDefault;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\AccountDefault;
use App\Models\AccountType;
use Livewire\Component;

class Create extends Component
{
    public AccountDefault $accountDefault;

    public array $listsForFields = [];

    public $subaccount = false, $accounttype = '';

    public function mount(AccountDefault $accountDefault)
    {
        $this->accountDefault = $accountDefault;
        $this->accountDefault->is_default = false;
        $this->accountDefault->is_active = 'active';
        $this->initListsForFields();
    }

    public function updatedAccountDefaultAccountTypeId($value)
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
            'accountDefault.code.required' => 'The account code is required.',
            'accountDefault.account_type_id.required' => 'The account type is required.',
            'accountDefault.account_type_id.integer' => 'The account type must be an integer.',
            'accountDefault.account_type_id.exists' => 'The selected account type does not exist.',
            'accountDefault.type_id.required' => 'The account category is required.',
            'accountDefault.type_id.integer' => 'The account category must be an integer.',
            'accountDefault.type_id.exists' => 'The selected account category does not exist.',
            'accountDefault.parent_account_id.required' => 'The sub-account is required.',
            'accountDefault.parent_account_id.integer' => 'The sub-account must be an integer.',
            'accountDefault.parent_account_id.exists' => 'The selected sub-account does not exist.',
            'accountDefault.name.required' => 'The account name is required.',
            'accountDefault.name.string' => 'The account name must be a string.',
            'accountDefault.description.string' => 'The account description must be a string.',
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
        return view('livewire.account-default.create');
    }
}
