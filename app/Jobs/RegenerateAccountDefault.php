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

class RegenerateAccountDefault implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        DB::table('companies')->chunkById(1000, function ($companies) {
            foreach ($companies as $company) {
                $account_defaults = AccountDefault::all();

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
                }
            }
        });
    }
}
