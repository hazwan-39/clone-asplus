<?php

namespace App\Http\Livewire\Userview\Dashboard;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Quotation;
use Carbon\Carbon;

class ListInvoice extends Component
{
    public function render()
    {
        $current_year = now()->year;

        $query = Invoice::with(['customer', 'paymentTerm', 'team']);

        $invoices = $query->whereYear('issue_date', $current_year)->orderBy('issue_date','desc')->paginate(5);

        return view('livewire.userview.dashboard.list-invoice', compact('query', 'invoices'));
    }
}
