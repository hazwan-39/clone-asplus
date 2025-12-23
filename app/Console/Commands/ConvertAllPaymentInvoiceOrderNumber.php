<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\Invoice;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Payment;
use Exception;


class ConvertAllPaymentInvoiceOrderNumber extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'convert:payment-invoice-to-order-number';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Convert all payment description to invoice order number';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        DB::table('journal_entries')->whereNotNull('payment_id')->whereNotNull('invoice_id')->chunkById(1000, function ($journal_entries) {

            $bar = $this->output->createProgressBar(count($journal_entries));
            $bar->start();

            foreach ($journal_entries as $journal_entry) {
                DB::beginTransaction();

                try {
                    $invoice = Invoice::find($journal_entry->invoice_id);
                    $journalEntry = JournalEntry::where('payment_id', $journal_entry->payment_id)->where('invoice_id', $journal_entry->invoice_id)->update(
                        [
                            'description' => 'Payment for Invoice - '.$invoice->invoice_number,
                        ]
                    );

                    JournalEntryItem::where('payment_id', $journal_entry->payment_id)->where('invoice_id', $journal_entry->invoice_id)->updateOrCreate(
                        [
                            'description' => 'Payment for Invoice - '.$invoice->invoice_number,
                        ]
                    );

                    DB::commit();
                } catch (Exception $e) {
                    DB::rollBack();
                    echo $e->getMessage();
                }
                $bar->advance();
            }

            $bar->finish();
        });
    }
}
