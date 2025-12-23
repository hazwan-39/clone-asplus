<?php

namespace App\Http\Livewire\JournalEntryItem;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public JournalEntryItem $journalEntryItem;

    public function mount(JournalEntryItem $journalEntryItem)
    {
        $this->journalEntryItem = $journalEntryItem;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.journal-entry-item.create');
    }

    public function submit()
    {
        $this->validate();

        $this->journalEntryItem->save();

        return redirect()->route('admin.journal-entry-items.index');
    }

    protected function rules(): array
    {
        return [
            'journalEntryItem.journal_entry_id' => [
                'integer',
                'exists:journal_entries,id',
                'nullable',
            ],
            'journalEntryItem.account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'journalEntryItem.description' => [
                'string',
                'nullable',
            ],
            'journalEntryItem.debit_amount' => [
                'numeric',
                'nullable',
            ],
            'journalEntryItem.credit_amount' => [
                'numeric',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['journal_entry'] = JournalEntry::pluck('reference_number', 'id')->toArray();
        $this->listsForFields['account']       = Account::pluck('name', 'id')->toArray();
    }
}
