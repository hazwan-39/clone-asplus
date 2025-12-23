<?php

namespace App\Http\Livewire\Userview\Dashboard;

use Livewire\Component;
use App\Models\Company;
use Carbon\Carbon;

class CompanyInfo extends Component
{
    public $company, $companyStock;

    public function mount()
    {
        $user = auth()->user();

        if(auth()->user()->team && auth()->user()->team->total_companies() > 0) 
        {
            $this->company = Company::where('team_id', auth()->user()->team->id)->first();
        }
        $this->readyToLoad = true;
    }
    
    public function render()
    {
        return view('livewire.userview.dashboard.company-info');
    }
}
