<?php

namespace App\Http\Livewire\AccountDefault;

use App\Models\AccountDefault;
use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Jobs\RegenerateAccountDefault;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Artisan;

class Index extends Component
{
    use WithPagination, WithSorting, WithConfirmation;

    public int $perPage;

    public array $orderable;

    public string $search = '';

    public array $selected = [];

    public array $paginationOptions;

    protected $queryString = [
        'search' => [
            'except' => '',
        ],
        'sortBy' => [
            'except' => 'id',
        ],
        'sortDirection' => [
            'except' => 'desc',
        ],
    ];

    public function getSelectedCountProperty()
    {
        return count($this->selected);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function resetSelected()
    {
        $this->selected = [];
    }

    public function mount()
    {
        $this->sortBy            = 'id';
        $this->sortDirection     = 'asc';
        $this->perPage           = 100;
        $this->paginationOptions = config('project.pagination.options');
        $this->orderable         = (new AccountDefault())->orderable;
    }

    public function updateAccountUsers()
    {
        // Dispatch the job to generate account default
        RegenerateAccountDefault::dispatch();

        session()->flash('success', 'Running in progress to update all user account!');
        return redirect()->route('admin.account-defaults.index');
    }

    public function render()
    {
        $query = AccountDefault::with(['accountType', 'type', 'parentAccount'])->advancedFilter([
            's'               => $this->search ?: null,
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        $accountDefaults = $query->orderBy('type_id', 'asc')->paginate($this->perPage);

        return view('livewire.account-default.index', compact('accountDefaults', 'query'));
    }
}
