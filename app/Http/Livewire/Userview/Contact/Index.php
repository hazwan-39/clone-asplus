<?php

namespace App\Http\Livewire\Userview\Contact;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\Contact;
use App\Models\Invoice;
use App\Models\JournalEntry;
use App\Models\PurchaseBill;
use App\Models\Receipt;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $type;

    public $search;

    public $showDeleteModal = false;

    public $deleteCustomerId, $contact_id, $has_transaction = false, $customer;

    public function resetSearch()
    {
        $this->reset('search');
    }

    public function mount($type)
    {
        $this->type = $type;
    }

    public function closeModalDelete()
    {
        $this->showDeleteModal = false;
    }

    public function showModalCustomer($contact_id)
    {
        $this->showDeleteModal = true;
        $this->contact_id = $contact_id;

        $this->customer = Contact::find($contact_id);

        $invoice = Invoice::where('customer_id', $contact_id)->count();
        $journal_entries = JournalEntry::where('contact_id', $contact_id)->count();
        $transaction = Transaction::where('contact_id', $contact_id)->count();
        $receipt = Receipt::where('customer_id', $contact_id)->count();

        if ($invoice > 0 || $journal_entries > 0 || $transaction > 0 || $receipt > 0) {
            $this->has_transaction = true;
        }
    }

    public function deleteContact($contact_id)
    {
        Contact::find($contact_id)->forceDelete();

        session()->flash('success', $this->type.' has been deleted!');
        return redirect()->route('user.contact.contacts.type', ['type' => $this->type]);
    }

    public function checkingTransaction($contact_id)
    {
        $invoice = Invoice::where('customer_id', $contact_id)->count();
        $journal_entries = JournalEntry::where('contact_id', $contact_id)->count();
        $transaction = Transaction::where('contact_id', $contact_id)->count();
        $receipt = Receipt::where('customer_id', $contact_id)->count();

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
        $query = Contact::with(['team'])->where('type', $this->type);

        if($this->search)
        {
            $query = $query->where('type', $this->type)
            ->where('company_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('email', 'LIKE', '%' . $this->search . '%');
        }

        $contacts = $query->paginate(10);

        return view('livewire.userview.contact.index', compact('contacts', 'query'));
    }
}
