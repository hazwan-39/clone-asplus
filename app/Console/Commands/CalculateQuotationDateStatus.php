<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Quotation;
use Carbon\Carbon;
use Exception;


class CalculateQuotationDateStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'quotation:calculate-expiry-date-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate quotation expiry date status';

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
        DB::table('quotations')->whereNotIn('status', ['draft'])->whereNull('deleted_at')->chunkById(1000, function ($quotations) {

            $bar = $this->output->createProgressBar(count($quotations));
            $bar->start();

            foreach ($quotations as $quotation) {
                DB::beginTransaction();

                try {
                    $quotation = Quotation::find($quotation->id);

                    $now = Carbon::now();
                    $dueDate = Carbon::parse($quotation->expiry_date);

                    // Create a new Carbon instance for one week before the original due date
                    $oneWeekBeforeDueDate = $dueDate->copy()->subWeek();

                    if ($now->lte($dueDate) && $now->gte($oneWeekBeforeDueDate)) {
                        $quotation->status = 'coming_due';
                    } elseif ($now->gt($dueDate)) {
                        $quotation->status = 'overdue';
                    }

                    $quotation->save();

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
