<?php

namespace App\Http\Livewire\AccountTransfer;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\AccountTransfer;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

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
        $this->sortDirection     = 'desc';
        $this->perPage           = 100;
        $this->paginationOptions = config('project.pagination.options');
        $this->orderable         = (new AccountTransfer())->orderable;
    }

    public function render()
    {
        $query = AccountTransfer::with(['fromAccount', 'toAccount', 'relatedJournalEntry', 'team'])->advancedFilter([
            's'               => $this->search ?: null,
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        $accountTransfers = $query->paginate($this->perPage);

        return view('livewire.account-transfer.index', compact('accountTransfers', 'query'));
    }

    public function deleteSelected()
    {
        abort_if(Gate::denies('account_transfer_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        AccountTransfer::whereIn('id', $this->selected)->delete();

        $this->resetSelected();
    }

    public function delete(AccountTransfer $accountTransfer)
    {
        abort_if(Gate::denies('account_transfer_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $accountTransfer->delete();
    }
}
