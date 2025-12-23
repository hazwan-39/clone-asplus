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
use App\Models\Account;
use App\Jobs\CarryFowardCalculation;
use App\Models\RecalculateData;
use Carbon\Carbon;

class GenerateJournalEntryForInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $invoice_id;

    public function __construct($invoice_id)
    {
        $this->invoice_id = $invoice_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $invoice = Invoice::find($this->invoice_id);

        if ($invoice)
        {
            // Create a new journal entry
            $journalEntry = JournalEntry::updateOrCreate(
                ['invoice_id' => $invoice->id],
                [
                    'code' => $this->generateRandomCodeJournalEntry(),
                    'date' => $invoice->issue_date,
                    'description' => 'Invoice - ' . $invoice->invoice_number,
                    'amount' => $invoice->total_amount,
                    'remark' => 'Auto-generated from invoice',
                    // 'status' => 'draft',
                    'contact_id' => $invoice->customer_id,
                    'team_id' => $invoice->team_id,
                ]
            );

            $invoice->journal_id = $journalEntry->id;
            $invoice->save();

            $previousJournalEntryItem = JournalEntryItem::where('journal_entry_id', $journalEntry->id)->forceDelete();

            // Create a new journal entry item for debit and credit
            $accountTradeReceivables = Account::where('name', 'Trade Receivables')
                ->where('is_default', 0)
                ->where('team_id', $invoice->team_id)
                ->first();

            $journalEntryItemArr = [];

            // Debit entry item
            $journalEntryItem =  JournalEntryItem::updateOrCreate(
                [
                    'journal_entry_id' => $journalEntry->id,
                    'account_id' => $accountTradeReceivables->id],
                [
                    'description' => 'Invoice - ' . $invoice->invoice_number,
                    'debit_amount' => $invoice->total_amount,
                    'credit_amount' => 0,
                    'team_id' => $invoice->team_id,
                    'invoice_id' => $invoice->id,
                    'contact_id' => $invoice->customer_id,
                ]
            );

            array_push($journalEntryItemArr,['id' => $journalEntryItem->id]);

            $sums = [];

            foreach ($invoice->invoiceItems as $invoiceItem) {
                $accountId = $invoiceItem->account_id;

                // Check if the sum for this account_id already exists in the temporary array
                if (isset($sums[$accountId])) {
                    // If it exists, add the total to the existing sum
                    $sums[$accountId] += $invoiceItem->total;
                } else {
                    // If it doesn't exist, initialize the sum for this account_id
                    $sums[$accountId] = $invoiceItem->total;
                }
            }

            // Create or update JournalEntryItem for each unique account ID
            foreach ($sums as $accountId => $total) {
                $journalEntryItem = JournalEntryItem::updateOrCreate(
                    [
                        'journal_entry_id' => $journalEntry->id,
                        'debit_amount' => 0,
                        'invoice_id' => $invoice->id,
                        'account_id' => $accountId,
                    ],
                    [
                        'description' => 'Invoice - ' . $invoice->invoice_number,
                        'debit_amount' => 0,
                        'credit_amount' => $total,
                        'team_id' => $invoice->team_id,
                        'invoice_id' => $invoice->id,
                        'contact_id' => $invoice->customer_id,
                    ]
                );

                array_push($journalEntryItemArr, ['id' => $journalEntryItem->id]);
            }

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
