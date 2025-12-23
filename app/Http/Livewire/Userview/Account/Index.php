<?php

namespace App\Http\Livewire\Userview\Account;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\AccountType;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithSorting, WithConfirmation;

    public $search, $type, $detail_type;

    public array $listsForFields = [];

    public function mount()
    {
        $this->initListsForFields();
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['account_type']   = AccountType::pluck('name', 'id')->toArray();
        $this->listsForFields['type']           = AccountCategory::pluck('name', 'id')->toArray();
    }

    public function updatedType($value)
    {
        $this->listsForFields['type'] = AccountCategory::where('account_type_id', $value)->pluck('name','id')->toArray();
    }

    public function resetSearch()
    {
        $this->reset(['search','type','detail_type']);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Account::with(['accountType', 'type', 'parentAccount', 'team','bankAccount']);

        if($this->search)
        {
            $query = $query->where('name', 'LIKE', '%' . $this->search . '%');
            // ->orWhereHas('accountType', function ($query) {
            //             $query->where('name', 'LIKE', '%' . $this->search . '%');
            //         })->orWhereHas('type', function ($query) {
            //         $query->where('name', 'LIKE', '%' . $this->search . '%');
            //         });

        }

        if($this->type)
        {
            $query = $query->where('account_type_id', $this->type);
        }

        if($this->detail_type)
        {
            $query = $query->where('type_id', $this->detail_type);
        }

        $accounts = $query->orderBy('account_type_id')->paginate(20);

        return view('livewire.userview.account.index', compact('accounts', 'query'));
    }
}
