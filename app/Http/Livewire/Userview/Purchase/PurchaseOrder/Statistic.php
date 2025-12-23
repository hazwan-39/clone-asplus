<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseOrder;

use App\Models\PurchaseOrder;
use Livewire\Component;

class Statistic extends Component
{
    public $readyToLoad = false;
    public $totalPurchaseOrder = 0, $overduePurchaseOrder = 0, $totalPaid = 0;

    public function totalPurchaseOrderCount()
    {
        return $this->totalPurchaseOrder = PurchaseOrder::with(['team'])->whereNot('status','draft')->sum('total_amount');
    }

    public function overduePurchaseOrderCount()
    {
        return $this->overduePurchaseOrder = PurchaseOrder::with(['team'])->where('status', 'overdue')->sum('total_amount');
    }

    public function loadPosts()
    {
        $this->totalPurchaseOrderCount();
        $this->overduePurchaseOrderCount();

        $this->readyToLoad = true;
    }

    public function render()
    {
        return view('livewire.userview.purchase.purchase-order.statistic');
    }
}
