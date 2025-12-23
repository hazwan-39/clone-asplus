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


class RecalculateDataOlderMonthly implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $company_id, $year, $dateFrom, $dateTo;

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

        if ($startMonthNumber == 1) {
            $currentYear = Carbon::now()->year;
            $currentMonth = Carbon::now()->month;

            $oldestDate = JournalEntry::where('team_id', $company->team_id)
                        ->min('date');

            $firstYear = Carbon::parse($oldestDate)->year - 1;

            $previousJournalEntryItem = JournalEntryItem::where('team_id', $company->team_id)->where('is_carry_monthly', 'yes')->forceDelete();
            $previousJournalEntry = JournalEntry::where('team_id', $company->team_id)->where('is_carry_monthly', 'yes')->forceDelete();

            for ($year = $firstYear; $year <= $currentYear; $year++) {
                $lastMonth = ($year == $currentYear) ? $currentMonth : 12; // Set the last month

                for ($month = 2; $month <= $lastMonth; $month++) {
                    $accountArr = [];
                    $this->dateFrom = Carbon::createFromDate($year, $month - 1, 1)->startOfYear();
                    $this->dateTo = Carbon::createFromDate($year, $month - 1, 1)->endOfMonth();

                    // $query = Account::whereIn('account_type_id', [1, 2, 3, 4, 5])
                    $query = Account::where('team_id', $company->team_id)
                            ->orderBy('type_id')
                            ->whereHas('journalItems', function ($subquery) {
                                $subquery->whereHas('journalEntry', function ($innerSubquery) {
                                    $innerSubquery->whereBetween('date', [$this->dateFrom, $this->dateTo])->where('is_carry_monthly', 'no');
                                });
                            })
                            ->with(['journalItems' => function ($subquery) {
                                $subquery->whereHas('journalEntry', function ($innerSubquery) {
                                    $innerSubquery->whereBetween('date', [$this->dateFrom, $this->dateTo])->where('is_carry_monthly', 'no');
                                });
                            }])
                            ->get();

                    // $previousJournalEntry = JournalEntry::where('description', 'Carry Forward ' . Carbon::createFromDate($year, $month - 1, 1)->startOfMonth()->format('F') . ' Month')
                    //     ->where('team_id', $company->team_id)
                    //     ->first();

                    // if ($previousJournalEntry) {
                    //     $previousJournalEntryItem = JournalEntryItem::where('journal_entry_id', $previousJournalEntry->id)
                    //         ->where('team_id', $company->team_id)
                    //         ->forceDelete();

                    //     $previousJournalEntry->forceDelete();
                    // }

                    if ($query) {
                        $totalAmountDebit = 0.00;
                        $totalAmountCredit = 0.00;
                        foreach ($query as $account) {
                            if ($account->journalItems()->exists()) {
                                $total = $this->calculateAmount($account->id);

                                if ($total > 0) {
                                    $accountArr[] = ['account_id' => $account->id, 'total_debit' => $total, 'total_credit' => 0];
                                    $totalAmountDebit += $total;
                                } elseif ($total < 0) {
                                    $accountArr[] = ['account_id' => $account->id, 'total_debit' => 0, 'total_credit' => abs($total)];
                                    $totalAmountCredit += abs($total);
                                }
                            }
                        }

                        if (!empty($accountArr)) {
                            $journalEntry = JournalEntry::create(
                                [
                                    'description' => 'Carry Forward '. Carbon::createFromDate($year, $month - 1, 1)->startOfMonth()->format('F'). ' Month',
                                    'team_id' => $company->team_id,
                                    'date' => Carbon::createFromDate($year, $month, 1)->startOfDay(),
                                    'remark' => 'Auto generated from system',
                                    'code' => $this->generateRandomCode(),
                                    'amount' => $totalAmountDebit,
                                    'is_carry_monthly' => 'yes',
                                ]
                            );

                            foreach ($accountArr as $accountData) {
                                JournalEntryItem::updateOrCreate(
                                    [
                                        'journal_entry_id' => $journalEntry->id,
                                        'account_id' => $accountData['account_id'],
                                        'description' => 'Carry Forward '. Carbon::createFromDate($year, $month - 1, 1)->startOfMonth()->format('F'). ' Month',
                                        'team_id' => $company->team_id,
                                        'debit_amount' => $accountData['total_debit'],
                                        'credit_amount' => $accountData['total_credit'],
                                        'is_carry_monthly' => 'yes',
                                    ]
                                );
                            }
                        }
                    }
                }
            }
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

    public function calculateAmount($value)
    {
        $netValue = 0;

        $journalItem = JournalEntryItem::where('account_id', $value)
                    ->whereHas('journalEntry', function ($subquery) {
                        $subquery->whereBetween('date', [$this->dateFrom, $this->dateTo])->where('is_carry_monthly', 'no');
                    })
                    ->get();

        foreach ($journalItem as $item) {
            $netValue += $item->debit_amount - $item->credit_amount;
        }

        return $netValue;
    }
}
