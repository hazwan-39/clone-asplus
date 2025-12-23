<?php

namespace App\Http\Livewire\AssetDepreciation;

use App\Models\Asset;
use App\Models\AssetDepreciation;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public AssetDepreciation $assetDepreciation;

    public function mount(AssetDepreciation $assetDepreciation)
    {
        $this->assetDepreciation = $assetDepreciation;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.asset-depreciation.create');
    }

    public function submit()
    {
        $this->validate();

        $this->assetDepreciation->save();

        return redirect()->route('admin.asset-depreciations.index');
    }

    protected function rules(): array
    {
        return [
            'assetDepreciation.code' => [
                'nullable',
            ],
            'assetDepreciation.asset_id' => [
                'integer',
                'exists:assets,id',
                'nullable',
            ],
            'assetDepreciation.date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'assetDepreciation.amount' => [
                'numeric',
                'nullable',
            ],
            'assetDepreciation.cumulative_depreciation' => [
                'numeric',
                'nullable',
            ],
            'assetDepreciation.description' => [
                'string',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['asset'] = Asset::pluck('name', 'id')->toArray();
    }
}
