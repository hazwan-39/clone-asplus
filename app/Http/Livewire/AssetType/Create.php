<?php

namespace App\Http\Livewire\AssetType;

use App\Models\AssetType;
use Livewire\Component;

class Create extends Component
{
    public AssetType $assetType;

    public array $listsForFields = [];

    public function mount(AssetType $assetType)
    {
        $this->assetType = $assetType;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.asset-type.create');
    }

    public function submit()
    {
        $this->validate();

        $this->assetType->save();

        return redirect()->route('admin.asset-types.index');
    }

    protected function rules(): array
    {
        return [
            'assetType.code' => [
                'nullable',
            ],
            'assetType.name' => [
                'string',
                'nullable',
            ],
            'assetType.description' => [
                'string',
                'nullable',
            ],
            'assetType.is_active' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['is_active'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['is_active'] = $this->assetType::IS_ACTIVE_SELECT;
    }
}
