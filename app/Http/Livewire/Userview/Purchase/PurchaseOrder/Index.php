<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseOrder;

use App\Http\Livewire\WithSorting;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Carbon\Carbon;
use Livewire\Component;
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

    public $from, $to, $search;

    public $showDeleteModal = false;

    public $deletePurchaseId, $order_number;

    protected $listeners = ['dateValidation'];

    public function mount()
    {
        $this->sortBy            = 'order_date';
        $this->sortDirection     = 'desc';
        $this->orderable         = (new PurchaseOrder())->orderable;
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
    }

    public function deletePurchaseItem($purchase_order_id)
    {
        PurchaseOrder::find($purchase_order_id)->delete();
        PurchaseOrderItem::where('purchase_order_id', $purchase_order_id)->delete();
        $this->showDeleteModal = false;

        session()->flash('success', 'Purchase Order deleted!');
        return redirect()->route('user.purchases.purchase-orders.index');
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
        $query = PurchaseOrder::with(['supplier', 'team'])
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

        $purchase_orders = $query->orderBy('order_date')->paginate(10);

        return view('livewire.userview.purchase.purchase-order.index', compact('purchase_orders'));
    }
}