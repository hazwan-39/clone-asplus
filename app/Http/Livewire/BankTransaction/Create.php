<?php

namespace App\Http\Livewire\BankTransaction;

use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\JournalEntry;
use Livewire\Component;

class Create extends Component
{
    public array $listsForFields = [];

    public BankTransaction $bankTransaction;

    public function mount(BankTransaction $bankTransaction)
    {
        $this->bankTransaction = $bankTransaction;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.bank-transaction.create');
    }

    public function submit()
    {
        $this->validate();

        $this->bankTransaction->save();

        return redirect()->route('admin.bank-transactions.index');
    }

    protected function rules(): array
    {
        return [
            'bankTransaction.bank_account_id' => [
                'integer',
                'exists:bank_accounts,id',
                'required',
            ],
            'bankTransaction.transaction_date' => [
                'required',
                'date_format:' . config('project.date_format'),
            ],
            'bankTransaction.description' => [
                'string',
                'nullable',
            ],
            'bankTransaction.amount' => [
                'numeric',
                'required',
            ],
            'bankTransaction.transaction_type' => [
                'required',
                'in:' . implode(',', array_keys($this->listsForFields['transaction_type'])),
            ],
            'bankTransaction.related_journal_entry_id' => [
                'integer',
                'exists:journal_entries,id',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['bank_account']          = BankAccount::pluck('bank_name', 'id')->toArray();
        $this->listsForFields['transaction_type']      = $this->bankTransaction::TRANSACTION_TYPE_SELECT;
        $this->listsForFields['related_journal_entry'] = JournalEntry::pluck('reference_number', 'id')->toArray();
    }
}
