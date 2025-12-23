<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Carbon\Carbon;
use Exception;


class CalculateCarryFowardTotalByYearly extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'journal-entry:calculate-carry-foward-by-yearly';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate carry foward monthly by yearly';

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
        do {
            $year = $this->ask('Insert Year (4-digit number only)');
        } while (!preg_match('/^\d{4}$/', $year));

        DB::table('companies')->chunkById(1000, function ($companies) use ($year) {
            $bar = $this->output->createProgressBar(count($companies));
            $bar->start();

            foreach ($companies as $company) {
                for ($month = 2; $month < 13; $month++) {
                    $accountArr = [];
                    $dateFrom = Carbon::createFromDate($year, $month - 1, 1)->startOfYear();
                    $dateTo = Carbon::createFromDate($year, $month - 1, 1)->endOfMonth();

                //    $query = Account::whereIn('account_type_id', [1, 2, 3, 4, 5])
                    $query = Account::where('team_id', $company->team_id)
                    ->orderBy('type_id')
                    ->whereHas('journalItems', function ($subquery) use ($dateFrom, $dateTo) {
                        $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                            $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])->where('is_carry_monthly', 'no');
                        });
                    })
                    ->with(['journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
                        $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                            $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])->where('is_carry_monthly', 'no');
                        });
                    }])
                    ->get();

                    if ($query) {
                        $totalAmountDebit = 0.00;
                        $totalAmountCredit = 0.00;
                        foreach ($query as $account) {
                            if ($account->journalItems()->exists()) {
                                $total = $this->calculateAmount($account->id, $year, $month);

                                if ($total > 0) {
                                    $accountArr[] = ['account_id' => $account->id, 'total_debit' => $total, 'total_credit' => 0];
                                    $totalAmountDebit += $total;
                                } elseif ($total < 0) {
                                    $accountArr[] = ['account_id' => $account->id, 'total_debit' => 0, 'total_credit' => abs($total)];
                                    $totalAmountCredit += abs($total);
                                }
                            }
                        }

                        $date = Carbon::createFromDate($year, $month, 1)->startOfMonth();

                        if (!empty($accountArr)) {
                            $journalEntry = JournalEntry::create([
                                'date' => $date->copy(),
                                'description' => 'Carry Forward '. $date->copy()->subMonth()->format('F'). ' Month',
                                'remark' => 'Auto generated from system',
                                'code' => $this->generateRandomCode(),
                                'amount' => $totalAmountDebit,
                                'team_id' => $company->team_id,
                                'is_carry_monthly' => 'yes',
                            ]);

                            foreach ($accountArr as $accountData) {
                                JournalEntryItem::create([
                                    'journal_entry_id' => $journalEntry->id,
                                    'account_id' => $accountData['account_id'],
                                    'description' => 'Carry Forward '.$date->copy()->subMonth()->format('F'). ' Month',
                                    'debit_amount' => $accountData['total_debit'],
                                    'credit_amount' => $accountData['total_credit'],
                                    'team_id' =>  $company->team_id,
                                    'is_carry_monthly' => 'yes',
                                ]);
                            }
                        }
                    }
                }

                $bar->advance();
            }

            $bar->finish();
        });
    }

    public function generateRandomCode()
    {
        do {
            // Generate a random 5-digit number
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $this->randomCode = 'JE-' . $randomNumber;

            // Check if the generated code already exists in the database
            $exists = JournalEntry::where('code', $this->randomCode)->exists();
        } while ($exists);

        return $this->randomCode;
    }

    public function calculateAmount($value, $year, $month)
    {
        $netValue = 0;

        $dateFrom = Carbon::createFromDate($year, $month - 1, 1)->startOfYear();
        $dateTo = Carbon::createFromDate($year, $month - 1, 1)->endOfMonth();

        $journalItem = JournalEntryItem::where('account_id', $value)
            ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo) {
                $subquery->whereBetween('date', [$dateFrom, $dateTo])->where('is_carry_monthly', 'no');
            })
            ->get();

        foreach ($journalItem as $item) {
            $netValue += $item->debit_amount - $item->credit_amount;
        }

        return $netValue;
    }

}
