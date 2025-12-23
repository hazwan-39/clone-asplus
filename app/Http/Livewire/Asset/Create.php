<?php

namespace App\Http\Livewire\Asset;

use App\Models\Asset;
use App\Models\AssetType;
use Livewire\Component;

class Create extends Component
{
    public Asset $asset;

    public array $listsForFields = [];

    public function mount(Asset $asset)
    {
        $this->asset = $asset;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.asset.create');
    }

    public function submit()
    {
        $this->validate();

        $this->asset->save();

        return redirect()->route('admin.assets.index');
    }

    protected function rules(): array
    {
        return [
            'asset.code' => [
                'nullable',
            ],
            'asset.name' => [
                'string',
                'nullable',
            ],
            'asset.asset_type_id' => [
                'integer',
                'exists:asset_types,id',
                'nullable',
            ],
            'asset.purchase_date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'asset.purchase_price' => [
                'numeric',
                'nullable',
            ],
            'asset.current_value' => [
                'numeric',
                'nullable',
            ],
            'asset.depreciation_method' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['depreciation_method'])),
            ],
            'asset.useful_life' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['useful_life'])),
            ],
            'asset.location' => [
                'string',
                'nullable',
            ],
            'asset.description' => [
                'string',
                'nullable',
            ],
            'asset.is_active' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['is_active'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['asset_type']          = AssetType::pluck('name', 'id')->toArray();
        $this->listsForFields['depreciation_method'] = $this->asset::DEPRECIATION_METHOD_SELECT;
        $this->listsForFields['useful_life']         = $this->asset::USEFUL_LIFE_SELECT;
        $this->listsForFields['is_active']           = $this->asset::IS_ACTIVE_SELECT;
    }
}
