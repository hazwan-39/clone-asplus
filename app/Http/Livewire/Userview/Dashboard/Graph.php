<?php

namespace App\Http\Livewire\Userview\Dashboard;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\Account;
use App\Models\Company;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;

class Graph extends Component
{
    public $readyToLoad = false,  $year;
    public $startMonthNumber, $endMonthNumber;
    public $total_expenses = [], $total_incomes = [], $total_month = [];
    protected $listeners = ['graphExpenseIncome'];

    public function mount()
    {
        $company = Company::find(auth()->user()->company_id);

        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $this->startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $this->endMonthNumber = $endMonth->month;
    }

    public function graphExpenseIncome($year)
    {
        $this->year = $year;
        $this->readyToLoad = false;
        $this->loadPosts();
    }

    public function listingIncomes()
    {
        // $totalAll = [];

        // if ($this->year) {
        //     $this->year;
        // } else {
        //     $this->year = now()->year;
        // }

        // for ($month = 1; $month < 13; $month++) {
        //     $dateFrom = Carbon::createFromDate($this->year, $month, 1)->startOfMonth();
        //     $dateTo = Carbon::createFromDate($this->year, $month, 1)->endOfMonth();

        //     $journalItem = JournalEntryItem::with(['team'])
        //         ->whereHas('account', function ($innerSubquery2) {
        //             $innerSubquery2->whereIn('account_type_id', [6, 7]);
        //         })
        //         ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
        //             $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
        //         })
        //         ->get();

        //     $netValue = 0;

        //     foreach ($journalItem as $item) {
        //         $netValue += $item->credit_amount;
        //     }

        //     $totalAll[] = $netValue;
        // }

        // return $totalAll;

        $totalAll = [];

        $start = Carbon::createFromDate($this->year, $this->startMonthNumber, 1)->subYear()->startOfDay();
        if ($this->startMonthNumber == 1) {
            $start = Carbon::createFromDate($this->year, $this->startMonthNumber, 1)->startOfDay();
        }
        $end = Carbon::createFromDate($this->year, $this->endMonthNumber, 1)->endOfDay();

        // Loop through each month in the range
        while ($start <= $end) {
            $dateFrom = $start->copy()->startOfMonth();
            $dateTo = $start->copy()->endOfMonth();

            $netValue = 0;

            $journalItem = JournalEntryItem::with(['team'])
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->whereIn('account_type_id', [6, 7]);
            })
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])
                    ->where(function ($query) {
                        $query->where('status', 'complete')
                                ->orWhereNull('status');
                    });
            })
            ->get();

            foreach ($journalItem as $item) {
                $netValue += $item->credit_amount;
            }

            $totalAll[] = $netValue;

            // Move to the next month
            $start->addMonth();
        }

        return $totalAll;
    }

    public function listingExpenses()
    {
        // $totalAll = [];

        // if ($this->year) {
        //     $this->year;
        // } else {
        //     $this->year = now()->year;
        // }

        // for ($month = 1; $month < 13; $month++) {
        //     $dateFrom = Carbon::createFromDate($this->year, $month, 1)->startOfMonth();
        //     $dateTo = Carbon::createFromDate($this->year, $month, 1)->endOfMonth();

        //     $journalItem = JournalEntryItem::with(['team'])
        //         ->whereHas('account', function ($innerSubquery2) {
        //             $innerSubquery2->whereIn('account_type_id', [8, 9, 10]);
        //         })
        //         ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
        //             $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
        //         })
        //         ->get();

        //     $netValue = 0;

        //     foreach ($journalItem as $item) {
        //         $netValue += $item->debit_amount - $item->credit_amount;
        //     }

        //     $totalAll[] = $netValue;
        // }

        // return $totalAll;

        $totalAll = [];

        $start = Carbon::createFromDate($this->year, $this->startMonthNumber, 1)->subYear()->startOfDay();
        if ($this->startMonthNumber == 1) {
            $start = Carbon::createFromDate($this->year, $this->startMonthNumber, 1)->startOfDay();
        }
        $end = Carbon::createFromDate($this->year, $this->endMonthNumber, 1);

        // Loop through each month in the range
        while ($start <= $end) {
            $dateFrom = $start->copy()->startOfMonth();
            $dateTo = $start->copy()->endOfMonth();

            $netValue = 0;

            $journalItem = JournalEntryItem::with(['team'])
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->whereIn('account_type_id', [8, 9, 10]);
            })
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])
                    ->where(function ($query) {
                        $query->where('status', 'complete')
                                ->orWhereNull('status');
                    });
            })
            ->get();

            foreach ($journalItem as $item) {
                $netValue += $item->debit_amount - $item->credit_amount;
            }

            $totalAll[] = $netValue;

            // Move to the next month
            $start->addMonth();
        }

        return $totalAll;
    }

    public function listingMonths()
    {
        $months = [];

        $start = Carbon::createFromDate($this->year, $this->startMonthNumber, 1)->subYear()->startOfDay();
        if ($this->startMonthNumber == 1) {
            $start = Carbon::createFromDate($this->year, $this->startMonthNumber, 1)->startOfDay();
        }
        $end = Carbon::createFromDate($this->year, $this->endMonthNumber, 1);

        // Loop through each month in the range
        while ($start <= $end) {
            $dateFrom = $start->copy()->startOfMonth();
            $dateTo = $start->copy()->endOfMonth();

            $months[] = $dateFrom->format('M Y');

            // Move to the next month
            $start->addMonth();
        }

        return $months;
    }

    public function loadPosts()
    {
        $this->reset(['total_expenses', 'total_incomes']);

        $expenses = $this->listingExpenses();
        $incomes = $this->listingIncomes();
        
        // Format to 2 decimal places
        $this->total_expenses = array_map(function($value) {
            return round($value, 2);
        }, $expenses);
        
        $this->total_incomes = array_map(function($value) {
            return round($value, 2);
        }, $incomes);
        
        $this->total_month = $this->listingMonths();

        $this->dispatchBrowserEvent('updateGraphDashboard');
        $this->readyToLoad = true;
    }

    public function render()
    {
        return view('livewire.userview.dashboard.graph');
    }
}
