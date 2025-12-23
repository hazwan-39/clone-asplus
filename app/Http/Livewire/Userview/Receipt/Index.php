<?php

namespace App\Http\Livewire\Userview\Receipt;

use App\Http\Livewire\WithSorting;
use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use Livewire\Component;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\RecalculateData;
use Carbon\Carbon;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithSorting;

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

    public $fromDate, $toDate;

    public $showDeleteModal = false;

    public $deleteReceiptId, $receipt_no;

    protected $listeners = ['dateValidation'];

    public function mount()
    {
        $this->sortBy            = 'date';
        $this->sortDirection     = 'desc';
        $this->orderable         = (new Receipt())->orderable;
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

    public function showModalReceipt($receipt_id, $receipt_no)
    {
        $this->showDeleteModal = true;
        $this->deleteReceiptId = $receipt_id;
        $this->receipt_no = $receipt_no;
    }

    public function deleteReceiptItem($receipt_id)
    {
        Receipt::find($receipt_id)->delete();
        ReceiptItem::where('receipt_id', $receipt_id)->delete();

        $deletedEntry = JournalEntry::where('receipt_id', $receipt_id)->first();

        if ($deletedEntry) {
            $deletedDate = $deletedEntry->date;

            JournalEntryItem::where('receipt_id', $receipt_id)->forceDelete();
            $deletedEntry->forceDelete();

        }

        $this->showDeleteModal = false;

        RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');

        session()->flash('success', 'Receipt deleted!');
        return redirect()->route("user.sales.receipts.index", ['status' => 'All']);
    }

    public function resetSearch()
    {
        $this->reset('search', 'from', 'to');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Receipt::with(['customer', 'paymentTerm', 'team'])->advancedFilter([
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        if($this->search)
        {
            $query = $query->whereHas('customer', function ($query) {
                $query->where('company_name', 'like', '%' . $this->search . '%')
                ->orWhere('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%')
                ->orWhere('receipt_number', 'like', '%' . $this->search . '%');
            });
        }

        if($this->from)
        {
            $dateFrom = Carbon::parse($this->from)->format('Y-m-d');
            $dateTo = $this->to ? Carbon::parse($this->to)->format('Y-m-d') : $dateFrom;

            $query = $query->whereBetween('date', [$dateFrom." 00:00:00", $dateTo." 23:59:59"]);
        }

        $receipts = $query->orderBy('date')->paginate(10);

        return view('livewire.userview.receipt.index', compact('query', 'receipts'));
    }
}