<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use Carbon\Carbon;
use Exception;


class CalculateInvoiceDateStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:calculate-due-date-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate invoice due date status';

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
        DB::table('invoices')->whereNotIn('status', ['paid', 'draft'])->whereNull('deleted_at')->chunkById(1000, function ($invoices) {

            $bar = $this->output->createProgressBar(count($invoices));
            $bar->start();

            foreach ($invoices as $invoice) {
                DB::beginTransaction();

                try {
                    $invoice = Invoice::find($invoice->id);

                    $now = Carbon::now();
                    $dueDate = Carbon::parse($invoice->due_date);

                    // Create a new Carbon instance for one week before the original due date
                    $oneWeekBeforeDueDate = $dueDate->copy()->subWeek();

                    if ($now->lte($dueDate) && $now->gte($oneWeekBeforeDueDate)) {
                        $invoice->status = 'coming_due';
                    } elseif ($now->gt($dueDate)) {
                        $invoice->status = 'overdue';
                    }

                    $invoice->save();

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
