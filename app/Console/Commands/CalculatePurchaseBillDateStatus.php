<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use App\Models\PurchaseBill;
use Carbon\Carbon;
use Exception;


class CalculatePurchaseBillDateStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'purchase-bill:calculate-due-date-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate purchase bill due date status';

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
        DB::table('purchase_bills')->whereNotIn('status', ['paid', 'draft'])->whereNull('deleted_at')->chunkById(1000, function ($purchase_bills) {

            $bar = $this->output->createProgressBar(count($purchase_bills));
            $bar->start();

            foreach ($purchase_bills as $purchase_bill) {
                DB::beginTransaction();

                try {
                    $purchase_bill = PurchaseBill::find($purchase_bill->id);

                    $now = Carbon::now();
                    $dueDate = Carbon::parse($purchase_bill->expected_delivery_date);

                    // Create a new Carbon instance for one week before the original due date
                    $oneWeekBeforeDueDate = $dueDate->copy()->subWeek();

                    if ($now->lte($dueDate) && $now->gte($oneWeekBeforeDueDate)) {
                        $purchase_bill->status = 'coming_due';
                    } elseif ($now->gt($dueDate)) {
                        $purchase_bill->status = 'overdue';
                    }

                    $purchase_bill->save();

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
