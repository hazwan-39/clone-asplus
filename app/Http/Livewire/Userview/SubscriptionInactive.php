<?php

namespace App\Http\Livewire\Userview;

use Livewire\Component;

class SubscriptionInactive extends Component
{
    public $show_modal = true;

    public function mount()
    {
        if (auth()->user()->company->activeSubscription) {
            $this->show_modal = false;
        }
    }

    public function render()
    {
        return view('livewire.userview.subscription-inactive');
    }
}
