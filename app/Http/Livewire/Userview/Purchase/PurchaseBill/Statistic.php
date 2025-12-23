<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseBill;

use App\Models\PurchaseBill;
use App\Models\PurchasePayment;
use Livewire\Component;

class Statistic extends Component
{
    public $readyToLoad = false;
    public $totalPurchaseBill = 0, $overduePurchaseBill = 0, $totalPaid = 0;

    public function totalPurchaseBillCount()
    {
        return $this->totalPurchaseBill = PurchaseBill::with(['team'])->whereNot('status','draft')->sum('total_amount');
    }

    public function overduePurchaseBillCount()
    {
        return $this->overduePurchaseBill = PurchaseBill::with(['team'])->where('status', 'overdue')->sum('total_amount');
    }

    public function totalPaidCount()
    {
        return $this->totalPaid = PurchasePayment::with(['team'])->sum('payment_amount');
    }

    public function loadPosts()
    {
        $this->totalPurchaseBillCount();
        $this->overduePurchaseBillCount();
        $this->totalPaidCount();

        $this->readyToLoad = true;
    }

    public function render()
    {
        return view('livewire.userview.purchase.purchase-bill.statistic');
    }
}
