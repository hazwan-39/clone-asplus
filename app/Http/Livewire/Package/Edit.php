<?php

namespace App\Http\Livewire\Package;

use App\Models\Module;
use App\Models\Package;
use Livewire\Component;

class Edit extends Component
{
    public Package $package;

    public array $listsForFields = [];

    public $selectedModules = [];

    public $discount = false;

    public function mount(Package $package)
    {
        $this->package = $package;

        $this->initListsForFields();

        $selectedIds = array_keys((array) json_decode($this->package['modules']));

        foreach ($selectedIds as $value) {
            $this->selectedModules[$value] = true;
        }

        if ($this->package['price_discount'] || $this->package['annual_price_discount']) {
            $this->discount = true;
        }
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['modules'] = Module::pluck('module_name', 'id')->toArray();
    }

    public function render()
    {
        return view('livewire.package.edit');
    }

    public function submit()
    {
        $this->validate();

        // Get the selected module IDs and names
        $selectedModules = collect($this->selectedModules)
            ->filter() // Remove unchecked checkboxes
            ->mapWithKeys(function ($value, $key) {
                return [$key => ['id' => $value, 'name' => $this->listsForFields['modules'][$key]]];
            });

        // Convert the associative array to JSON
        $jsonSelectedModules = $selectedModules->toJson();

        $this->package['modules'] = $jsonSelectedModules;

        $this->package->save();

        return redirect()->route('admin.packages.index');
    }

    protected function rules(): array
    {
        return [
            'package.name' => [
                'required',
                'string',
            ],
            'package.price' => [
                'required',
                'numeric',
            ],
            'package.sort' => [
                'nullable',
                'numeric',
            ],
            'package.storage_size' => [
                'required',
                'numeric',
            ],
            'package.storage_unit' => [
                'required',
                // 'numeric',
            ],
            'package.annual_price' => [
                'required',
                'numeric',
            ],
            'package.duration' => [
                'nullable',
                'integer',
            ],
            'package.max_employee' => [
                'required',
                'integer',
            ],
            'package.modules' => [
                'string',
                'nullable',
            ],
            'selectedModules' => [
                'required'
            ],
            'package.status' => [
                'required',
            ],
        ];
    }
}
