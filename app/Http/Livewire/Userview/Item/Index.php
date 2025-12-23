<?php

namespace App\Http\Livewire\Userview\Item;

use Livewire\Component;
use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\Item;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithSorting, WithConfirmation;

    public int $perPage;

    public array $orderable;

    public string $search = '';

    public array $selected = [];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Item::with(['incomeAccount', 'expenseAccount', 'salesTax', 'team']);

        // Check if a search query is provided
        if ($this->search) {
            // Add a WHERE clause to filter items based on the search query
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
                // Add more fields to search if needed
            });
        }

        $items = $query->paginate(10);

        return view('livewire.userview.item.index', compact('items', 'query'));
    }
}
