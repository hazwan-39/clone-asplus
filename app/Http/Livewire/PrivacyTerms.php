<?php

namespace App\Http\Livewire;

use Livewire\Component;

class PrivacyTerms extends Component
{
    public $show = false;

    public function openTerms($status)
    {
        $this->show = false;
        if ($status) {
            $this->show = true;
        }
    }

    public function render()
    {
        return view('livewire.privacy-terms');
    }
}
