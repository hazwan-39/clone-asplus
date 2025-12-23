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
use App\Models\Account;
use App\Jobs\CarryFowardCalculation;
use App\Models\PurchaseBill;
use App\Models\RecalculateData;
use Carbon\Carbon;

class GenerateJournalEntryForPurchaseBill implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $purchaseBill_id;

    public function __construct($purchaseBill_id)
    {
        $this->purchaseBill_id = $purchaseBill_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $purchaseBill = PurchaseBill::find($this->purchaseBill_id);

        if ($purchaseBill)
        {
            // Create a new journal entry
            $journalEntry = JournalEntry::updateOrCreate(
                ['purchase_bill_id' => $purchaseBill->id],
                [
                    'code' => $this->generateRandomCodeJournalEntry(),
                    'date' => $purchaseBill->order_date,
                    'description' => 'Bills - ' . $purchaseBill->order_number,
                    'amount' => $purchaseBill->total_amount,
                    'remark' => 'Auto-generated from bills',
                    // 'status' => 'draft',
                    'contact_id' => $purchaseBill->supplier_id,
                    'team_id' => $purchaseBill->team_id,
                ]
            );

            $purchaseBill->journal_id = $journalEntry->id;
            $purchaseBill->save();

            $previousJournalEntryItem = JournalEntryItem::where('journal_entry_id', $journalEntry->id)->forceDelete();

            // Create a new journal entry item for debit and credit
            $accountPayable = Account::where('admin_name', 'Trade Payables')
                ->where('is_default', 0)
                ->where('team_id', $purchaseBill->team_id)
                ->first();

            $journalEntryItemArr = [];

            // Debit entry item
            $journalEntryItem =  JournalEntryItem::updateOrCreate(
                [
                    'journal_entry_id' => $journalEntry->id,
                    'account_id' => $accountPayable->id],
                [
                    'description' => 'Bills - ' . $purchaseBill->order_number,
                    'debit_amount' => 0,
                    'credit_amount' => $purchaseBill->total_amount,
                    'team_id' => $purchaseBill->team_id,
                    'purchase_bill_id' => $purchaseBill->id,
                    'contact_id' => $purchaseBill->supplier_id,
                ]
            );

            array_push($journalEntryItemArr,['id' => $journalEntryItem->id]);

            $sums = [];

            foreach ($purchaseBill->purchaseBillItems as $purchaseBillItem) {
                $accountId = $purchaseBillItem->account_id;

                // Check if the sum for this account_id already exists in the temporary array
                if (isset($sums[$accountId])) {
                    // If it exists, add the total to the existing sum
                    $sums[$accountId] += $purchaseBillItem->total;
                } else {
                    // If it doesn't exist, initialize the sum for this account_id
                    $sums[$accountId] = $purchaseBillItem->total;
                }
            }

            // Create or update JournalEntryItem for each unique account ID
            foreach ($sums as $accountId => $total) {
                $journalEntryItem = JournalEntryItem::updateOrCreate(
                    [
                        'journal_entry_id' => $journalEntry->id,
                        'credit_amount' => 0,
                        'purchase_bill_id' => $purchaseBill->id,
                        'account_id' => $accountId,
                    ],
                    [
                        'description' => 'Bills - ' . $purchaseBill->order_number,
                        'debit_amount' => $total,
                        'credit_amount' => 0,
                        'team_id' => $purchaseBill->team_id,
                        'purchase_bill_id' => $purchaseBill->id,
                        'contact_id' => $purchaseBill->supplier_id,
                    ]
                );

                array_push($journalEntryItemArr, ['id' => $journalEntryItem->id]);
            }

            // Delete items that were removed
            // JournalEntryItem::where('purchase_bill_id', $purchaseBill->id)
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
            $this->randomCode = 'JE-' . $randomNumber;

            // Check if the generated code already exists in the database
            $exists = JournalEntry::where('code', $this->randomCode)->exists();
        } while ($exists);

        return $this->randomCode;
    }
}
