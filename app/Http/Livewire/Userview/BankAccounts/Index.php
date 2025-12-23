<?php

namespace App\Http\Livewire\Userview\BankAccounts;

use Livewire\Component;
use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\BankAccount;
use App\Models\Invoice;
use App\Models\JournalEntry;
use App\Models\Receipt;
use App\Models\Transaction;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithSorting, WithConfirmation;

    public $search;

    public $showDeleteModal = false;

    public $deleteCustomerId, $bank_id, $has_transaction = false, $bank;

    public function resetSearch()
    {
        $this->reset('search');
    }

    public function closeModalDelete()
    {
        $this->showDeleteModal = false;
    }

    public function showModal($bank_id)
    {
        $this->showDeleteModal = true;
        $this->bank_id = $bank_id;

        $this->bank = BankAccount::find($bank_id);

        $invoice = Invoice::whereHas('invoiceItems', function ($query) use ($bank_id) {
            $query->whereHas('account', function ($query) use ($bank_id) {
                $query->where('bank_account_id', $bank_id);
            });
        })->count();

        $journal_entries = JournalEntry::whereHas('journalEntryItems', function ($query) use ($bank_id) {
            $query->whereHas('account', function ($query) use ($bank_id) {
                $query->where('bank_account_id', $bank_id);
            });
        })->count();

        $transaction = Transaction::whereHas('account', function ($query) use ($bank_id) {
                $query->where('bank_account_id', $bank_id);
            })->count();

        $receipt = Receipt::whereHas('receiptItems', function ($query) use ($bank_id) {
            $query->whereHas('account', function ($query) use ($bank_id) {
                $query->where('bank_account_id', $bank_id);
            });
        })->count();

        if ($invoice > 0 || $journal_entries > 0 || $transaction > 0 || $receipt > 0) {
            $this->has_transaction = true;
        }
    }

    public function deleteBank($bank_id)
    {
        BankAccount::find($bank_id)->forceDelete();

        session()->flash('success', 'Bank account has been deleted!');
        return redirect()->route('user.bank-accounts.index');
    }

    public function checkingTransaction($bank_id)
    {
        $invoice = Invoice::where('customer_id', $bank_id)->count();
        $journal_entries = JournalEntry::where('bank_id', $bank_id)->count();
        $transaction = Transaction::where('bank_id', $bank_id)->count();
        $receipt = Receipt::where('customer_id', $bank_id)->count();

        if ($invoice > 0 || $journal_entries > 0 || $transaction > 0 || $receipt > 0) {
            return true;
        }

        return false;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = BankAccount::with(['account', 'team']);

        if($this->search)
        {
            $query = $query->where('bank_name', 'LIKE', '%' . $this->search . '%')
            ->orWhere('account_number', 'LIKE', '%' . $this->search . '%')
            ->orWhere('account_holder_name', 'LIKE', '%' . $this->search . '%');

        }

        $bankAccounts = $query->paginate(10);

        return view('livewire.userview.bank-accounts.index', compact('bankAccounts', 'query'));
    }
}
