<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Receipt;
use App\Models\Account;
use App\Jobs\CarryFowardCalculation;
use App\Models\RecalculateData;
use Carbon\Carbon;

class GenerateJournalEntryForReceipt implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $receipt_id, $payment_account_id;

    public function __construct($receipt_id, $payment_account_id)
    {
        $this->receipt_id = $receipt_id;
        $this->payment_account_id = $payment_account_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $receipt = Receipt::find($this->receipt_id);

        if ($receipt)
        {
            // Create a new journal entry
            $journalEntry = JournalEntry::updateOrCreate(
                ['receipt_id' => $receipt->id],
                [
                    'code' => $this->generateRandomCodeJournalEntry(),
                    'date' => $receipt->date,
                    'description' => 'Receipt - ' . $receipt->receipt_number,
                    'amount' => $receipt->total_amount,
                    'remark' => 'Auto-generated from receipt',
                    // 'status' => 'draft',
                    'contact_id' => $receipt->customer_id,
                    'team_id' => $receipt->team_id,
                ]
            );

            $receipt->journal_id = $journalEntry->id;
            $receipt->save();

            $previousJournalEntryItem = JournalEntryItem::where('journal_entry_id', $journalEntry->id)->forceDelete();

            $journalEntryItemArr = [];

            // Debit entry item
            $journalEntryItem = JournalEntryItem::updateOrCreate(
                [
                    'journal_entry_id' => $journalEntry->id,
                    'description' => 'Receipt - ' . $receipt->receipt_number,
                    'receipt_id' => $receipt->id,
                    'credit_amount' => 0,
                ],
                [
                    'description' => 'Receipt - ' . $receipt->receipt_number,
                    'account_id' => $this->payment_account_id,
                    'debit_amount' => $receipt->total_amount,
                    'team_id' => $receipt->team_id,
                    'receipt_id' => $receipt->id,
                    'contact_id' => $receipt->customer_id,
                ]
            );

            array_push($journalEntryItemArr,['id' => $journalEntryItem->id]);

            $sums = [];

            foreach ($receipt->receiptItems as $receiptItem) {
                $accountId = $receiptItem->account_id;

                // Check if the sum for this account_id already exists in the temporary array
                if (isset($sums[$accountId])) {
                    // If it exists, add the total to the existing sum
                    $sums[$accountId] += $receiptItem->total;
                } else {
                    // If it doesn't exist, initialize the sum for this account_id
                    $sums[$accountId] = $receiptItem->total;
                }
            }

            // Create or update JournalEntryItem for each unique account ID
            foreach ($sums as $accountId => $total) {
                $journalEntryItem = JournalEntryItem::updateOrCreate(
                    [
                        'journal_entry_id' => $journalEntry->id,
                        'debit_amount' => 0,
                        'receipt_id' => $receipt->id,
                        'account_id' => $accountId,
                    ],
                    [
                        'description' => 'Receipt - ' . $receipt->receipt_number,
                        'debit_amount' => 0,
                        'credit_amount' => $total,
                        'team_id' => $receipt->team_id,
                        'receipt_id' => $receipt->id,
                        'contact_id' => $receipt->customer_id,
                    ]
                );

                array_push($journalEntryItemArr, ['id' => $journalEntryItem->id]);
            }

            // Delete items that were removed
            // JournalEntryItem::where('receipt_id', $receipt->id)
            // ->whereNotIn('id', collect($journalEntryItemArr)->pluck('id'))
            // ->delete();

            RecalculateDataOlder::dispatch($journalEntry->team_id)->onQueue('processing');
            RecalculateDataOlderRetainedEarning::dispatch($journalEntry->team_id)->onQueue('processing');
            RecalculateDataOlderMonthly::dispatch($journalEntry->team_id)->onQueue('processing');
        }
    }

    public function generateRandomCodeJournalEntry()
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
}
