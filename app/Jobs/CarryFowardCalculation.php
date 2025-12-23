<?php

namespace App\Jobs;

use App\Models\Account;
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

class CarryFowardCalculation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $journal_id;

    public function __construct($journal_id)
    {
        $this->journal_id = $journal_id;
    }

    public function handle()
    {
        $journal = JournalEntry::find($this->journal_id);
        $query = Account::whereIn('account_type_id', [1, 2, 3, 4, 5])->where('team_id', $journal->team_id)->orderBy('type_id');
        $dateFrom = Carbon::parse($journal->date)->startOfYear();
        $dateTo = Carbon::parse($journal->date)->endOfYear();

        // Filter accounts based on the date range of their journal items
        $query = $query->whereHas('journalItems', function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
            });
        });

        // Also, filter the retrieved 'journalItems' to include only those within the date range
        $query = $query->with(['journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
            });
        }]);

        $accounts = $query->get();

        $accountArr = [];
        $totalAmountDebit = 0.00;
        $totalAmountCredit = 0.00;
        foreach ($accounts as $account) {
            if ($account->journalItems()->exists()) {
                $total = $this->calculateAmount($account->id);


                // Check if this is an Equity account (account_type_id = 5)
                if ($account->account_type_id == 5) {
                    // Equity accounts (Retained Earnings) always go in Credit
                    // If total is negative, it means a loss, but still goes in Credit
                    $creditAmount = abs($total);
                    $accountArr[] = ['account_id' => $account->id, 'total_debit' => 0, 'total_credit' => $creditAmount];
                    $totalAmountCredit += $creditAmount;
                } else {
                    // Normal logic for Assets/Liabilities
                    if ($total > 0) {
                        $accountArr[] = ['account_id' => $account->id, 'total_debit' => $total, 'total_credit' => 0];
                        $totalAmountDebit += $total;
                    } elseif ($total < 0) {
                        $accountArr[] = ['account_id' => $account->id, 'total_debit' => 0, 'total_credit' => abs($total)];
                        $totalAmountCredit += abs($total);
                    }
                }
            }
        }

        if (!empty($accountArr)) {
            $yearStart = Carbon::parse($journal->date)->startOfYear();

            // Find existing entry or create a new one
            $journalEntry = JournalEntry::where('team_id', $journal->team_id)->whereYear('date', $yearStart->copy()->addYear()->format('Y'))->where('description', 'Carry Forward ' . $yearStart->copy()->format('Y'))->first();

            // $date = Carbon::parse($journal->date)->startOfYear();

            if ($journalEntry) {
                $journalEntry->amount = $totalAmountDebit;
                $journalEntry->save();
            } else {
                $journalEntry = JournalEntry::create([
                    'date' => $yearStart->copy()->addYear(),
                    'description' => 'Carry Forward ' . $yearStart->copy()->format('Y'),
                    'remark' => 'Auto generated from system',
                    'code' => $this->generateRandomCode(),
                    'amount' => $totalAmountDebit,
                    'team_id' => $journal->team_id,
                ]);
            }

            foreach ($accountArr as $accountData) {

                $journalItem = JournalEntryItem::where('team_id', $journal->team_id)->where('journal_entry_id', $journalEntry->id)->where('account_id', $accountData['account_id'])->where('description', 'Carry Forward ' . $yearStart->copy()->format('Y'))->first();

                if ($journalItem) {
                    $journalItem->debit_amount = $accountData['total_debit'];
                    $journalItem->credit_amount = $accountData['total_credit'];
                    $journalItem->save();
                } else {
                    JournalEntryItem::create([
                        'journal_entry_id' => $journalEntry->id,
                        'account_id' => $accountData['account_id'],
                        'description' => 'Carry Forward ' . $yearStart->copy()->format('Y'),
                        'debit_amount' => $accountData['total_debit'],
                        'credit_amount' => $accountData['total_credit'],
                        'team_id' =>  $journal->team_id,
                    ]);
                }
            }
        }
    }

    public function generateRandomCode()
    {
        do {
            // Generate a random 5-digit number
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $this->randomCode = 'JE-' . $randomNumber;

            // Check if the generated code already exists in the database
            $exists = JournalEntry::where('code', $this->randomCode)->exists();
        } while ($exists);

        return $this->randomCode;
    }

    public function calculateAmount($value)
    {
        $journal = JournalEntry::find($this->journal_id);
        $netValue = 0;

        $dateFrom = Carbon::parse($journal->date)->startOfYear();
        $dateTo = Carbon::parse($journal->date)->endOfYear();

        $journalItem = JournalEntryItem::where('account_id', $value)
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo]);
            })
            ->get();

        foreach ($journalItem as $item) {
            $netValue += $item->debit_amount - $item->credit_amount;
        }

        return $netValue;
    }
}
