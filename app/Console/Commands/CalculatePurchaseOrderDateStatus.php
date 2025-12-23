<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\PurchaseOrder;
use Carbon\Carbon;
use Exception;


class CalculatePurchaseOrderDateStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'purchase-order:calculate-due-date-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate purchase order due date status';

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
        DB::table('purchase_orders')->whereNotIn('status', ['draft'])->whereNull('deleted_at')->chunkById(1000, function ($purchase_orders) {

            $bar = $this->output->createProgressBar(count($purchase_orders));
            $bar->start();

            foreach ($purchase_orders as $purchase_order) {
                DB::beginTransaction();

                try {
                    $purchase_order = PurchaseOrder::find($purchase_order->id);

                    $now = Carbon::now();
                    $dueDate = Carbon::parse($purchase_order->expected_delivery_date);

                    // Create a new Carbon instance for one week before the original due date
                    $oneWeekBeforeDueDate = $dueDate->copy()->subWeek();

                    if ($now->lte($dueDate) && $now->gte($oneWeekBeforeDueDate)) {
                        $purchase_order->status = 'coming_due';
                    } elseif ($now->gt($dueDate)) {
                        $purchase_order->status = 'overdue';
                    }

                    $purchase_order->save();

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
