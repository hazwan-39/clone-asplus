<?php

namespace App\Http\Livewire\Userview\Reporting;

use App\Models\Account;
use App\Models\Company;
use App\Models\JournalEntryItem;
use App\Models\JournalEntry;
use Livewire\Component;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;
class IncomeStatement extends Component
{
    public $listIncomes = [], $listCostOfSales = [], $listOtherIncomes = [], $listExpenses = [], $listTaxations = [];
    public $year, $month = 'all';
    public $listMonthly = [], $listYearly = [];
    public $readyToLoad = false;
    public $startMonthNumber, $endMonthNumber;

    public $dateRangeType = 'month';
    public $customFrom = null;
    public $customTo = null;

    public function mount()
    {
        $this->listMonthly = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];

        $company = Company::find(auth()->user()->company_id);

        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $this->startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $this->endMonthNumber = $endMonth->month;

        $oldestDate = JournalEntry::where('team_id', auth()->user()->company_id)
        ->min('date');

        $newestDate = JournalEntry::where('team_id', auth()->user()->company_id)
        ->max('date');

        $currentYear = Carbon::now()->year;

        $currentMonth = Carbon::now()->month;

        // $this->listYearly[] = Carbon::parse($oldestDate)->year;


        $afterFinancialEndMonth = $currentMonth > $this->endMonthNumber;

        // if ($afterFinancialEndMonth) {
        //     $this->listYearly[] = $currentYear;
        // }

        for ($year = Carbon::parse($oldestDate)->year; $year <= Carbon::parse($newestDate)->year; $year++) {
            $this->listYearly[] = $year;
        }

        sort($this->listYearly);

        $this->year = end($this->listYearly);
    }

    public function resetSearch()
    {
        // Set the year to the latest year
        $this->year = end($this->listYearly);
        $this->reset('month', 'dateRangeType', 'customFrom', 'customTo');
    }

    protected function getDateRange()
    {
        if ($this->dateRangeType === 'custom' && $this->customFrom && $this->customTo) {
            return [
                Carbon::parse($this->customFrom)->startOfDay(),
                Carbon::parse($this->customTo)->endOfDay()
            ];
        }

        // Existing year/month logic
        $dateFrom = Carbon::create($this->year, $this->startMonthNumber, 1)->subYear()->startOfDay();
        $dateTo = Carbon::create($this->year, $this->endMonthNumber, 1)->endOfMonth()->endOfDay();

        if ($this->startMonthNumber == 1) {
            if ($this->month == 'all') {
                $dateFrom = Carbon::now()->setYear($this->year)->startOfYear();
                $dateTo = Carbon::now()->setYear($this->year)->endOfYear();
            } else {
                $dateFrom = Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->startOfMonth();
                $dateTo = Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->endOfMonth();
            }
        }

        return [$dateFrom, $dateTo];
    }

    public function calculateAmount($value)
    {
        $netValue = 0;

        [$dateFrom, $dateTo] = $this->getDateRange();

        $journalItem = JournalEntryItem::where('account_id', $value)
        ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
            $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                          ->where(function ($query) {
                              $query->where('status', 'complete')
                                    ->orWhereNull('status');
                          });

            if ($this->dateRangeType === 'month' && $this->month == 'all') {
                $innerSubquery->where('is_carry_monthly', 'no');
            }
        })
        ->get();

        foreach ($journalItem as $item) {
            if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7 ) {
                $netValue += $item->credit_amount;
            } else {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        return $netValue;
    }

    public function listingIncomes()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 6)
        ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                ->where(function ($query) {
                    $query->where('status', 'complete')
                          ->orWhereNull('status');
                });

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            });
        }]);

        $this->listIncomes = $query->get();
    }

    public function listingCostOfSales()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 9)
        ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                ->where(function ($query) {
                    $query->where('status', 'complete')
                          ->orWhereNull('status');
                });

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            });
        }]);

        $this->listCostOfSales = $query->get();
    }

    public function listingOtherIncomes()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 7)
        ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                ->where(function ($query) {
                    $query->where('status', 'complete')
                          ->orWhereNull('status');
                });

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            });
        }]);

        $this->listOtherIncomes = $query->get();
    }

    public function listingExpenses()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 8)
        ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                ->where(function ($query) {
                    $query->where('status', 'complete')
                          ->orWhereNull('status');
                });

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            });
        }]);

        $this->listExpenses = $query->get();
    }

    public function listingTaxation()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 10)
        ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                ->where(function ($query) {
                    $query->where('status', 'complete')
                          ->orWhereNull('status');
                });

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            });
        }]);

        $this->listTaxations = $query->get();
    }

    public function downloadPdf()
    {
        $year = $this->year;
        $month = $this->month;
        $listIncomes = $this->listIncomes;
        $listCostOfSales = $this->listCostOfSales;
        $listOtherIncomes = $this->listOtherIncomes;
        $listExpenses = $this->listExpenses;
        $listTaxations = $this->listTaxations;
        $startMonthNumber = $this->startMonthNumber;
        $endMonthNumber = $this->endMonthNumber;
        $dateRangeType = $this->dateRangeType;
        $customFrom = $this->customFrom;
        $customTo = $this->customTo;

        $data = compact('startMonthNumber', 'endMonthNumber', 'year', 'month', 'listIncomes','listCostOfSales', 'listOtherIncomes', 'listExpenses', 'listTaxations', 'dateRangeType', 'customFrom', 'customTo');

        $pdf = PDF::loadView('userview.report.income-statement.pdf', $data);

        $filename = 'Income Statement.pdf';

        // Set headers for PDF response
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ];

        // Output the PDF directly to the browser
        return Response::stream(
            function () use ($pdf) {
                echo $pdf->output();
            },
            200,
            $headers
        );
    }

    public function loadPosts()
    {
        $this->listingIncomes();
        $this->listingCostOfSales();
        $this->listingOtherIncomes();
        $this->listingExpenses();
        $this->listingTaxation();

        $this->readyToLoad = true;
    }

    public function updatedDateRangeType()
    {
        $this->loadPosts();
    }

    public function updatedCustomFrom()
    {
        if ($this->customFrom && $this->customTo && $this->customTo < $this->customFrom) {
            $this->customTo = $this->customFrom;
        }
        $this->loadPosts();
    }

    public function updatedCustomTo()
    {
        if ($this->customFrom && $this->customTo && $this->customTo < $this->customFrom) {
            $this->customTo = $this->customFrom;
        }
        $this->loadPosts();
    }

    public function updatedMonth()
    {
        $this->loadPosts();
    }

    public function updatedYear()
    {
        $this->loadPosts();
    }

    public function render()
    {
        return view('livewire.userview.reporting.income-statement');
    }
}
