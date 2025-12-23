<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use App\Models\PurchaseBill;
use Exception;


class DeleteInvoiceAndBillNotExistJournalEntry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:invoice-bill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete invoice and bill when journal entry not exist in database';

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
        $this->info('Start invoice checking...');

        $invoices = Invoice::all();

        // Loop through each team ID
        foreach ($invoices as $invoice) {
            if($invoice->journal_id && !$invoice->journal) {
                $invoice->forceDelete();
            }
        }

        $this->info('End invoice finish');

        $this->info('Start bills checking...');

        $purchaseBills = PurchaseBill::all();

        // Loop through each team ID
        foreach ($purchaseBills as $purchaseBill) {

            if($purchaseBill->journal_id && !$purchaseBill->journal) {
                $purchaseBill->forceDelete();
            }
        }

        $this->info('End bills finish');

    }
}
