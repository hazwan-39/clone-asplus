<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\PurchaseBill;
use Exception;


class ConvertAllPaymentBillOrderNumber extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'convert:payment-bill-to-order-number';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Convert all payment description to purchase bill order number';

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
        DB::table('journal_entries')->whereNotNull('purchase_payment_id')->whereNotNull('purchase_bill_id')->chunkById(1000, function ($journal_entries) {

            $bar = $this->output->createProgressBar(count($journal_entries));
            $bar->start();

            foreach ($journal_entries as $journal_entry) {
                DB::beginTransaction();

                try {
                    $purchase_bill = PurchaseBill::find($journal_entry->purchase_bill_id);

                    JournalEntry::where('purchase_payment_id', $journal_entry->purchase_payment_id)->where('purchase_bill_id', $journal_entry->purchase_bill_id)->update(
                        [
                            'description' => 'Payment for Bills - '.$purchase_bill->order_number,
                        ]
                    );

                    JournalEntryItem::where('purchase_payment_id', $journal_entry->purchase_payment_id)->where('purchase_bill_id', $journal_entry->purchase_bill_id)->updateOrCreate(
                        [
                            'description' => 'Payment for Bills - '.$purchase_bill->order_number,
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
