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

class BalanceSheet extends Component
{
    public $listCurrentAssets = [], $listNonCurrentAssets = [];
    public $listCurrentLiabilities = [], $listNonCurrentLiabilities = [];
    public $listEquities = [], $listRetainedEarnings = [];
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
            if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                if ($item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5) {
                    $netValue += $item->credit_amount - $item->debit_amount;
                } else {
                    $netValue += $item->debit_amount - $item->credit_amount;
                }
            }
        }

        return $netValue;
    }

    public function listingCurrentAssets()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 1)
            ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                    if ($this->dateRangeType === 'month' && $this->month == 'all') {
                        $innerSubquery->where('is_carry_monthly', 'no');
                    }
                });
            }]);

        $this->listCurrentAssets = $query->get();
    }

    public function listingNonCurrentAssets()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 2)
            ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                    if ($this->dateRangeType === 'month' && $this->month == 'all') {
                        $innerSubquery->where('is_carry_monthly', 'no');
                    }
                });
            }]);

        $this->listNonCurrentAssets = $query->get();
    }

    public function listingCurrentLiabilities()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 3)
            ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                    if ($this->dateRangeType === 'month' && $this->month == 'all') {
                        $innerSubquery->where('is_carry_monthly', 'no');
                    }
                });
            }]);

        $this->listCurrentLiabilities = $query->get();
    }

    public function listingNonCurrentLiabilities()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 4)
            ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                    if ($this->dateRangeType === 'month' && $this->month == 'all') {
                        $innerSubquery->where('is_carry_monthly', 'no');
                    }
                });
            }]);

        $this->listNonCurrentLiabilities = $query->get();
    }

    public function listingEquity()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 5)->whereNot('admin_name', 'Retained Earnings')
            ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                    if ($this->dateRangeType === 'month' && $this->month == 'all') {
                        $innerSubquery->where('is_carry_monthly', 'no');
                    }
                });
            }]);

        $this->listEquities = $query->get();
    }

    public function calculateAmountYearly($value)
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

                if ($this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            })
            ->get();

        foreach ($journalItem as $item) {
            if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                if ($item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5) {
                    $netValue += $item->credit_amount;
                } else {
                    $netValue += $item->debit_amount - $item->credit_amount;
                }
            }
        }

        return $netValue;
    }

    public function calculateCurrentYearEarning()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        // Calculate Income (account_type_id 6) - same logic as Income Statement
        $incomeAccounts = Account::where('account_type_id', 6)->get();
        $totalIncome = 0;
        foreach ($incomeAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                    $subquery->whereBetween('date', [$dateFrom, $dateTo])
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });

                    if ($this->month == 'all') {
                        $subquery->where('is_carry_monthly', 'no');
                    }
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                    $totalIncome += $item->credit_amount; // Income uses credit_amount
                }
            }
        }

        // Calculate Other Income (account_type_id 7) - same logic as Income Statement
        $otherIncomeAccounts = Account::where('account_type_id', 7)->get();
        $totalOtherIncome = 0;
        foreach ($otherIncomeAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                    $subquery->whereBetween('date', [$dateFrom, $dateTo])
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });

                    if ($this->month == 'all') {
                        $subquery->where('is_carry_monthly', 'no');
                    }
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                    $totalOtherIncome += $item->credit_amount; // Other Income uses credit_amount
                }
            }
        }

        // Calculate Cost of Sales (account_type_id 9) - same logic as Income Statement
        $costOfSalesAccounts = Account::where('account_type_id', 9)->get();
        $totalCostOfSales = 0;
        foreach ($costOfSalesAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                    $subquery->whereBetween('date', [$dateFrom, $dateTo])
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });

                    if ($this->month == 'all') {
                        $subquery->where('is_carry_monthly', 'no');
                    }
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                    $totalCostOfSales += $item->debit_amount - $item->credit_amount;
                }
            }
        }

        // Calculate Expenses (account_type_id 8) - same logic as Income Statement
        $expenseAccounts = Account::where('account_type_id', 8)->get();
        $totalExpenses = 0;
        foreach ($expenseAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                    $subquery->whereBetween('date', [$dateFrom, $dateTo])
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });

                    if ($this->month == 'all') {
                        $subquery->where('is_carry_monthly', 'no');
                    }
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                    $totalExpenses += $item->debit_amount - $item->credit_amount;
                }
            }
        }

        // Calculate Taxation (account_type_id 10) - same logic as Income Statement
        $taxationAccounts = Account::where('account_type_id', 10)->get();
        $totalTaxation = 0;
        foreach ($taxationAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                    $subquery->whereBetween('date', [$dateFrom, $dateTo])
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });

                    if ($this->month == 'all') {
                        $subquery->where('is_carry_monthly', 'no');
                    }
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status == 'complete' || $item->journalEntry->status == null || $item->is_carry_forward == 'yes') {
                    $totalTaxation += $item->debit_amount - $item->credit_amount;
                }
            }
        }

        // Calculate Net Profit using the same formula as Income Statement
        // Net Profit = (Income + Other Income) - Cost of Sales - Expenses - Taxation
        $netValue = ($totalIncome + $totalOtherIncome) - $totalCostOfSales - $totalExpenses - $totalTaxation;

        return $netValue;
    }

    public function calculateLastYearAmountRetained($value)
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

                if ($this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            })
            ->get();

        foreach ($journalItem as $item) {
            if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                $netValue += $item->credit_amount - $item->debit_amount;
            }
        }

        return $netValue;
    }

    public function calculateAmountRetained()
    {
        $retained_total = 0;

        $accountRetainedEarning = Account::where('admin_name', 'Retained Earnings')
            ->where('team_id', auth()->user()->company_id)
            ->first();

        if (!$accountRetainedEarning) {
            return 0;
        }

        // Get the company's financial year settings
        $company = Company::find(auth()->user()->company_id);
        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $startMonthNumber = $startMonth->month;
        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $endMonthNumber = $endMonth->month;

        $previousYear = $this->year - 1;

        // The Retained Earning in Balance Sheet should show the balance at the END of the previous year
        // This is stored in the carry forward entry dated at the START of the current year
        // For 2024 Balance Sheet, we want RE from end of 2023, so look at carry forward entry dated 2024-01-01
        $currentYearCarryForwardDate = Carbon::create($this->year, $startMonthNumber, 1)->startOfDay();

        // First, try to get from the carry forward entry dated at start of current year
        $carryForwardEntry = JournalEntry::where('is_carry_forward', 'yes')
            ->where('team_id', auth()->user()->company_id)
            ->where('date', $currentYearCarryForwardDate)
            ->first();

        if ($carryForwardEntry) {
            // Get the Retained Earnings journal entry item from the carry forward entry
            $retainedEarningItem = JournalEntryItem::where('journal_entry_id', $carryForwardEntry->id)
                ->where('account_id', $accountRetainedEarning->id)
                ->where('is_carry_forward', 'yes')
                ->first();

            if ($retainedEarningItem) {
                $retained_total = $retainedEarningItem->credit_amount - $retainedEarningItem->debit_amount;

                // Verify if the value seems correct by calculating: RE(prev) + Net Profit(prev)
                // If it seems wrong, recalculate it
                if ($previousYear >= Carbon::now()->setYear($this->year)->subYear()->year) {
                    // Calculate what it should be: RE(prev-1) + Net Profit(prev)
                    $prevPrevYear = $previousYear - 1;
                    $prevPrevCarryForwardDate = Carbon::create($previousYear, $startMonthNumber, 1)->startOfDay();

                    $prevPrevCarryForward = JournalEntry::where('is_carry_forward', 'yes')
                        ->where('team_id', auth()->user()->company_id)
                        ->where('date', $prevPrevCarryForwardDate)
                        ->first();

                    $prevPrevRE = 0;
                    if ($prevPrevCarryForward) {
                        $prevPrevREItem = JournalEntryItem::where('journal_entry_id', $prevPrevCarryForward->id)
                            ->where('account_id', $accountRetainedEarning->id)
                            ->where('is_carry_forward', 'yes')
                            ->first();
                        if ($prevPrevREItem) {
                            $prevPrevRE = $prevPrevREItem->credit_amount - $prevPrevREItem->debit_amount;
                        }
                    }

                    // Calculate Net Profit for previous year using same logic as calculateCurrentYearEarning
                    $prevYearNetProfit = $this->calculateNetProfitForYear($previousYear, $startMonthNumber, $endMonthNumber, auth()->user()->company_id, $accountRetainedEarning->id);

                    $expectedRE = $prevPrevRE + $prevYearNetProfit;

                    // If the found value is significantly different, use the calculated value
                    if (abs($retained_total - $expectedRE) > 0.01) {
                        $retained_total = $expectedRE;
                    }
                }
            }
        }

        // If still no value, calculate from previous year's RE + Net Profit
        if ($retained_total == 0 && $previousYear > 0) {
            // Get previous year's RE from carry forward entry
            $prevPrevYear = $previousYear - 1;
            $prevPrevCarryForwardDate = Carbon::create($previousYear, $startMonthNumber, 1)->startOfDay();

            $prevPrevCarryForward = JournalEntry::where('is_carry_forward', 'yes')
                ->where('team_id', auth()->user()->company_id)
                ->where('date', $prevPrevCarryForwardDate)
                ->first();

            $prevPrevRE = 0;
            if ($prevPrevCarryForward) {
                $prevPrevREItem = JournalEntryItem::where('journal_entry_id', $prevPrevCarryForward->id)
                    ->where('account_id', $accountRetainedEarning->id)
                    ->where('is_carry_forward', 'yes')
                    ->first();
                if ($prevPrevREItem) {
                    $prevPrevRE = $prevPrevREItem->credit_amount - $prevPrevREItem->debit_amount;
                }
            }

            // Calculate Net Profit for previous year
            $prevYearNetProfit = $this->calculateNetProfitForYear($previousYear, $startMonthNumber, $endMonthNumber, auth()->user()->company_id, $accountRetainedEarning->id);

            // RE(prev) = RE(prev-1) + Net Profit(prev)
            $retained_total = $prevPrevRE + $prevYearNetProfit;
        }

        // Formula: RE(Current Year Balance Sheet) = Current Year Earning(Current Year) + Retained Earning(Previous Year Balance Sheet)
        // Balance Sheet 2024: RE = Current Year Earning(2024) + Retained Earning(2023 Balance Sheet)
        // Balance Sheet 2023: RE = Current Year Earning(2023) + Retained Earning(2022 Balance Sheet)
        // Balance Sheet 2022: RE = Current Year Earning(2022) [first year, no previous RE]

        // Get Current Year Earning (Net Profit for current year)
        $currentYearEarning = $this->calculateCurrentYearEarning();

        // Get Retained Earning from previous year's balance sheet
        // RE(Previous Year) = Sum of Net Profit from first year to previous year
        $previousYear = $this->year - 1;
        $previousYearRE = 0;

        if ($previousYear > 0) {
            // Find first year with data
            $firstYearEntry = JournalEntry::where('team_id', auth()->user()->company_id)
                ->orderBy('date', 'asc')
                ->first();
            $firstYear = $firstYearEntry ? Carbon::parse($firstYearEntry->date)->year : 2022;

            // Calculate RE for previous year: Sum of Net Profit from first year to previous year
            for ($y = $firstYear; $y <= $previousYear; $y++) {
                $yearNetProfit = $this->calculateNetProfitForYear($y, $startMonthNumber, $endMonthNumber, auth()->user()->company_id, $accountRetainedEarning->id);
                $previousYearRE += $yearNetProfit;
            }
        }

        // RE(Current Year) = Current Year Earning(Current Year) + Retained Earning(Previous Year)
        $retained_total = $currentYearEarning + $previousYearRE;

        return $retained_total;
    }

    /**
     * Calculate Net Profit for a specific year (same logic as calculateCurrentYearEarning)
     */
    private function calculateNetProfitForYear($year, $startMonthNumber, $endMonthNumber, $teamId, $accountRetainedEarningId)
    {
        // Calculate date range for the specific year
        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->addYear()->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            $dateFrom = Carbon::create($year, 1, 1)->startOfDay();
            $dateTo = Carbon::create($year, 12, 31)->endOfDay();
        }

        // Calculate Income (account_type_id 6)
        $incomeAccounts = Account::where('account_type_id', 6)->where('team_id', $teamId)->get();
        $totalIncome = 0;
        foreach ($incomeAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                    $totalIncome += $item->credit_amount;
                }
            }
        }

        // Calculate Other Income (account_type_id 7)
        $otherIncomeAccounts = Account::where('account_type_id', 7)->where('team_id', $teamId)->get();
        $totalOtherIncome = 0;
        foreach ($otherIncomeAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                    $totalOtherIncome += $item->credit_amount;
                }
            }
        }

        // Calculate Cost of Sales (account_type_id 9)
        $costOfSalesAccounts = Account::where('account_type_id', 9)->where('team_id', $teamId)->get();
        $totalCostOfSales = 0;
        foreach ($costOfSalesAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                    $totalCostOfSales += $item->debit_amount - $item->credit_amount;
                }
            }
        }

        // Calculate Expenses (account_type_id 8)
        $expenseAccounts = Account::where('account_type_id', 8)->where('team_id', $teamId)->get();
        $totalExpenses = 0;
        foreach ($expenseAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                    $totalExpenses += $item->debit_amount - $item->credit_amount;
                }
            }
        }

        // Calculate Taxation (account_type_id 10)
        $taxationAccounts = Account::where('account_type_id', 10)->where('team_id', $teamId)->get();
        $totalTaxation = 0;
        foreach ($taxationAccounts as $account) {
            $journalItems = JournalEntryItem::where('account_id', $account->id)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        });
                })
                ->get();

            foreach ($journalItems as $item) {
                if ($item->journalEntry->status == 'complete' || $item->journalEntry->status == null || $item->is_carry_forward == 'yes') {
                    $totalTaxation += $item->debit_amount - $item->credit_amount;
                }
            }
        }

        // Net Profit = (Income + Other Income) - Cost of Sales - Expenses - Taxation
        return ($totalIncome + $totalOtherIncome) - $totalCostOfSales - $totalExpenses - $totalTaxation;
    }

    public function downloadPdf()
    {
        $year = $this->year;
        $month = $this->month;
        $listCurrentAssets = $this->listCurrentAssets;
        $listNonCurrentAssets = $this->listNonCurrentAssets;
        $listCurrentLiabilities = $this->listCurrentLiabilities;
        $listNonCurrentLiabilities = $this->listNonCurrentLiabilities;
        $listEquities = $this->listEquities;
        $calculateAmountRetained = $this->calculateAmountRetained();
        $startMonthNumber = $this->startMonthNumber;
        $endMonthNumber = $this->endMonthNumber;
        $dateRangeType = $this->dateRangeType;
        $customFrom = $this->customFrom;
        $customTo = $this->customTo;

        $data = compact('startMonthNumber', 'endMonthNumber', 'year', 'month', 'listNonCurrentAssets', 'listCurrentAssets', 'listNonCurrentLiabilities', 'listCurrentLiabilities', 'listEquities', 'calculateAmountRetained', 'dateRangeType', 'customFrom', 'customTo');

        $pdf = PDF::loadView('userview.report.balance-sheet.pdf', $data);

        $filename = 'Balance Sheet.pdf';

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
        $this->listingCurrentAssets();
        $this->listingNonCurrentAssets();
        $this->listingCurrentLiabilities();
        $this->listingNonCurrentLiabilities();
        $this->listingEquity();
        $this->calculateCurrentYearEarning();
        $this->calculateAmountRetained();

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
        return view('livewire.userview.reporting.balance-sheet');
    }
}
