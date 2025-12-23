<?php

namespace App\Http\Livewire\Userview\Dashboard;

use App\Models\Account;
use App\Models\Company;
use App\Models\JournalEntryItem;
use App\Models\JournalEntry;
use Livewire\Component;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $year, $listYearly = [];
    public $startMonthNumber, $endMonthNumber;

    public function mount()
    {
        $company = Company::find(auth()->user()->company_id);

        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $this->startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $this->endMonthNumber = $endMonth->month;

        $oldestDate = JournalEntry::where('team_id', auth()->user()->company_id)
        ->min('date');

        $newestDate = JournalEntry::where('team_id', auth()->user()->company_id)
        ->max('date');

        for ($year = Carbon::parse($oldestDate)->year; $year <= Carbon::parse($newestDate)->year; $year++) {
            $this->listYearly[] = $year;
        }

        sort($this->listYearly);

        $this->year = end($this->listYearly);
    }

    public function updatedYear()
    {
        $this->emit('totalInvoiceDue', $this->year);
        $this->emit('totalInvoiceOverdue', $this->year);
        $this->emit('totalMoneyIn', $this->year);
        $this->emit('totalMoneyOut', $this->year);
        $this->emit('graphExpenseIncome', $this->year);
    }


    public function render()
    {
        return view('livewire.userview.dashboard.dashboard');
    }
}
