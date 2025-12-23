<?php

namespace App\Http\Livewire;

use Livewire\Component;

class PrivacyPolicy extends Component
{
    public $show = false;

    public function openPrivacy($status)
    {
        $this->show = false;
        if ($status) {
            $this->show = true;
        }
    }

    public function render()
    {
        return view('livewire.privacy-policy');
    }
}
