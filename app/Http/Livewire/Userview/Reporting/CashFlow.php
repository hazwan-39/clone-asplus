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

class CashFlow extends Component
{
    public $listOperatings = [], $listInvestings = [], $listFinancings = [], $listRetainedEarnings = [], $listCashStarts = [], $listCashEnds = [], $listNonCashOperatings = [], $listTaxOperatings = [], $listPayableOperatings = [];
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

    public function calculateAmount($value, $name = null)
    {
        $netValue = 0;

        [$dateFrom, $dateTo] = $this->getDateRange();

        $journalItem = JournalEntryItem::where('account_id', $value)
        ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo, $name) {
            $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                          ->where(function ($query) {
                              $query->where('status', 'complete')
                                    ->orWhereNull('status')->where('description', 'not like', '%Carry Forward%');
                          });

            if ($this->dateRangeType === 'month' && $this->month == 'all') {
                $innerSubquery->where('is_carry_monthly', 'no');
            }

            if ($name == 'Share Capital') {
                $innerSubquery->where('description', 'not like', '%Carry Forward%');
            }
        })
        ->get();

        foreach ($journalItem as $item) {
            if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7 ) {
                // $item->account->accountType->id == 6 || $item->account->accountType->id == 7 || $item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5  ) {
                $netValue += $item->credit_amount;
            } else {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        $netValue = ($netValue > 0) ? -$netValue : abs($netValue);

        return $netValue;
    }

    public function calculateAmountNonCash($value)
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
                // $item->account->accountType->id == 6 || $item->account->accountType->id == 7 || $item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5  ) {
                $netValue += $item->credit_amount;
            } else {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        return $netValue;
    }

    public function calculateAmountOperating($value)
    {
        $netValue = 0;
        $netValueLastYear = 0;

        [$dateFrom, $dateTo] = $this->getDateRange();
        
        // Calculate last year as same period one year before
        if ($this->dateRangeType === 'custom' && $this->customFrom && $this->customTo) {
            $dateFromLastYear = Carbon::parse($this->customFrom)->subYear()->startOfDay();
            $dateToLastYear = Carbon::parse($this->customTo)->subYear()->endOfDay();
        } else {
            $dateFromLastYear = Carbon::create($this->year, $this->startMonthNumber, 1)->subYear(2)->startOfDay();
            $dateToLastYear = Carbon::create($this->year, $this->endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

            if ($this->startMonthNumber == 1) {
                if ($this->month == 'all') {
                    $dateFromLastYear = Carbon::now()->setYear($this->year)->subYear()->startOfYear();
                    $dateToLastYear = Carbon::now()->setYear($this->year)->subYear()->endOfYear();
                } else {
                    $dateFromLastYear = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->startOfMonth();
                    $dateToLastYear = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->endOfMonth();
                }
            }
        }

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

        $journalItemLastYear = JournalEntryItem::where('account_id', $value)
        ->whereHas('journalEntry', function ($innerSubquery) use ($dateFromLastYear, $dateToLastYear) {
            $innerSubquery->whereBetween('date', [$dateFromLastYear, $dateToLastYear])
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
            // if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7 ) {
            //     // $item->account->accountType->id == 6 || $item->account->accountType->id == 7 || $item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5  ) {
            //     $netValue += $item->credit_amount;
            // } else {
                $netValue += $item->debit_amount - $item->credit_amount;
            // }
        }

        foreach ($journalItemLastYear as $item) {
            // if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7 ) {
            //     // $item->account->accountType->id == 6 || $item->account->accountType->id == 7 || $item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5  ) {
            //     $netValueLastYear += $item->credit_amount;
            // } else {
                $netValueLastYear += $item->debit_amount - $item->credit_amount;
            // }
        }

        $total = abs($netValueLastYear) - abs($netValue);

        // $netValue = ($total > 0) ? -$total : abs($total);

        return $total;
    }

    public function calculateAmountOperatingReceiveable($value)
    {
        $netValue = 0;
        $netValueLastYear = 0;

        [$dateFrom, $dateTo] = $this->getDateRange();
        
        // Calculate last year as same period one year before
        if ($this->dateRangeType === 'custom' && $this->customFrom && $this->customTo) {
            $dateFromLastYear = Carbon::parse($this->customFrom)->subYear()->startOfDay();
            $dateToLastYear = Carbon::parse($this->customTo)->subYear()->endOfDay();
        } else {
            $dateFromLastYear = Carbon::create($this->year, $this->startMonthNumber, 1)->subYear(2)->startOfDay();
            $dateToLastYear = Carbon::create($this->year, $this->endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

            if ($this->startMonthNumber == 1) {
                if ($this->month == 'all') {
                    $dateFromLastYear = Carbon::now()->setYear($this->year)->subYear()->startOfYear();
                    $dateToLastYear = Carbon::now()->setYear($this->year)->subYear()->endOfYear();
                } else {
                    $dateFromLastYear = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->startOfMonth();
                    $dateToLastYear = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->endOfMonth();
                }
            }
        }

        $journalItemCurrents = JournalEntryItem::whereHas('account', function ($innerSubquery2) {
                        $innerSubquery2->where('admin_name', 'Trade Receivables');
                    })
        ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
            $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                            ->where('is_carry_forward', 'no')
                            ->where(function ($query) {
                                $query->where('status', 'complete')
                                        ->orWhereNull('status');
                            });

            if ($this->dateRangeType === 'month' && $this->month == 'all') {
                $innerSubquery->where('is_carry_monthly', 'no');
            }
        })
        ->get();


        foreach ($journalItemCurrents as $journalItemCurrent) {
            $netValue += $journalItemCurrent->debit_amount - $journalItemCurrent->credit_amount;
        }

        $journalItemLasts = JournalEntryItem::whereHas('account', function ($innerSubquery2) {
                    $innerSubquery2->where('admin_name', 'Trade Receivables');
                })
        ->whereHas('journalEntry', function ($innerSubquery) use ($dateFromLastYear, $dateToLastYear) {
        $innerSubquery->whereBetween('date', [$dateFromLastYear, $dateToLastYear])
                        ->where('is_carry_forward', 'yes');
        })
        ->get();

        foreach ($journalItemLasts as $journalItemLast) {
            $netValue += $journalItemLast->debit_amount - $journalItemLast->credit_amount;
        }

        $total = abs($netValueLastYear) - abs($netValue);

        return $total;
    }

    public function calculateAmountOperatingPayable($value)
    {
        $netValue = 0;
        $netValueLastYear = 0;

        [$dateFrom, $dateTo] = $this->getDateRange();
        
        // Calculate last year as same period one year before
        if ($this->dateRangeType === 'custom' && $this->customFrom && $this->customTo) {
            $dateFromLastYear = Carbon::parse($this->customFrom)->subYear()->startOfDay();
            $dateToLastYear = Carbon::parse($this->customTo)->subYear()->endOfDay();
        } else {
            $dateFromLastYear = Carbon::create($this->year, $this->startMonthNumber, 1)->subYear(2)->startOfDay();
            $dateToLastYear = Carbon::create($this->year, $this->endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

            if ($this->startMonthNumber == 1) {
                if ($this->month == 'all') {
                    $dateFromLastYear = Carbon::now()->setYear($this->year)->subYear()->startOfYear();
                    $dateToLastYear = Carbon::now()->setYear($this->year)->subYear()->endOfYear();
                } else {
                    $dateFromLastYear = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->startOfMonth();
                    $dateToLastYear = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->endOfMonth();
                }
            }
        }

        $journalItemCurrents = JournalEntryItem::where('account_id', $value)
        ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
            $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                            ->where('is_carry_forward', 'no')
                            ->where(function ($query) {
                                $query->where('status', 'complete')
                                        ->orWhereNull('status');
                            });

            if ($this->dateRangeType === 'month' && $this->month == 'all') {
                $innerSubquery->where('is_carry_monthly', 'no');
            }
        })
        ->get();


        foreach ($journalItemCurrents as $journalItemCurrent) {
            $netValue += $journalItemCurrent->debit_amount - $journalItemCurrent->credit_amount;
        }

        $journalItemLasts = JournalEntryItem::where('account_id', $value)
        ->whereHas('journalEntry', function ($innerSubquery) use ($dateFromLastYear, $dateToLastYear) {
        $innerSubquery->whereBetween('date', [$dateFromLastYear, $dateToLastYear])
                        ->where('is_carry_forward', 'yes');
        })
        ->get();

        foreach ($journalItemLasts as $journalItemLast) {
            $netValue += $journalItemLast->debit_amount - $journalItemLast->credit_amount;
        }

        $total = abs($netValue) - abs($netValueLastYear);

        return $total;
    }

    public function listingOperatings()
    {
        $nonCashOperatingAccounts = Account::with(['accountType', 'type', 'parentAccount', 'team'])
            ->whereHas('type', function ($query) {
                $query->where('classification', 'Non Cash Operating');
        });

        $operatingAccounts = Account::with(['accountType', 'type', 'parentAccount', 'team'])
            ->whereHas('type', function ($query) {
                $query->whereIn('classification', ['Operating Receivables', 'Operating Inventories']);
        });

        $operatingPayableAccounts = Account::with(['accountType', 'type', 'parentAccount', 'team'])
            ->whereHas('type', function ($query) {
                $query->where('classification', 'Operating Payables');
        });

        $operatingTaxAccounts = Account::with(['accountType', 'type', 'parentAccount', 'team'])
            ->whereHas('type', function ($query) {
                $query->where('classification', 'Operating Tax');
        });

        $this->listNonCashOperatings = $nonCashOperatingAccounts->get();
        $this->listOperatings = $operatingAccounts->get();
        $this->listPayableOperatings = $operatingPayableAccounts->get();
        $this->listTaxOperatings = $operatingTaxAccounts->get();
    }

    public function listingInvestings()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $investingAccounts = Account::with(['accountType', 'type', 'parentAccount', 'team'])
            ->whereHas('type', function ($query) {
                $query->where('classification', 'Investing');
        })->pluck('id');

        $journals = JournalEntryItem::with(['account', 'journalEntry', 'team'])->whereHas('account', function ($innerSubquery2) {
                    // $innerSubquery2->where('account_type_id', 1)->where('type_id', 1);
                })
            // ->where('is_openbalance', '0')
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
        ->pluck('journal_entry_id');

        $arrInvestingAcc = [];
        foreach ($journals as $journal)
        {
            foreach ($investingAccounts as $investingAccount) {
                $j = JournalEntry::where('id', $journal)
                ->whereHas('journalEntryItems', function ($innerSubquery) use ($investingAccount) {
                    $innerSubquery->where('account_id', $investingAccount);
                    // ->where('is_openbalance', '0');
                })
                ->get();

                if ($j->count() > 0) {
                    array_push($arrInvestingAcc, $investingAccount);
                }
            }
        }

        $latestInvestingList = Account::whereIn('id', $arrInvestingAcc)->get();
        $this->listInvestings = $latestInvestingList;
    }

    public function listingFinance()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        // $query = Account::where('account_type_id', 1)->where('type_id', 1)->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
        //     $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
        //         $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

        //         if ($this->month == 'all') {
        //             $innerSubquery->where('is_carry_monthly', 'no');
        //         }
        //     });

        //     $subquery->where('account_type_id', 1)->where('type_id', 1);
        // }])->whereHas('type', function ($typeQuery) {
        //     $typeQuery->where('classification', 'Financing');
        // });

        // $this->listFinancings = $query->get();

        $financingAccounts = Account::with(['accountType', 'type', 'parentAccount', 'team'])
            ->whereHas('type', function ($query) {
                $query->where('classification', 'Financing');
        })->pluck('id');

        $journals = JournalEntryItem::with(['account', 'journalEntry', 'team'])->whereHas('account', function ($innerSubquery2) {
                    $innerSubquery2->where('account_type_id', 1)->where('type_id', 1);
                })
            ->where('is_openbalance', '0')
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
        ->pluck('journal_entry_id');

        $arrFinancingAcc = [];
        foreach ($journals as $journal)
        {
            foreach ($financingAccounts as $financingAccount) {
                $j = JournalEntry::where('id', $journal)
                ->whereHas('journalEntryItems', function ($innerSubquery) use ($financingAccount) {
                    $innerSubquery->where('account_id', $financingAccount)->where('is_openbalance', '0');
                })
                ->get();

                if ($j->count() > 0) {
                    array_push($arrFinancingAcc, $financingAccount);
                }
            }
        }

        $latestFinancingList = Account::whereIn('id', $arrFinancingAcc)->get();
        $this->listFinancings = $latestFinancingList;
    }

    public function calculateAmountRetained()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $journalItemCurrents = JournalEntryItem::whereHas('account', function ($innerSubquery2) {
                    $innerSubquery2->where('admin_name', 'Retained Earnings');
                })
        ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
        $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_forward', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                    ->orWhereNull('status');
                        });

        if ($this->dateRangeType === 'month' && $this->month == 'all') {
            $innerSubquery->where('is_carry_monthly', 'no');
        }
        })
        ->get();

        $netValue = 0;

        foreach ($journalItemCurrents as $journalItemCurrent) {
            $netValue += $journalItemCurrent->debit_amount - $journalItemCurrent->credit_amount;
        }

        return abs($netValue);
    }

    public function listingCashStart()
    {
        // Cash Start is the ending balance of the period just before the current range
        if ($this->dateRangeType === 'custom' && $this->customFrom && $this->customTo) {
            // Use the day before customFrom as the end date, and calculate start accordingly
            $dateTo = Carbon::parse($this->customFrom)->subDay()->endOfDay();
            $dateFrom = $dateTo->copy()->subYear()->startOfDay();
        } else {
            $dateFrom = Carbon::create($this->year, $this->startMonthNumber, 1)->subYear(2)->startOfDay();
            $dateTo = Carbon::create($this->year, $this->endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

            if ($this->startMonthNumber == 1) {
                if ($this->month == 'all') {
                    $dateFrom = Carbon::now()->setYear($this->year)->subYear()->startOfYear();
                    $dateTo = Carbon::now()->setYear($this->year)->subYear()->endOfYear();
                } else {
                    $dateFrom = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->startOfMonth();
                    $dateTo = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->endOfMonth();
                }
            }
        }

        $query = Account::where('account_type_id', 1)->where('type_id', 1)
        ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            });
        }]);

        $this->listCashStarts = $query->get();
    }

    public function calculateAmountStart($value)
    {
        $netValue = 0;

        // Cash Start is the ending balance of the period just before the current range
        if ($this->dateRangeType === 'custom' && $this->customFrom && $this->customTo) {
            $dateTo = Carbon::parse($this->customFrom)->subDay()->endOfDay();
            $dateFrom = $dateTo->copy()->subYear()->startOfDay();
        } else {
            $dateFrom = Carbon::create($this->year, $this->startMonthNumber, 1)->subYear(2)->startOfDay();
            $dateTo = Carbon::create($this->year, $this->endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

            if ($this->startMonthNumber == 1) {
                if ($this->month == 'all') {
                    $dateFrom = Carbon::now()->setYear($this->year)->subYear()->startOfYear();
                    $dateTo = Carbon::now()->setYear($this->year)->subYear()->endOfYear();
                } else {
                    $dateFrom = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->startOfMonth();
                    $dateTo = Carbon::now()->setYear($this->year)->subYear()->setMonth($this->month + 1)->endOfMonth();
                }
            }
        }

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

    public function calculateAmountCashEnd($value)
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
                // $item->account->accountType->id == 6 || $item->account->accountType->id == 7 || $item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5  ) {
                $netValue += $item->credit_amount;
            } else {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        return $netValue;
    }


    public function listingCashEnd()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::where('account_type_id', 1)->where('type_id', 1)
        ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }
            });
        }]);

        $this->listCashEnds = $query->get();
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

            if ($this->dateRangeType === 'month' && $this->month == 'all') {
                $innerSubquery->where('is_carry_monthly', 'no');
            }
        })
        ->get();

        foreach ($journalItem as $item) {
            if ($item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5 ) {
                $netValue += $item->credit_amount;
            } else {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        return $netValue;
    }

    public function calculateCurrentYearEarning()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $incomes = Account::whereIn('account_type_id', [6, 7])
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
                $subquery->whereBetween('date', [$dateFrom, $dateTo]);
            }])
            ->whereHas('journalItems.journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])
                          ->where(function ($query) {
                              $query->where('status', 'complete')
                                    ->orWhereNull('status');
                          });

                    if ($this->dateRangeType === 'month' && $this->month == 'all') {
                        $subquery->where('is_carry_monthly', 'no');
                    }
            })
            ->get();

        $income_total = 0;

        foreach ($incomes as $income) {
            $income_total += $this->calculateAmountYearly($income->id);
        }

        $expenses = Account::whereIn('account_type_id', [8, 9])
            ->with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])
                          ->where(function ($query) {
                              $query->where('status', 'complete')
                                    ->orWhereNull('status');
                          });

                    if ($this->month == 'all') {
                        $innerSubquery->where('is_carry_monthly', 'no');
                    }
                });
            }])
            ->whereHas('journalItems.journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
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

        $expense_total = 0;

        foreach ($expenses as $expense) {
            $expense_total += $this->calculateAmountYearly($expense->id);
        }

        $netValue = - $income_total - $expense_total;

        return $netValue;
    }

    public function downloadPdf()
    {
        $year = $this->year;
        $month = $this->month;
        $startMonthNumber = $this->startMonthNumber;
        $endMonthNumber = $this->endMonthNumber;

        $listNonCashOperatings = $this->listNonCashOperatings;
        $listOperatings = $this->listOperatings;
        $listPayableOperatings = $this->listPayableOperatings;
        $listTaxOperatings = $this->listTaxOperatings;

        $listInvestings = $this->listInvestings;
        $listFinancings = $this->listFinancings;
        $listCashStarts = $this->listCashStarts;
        $listCashEnds = $this->listCashEnds;
        $calculateAmountRetained = $this->calculateAmountRetained();
        $calculateCurrentYearEarning = $this->calculateCurrentYearEarning();

        $dateRangeType = $this->dateRangeType;
        $customFrom = $this->customFrom;
        $customTo = $this->customTo;

        $data = compact('startMonthNumber', 'endMonthNumber', 'year', 'month', 'listNonCashOperatings','listOperatings', 'listPayableOperatings', 'listTaxOperatings', 'listInvestings','listFinancings','listCashStarts','listCashEnds','calculateAmountRetained','calculateCurrentYearEarning', 'dateRangeType', 'customFrom', 'customTo');

        $pdf = PDF::loadView('userview.report.cash-flow.pdf', $data);

        $filename = 'Cash Flow Statement.pdf';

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
        $this->listingOperatings();
        $this->listingInvestings();
        $this->listingFinance();
        $this->listingCashStart();
        $this->listingCashEnd();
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
        return view('livewire.userview.reporting.cash-flow');
    }
}
