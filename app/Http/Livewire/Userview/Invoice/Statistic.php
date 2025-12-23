<?php

namespace App\Http\Livewire\Userview\Invoice;

use App\Models\Invoice;
use App\Models\Payment;
use Livewire\Component;

class Statistic extends Component
{
    public $readyToLoad = false;
    public $from, $to;
    public $totalInvoice = 0, $overdueInvoice = 0, $totalPaid = 0;
    protected $listeners = ['totalStatisticInvoice'];

    public function totalStatisticInvoice($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
        $this->readyToLoad = false;
        $this->loadPosts();
    }

    public function totalInvoiceCount()
    {
        // Build the query
        $query = Invoice::with(['team'])->whereNot('status', 'draft');

        // Apply date range filter if provided
        if ($this->from && $this->to) {
            $query->whereBetween('issue_date', [$this->from, $this->to]);
        }

        // Get the sum of total_amount
        $this->totalInvoice = $query->sum('total_amount');

        return $this->totalInvoice;
    }

    public function overdueInvoiceCount()
    {
        $query = Invoice::with(['team'])->where('status', 'overdue');

        if ($this->from && $this->to) {
            $query->whereBetween('issue_date', [$this->from, $this->to]);
        }

        // Get the sum of total_amount
        $this->overdueInvoice = $query->sum('total_amount');

        return $this->overdueInvoice;
    }

    public function totalPaidCount()
    {
        $query = Payment::with(['team']);

        if ($this->from && $this->to) {
            $query->whereBetween('payment_date', [$this->from, $this->to]);
        }

        // Get the sum of payment_amount
        $this->totalPaid = $query->sum('payment_amount');

        return $this->totalPaid;
    }

    public function loadPosts()
    {
        $this->totalInvoiceCount();
        $this->overdueInvoiceCount();
        $this->totalPaidCount();

        $this->readyToLoad = true;
    }

    public function render()
    {
        return view('livewire.userview.invoice.statistic');
    }
}
