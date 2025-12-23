<?php

namespace App\Jobs;

use App\Models\Account;
use App\Models\AccountDefault;
use App\Models\BankAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Exception;

class GenerateAccountDefault implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $team_id;

    public function __construct($team_id)
    {
        $this->team_id = $team_id;
    }

    public function handle()
    {
        DB::table('account_defaults')->chunkById(1000, function ($account_defaults) {

            foreach ($account_defaults as $account_default) {
                DB::beginTransaction();

                try {
                    $account = Account::create([
                        'code' => $account_default->code,
                        'name' => $account_default->name,
                        'admin_name' => $account_default->name,
                        'description' => $account_default->description,
                        'account_type_id' => $account_default->account_type_id,
                        'type_id' => $account_default->type_id,
                        'parent_account_id' => $account_default->parent_account_id,
                        'team_id' => $this->team_id,
                    ]);

                    if ($account_default->type_id == 1) {
                        $bank = BankAccount::create([
                            'account_holder_name' => $account_default->name,
                            'account_id' => $account->id,
                            'account_category_id' => $account_default->type_id,
                            'team_id' => $this->team_id,
                        ]);
                    }

                    DB::commit();
                } catch (Exception $e) {
                    DB::rollBack();
                    echo $e->getMessage();
                }
            }
        });
    }
}
