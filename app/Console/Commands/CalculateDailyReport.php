<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Carbon\Carbon;
use Exception;
use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;


class CalculateDailyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'calculate:report-daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate report daily';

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
        DB::table('companies')->chunkById(1000, function ($companies) {
            $bar = $this->output->createProgressBar(count($companies));
            $bar->start();

            foreach ($companies as $company) {

                RecalculateDataOlder::dispatch($company->id)->onQueue('processing');
                RecalculateDataOlderRetainedEarning::dispatch($company->id)->onQueue('processing');
                RecalculateDataOlderMonthly::dispatch($company->id)->onQueue('processing');

                $bar->advance();
            }

            $bar->finish();
        });
    }
}
