<?php

namespace App\Http\Livewire\Userview\Quotation;

use App\Models\Quotation;
use Livewire\Component;

class Statistic extends Component
{
    public $readyToLoad = false;
    public $totalQuotation = 0, $overdueQuotation = 0, $totalPaid = 0;

    public function totalQuotationCount()
    {
        return $this->totalQuotation = Quotation::with(['team'])->whereNot('status','draft')->sum('total_amount');
    }

    public function overdueQuotationCount()
    {
        return $this->overdueQuotation = Quotation::with(['team'])->where('status', 'overdue')->sum('total_amount');
    }

    public function loadPosts()
    {
        $this->totalQuotationCount();
        $this->overdueQuotationCount();

        $this->readyToLoad = true;
    }

    public function render()
    {
        return view('livewire.userview.quotation.statistic');
    }
}
