<?php

namespace App\Http\Livewire\AccountType;

use App\Models\AccountType;
use App\Models\SystemType;
use Livewire\Component;

class Create extends Component
{
    public AccountType $accountType;

    public array $listsForFields = [];

    public function mount(AccountType $accountType)
    {
        $this->accountType = $accountType;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.account-type.create');
    }

    public function submit()
    {
        $this->validate();

        $this->accountType->save();

        return redirect()->route('admin.account-types.index');
    }

    protected function rules(): array
    {
        return [
            'accountType.code' => [
                'nullable',
            ],
            'accountType.name' => [
                'required',
                'string',
            ],
            'accountType.description' => [
                'string',
                'nullable',
            ],
            'accountType.system_type_id' => [
                'required',
                'integer',
                'exists:system_types,id',
            ],
            'accountType.classification' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['classification'])),
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'accountType.name.required' => 'The account type name is required.',
            'accountType.name.string' => 'The account type name must be a string.',
            'accountType.description.string' => 'The account type description must be a string.',
            'accountType.system_type_id.required' => 'The system type is required.',
            'accountType.system_type_id.integer' => 'The system type must be an integer.',
            'accountType.system_type_id.exists' => 'The selected system type is invalid.',
            'accountType.classification.in' => 'The selected classification is invalid.',
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['system_type']    = SystemType::pluck('name', 'id')->toArray();
        $this->listsForFields['classification'] = $this->accountType::CLASSIFICATION_SELECT;
    }
}
