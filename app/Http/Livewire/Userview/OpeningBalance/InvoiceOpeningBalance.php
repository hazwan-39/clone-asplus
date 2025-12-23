<?php

namespace App\Http\Livewire\Userview\OpeningBalance;

use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use Livewire\Component;
use App\Models\Account;
use App\Models\Company;
use App\Models\JournalEntryItem;
use App\Models\JournalEntry;
use App\Models\Contact;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class InvoiceOpeningBalance extends Component
{
    public $journal_item_id, $journalEntryItem;

    public $editingInvoiceData = false, $showUserList = false;

    public $listInvoiceArr = [];

    public array $listsForFields = [];

    public $contact_id, $contact_name, $invoice_date, $invoice_description, $invoice_amount, $editingKey, $searchContact, $contact_name_selected, $total_amount;

    public $isContactDropdownOpen  =false;

    public function mount($journal_item_id)
    {
        $this->journal_item_id = $journal_item_id;
        $this->journalEntryItem = JournalEntryItem::find($journal_item_id);
        $this->initListsForFields();
        $this->checkingInvoices();
    }

    public function checkingInvoices()
    {
        $invoices = Invoice::where('journal_id', $this->journalEntryItem->journal_entry_id)->get();

        if ($invoices) {
            foreach($invoices as $invoice){
                array_push($this->listInvoiceArr, [
                    'contact_id'=> $invoice->customer_id,
                    'contact_name'=> $invoice->customer->company_name,
                    'description' => $invoice->description,
                    'date' => $this->journalEntryItem->journalEntry->date,
                    'amount' => $invoice->total_amount,
                    'invoice_id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                ]);
            }
            // Recalculate totals
            $this->recalculateTotals();
        }
    }

    protected function initListsForFields(): void
    {
        // Retrieve all contact types (assuming you have a ContactType model)
        $typesToGroupBy = ['Customer', 'Employee', 'Other'];

        // Initialize an empty array to hold the grouped contacts
        $groupedContacts = [];

        // Retrieve all contacts
        $contacts = Contact::with(['team'])->get();

        foreach ($typesToGroupBy as $type) {
            // Check if the group already exists; if not, create it
            if (!isset($groupedContacts[$type])) {
                $groupedContacts[$type] = [];
            }

            // Loop through the contacts and add them to the appropriate group
            foreach ($contacts as $contact) {
                if ($contact->type == $type) {
                    // Use the contact ID as the key
                    $groupedContacts[$type][$contact->id] = $contact->company_name;
                }
            }
        }

        $this->listsForFields['contact'] = $groupedContacts;
    }

    public function selectedContact($contact_id, $contact_name)
    {
        $this->contact_id = $contact_id;
        $this->contact_name_selected = $contact_name;
        $this->searchContact = $contact_name;
        $this->isContactDropdownOpen = false;
    }

    public function updateSelectedRow($uniqueIdentifier)
    {
        $this->validate([
            'searchContact' => 'required|string',
            // 'invoice_date' => 'required',
            'invoice_description' => 'required',
            'invoice_amount' => 'required|numeric',
        ], [
            'searchContact.required' => 'The search contact field is required.',
            'invoice_date.required' => 'The invoice date field is required.',
            'invoice_description.required' => 'The invoice description field is required.',
            'invoice_amount.required' => 'The invoice amount field is required.',
            'invoice_amount.numeric' => 'The invoice amount must be a numeric value.',
        ]);

        // Update the data for the selected row
        $this->listInvoiceArr[$uniqueIdentifier]['contact_name'] = $this->searchContact;
        $this->listInvoiceArr[$uniqueIdentifier]['contact_id'] = $this->contact_id;
        $this->listInvoiceArr[$uniqueIdentifier]['description'] = $this->invoice_description;
        $this->listInvoiceArr[$uniqueIdentifier]['date'] = $this->invoice_date;
        $this->listInvoiceArr[$uniqueIdentifier]['amount'] = $this->invoice_amount;

        // // Reset form fields or any other necessary actions
        $this->reset(['searchContact', 'invoice_date', 'invoice_description', 'invoice_amount']);

        $this->editingInvoiceData = false;
        $this->recalculateTotals();
    }

    public function updatedSearchContact()
    {
        // Retrieve all contact types (assuming you have a ContactType model)
        $typesToGroupBy = ['Customer', 'Employee', 'Other'];

        // Initialize an empty array to hold the grouped contacts
        $groupedContacts = [];

        // Retrieve all contacts with the team relationship
        $contacts = Contact::with(['team'])
        ->where('company_name', 'like', '%' . $this->searchContact . '%')
        ->get();

        foreach ($typesToGroupBy as $type) {
            // Check if the group already exists; if not, create it
            if (!isset($groupedContacts[$type])) {
                $groupedContacts[$type] = [];
            }

            // Loop through the contacts and add them to the appropriate group
            foreach ($contacts as $contact) {
                if ($contact->type == $type) {
                    // Use the contact ID as the key
                    $groupedContacts[$type][$contact->id] = $contact->company_name;
                }
            }
        }

        $this->listsForFields['contact'] = $groupedContacts;
    }

    public function closeEditInvoice()
    {
        if (
            empty($this->searchContact) &&
            empty($this->invoice_date) &&
            empty($this->invoice_description) &&
            empty($this->invoice_amount)
            ) {
                // Remove the last element from the array
                array_pop($this->listInvoiceArr);
            }
            $this->editingInvoiceData = false;
    }

    public function addInvoice($value)
    {
        $this->editingInvoiceData = $value;
        $this->showUserList = true;

        $newInvoice = [
            'contact_id'=> null,
            'contact_name'=> null,
            'description' => '',
            'date' => $this->journalEntryItem->journalEntry->date,
            'amount' => 0.00,
            'invoice_id' => null,
            'invoice_number' => null,
        ];

        $this->invoice_date = $this->journalEntryItem->journalEntry->date;

        array_push($this->listInvoiceArr, $newInvoice);

        // Get the index of the newly added invoice
        $currentIndex = count($this->listInvoiceArr) - 1;
        $this->editingKey = $currentIndex;
    }

    public function deleteInvoiceData($index)
    {
        if (isset($this->listInvoiceArr[$index])) {

            $invoiceData = $this->listInvoiceArr[$index];

            // Use the index directly to delete the invoice
            $invoice = Invoice::where('id', $invoiceData['invoice_id'])->first();

            if($invoice){
                $invoice->delete();
            }

            unset($this->listInvoiceArr[$index]);

            // Re-index the array keys if needed
            $this->listInvoiceArr = array_values($this->listInvoiceArr);

            // Recalculate totals
            $this->recalculateTotals();
        }
    }

    public function editInvoiceData($key)
    {
        $this->showUserList = true;
        if (isset($this->listInvoiceArr[$key])) {
            $this->editingInvoiceData = true;
            $this->editingKey = $key;
            $this->invoice_description = $this->listInvoiceArr[$key]['description'];
            $this->invoice_date = $this->listInvoiceArr[$key]['date'];
            $this->searchContact = $this->listInvoiceArr[$key]['contact_name'];
            $this->contact_id = $this->listInvoiceArr[$key]['contact_id'];
            $this->invoice_amount = $this->listInvoiceArr[$key]['amount'];
            $this->uniqueIdentifier = $key;
        }
    }

    public function recalculateTotals()
    {
        $this->total_amount = 0;

        foreach ($this->listInvoiceArr as $item) {
            $this->total_amount += $item['amount'];
        }
    }

    public function saveInvoice()
    {
        // Convert the string to a number using floatval
        $debitAmountAsNumber = floatval($this->journalEntryItem->debit_amount + $this->journalEntryItem->credit_amount );

        // Convert $this->total_amount to a float to ensure consistent types
        $totalAmountAsNumber = floatval($this->total_amount);

        // Define a custom validation rule for comparing floating-point numbers
        Validator::extend('numeric_equals', function ($attribute, $value, $parameters, $validator) use ($debitAmountAsNumber) {
            return round($value, 2) == round($debitAmountAsNumber, 2);
        });

        // Ensure the total_amount matches the calculated total using the custom validation rule
        $this->validate([
            'total_amount' => 'required|numeric|numeric_equals',
        ], [
            'total_amount.required' => 'The total amount field is required.',
            'total_amount.numeric' => 'The total amount must be a numeric value.',
            'total_amount.numeric_equals' => 'The total amount must match the calculated total from invoices.'
        ]);

        foreach ($this->listInvoiceArr as $listInvoice) {
            $number = Invoice::withTrashed()->where('team_id', $this->journalEntryItem->team_id)->count() + 1;

            $date = Carbon::parse($listInvoice['date'])->startOfDay();

            $invoice = Invoice::updateOrCreate(
                [
                    'id' => $listInvoice['invoice_id'], // Replace with the actual column and value
                    'invoice_number' => $listInvoice['invoice_number'] ? $listInvoice['invoice_number'] : Invoice::generateInvoiceNumber($this->journalEntryItem->team_id, $number),
                ],
                [
                    'random_number' => $this->generateRandomCode(),
                    'issue_date' => $date,
                    'due_date' => $date,
                    'total_amount' => $listInvoice['amount'],
                    'status' => 'overdue',
                    'customer_id' => $listInvoice['contact_id'],
                    'description' => $listInvoice['description'],
                    'team_id' => $this->journalEntryItem->team_id,
                    'journal_id' => $this->journalEntryItem->journal_entry_id,
                    ]
                );
        }

        $journal = JournalEntry::find($this->journalEntryItem->journal_entry_id);

        // get the account payable
        $journalEntryItem = $journal->journalEntryItems()->whereHas('account', function ($query) {
            $query->where('admin_name', 'Trade Payables');
        })->with('account')->first();

        if ($journalEntryItem->account_id && ($journalEntryItem->debit_amount > 0 || $journalEntryItem->credit_amount > 0)){
            return redirect()->route("user.accounting.opening-balance.bill", $journalEntryItem->id);
        }

        $journal->status = 'complete';
        $journal->save();

        RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
        RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');

        session()->flash('success', 'Opening balance saved!');
        return redirect()->route("user.accounting.opening-balance.complete");
    }

    public function generateRandomCode()
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $codeLength = 6; // Adjust the length as needed
        $codePrefix = 'I-'; // Prefix for the code

        do {
            // Generate a random code
            $randomCode = $codePrefix;
            for ($i = 0; $i < $codeLength; $i++) {
                $randomCode .= $characters[rand(0, strlen($characters) - 1)];
            }

            // Check if the generated code already exists in the database
            $exists = Invoice::where('random_number', $randomCode)->exists();
        } while ($exists);

        return $randomCode;
    }

    public function render()
    {
        return view('livewire.userview.opening-balance.invoice');
    }
}
