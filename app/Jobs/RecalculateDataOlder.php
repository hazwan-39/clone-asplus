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


class RecalculateDataOlder implements ShouldQueue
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

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $endMonthNumber = $endMonth->month;

        $currentYear = Carbon::now()->year;

        $currentMonth = Carbon::now()->month;

        $newestDate = JournalEntry::where('team_id', $company->team_id)
        ->max('date');

        $oldestDate = JournalEntry::where('team_id', $company->team_id)
                    ->min('date');

        $firstYear = Carbon::parse($oldestDate)->year - 1;

        $previousJournalEntryItem = JournalEntryItem::where('is_carry_forward', 'yes')->where('team_id', $company->team_id)->forceDelete();
        $previousJournalEntry = JournalEntry::where('is_carry_forward', 'yes')->where('team_id', $company->team_id)->forceDelete();

        for ($year = $firstYear; $year <= $currentYear; $year++) {
            // if ($year <= $currentYear || Carbon::parse($newestDate)->month <= $currentMonth) {
                $accountArr = [];
                $this->dateFrom = Carbon::create($year, $startMonthNumber, 1)->startOfDay();
                $this->dateTo = Carbon::create($year, $endMonthNumber, 1)->addYear()->endOfMonth()->endOfDay();

                // Adjust the start and end dates based on financial year
                if ($startMonthNumber == 1) {
                    $this->dateFrom = Carbon::createFromDate($year, 1, 1)->startOfDay();
                    $this->dateTo = Carbon::createFromDate($year, 12, 31)->endOfDay();
                }

                if (($year !== $currentYear && $startMonthNumber == 1) || ($startMonthNumber !== 1 && (Carbon::create($year, $startMonthNumber, 1) <= Carbon::create($currentYear, $currentMonth, 1))) ) {
                    $query = Account::whereIn('account_type_id', [1, 2, 3, 4, 5])
                    ->where('team_id', $company->team_id)
                    ->orderBy('type_id')
                    ->with(['journalItems' => function ($subquery) {
                        $subquery->whereHas('journalEntry', function ($innerSubquery) {
                            $innerSubquery->whereBetween('date', [$this->dateFrom, $this->dateTo])->where('is_carry_monthly', 'no');
                        });
                    }])
                    ->get();

                    if($query) {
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
                                    'description' => 'Balance b/f',
                                    'team_id' => $company->team_id,
                                    'date' => Carbon::createFromDate($year + 1, $startMonthNumber, 1)->startOfDay(),
                                    'remark' => 'Auto generated from system',
                                    'code' => $this->generateRandomCode(),
                                    'amount' => $totalAmountDebit,
                                    'team_id' => $company->team_id,
                                    'is_carry_forward' => 'yes',
                                ]
                            );

                            foreach ($accountArr as $accountData) {
                                JournalEntryItem::create(
                                    [
                                        'journal_entry_id' => $journalEntry->id,
                                        'account_id' => $accountData['account_id'],
                                        'description' => 'Balance b/f',
                                        'team_id' => $company->team_id,
                                        'debit_amount' => abs($accountData['total_debit']),
                                        'credit_amount' => abs($accountData['total_credit']),
                                        'is_carry_forward' => 'yes',
                                    ]
                                );
                            }
                        }
                    }
                }
            // }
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
            if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
                $netValue += $item->debit_amount - $item->credit_amount;
            }
        }

        return $netValue;
    }
}
