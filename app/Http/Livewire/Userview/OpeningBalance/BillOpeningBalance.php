<?php

namespace App\Http\Livewire\Userview\OpeningBalance;

use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use App\Models\Company;
use App\Models\Contact;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\PurchaseBill;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Facades\Validator;

class BillOpeningBalance extends Component
{
    public $journal_item_id, $journalEntryItem;

    public $editingBillData = false, $showUserList = false;

    public $listBillArr = [];

    public array $listsForFields = [];

    public $contact_id, $contact_name, $bill_date, $bill_description, $bill_amount, $editingKey, $searchContact, $contact_name_selected, $total_amount, $journalInvoiceId;

    public $isContactDropdownOpen  =false;

    public function mount($journal_item_id)
    {
        $this->journal_item_id = $journal_item_id;
        $this->journalEntryItem = JournalEntryItem::find($journal_item_id);

        // get the account payable
        $journalEntry = JournalEntry::find($this->journalEntryItem->journal_entry_id);
        $this->journalInvoiceId = $journalEntry->journalEntryItems()->whereHas('account', function ($query) {
            $query->where('admin_name', 'Trade Receivables');
        })->with('account')->first();

        $this->initListsForFields();
        $this->checkingBills();
    }

    public function checkingBills()
    {
        $bills = PurchaseBill::where('journal_id', $this->journalEntryItem->journal_entry_id)->get();

        if ($bills) {
            foreach($bills as $bill){
                array_push($this->listBillArr, [
                    'contact_id'=> $bill->supplier_id,
                    'contact_name'=> $bill->supplier->company_name ?? '',
                    'description' => $bill->description,
                    'date' => $this->journalEntryItem->journalEntry->date,
                    'amount' => $bill->total_amount,
                    'bill_id' => $bill->id,
                    'order_number' => $bill->order_number,
                ]);
            }
            // Recalculate totals
            $this->recalculateTotals();
        }
    }

    public function recalculateTotals()
    {
        $this->total_amount = 0;

        foreach ($this->listBillArr as $item) {
            $this->total_amount += $item['amount'];
        }
    }

    protected function initListsForFields(): void
    {
        // Retrieve all contact types (assuming you have a ContactType model)
        $typesToGroupBy = ['Supplier', 'Other'];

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
            // 'bill_date' => 'required',
            'bill_description' => 'required',
            'bill_amount' => 'required|numeric',
        ], [
            'searchContact.required' => 'The search contact field is required.',
            'bill_date.required' => 'The bill date field is required.',
            'bill_description.required' => 'The bill description field is required.',
            'bill_amount.required' => 'The bill amount field is required.',
            'bill_amount.numeric' => 'The bill amount must be a numeric value.',
        ]);

        // Update the data for the selected row
        $this->listBillArr[$uniqueIdentifier]['contact_name'] = $this->searchContact;
        $this->listBillArr[$uniqueIdentifier]['contact_id'] = $this->contact_id;
        $this->listBillArr[$uniqueIdentifier]['description'] = $this->bill_description;
        $this->listBillArr[$uniqueIdentifier]['date'] = $this->bill_date;
        $this->listBillArr[$uniqueIdentifier]['amount'] = $this->bill_amount;

        // // Reset form fields or any other necessary actions
        $this->reset(['searchContact', 'bill_date', 'bill_description', 'bill_amount']);

        $this->editingBillData = false;
        $this->recalculateTotals();
    }

    public function updatedSearchContact()
    {
        // Retrieve all contact types (assuming you have a ContactType model)
        $typesToGroupBy = ['Supplier', 'Other'];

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

    public function closeEditBill()
    {
        if (
            empty($this->searchContact) &&
            empty($this->bill_date) &&
            empty($this->bill_description) &&
            empty($this->bill_amount)
            ) {
                // Remove the last element from the array
                array_pop($this->listBillArr);
            }
            $this->editingBillData = false;
    }

    public function addBill($value)
    {
        $this->editingBillData = $value;
        $this->showUserList = true;

        $newBill = [
            'contact_id'=> null,
            'contact_name'=> null,
            'description' => '',
            'date' => $this->journalEntryItem->journalEntry->date,
            'amount' => 0.00,
            'bill_id' => null,
            'order_number' => null,
        ];

        $this->bill_date =  $this->journalEntryItem->journalEntry->date;

        array_push($this->listBillArr, $newBill);

        // Get the index of the newly added bill
        $currentIndex = count($this->listBillArr) - 1;
        $this->editingKey = $currentIndex;
    }

    public function deleteBillData($index)
    {
        if (isset($this->listBillArr[$index])) {

            $billData = $this->listBillArr[$index];

            // Use the index directly to delete the bill
            $purchaseBill = PurchaseBill::where('id', $billData['bill_id'])->first();

            if($purchaseBill){
                $purchaseBill->delete();
            }

            unset($this->listBillArr[$index]);

            // Re-index the array keys if needed
            $this->listBillArr = array_values($this->listBillArr);

            // Recalculate totals
            $this->recalculateTotals();
        }
    }

    public function editBillData($key)
    {
        $this->showUserList = true;
        if (isset($this->listBillArr[$key])) {
            $this->editingBillData = true;
            $this->editingKey = $key;
            $this->bill_description = $this->listBillArr[$key]['description'];
            $this->bill_date = $this->listBillArr[$key]['date'];
            $this->searchContact = $this->listBillArr[$key]['contact_name'];
            $this->contact_id = $this->listBillArr[$key]['contact_id'];
            $this->bill_amount = $this->listBillArr[$key]['amount'];
            $this->uniqueIdentifier = $key;
        }
    }

    public function saveBill()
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
            'total_amount.numeric_equals' => 'The total amount must match the calculated total from bills.'
        ]);

        foreach ($this->listBillArr as $listBill) {
            $number = PurchaseBill::withTrashed()->where('team_id', $this->journalEntryItem->team_id)->count() + 1;

            $date = Carbon::parse($listBill['date'])->addDay()->startOfDay();

            $bill = PurchaseBill::updateOrCreate(
                [
                    'id' => $listBill['bill_id'], // Replace with the actual column and value
                    'order_number' => $listBill['order_number'] ? $listBill['order_number'] : PurchaseBill::generatePurchaseBillNumber($this->journalEntryItem->team_id, $number),
                ],
                [
                    'code' => $this->generateRandomCode(),
                    'order_date' => $date,
                    'expected_delivery_date' => $date,
                    'total_amount' => $listBill['amount'],
                    'status' => 'overdue',
                    'supplier_id' => $listBill['contact_id'],
                    'notes' => $listBill['description'],
                    'team_id' => $this->journalEntryItem->team_id,
                    'journal_id' => $this->journalEntryItem->journal_entry_id,
                    ]
                );
        }

        $journal = JournalEntry::find($this->journalEntryItem->journal_entry_id);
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
        $codePrefix = 'B-'; // Prefix for the code

        do {
            // Generate a random code
            $randomCode = $codePrefix;
            for ($i = 0; $i < $codeLength; $i++) {
                $randomCode .= $characters[rand(0, strlen($characters) - 1)];
            }

            // Check if the generated code already exists in the database
            $exists = PurchaseBill::where('code', $randomCode)->exists();
        } while ($exists);

        return $randomCode;
    }

    public function render()
    {
        return view('livewire.userview.opening-balance.bill-opening-balance');
    }
}
