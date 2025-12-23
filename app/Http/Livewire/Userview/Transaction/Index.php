<?php

namespace App\Http\Livewire\Userview\Transaction;

use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use Livewire\Component;
use App\Models\Category;
use App\Models\CompanyAccount;
use App\Models\Subcategory;
use App\Models\Transaction;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\RecalculateData;
use Livewire\WithPagination;
use Carbon\Carbon;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithPagination;

    public $type;

    public $from, $to, $search;

    public $showDeleteModal = false;

    public $deleteTransactionId;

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

    public function showModalTransaction($transaction_id)
    {
        $this->showDeleteModal = true;
        $this->deleteTransactionId = $transaction_id;
    }

    public function deleteTransaction($transaction_id)
    {
        Transaction::find($transaction_id)->delete();

        $deletedEntry = JournalEntry::where('transaction_id', $transaction_id)->first();

        if ($deletedEntry) {
            $deletedDate = $deletedEntry->date;

            JournalEntryItem::where('transaction_id', $transaction_id)->forceDelete();

            $deletedEntry->forceDelete();
        }

        $this->showDeleteModal = false;

        RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');

        session()->flash('success', 'Transaction deleted!');
        return redirect()->route("user.transaction.transactions.type", ['type' => $this->type]);
    }

    public function resetSearch()
    {
        $this->reset('search','from','to');
    }

    public function mount($type)
    {
        $this->type = $type;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Transaction::where('transaction_type', $this->type)->with(['account', 'paymentAccount', 'team']);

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

        $transactions = $query->orderBy('date', 'desc')->paginate(10);

        return view('livewire.userview.transaction.index', compact('query', 'transactions'));
    }
}