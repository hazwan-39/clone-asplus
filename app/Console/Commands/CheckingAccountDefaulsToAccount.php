<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\AccountDefault;
use App\Models\BankAccount;
use Exception;


class CheckingAccountDefaulsToAccount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'checking:account-default';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checking account defauls in accounts table';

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

                $account_defaults = AccountDefault::all();

                $bar2 = $this->output->createProgressBar(count($account_defaults));
                $bar2->start();

                foreach ($account_defaults as $account_default) {
                    DB::beginTransaction();

                    try {
                        $account = Account::where('admin_name', $account_default->name)->where('team_id', $company->team_id)->first();

                        if (!$account)
                        {
                            $account = Account::create([
                                'code' => $account_default->code,
                                'name' => $account_default->name,
                                'admin_name' => $account_default->name,
                                'description' => $account_default->description,
                                'account_type_id' => $account_default->account_type_id,
                                'type_id' => $account_default->type_id,
                                'parent_account_id' => $account_default->parent_account_id,
                                'team_id' => $company->team_id,
                            ]);

                            if ($account_default->type_id == 1) {
                                $bank = BankAccount::create([
                                    'account_holder_name' => $account_default->name,
                                    'account_id' => $account->id,
                                    'account_category_id' => $account_default->type_id,
                                    'team_id' => $company->team_id,
                                ]);
                            }
                        }

                        DB::commit();
                    } catch (Exception $e) {
                        DB::rollBack();
                        echo $e->getMessage();
                    }
                    $bar2->advance();
                }
                $bar2->finish();
                $bar->advance();
            }
            $bar->finish();
        });
    }
}
