<?php

namespace App\Http\Livewire\Userview\Quotation;

use App\Http\Livewire\WithSorting;
use Livewire\Component;
use App\Models\Quotation;
use App\Models\QuotationItem;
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

    public $showDeleteModal = false;

    public $deleteQuotationId, $quotation_no;

    protected $listeners = ['dateValidation'];

    public function mount()
    {
        $this->sortBy            = 'issue_date';
        $this->sortDirection     = 'desc';
        $this->orderable         = (new Quotation())->orderable;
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

    public function showModalQuotation($quotation_id, $quotation_no)
    {
        $this->showDeleteModal = true;
        $this->deleteQuotationId = $quotation_id;
        $this->quotation_no = $quotation_no;
    }

    public function deleteQuotationItem($quotation_id)
    {
        Quotation::find($quotation_id)->delete();
        QuotationItem::where('quotation_id', $quotation_id)->delete();
        $this->showDeleteModal = false;

        session()->flash('success', 'Quotation deleted!');
        return redirect()->route('user.sales.quotations.index');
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
        $query = Quotation::with(['customer', 'paymentTerm', 'team'])->advancedFilter([
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        if($this->search)
        {
            $query = $query->whereHas('customer', function ($query) {
                $query->where('company_name', 'like', '%' . $this->search . '%')
                ->orWhere('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%')
                ->orWhere('quotation_number', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status !== 'All') {
            $query = $query->where('status', 'LIKE', '%' . $this->status . '%');
        }

        if($this->from)
        {
            $dateFrom = Carbon::parse($this->from)->format('Y-m-d');
            $dateTo = $this->to ? Carbon::parse($this->to)->format('Y-m-d') : $dateFrom;

            $query = $query->whereBetween('issue_date', [$dateFrom." 00:00:00", $dateTo." 23:59:59"]);
        }

        $quotations = $query->orderBy('issue_date')->paginate(10);


        return view('livewire.userview.quotation.index', compact('query', 'quotations'));
    }
}