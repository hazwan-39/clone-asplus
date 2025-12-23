<?php

namespace App\Http\Livewire\Userview;

use Livewire\Component;

class CheckSubscription extends Component
{
    public $type_name;
    public $show_modal = true;

    public function mount($type_name)
    {
        $this->type_name = $type_name;

        $names = [];

        if (auth()->user()->company->activeSubscription && auth()->user()->company->activeSubscription->package->modules) {
            $jsonModules = auth()->user()->company->activeSubscription->package->modules;
            $decodedModules = json_decode($jsonModules, true);

            // Loop through each module and extract the 'name'
            foreach ($decodedModules as $module) {
                $names[] = $module['name'];
            }
        }

        if($names && array_search($type_name, $names) !== false)
        {
            $this->show_modal = false;
        }
    }

    public function render()
    {
        return view('livewire.userview.check-subscription');
    }
}
