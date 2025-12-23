<?php

namespace App\Http\Livewire\AccountTransfer;

use App\Models\Account;
use App\Models\AccountTransfer;
use App\Models\JournalEntry;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public AccountTransfer $accountTransfer;

    public function mount(AccountTransfer $accountTransfer)
    {
        $this->accountTransfer = $accountTransfer;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.account-transfer.create');
    }

    public function submit()
    {
        $this->validate();

        $this->accountTransfer->save();

        return redirect()->route('admin.account-transfers.index');
    }

    protected function rules(): array
    {
        return [
            'accountTransfer.code' => [
                'nullable',
            ],
            'accountTransfer.from_account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'accountTransfer.to_account_id' => [
                'integer',
                'exists:accounts,id',
                'nullable',
            ],
            'accountTransfer.transfer_date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'accountTransfer.amount' => [
                'numeric',
                'nullable',
            ],
            'accountTransfer.description' => [
                'string',
                'nullable',
            ],
            'accountTransfer.status' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
            'accountTransfer.related_journal_entry_id' => [
                'integer',
                'exists:journal_entries,id',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['from_account']          = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['to_account']            = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['status']                = $this->accountTransfer::STATUS_SELECT;
        $this->listsForFields['related_journal_entry'] = JournalEntry::pluck('reference_number', 'id')->toArray();
    }
}
