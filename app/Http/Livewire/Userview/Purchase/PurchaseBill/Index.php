<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseBill;

use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\PurchaseBill;
use App\Models\PurchaseBillItem;
use App\Models\PurchasePayment;
use App\Models\RecalculateData;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use App\Http\Livewire\WithSorting;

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

    public $from, $to, $search;

    public $showDeleteModal = false;

    public $deletePurchaseId, $order_number, $has_payment;

    protected $listeners = ['dateValidation'];

    public function mount()
    {
        $this->sortBy            = 'order_date';
        $this->sortDirection     = 'desc';
        $this->orderable         = (new PurchaseBill())->orderable;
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

    public function showModalPurchase($purchase_order_id, $order_number)
    {
        $this->showDeleteModal = true;
        $this->deletePurchaseId = $purchase_order_id;
        $this->order_number = $order_number;

        $payment = PurchasePayment::where('purchase_order_id',$purchase_order_id)->count();
        $this->has_payment = $payment;
    }

    public function deletePurchaseItem($purchase_bill_id)
    {
        PurchaseBill::find($purchase_bill_id)->delete();
        PurchaseBillItem::where('purchase_bill_id', $purchase_bill_id)->delete();

        $deletedEntry = JournalEntry::where('purchase_bill_id', $purchase_bill_id)->first();

        if ($deletedEntry) {
            $deletedDate = $deletedEntry->date;

            JournalEntryItem::where('purchase_bill_id', $purchase_bill_id)->forceDelete();
            $deletedEntry->forceDelete();
        }

        $this->showDeleteModal = false;

        RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');

        session()->flash('success', 'Purchase Order deleted!');
        return redirect()->route('user.purchases.purchase-bills.index');
    }

    public function resetSearch()
    {
        $this->reset('search','from','to');
    }

    public function countBalance($purchase_bill_id, $purchase_bill_total)
    {
        $payment = PurchasePayment::where('purchase_order_id', $purchase_bill_id)->whereIn('status', ['paid','partially'])->sum('payment_amount');
        $total = $purchase_bill_total - $payment;

        return $total;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = PurchaseBill::with(['supplier', 'team'])
        ->advancedFilter([
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        if($this->search)
        {
            $query = $query->where('order_number', 'LIKE', '%' . $this->search . '%')
            ->orWhereHas('supplier', function ($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%')->orWhere('email', 'LIKE', '%' . $this->search . '%')->orWhere('company_name', 'LIKE', '%' . $this->search . '%');
            });
        }

        if($this->from)
        {
            $dateFrom = Carbon::parse($this->from)->startOfDay();
            $dateTo = $this->to ? Carbon::parse($this->to)->endOfDay() : $dateFrom->copy()->endOfDay();

            $query = $query->whereBetween('order_date', [$dateFrom." 00:00:00", $dateTo." 23:59:59"]);
        }

        $purchase_bills = $query->orderBy('order_date')->paginate(10);

        return view('livewire.userview.purchase.purchase-bill.index', compact('purchase_bills'));
    }
}