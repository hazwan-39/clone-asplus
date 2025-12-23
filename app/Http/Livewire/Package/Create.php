<?php

namespace App\Http\Livewire\Package;

use App\Models\Module;
use App\Models\Package;
use Livewire\Component;

class Create extends Component
{
    public Package $package;

    public array $listsForFields = [];

    public $selectedModules = [];

    public $discount = false;

    public $subscription_type = 'paid';

    public function mount(Package $package)
    {
        $this->package = $package;
        $this->package['price_discount'] = 0.00;
        $this->package['annual_price_discount'] = 0.00;
        $this->package['price'] = 0.00;
        $this->package['annual_price'] = 0.00;
        $this->initListsForFields();
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['modules'] = Module::pluck('module_name', 'id')->toArray();
    }

    public function render()
    {
        return view('livewire.package.create');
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
        $this->package['type'] = $this->subscription_type;

        if($this->subscription_type == 'free') {
            $this->package['price_discount'] = 0.00;
            $this->package['annual_price_discount'] = 0.00;
            $this->package['price'] = 0.00;
            $this->package['annual_price'] = 0.00;
        }

        $this->package->save();

        return redirect()->route('admin.packages.index');
    }

    // public function updatedSubscriptionType()
    // {
    //     if($this->subscription_type == 'free') {
    //         $this->package['price_discount'] = 0.00;
    //         $this->package['annual_price_discount'] = 0.00;
    //         $this->package['price'] = 0.00;
    //         $this->package['annual_price'] = 0.00;
    //     }
    // }

    protected function rules(): array
    {
        return [
            'package.name' => [
                'required',
                'string',
            ],
            'package.price' => [
                'required_if:subscription_type,paid',
                'numeric',
            ],
            'package.price_discount' => [
                'required_if:discount,true',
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
                'required_if:subscription_type,paid',
                // 'numeric',
            ],
            'package.annual_price_discount' => [
                'required_if:discount,true',
                // 'numeric',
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
            ]
        ];
    }
}
