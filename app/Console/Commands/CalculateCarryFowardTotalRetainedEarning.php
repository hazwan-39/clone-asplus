<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Carbon\Carbon;
use Exception;


class CalculateCarryFowardTotalRetainedEarning extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'journal-entry:calculate-carry-foward-retained-earning';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate carry foward retained rarnings';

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
                $accountArr = [];

                $accountRetainedEarning = Account::where('admin_name', 'Retained Earnings')->where('team_id', $company->team_id)->first();

                if ($accountRetainedEarning) {
                    $income =  $this->listingIncomes($company->team_id);
                    $sales = $this->listingCostOfSales($company->team_id);
                    $otherIncome = $this->listingOtherIncomes($company->team_id);
                    $expenses = $this->listingExpenses($company->team_id);
                    $taxation = $this->listingTaxations($company->team_id);

                    $totalAll = $income - $sales - $otherIncome - $expenses - $taxation;

                    if ($totalAll != 0) {
                        $journalEntry = JournalEntry::where('team_id', $company->team_id)
                            ->where('description', 'Carry Forward ' . Carbon::now()->startOfYear()->subYear()->format('Y'))
                            ->first();

                        if ($journalEntry) {
                            $journalEntry->amount = $journalEntry->amount + $totalAll;
                            $journalEntry->save();

                            $journalEntryItem = JournalEntryItem::where('team_id', $company->team_id)
                                ->updateOrCreate(
                                    [
                                        'journal_entry_id' => $journalEntry->id,
                                        'account_id' => $accountRetainedEarning->id,
                                        'description' => 'Carry Forward ' . Carbon::now()->startOfYear()->subYear()->format('Y'),
                                        'debit_amount' => 0,
                                    ],
                                    [
                                        'credit_amount' => abs($totalAll),
                                        'team_id' =>  $company->team_id,
                                    ]
                                );
                        } else {
                            $journalEntry = JournalEntry::create([
                                'date' => Carbon::now()->startOfYear(),
                                'description' => 'Carry Forward ' . Carbon::now()->startOfYear()->subYear()->format('Y'),
                                'remark' => 'Auto generated from system',
                                'code' => $this->generateRandomCode(),
                                'amount' => $totalAll,
                                'team_id' => $company->team_id,
                            ]);

                            $journalEntryItem = JournalEntryItem::create([
                                'journal_entry_id' => $journalEntry->id,
                                'account_id' => $accountRetainedEarning->id,
                                'description' => 'Carry Forward ' . Carbon::now()->startOfYear()->subYear()->format('Y'),
                                'debit_amount' => 0,
                                'credit_amount' => abs($totalAll),
                                'team_id' =>  $company->team_id,
                            ]);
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

    public function listingIncomes($team_id)
    {
        // Retrieve the earliest and latest years present in your database
        $earliestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'asc')->value('date');
        $latestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'desc')->value('date');

        // Extract the years from the earliest and latest dates
        $earliestYear = Carbon::parse($earliestDate)->year;
        $latestYear = Carbon::parse($latestDate)->year;

        // Calculate the range of years to exclude the current year
        $currentYear = Carbon::now()->year;
        $previousYears = range($earliestYear, $currentYear - 1);

        // Construct the date range for the previous years
        $dateFrom = Carbon::createFromDate(min($previousYears), 1, 1)->startOfDay();
        $dateTo = Carbon::createFromDate(max($previousYears), 12, 31)->endOfDay();

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 6);
            })
            ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
            })
            ->get();


        $netValue = 0;

        foreach ($journalItem as $item) {
            $netValue += $item->credit_amount;
        }

        return $netValue;
    }

    public function listingCostOfSales($team_id)
    {
        // Retrieve the earliest and latest years present in your database
        $earliestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'asc')->value('date');
        $latestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'desc')->value('date');

        // Extract the years from the earliest and latest dates
        $earliestYear = Carbon::parse($earliestDate)->year;
        $latestYear = Carbon::parse($latestDate)->year;

        // Calculate the range of years to exclude the current year
        $currentYear = Carbon::now()->year;
        $previousYears = range($earliestYear, $currentYear - 1);

        // Construct the date range for the previous years
        $dateFrom = Carbon::createFromDate(min($previousYears), 1, 1)->startOfDay();
        $dateTo = Carbon::createFromDate(max($previousYears), 12, 31)->endOfDay();

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 9);
            })
            ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            $netValue += $item->debit_amount - $item->credit_amount;
        }

        return $netValue;
    }

    public function listingOtherIncomes($team_id)
    {
        // Retrieve the earliest and latest years present in your database
        $earliestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'asc')->value('date');
        $latestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'desc')->value('date');

        // Extract the years from the earliest and latest dates
        $earliestYear = Carbon::parse($earliestDate)->year;
        $latestYear = Carbon::parse($latestDate)->year;

        // Calculate the range of years to exclude the current year
        $currentYear = Carbon::now()->year;
        $previousYears = range($earliestYear, $currentYear - 1);

        // Construct the date range for the previous years
        $dateFrom = Carbon::createFromDate(min($previousYears), 1, 1)->startOfDay();
        $dateTo = Carbon::createFromDate(max($previousYears), 12, 31)->endOfDay();

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 7);
            })
            ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            $netValue += $item->credit_amount;
        }

        return $netValue;
    }

    public function listingExpenses($team_id)
    {
        // Retrieve the earliest and latest years present in your database
        $earliestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'asc')->value('date');
        $latestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'desc')->value('date');

        // Extract the years from the earliest and latest dates
        $earliestYear = Carbon::parse($earliestDate)->year;
        $latestYear = Carbon::parse($latestDate)->year;

        // Calculate the range of years to exclude the current year
        $currentYear = Carbon::now()->year;
        $previousYears = range($earliestYear, $currentYear - 1);

        // Construct the date range for the previous years
        $dateFrom = Carbon::createFromDate(min($previousYears), 1, 1)->startOfDay();
        $dateTo = Carbon::createFromDate(max($previousYears), 12, 31)->endOfDay();

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 8);
            })
            ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            $netValue += $item->debit_amount - $item->credit_amount;
        }

        return $netValue;
    }

    public function listingTaxations($team_id)
    {
        // Retrieve the earliest and latest years present in your database
        $earliestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'asc')->value('date');
        $latestDate = JournalEntry::where('team_id', $team_id)->orderBy('date', 'desc')->value('date');

        // Extract the years from the earliest and latest dates
        $earliestYear = Carbon::parse($earliestDate)->year;
        $latestYear = Carbon::parse($latestDate)->year;

        // Calculate the range of years to exclude the current year
        $currentYear = Carbon::now()->year;
        $previousYears = range($earliestYear, $currentYear - 1);

        // Construct the date range for the previous years
        $dateFrom = Carbon::createFromDate(min($previousYears), 1, 1)->startOfDay();
        $dateTo = Carbon::createFromDate(max($previousYears), 12, 31)->endOfDay();

        $journalItem = JournalEntryItem::where('team_id', $team_id)
            ->whereHas('account', function ($innerSubquery2) {
                $innerSubquery2->where('account_type_id', 10);
            })
            ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);
            })
            ->get();

        $netValue = 0;

        foreach ($journalItem as $item) {
            $netValue += $item->debit_amount - $item->credit_amount;
        }

        return $netValue;
    }
}
