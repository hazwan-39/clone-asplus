<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use Exception;


class ConvertAllNameToAdminName extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'convert:name-to-admin-name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Convert name to admin name in accounts table';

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
        DB::table('accounts')->whereNull('admin_name')->chunkById(1000, function ($accounts) {

            $bar = $this->output->createProgressBar(count($accounts));
            $bar->start();

            foreach ($accounts as $account) {
                DB::beginTransaction();

                try {
                    $account = Account::find($account->id);
                    $account->admin_name = $account->name;
                    $account->save();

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
