<?php

namespace App\Http\Livewire\SystemType;

use App\Models\SystemType;
use Livewire\Component;

class Create extends Component
{
    public SystemType $systemType;

    public array $listsForFields = [];

    public function mount(SystemType $systemType)
    {
        $this->systemType = $systemType;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.system-type.create');
    }

    public function submit()
    {
        $this->validate();

        $this->systemType->save();

        return redirect()->route('admin.system-types.index');
    }

    protected function rules(): array
    {
        return [
            'systemType.code' => [
                'nullable',
            ],
            'systemType.name' => [
                'string',
                'nullable',
            ],
            'systemType.description' => [
                'string',
                'nullable',
            ],
            'systemType.normal_balance' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['normal_balance'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['normal_balance'] = $this->systemType::NORMAL_BALANCE_SELECT;
    }
}
