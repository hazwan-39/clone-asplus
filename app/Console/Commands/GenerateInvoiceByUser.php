<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use Exception;


class GenerateInvoiceByUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:invoice-number';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate invoice number in invoices table';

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
        $this->info('Updating invoice numbers...');

        // Get all unique team IDs
        $teamIds = Invoice::distinct('team_id')->pluck('team_id');

        // Loop through each team ID
        foreach ($teamIds as $teamId) {
            // Get all invoices for the team
            $invoices = Invoice::where('team_id', $teamId)->get();

            // Generate invoice numbers for each invoice
            foreach ($invoices as $key => $invoice) {
                $number = $key + 1;
                $invoice->invoice_number = Invoice::generateInvoiceNumber($teamId, $number);
                $invoice->save();
            }
        }

        $this->info('Invoice numbers updated successfully.');

    }
}
