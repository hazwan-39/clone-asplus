<?php

namespace App\Http\Livewire\Userview\Invoice;

use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use Livewire\Component;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Payment;
use App\Models\RecalculateData;
use Carbon\Carbon;

use Livewire\WithPagination;
use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;

class Index extends Component
{
    use WithPagination, WithSorting, WithConfirmation;

    protected $queryString = [
        'sortBy' => [
            'except' => 'id',
        ],
        'sortDirection' => [
            'except' => 'desc',
        ],
    ];

    public array $orderable;

    public $search, $status, $from, $to;

    public $showDeleteModal = false;

    public $deleteInvoiceId, $invoice_no, $opening_balance, $has_payment;

    protected $listeners = ['dateValidation'];

    public function mount($status)
    {
        $this->sortBy            = 'issue_date';
        $this->sortDirection     = 'desc';
        $this->orderable         = (new Invoice())->orderable;
        $this->status = $status;
    }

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

    public function showModalInvoice($invoice_id, $invoice_no, $opening_balance)
    {
        // dd($opening_balance);
        $this->showDeleteModal = true;
        $this->deleteInvoiceId = $invoice_id;
        $this->opening_balance = $opening_balance;

        $payment = Payment::where('invoice_id',$invoice_id)->count();
        $this->has_payment = $payment;
        $this->invoice_no = $invoice_no;
    }

    public function deleteInvoiceItem($invoice_id)
    {
        Invoice::find($invoice_id)->delete();
        InvoiceItem::where('invoice_id', $invoice_id)->delete();

        $deletedEntry = JournalEntry::where('invoice_id', $invoice_id)->first();

        if ($deletedEntry) {

            $deletedDate = $deletedEntry->date;

            JournalEntryItem::where('invoice_id', $invoice_id)->forceDelete();
            $deletedEntry->forceDelete();
        }

        $this->showDeleteModal = false;

        RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');

        session()->flash('success', 'Invoice deleted!');
        return redirect()->route("user.sales.invoices.index", ['status' => 'All']);
    }

    public function resetSearch()
    {
        $this->reset('search','from','to');
    }

    public function status($status)
    {
        return Invoice::with(['customer', 'paymentTerm', 'team'])->where('status',  'LIKE', '%' . $status . '%')->count();
    }

    public function countBalance($invoice_id, $invoice_total)
    {
        $payment = Payment::where('invoice_id', $invoice_id)->whereIn('status', ['paid','partially'])->sum('payment_amount');
        $total = $invoice_total - $payment;

        return $total;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Invoice::with(['customer', 'paymentTerm', 'team'])->advancedFilter([
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        if($this->search)
        {
            $query = $query->whereHas('customer', function ($query) {
                $query->where('company_name', 'like', '%' . $this->search . '%')
                ->orWhere('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%')
                ->orWhere('invoice_number', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status !== 'All') {
            if ($this->status == 'Comingdue') {
                $this->status = 'Coming_due';
            }
            $query = $query->where('status', 'LIKE', '%' . $this->status . '%');
        }

        if($this->from)
        {
            $dateFrom = Carbon::parse($this->from)->format('Y-m-d');
            $dateTo = $this->to ? Carbon::parse($this->to)->format('Y-m-d') : $dateFrom;

            $query = $query->whereBetween('issue_date', [$dateFrom." 00:00:00", $dateTo." 23:59:59"]);

            // $this->emit('totalStatisticInvoice', $dateFrom, $dateTo);
        }

        $invoices = $query->orderBy('issue_date')->paginate(10);


        return view('livewire.userview.invoice.index', compact('query', 'invoices'));
    }
}