<?php

namespace App\Http\Livewire\Userview\Dashboard;

use App\Models\Company;
use Livewire\Component;
use App\Models\Invoice;
use Carbon\Carbon;

class InvoiceOverdue extends Component
{
    public $total_invoice, $year;
    public $startMonthNumber, $endMonthNumber;
    public $readyToLoad = false, $readyFirst = true;
    protected $listeners = ['totalInvoiceOverdue'];

    public function mount()
    {
        $company = Company::find(auth()->user()->company_id);

        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $this->startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $this->endMonthNumber = $endMonth->month;
    }

    public function totalInvoiceOverdue($year)
    {
        $this->year = $year;
        $this->readyToLoad = false;
        $this->loadPosts();
    }

    public function loadPosts()
    {
        // if ($this->year) {
        //     $this->year;
        // } else {
        //     $this->year = now()->year;
        // }
        $start = Carbon::createFromDate($this->year, $this->startMonthNumber, 1)->subYear()->startOfDay();
        if ($this->startMonthNumber == 1) {
            $start = Carbon::createFromDate($this->year, $this->startMonthNumber, 1)->startOfDay();
        }
        $end = Carbon::createFromDate($this->year, $this->endMonthNumber, 1)->endOfDay();

        $this->total_invoice = Invoice::with(['team'])->whereBetween('issue_date', [$start, $end])->where('status', 'overdue')->sum('total_amount');
        $this->readyToLoad = true;
    }

    public function formattedTotalInvoice()
    {
        return $this->numberFormatter($this->total_invoice);
    }

    private function numberFormatter($num)
    {
        if ($num >= 1e12) {
            return number_format($num / 1e12, 1) . 'T'; // Trillions
        } elseif ($num >= 1e9) {
            return number_format($num / 1e9, 1) . 'B'; // Billions
        } elseif ($num >= 1e6) {
            return number_format($num / 1e6, 1) . 'M'; // Millions
        } elseif ($num >= 1e3) {
            return number_format($num / 1e3, 1) . 'K'; // Thousands
        } else {
            return number_format($num, 2); // Less than thousands
        }
    }

    public function render()
    {
        return view('livewire.userview.dashboard.invoice-overdue');
    }
}
