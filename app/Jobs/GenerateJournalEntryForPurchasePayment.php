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
use App\Models\PurchasePayment;
use App\Models\RecalculateData;
use Carbon\Carbon;

class GenerateJournalEntryForPurchasePayment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $payment_id, $account_id;

    public function __construct($payment_id, $account_id)
    {
        $this->payment_id = $payment_id;
        $this->account_id = $account_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $payment = PurchasePayment::find($this->payment_id);

        if ($payment)
        {
            // Create a new journal entry
            $journalEntry = JournalEntry::updateOrCreate(
                ['purchase_payment_id' => $payment->id],
                [
                    'code' => $this->generateRandomCodeJournalEntry(),
                    'date' => $payment->payment_date,
                    'description' => 'Payment for Bills - ' .$payment->purchaseBill->order_number,
                    'amount' => $payment->payment_amount,
                    'remark' => 'Auto-generated from bills payment',
                    // 'status' => 'posted',
                    'contact_id' => $payment->purchaseBill->supplier_id,
                    'team_id' => $payment->team_id,
                    'purchase_bill_id' => $payment->purchase_order_id,
                ]
            );

            $payment->journal_id = $journalEntry->id;
            $payment->save();

            $previousJournalEntryItem = JournalEntryItem::where('journal_entry_id', $journalEntry->id)->forceDelete();

            // Create a new journal entry item for debit and credit
            $accountPayable = Account::where('admin_name', 'Trade Payables')
                ->where('is_default', 0)
                ->where('team_id', $payment->team_id)
                ->first();

            // Credit entry item
            JournalEntryItem::updateOrCreate(
                ['journal_entry_id' => $journalEntry->id, 'account_id' => $accountPayable->id],
                [
                    'description' => 'Payment for Bills - ' .$payment->purchaseBill->order_number,
                    'credit_amount' => 0,
                    'debit_amount' => $payment->payment_amount,
                    'team_id' => $payment->team_id,
                    'purchase_bill_id' => $payment->purchase_order_id,
                    'purchase_payment_id' => $payment->id,
                    'contact_id' => $payment->purchaseBill->supplier_id,
                ]
            );

            // Debit entry item
            JournalEntryItem::updateOrCreate(
                ['journal_entry_id' => $journalEntry->id, 'account_id' => $this->account_id],
                [
                    'description' => 'Payment for Bills - ' .$payment->purchaseBill->order_number,
                    'credit_amount' => $payment->payment_amount,
                    'debit_amount' => 0,
                    'team_id' => $payment->team_id,
                    'purchase_bill_id' => $payment->purchase_order_id,
                    'purchase_payment_id' => $payment->id,
                    'contact_id' => $payment->purchaseBill->supplier_id,
                ]
            );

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
