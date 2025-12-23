<?php

namespace App\Http\Livewire\AccountCategory;

use App\Models\AccountCategory;
use App\Models\AccountType;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public AccountCategory $accountCategory;

    public function mount(AccountCategory $accountCategory)
    {
        $this->accountCategory = $accountCategory;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.account-category.create');
    }

    public function submit()
    {
        $this->validate();

        $this->accountCategory->save();

        return redirect()->route('admin.account-categories.index');
    }

    protected function rules(): array
    {
        return [
            'accountCategory.code' => [
                'nullable',
            ],
            'accountCategory.account_type_id' => [
                'required',
                'integer',
                'exists:account_types,id',
            ],
            'accountCategory.name' => [
                'required',
                'string',
            ],
            'accountCategory.description' => [
                'string',
                'nullable',
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'accountCategory.code.nullable' => 'The account category code should be nullable.',
            'accountCategory.account_type_id.required' => 'The account type is required.',
            'accountCategory.account_type_id.integer' => 'The account type must be an integer.',
            'accountCategory.account_type_id.exists' => 'The selected account type is invalid.',
            'accountCategory.name.required' => 'The name is required.',
            'accountCategory.name.string' => 'The name must be a string.',
            'accountCategory.description.string' => 'The account category description must be a string.',
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['account_type'] = AccountType::pluck('name', 'id')->toArray();
    }
}
