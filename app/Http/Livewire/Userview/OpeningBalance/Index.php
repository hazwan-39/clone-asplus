<?php

namespace App\Http\Livewire\Userview\OpeningBalance;

use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use App\Models\Account;
use App\Models\Company;
use App\Models\JournalEntryItem;
use Livewire\Component;
use App\Models\JournalEntry;
use App\Models\Invoice;
use App\Models\PurchaseBill;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    public $debitAmounts = [];

    public $creditAmounts = [];

    public $totalDebit = 0, $totalCredit = 0;

    public $year, $startMonthNumber, $endMonthNumber;

    public $accounts, $journals;

    public function mount()
    {
        // $this->year = Carbon::now()->subYear()->format('Y');

        $company = Company::find(auth()->user()->company_id);

        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $this->startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $this->endMonthNumber = $endMonth->month;

        $this->checkingJournal();
    }

    public function checkingJournal()
    {
        $journals = JournalEntry::where('is_openbalance', '1')
        ->with(['team'])->first();

        if($journals) {
            $this->year = Carbon::parse($journals->date)->format('Y');
        }

    }

    public function initializeDebitAmountRead($key, $initialValue)
    {
        if (!isset($this->debitAmounts[$key])) {
            $this->debitAmounts[$key] = $initialValue;
        }
        $this->totalDebit = array_sum($this->debitAmounts);
        $this->updateTotal();
    }

    public function initializeCreditAmountRead($key, $initialValue)
    {
        if (!isset($this->creditAmounts[$key])) {
            $this->creditAmounts[$key] = $initialValue;
        }
        $this->totalCredit = array_sum($this->creditAmounts);
        $this->updateTotal();
    }

    public function initializeDebitAmount($key)
    {
        if (!isset($this->debitAmounts[$key])) {
            $this->debitAmounts[$key] = 0;
        }
        $this->totalDebit = array_sum($this->debitAmounts);
    }

    public function initializeCreditAmount($key)
    {
        if (!isset($this->creditAmounts[$key])) {
            $this->creditAmounts[$key] = 0;
        }
        $this->totalCredit = array_sum($this->creditAmounts);
    }

    public function saveJournalEntries()
    {
        $this->validate([
            'year' => [
                'required',
                'integer',
                'between:1900,2100',
            ],
            'totalDebit' => 'same:totalCredit',
        ]);

        if ($this->totalDebit > 0) {
            $year = $this->year;

            if ($this->startMonthNumber == 1) {
                // $year = $this->year - 1;
            }

            $journalEntry = JournalEntry::updateOrCreate([
                'date' => Carbon::createFromDate($year, $this->endMonthNumber, 1)->endOfMonth()->startOfDay(),
                'team_id' => auth()->user()->team_id,
                'is_openbalance' => '1',
                'description' => 'Opening Balance '.$year,
            ],
            [
                'date' => Carbon::createFromDate($year, $this->endMonthNumber, 1)->endOfMonth()->startOfDay(),
                'description' => 'Opening Balance '.$year,
                'amount' => $this->totalDebit,
                'remark' => 'Auto-generated from opening balance '.$year,
                'is_openbalance' => '1',
                'team_id' => auth()->user()->team_id,
                'status' => 'draft',
                'code' => $this->generateRandomCode(),
            ]);

            $accountPayable = false;
            $accountTrade = false;
            $journalEntryItemIdReceiveable = 0;
            $journalEntryItemIdPayable = 0;

            foreach ($this->accounts as $key => $account) {
                $journalEntryItem = JournalEntryItem::updateOrCreate([
                    'journal_entry_id' => $journalEntry->id,
                    'account_id' => $account->id,
                    'description' => 'Opening Balance',
                    'is_openbalance' => '1',
                    'team_id' => auth()->user()->team_id,
                ],
                [
                    'journal_entry_id' => $journalEntry->id,
                    'account_id' => $account->id,
                    'description' => 'Opening Balance',
                    'debit_amount' => $this->debitAmounts[$key],
                    'credit_amount' => $this->creditAmounts[$key],
                    'team_id' => auth()->user()->team_id,
                    'is_openbalance' => '1',
                ]);

                if ($account->admin_name == 'Trade Receivables' && ($this->debitAmounts[$key] > 0 || $this->creditAmounts[$key] > 0)) {
                    $accountTrade = true;
                    $journalEntryItemIdReceiveable = $journalEntryItem->id;
                }

                if ($account->admin_name == "Trade Payables" && ($this->debitAmounts[$key] > 0 || $this->creditAmounts[$key] > 0))
                {
                    $accountPayable = true;
                    $journalEntryItemIdPayable = $journalEntryItem->id;
                }
            }

            if ($accountTrade == true)
            {
                return redirect()->route("user.accounting.opening-balance.invoice", ($journalEntryItemIdReceiveable));

            }

            if ($accountPayable == true) {
                return redirect()->route("user.accounting.opening-balance.bill", $journalEntryItemIdPayable);
            }

            $journalEntry->status = 'complete';
            $journalEntry->save();

        }

        session()->flash('success', 'Opening balance saved!');
        return redirect()->route("user.accounting.opening-balance.complete");
    }

    public function generateRandomCode()
    {
        do {
            // Generate a random 5-digit number
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $randomCode = 'JE-' . $randomNumber;

            // Check if the generated code already exists in the database
            $exists = JournalEntry::where('code', $randomCode)->exists();
        } while ($exists);

        return $randomCode;
    }

    public function updateJournalEntries()
    {
        $this->validate([
            'year' => [
                'required',
                'integer',
                'between:1900,2100',
            ],
            'totalDebit' => 'same:totalCredit',
        ]);

        if ($this->totalDebit > 0) {

            $year = $this->year;

            if ($this->startMonthNumber == 1) {
                // $year = $this->year - 1;
            }

            $journalEntry  = JournalEntry::find($this->journals->id)->update([
                'amount' => $this->totalDebit,
                'status' => 'draft',
                'date' => Carbon::createFromDate($year, $this->endMonthNumber, 1)->endOfMonth()->startOfDay(),
                'description' => 'Opening Balance '.$year,
                'remark' => 'Auto-generated from opening balance '.$year,
            ]);

            $sortedJournalEntryItems = $this->journals->journalEntryItems->sortBy(function ($journalItem) {
                return $journalItem->account->type_id;
            });

            $accountTrade = false;
            $accountPayable = false;
            $journalEntryItemIdReceiveable = 0;
            $journalEntryItemIdPayable = 0;

            foreach ($sortedJournalEntryItems as $key => $journalItem) {
                JournalEntryItem::find($journalItem->id)->update([
                    'debit_amount' => $this->debitAmounts[$key],
                    'credit_amount' => $this->creditAmounts[$key],
                ]);

                if ($journalItem->account->admin_name == "Trade Receivables")
                {
                    if ((floatval($this->debitAmounts[$key]) || floatval($this->creditAmounts[$key])) == 0) {
                        Invoice::where('journal_id', $journalItem->journal_entry_id)->delete();
                    } else {
                        $accountTrade = true;
                        $journalEntryItemIdReceiveable = $journalItem->id;
                    }
                }

                if ($journalItem->account->admin_name == "Trade Payables")
                {
                    if ((floatval($this->debitAmounts[$key]) || floatval($this->creditAmounts[$key])) == 0) {
                        PurchaseBill::where('journal_id', $journalItem->journal_entry_id)->delete();
                    } else {
                        $accountPayable = true;
                        $journalEntryItemIdPayable = $journalItem->id;
                    }
                }
            }

            RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
            RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
            RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');

            if ($accountTrade == true)
            {
                return redirect()->route("user.accounting.opening-balance.invoice", $journalEntryItemIdReceiveable);
            }

            if ($accountPayable == true) {
                return redirect()->route("user.accounting.opening-balance.bill", $journalEntryItemIdPayable);
            }

            $journalEntry  = JournalEntry::find($this->journals->id);
            $journalEntry->status = 'complete';
            $journalEntry->save();
        } else {
            JournalEntryItem::where('journal_entry_id', $this->journals->id)->forceDelete();
            JournalEntry::find($this->journals->id)->forceDelete();

            RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
            RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
            RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');
        }


        session()->flash('success', 'Opening balance updated!');
        return redirect()->route("user.accounting.opening-balance.index");
    }

    public function updateTotal($key = null, $side = null)
    {
        if(isset($key) && $side){
            if($side == 'credit'){
                $this->debitAmounts[$key] = 0;
            }else if($side == 'debit'){
                $this->creditAmounts[$key] = 0;
            }
        }
        $this->calculateTotalDebit();
        $this->calculateTotalCredit();
    }

    public function calculateTotalDebit()
    {
        $this->totalDebit = array_sum($this->debitAmounts);
    }

    public function calculateTotalCredit()
    {
        $this->totalCredit = array_sum($this->creditAmounts);
    }

    public function render()
    {
        $this->journals = JournalEntry::where('is_openbalance', '1')
        ->with(['team'])->first();

        if ($this->journals)
        {
            // $this->year = Carbon::parse($this->journals->date)->format('Y');

            // if ($this->startMonthNumber == 1) {
            //     $this->year = Carbon::parse($this->journals->date)->subYear()->format('Y');
            // }

            return view('livewire.userview.opening-balance.index');
        }

        $this->accounts = Account::whereIn('account_type_id', [1,2,3,4,5])->with(['accountType', 'type', 'parentAccount', 'team'])->get();

        return view('livewire.userview.opening-balance.create');

    }
}