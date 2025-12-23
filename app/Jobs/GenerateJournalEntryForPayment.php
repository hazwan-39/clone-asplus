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
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Account;
use App\Models\RecalculateData;
use Carbon\Carbon;

class GenerateJournalEntryForPayment implements ShouldQueue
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
        $payment = Payment::find($this->payment_id);

        if ($payment)
        {
            // Create a new journal entry
            $journalEntry = JournalEntry::updateOrCreate(
                ['payment_id' => $payment->id],
                [
                    'code' => $this->generateRandomCodeJournalEntry(),
                    'date' => $payment->payment_date,
                    'description' => 'Payment for Invoice - '.$payment->invoice->invoice_number,
                    'amount' => $payment->payment_amount,
                    'remark' => 'Auto-generated from invoice payment',
                    // 'status' => 'posted',
                    'contact_id' => $payment->invoice->customer_id,
                    'team_id' => $payment->team_id,
                    'invoice_id' => $payment->invoice_id,
                ]
            );

            $payment->journal_id = $journalEntry->id;
            $payment->save();

            $previousJournalEntryItem = JournalEntryItem::where('journal_entry_id', $journalEntry->id)->forceDelete();

            // Create a new journal entry item for debit and credit
            $accountTradeReceivables = Account::where('name', 'Trade Receivables')
                ->where('is_default', 0)
                ->where('team_id', $payment->team_id)
                ->first();

            // Credit entry item
            JournalEntryItem::updateOrCreate(
                ['journal_entry_id' => $journalEntry->id, 'account_id' => $accountTradeReceivables->id],
                [
                    'description' => 'Payment for Invoice - '.$payment->invoice->invoice_number,
                    'debit_amount' => 0,
                    'credit_amount' => $payment->payment_amount,
                    'team_id' => $payment->team_id,
                    'invoice_id' => $payment->invoice->id,
                    'payment_id' => $payment->id,
                    'contact_id' => $payment->invoice->customer_id,
                ]
            );

            // Debit entry item
            JournalEntryItem::updateOrCreate(
                ['journal_entry_id' => $journalEntry->id, 'account_id' => $this->account_id],
                [
                    'description' => 'Payment for Invoice - '.$payment->invoice->invoice_number,
                    'debit_amount' => $payment->payment_amount,
                    'credit_amount' => 0,
                    'team_id' => $payment->team_id,
                    'invoice_id' => $payment->invoice->id,
                    'payment_id' => $payment->id,
                    'contact_id' => $payment->invoice->customer_id,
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
