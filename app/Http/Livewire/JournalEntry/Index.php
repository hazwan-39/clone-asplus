<?php

namespace App\Http\Livewire\JournalEntry;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\JournalEntry;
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
        $this->orderable         = (new JournalEntry())->orderable;
    }

    public function render()
    {
        $query = JournalEntry::with(['contact', 'team'])->advancedFilter([
            's'               => $this->search ?: null,
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        $journalEntries = $query->paginate($this->perPage);

        return view('livewire.journal-entry.index', compact('journalEntries', 'query'));
    }

    public function deleteSelected()
    {
        abort_if(Gate::denies('journal_entry_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        JournalEntry::whereIn('id', $this->selected)->delete();

        $this->resetSelected();
    }

    public function delete(JournalEntry $journalEntry)
    {
        abort_if(Gate::denies('journal_entry_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $journalEntry->delete();
    }
}
