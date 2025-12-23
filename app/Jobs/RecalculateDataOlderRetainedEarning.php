<?php

namespace App\Jobs;

use App\Models\Account;
use App\Models\Company;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Exception;
use Carbon\Carbon;


class RecalculateDataOlderRetainedEarning implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $company_id, $year, $dateFrom, $dateTo, $dateLast;

    public function __construct($company_id, $year = null)
    {
        $this->company_id = $company_id;
        $this->year = $year;
    }

    public function handle()
    {
        $company = Company::find($this->company_id);

        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $endMonthNumber = $endMonth->month;

        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        $oldestDate = JournalEntry::where('team_id', $company->team_id)
            ->min('date');

        $firstYear = Carbon::parse($oldestDate)->year;

        $accountRetainedEarning = Account::where('admin_name', 'Retained Earnings')
            ->where('team_id', $company->team_id)
            ->first();

        if (!$accountRetainedEarning) {
            return;
        }

        // Process each year sequentially
        for ($year = $firstYear; $year <= $currentYear; $year++) {
            // Check if we should process this year
            $shouldProcess = false;
            if ($startMonthNumber == 1) {
                // Calendar year: process all completed years
                $shouldProcess = ($year < $currentYear) || ($year == $currentYear && $currentMonth == 12);
            } else {
                // Fiscal year: check if the year's financial period has ended
                $yearStartDate = Carbon::create($year, $startMonthNumber, 1);
                $shouldProcess = $yearStartDate <= Carbon::create($currentYear, $currentMonth, 1);
            }

            if (!$shouldProcess) {
                continue;
            }

            // Step 1: Calculate Net Profit for this year
            $income = $this->listingIncomes($company->team_id, $year, $startMonthNumber, $endMonthNumber);
            $sales = $this->listingCostOfSales($company->team_id, $year, $startMonthNumber, $endMonthNumber);
            $otherIncome = $this->listingOtherIncomes($company->team_id, $year, $startMonthNumber, $endMonthNumber);
            $expenses = $this->listingExpenses($company->team_id, $year, $startMonthNumber, $endMonthNumber);
            $taxation = $this->listingTaxations($company->team_id, $year, $startMonthNumber, $endMonthNumber);

            // Net Profit = (Income + Other Income) - Cost of Sales - Expenses - Taxation
            $netProfit = ($income + $otherIncome) - $sales - $expenses - $taxation;

            // Step 2: Get previous year's Retained Earnings balance
            $previousYearRE = 0;
            if ($year > $firstYear) {
                // Get the carry forward entry from the previous year
                $previousYear = $year - 1;
                $previousYearCarryForwardDate = Carbon::createFromDate($year, $startMonthNumber, 1)->startOfDay();

                $previousJournalEntry = JournalEntry::where('is_carry_forward', 'yes')
                    ->where('team_id', $company->team_id)
                    ->where('date', $previousYearCarryForwardDate)
                    ->first();

                if ($previousJournalEntry) {
                    $previousJournalEntryItem = JournalEntryItem::where('journal_entry_id', $previousJournalEntry->id)
                        ->where('account_id', $accountRetainedEarning->id)
                        ->where('is_carry_forward', 'yes')
                        ->first();

                    if ($previousJournalEntryItem) {
                        // Retrieve stored value (always in Credit now, but may be from old format with Debit)
                        $storedRE = $previousJournalEntryItem->credit_amount - $previousJournalEntryItem->debit_amount;

                        // Recalculate previous year's RE using formula to preserve sign
                        // RE(Previous) = RE(Previous-Previous) + Net Profit(Previous)
                        $prevPrevYear = $previousYear - 1;
                        $prevPrevCarryForwardDate = Carbon::createFromDate($previousYear, $startMonthNumber, 1)->startOfDay();
                        $prevPrevJournalEntry = JournalEntry::where('is_carry_forward', 'yes')
                            ->where('team_id', $company->team_id)
                            ->where('date', $prevPrevCarryForwardDate)
                            ->first();

                        $prevPrevRE = 0;
                        if ($prevPrevJournalEntry) {
                            $prevPrevJournalEntryItem = JournalEntryItem::where('journal_entry_id', $prevPrevJournalEntry->id)
                                ->where('account_id', $accountRetainedEarning->id)
                                ->where('is_carry_forward', 'yes')
                                ->first();
                            if ($prevPrevJournalEntryItem) {
                                $prevPrevRE = $prevPrevJournalEntryItem->credit_amount - $prevPrevJournalEntryItem->debit_amount;
                            }
                        }

                        // Calculate Net Profit for previous year
                        $prevYearNetProfit = $this->listingIncomes($company->team_id, $previousYear, $startMonthNumber, $endMonthNumber)
                            + $this->listingOtherIncomes($company->team_id, $previousYear, $startMonthNumber, $endMonthNumber)
                            - $this->listingCostOfSales($company->team_id, $previousYear, $startMonthNumber, $endMonthNumber)
                            - $this->listingExpenses($company->team_id, $previousYear, $startMonthNumber, $endMonthNumber)
                            - $this->listingTaxations($company->team_id, $previousYear, $startMonthNumber, $endMonthNumber);

                        // Recalculate: RE(Previous) = RE(Previous-Previous) + Net Profit(Previous)
                        $previousYearRE = $prevPrevRE + $prevYearNetProfit;
                    }
                }
            }

            // Step 3: Calculate RE(Current Year) = RE(Previous Year) + Net Profit(Current Year)
            $currentYearRE = $previousYearRE + $netProfit;

            // Step 4: Create/update carry forward entry for next year
            $nextYearCarryForwardDate = Carbon::createFromDate($year + 1, $startMonthNumber, 1)->startOfDay();

            $currentJournalEntry = JournalEntry::where('is_carry_forward', 'yes')
                ->where('team_id', $company->team_id)
                ->where('date', $nextYearCarryForwardDate)
                ->first();

            if (!$currentJournalEntry) {
                // Create the journal entry if it doesn't exist
                $currentJournalEntry = JournalEntry::create([
                    'date' => $nextYearCarryForwardDate,
                    'description' => 'Balance b/f',
                    'remark' => 'Auto generated from system',
                    'code' => $this->generateRandomCode(),
                    'amount' => abs($currentYearRE),
                    'team_id' => $company->team_id,
                    'is_carry_forward' => 'yes',
                ]);
            } else {
                // Update existing entry
                $currentJournalEntry->amount = abs($currentYearRE); // Amount is always positive for display
                $currentJournalEntry->save();
            }

            // Create or update the journal entry item
            $existingItem = JournalEntryItem::where('journal_entry_id', $currentJournalEntry->id)
                ->where('account_id', $accountRetainedEarning->id)
                ->where('description', 'Balance b/f')
                ->where('team_id', $company->team_id)
                ->first();

            $journalEntryItem = JournalEntryItem::updateOrCreate(
                [
                    'journal_entry_id' => $currentJournalEntry->id,
                    'account_id' => $accountRetainedEarning->id,
                    'description' => 'Balance b/f',
                    'team_id' => $company->team_id,
                ],
                [
                    'description' => 'Balance b/f',
                    // Retained Earnings always in Credit (Equity account)
                    // Store absolute value in Credit; sign is preserved in the calculated RE value
                    'debit_amount' => 0,
                    'credit_amount' => abs($currentYearRE),
                    'is_carry_forward' => 'yes',
                ]
            );
        }
    }

    public function generateRandomCode()
    {
        do {
            // Generate a random 5-digit number
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $randomCode = 'JE-' . $randomNumber;

            // Check if the generated code already exists in the database
            $exists = JournalEntry::where('code', $randomCode)->exists();
        } while ($exists);

        return $randomCode;
    }

    public function listingIncomes($team_id, $year, $startMonthNumber, $endMonthNumber)
    {
        // Calculate date range for the specific year
        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->addYear()->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            $dateFrom = Carbon::create($year, 1, 1)->startOfDay();
            $dateTo = Carbon::create($year, 12, 31)->endOfDay();
        }

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 6);
            })
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])->where('is_carry_monthly', 'no')
                    ->where(function ($query) {
                        $query->where('status', 'complete')
                            ->orWhereNull('status');
                    });
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                $netValue += $item->credit_amount;
            }
        }

        return $netValue;
    }

    public function listingCostOfSales($team_id, $year, $startMonthNumber, $endMonthNumber)
    {
        // Calculate date range for the specific year
        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->addYear()->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            $dateFrom = Carbon::create($year, 1, 1)->startOfDay();
            $dateTo = Carbon::create($year, 12, 31)->endOfDay();
        }

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 9);
            })
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])->where('is_carry_monthly', 'no')
                    ->where(function ($query) {
                        $query->where('status', 'complete')
                            ->orWhereNull('status');
                    });
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        return $netValue;
    }

    public function listingOtherIncomes($team_id, $year, $startMonthNumber, $endMonthNumber)
    {
        // Calculate date range for the specific year
        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->addYear()->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            $dateFrom = Carbon::create($year, 1, 1)->startOfDay();
            $dateTo = Carbon::create($year, 12, 31)->endOfDay();
        }

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 7);
            })
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])->where('is_carry_monthly', 'no')
                    ->where(function ($query) {
                        $query->where('status', 'complete')
                            ->orWhereNull('status');
                    });
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                $netValue += $item->credit_amount;
            }
        }

        return $netValue;
    }

    public function listingExpenses($team_id, $year, $startMonthNumber, $endMonthNumber)
    {
        // Calculate date range for the specific year
        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->addYear()->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            $dateFrom = Carbon::create($year, 1, 1)->startOfDay();
            $dateTo = Carbon::create($year, 12, 31)->endOfDay();
        }

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 8);
            })
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])->where('is_carry_monthly', 'no')
                    ->where(function ($query) {
                        $query->where('status', 'complete')
                            ->orWhereNull('status');
                    });
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        return $netValue;
    }

    public function listingTaxations($team_id, $year, $startMonthNumber, $endMonthNumber)
    {
        // Calculate date range for the specific year
        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->addYear()->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            $dateFrom = Carbon::create($year, 1, 1)->startOfDay();
            $dateTo = Carbon::create($year, 12, 31)->endOfDay();
        }

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 10);
            })
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])->where('is_carry_monthly', 'no')
                    ->where(function ($query) {
                        $query->where('status', 'complete')
                            ->orWhereNull('status');
                    });
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            if ($item->journalEntry->status == 'complete' || $item->journalEntry->status == null || $item->is_carry_forward == 'yes') {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        return $netValue;
    }
}
