<?php

namespace App\Http\Livewire\Userview\Dashboard;

use Livewire\Component;
use App\Models\Transaction;
use Carbon\Carbon;

class ListMoneyOut extends Component
{
    public function render()
    {
        $current_year = now()->year;

        $query = Transaction::where('transaction_type', 'expenses')->whereYear('date', $current_year)->with(['account', 'paymentAccount', 'team']);
        $transactions = $query->orderBy('date','desc')->paginate(5);

        return view('livewire.userview.dashboard.list-money-out', compact('query', 'transactions'));
    }
}
