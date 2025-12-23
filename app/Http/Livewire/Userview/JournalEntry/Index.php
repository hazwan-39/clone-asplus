<?php

namespace App\Http\Livewire\Userview\JournalEntry;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\RecalculateData;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithSorting, WithConfirmation;

    public $from, $to, $search;

    public $showDeleteModal = false;

    public $deleteJournalId;

    protected $listeners = ['dateValidation'];

    public function updatedFrom($value)
    {
        if ($this->to && $value > $this->to) {
            $this->emit('dateValidation', 'From date cannot be after To date. Please select a valid date range.');
            $this->from = null;
        }
    }

    public function updatedTo($value)
    {
        if ($this->from && $value < $this->from) {
            $this->emit('dateValidation', 'To date cannot be before From date. Please select a valid date range.');
            $this->to = null;
        }
    }

    public function dateValidation($message)
    {
        $this->addError('from', $message);
    }

    public function closeModalDelete()
    {
        $this->showDeleteModal = false;
    }

    public function showModalJournalEntry($journal_id)
    {
        $this->showDeleteModal = true;
        $this->deleteJournalId = $journal_id;
    }

    public function deleteJournalEntry($journal_id)
    {
        $deletedEntry = JournalEntry::find($journal_id);
        $deletedDate = $deletedEntry->date;

        JournalEntryItem::where('journal_entry_id', $journal_id)->forceDelete();
        $deletedEntry->forceDelete();

        $this->showDeleteModal = false;

        RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');

        session()->flash('success', 'Journal Entries deleted!');
        return redirect()->route('user.accounting.journal-entries.index');
    }

    public function resetSearch()
    {
        $this->reset('search','from','to');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = JournalEntry::whereNull('transaction_id')->whereNull('payment_id')->whereNull('invoice_id')->whereNull('purchase_bill_id')->whereNull('purchase_payment_id')->whereNull('receipt_id')->where('is_carry_forward','no')->where('is_openbalance','0')->where('is_carry_monthly','no')->with(['contact', 'team']);

        if($this->search)
        {
            $query = $query->where('description', 'LIKE', '%' . $this->search . '%')->orWhere('reference_number', 'LIKE', '%' . $this->search . '%');
        }

        if($this->from)
        {
            $dateFrom = Carbon::parse($this->from)->format('Y-m-d');
            $dateTo = $this->to ? Carbon::parse($this->to)->format('Y-m-d') : $dateFrom;

            $query = $query->whereBetween('date', [$dateFrom." 00:00:00", $dateTo." 23:59:59"]);
        }

        $journalEntries = $query->orderBy('date', 'desc')->paginate(10);

        return view('livewire.userview.journal-entry.index', compact('journalEntries', 'query'));
    }
}