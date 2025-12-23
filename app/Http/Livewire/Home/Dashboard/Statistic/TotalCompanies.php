<?php

namespace App\Http\Livewire\Home\Dashboard\Statistic;

use Livewire\Component;
use App\Models\Company;

class TotalCompanies extends Component
{
    public $company;
    public $readyToLoad = false;

    public function loadPosts()
    {
        $this->company = Company::count();
        $this->readyToLoad = true;
    }

    public function render()
    {
        return view('livewire.home.dashboard.statistic.total-companies');
    }
}
