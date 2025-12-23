<?php

namespace App\Http\Livewire\Userview\JournalEntry;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Contact;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use App\Jobs\CarryFowardCalculation;
use App\Models\Country;
use App\Models\RecalculateData;

class Edit extends Component
{
    use WithFileUploads;

    public array $mediaToRemove = [];

    public array $listsForFields = [];

    public JournalEntry $journalEntry;

    public $account, $description, $contact_id, $debit_amount = 0, $credit_amount = 0, $randomCode, $uniqueIdentifier;

    public $totalDebit = 0, $totalCredit = 0;

    public $listJournalItemArr = [];

    public $files = [];

    public $editingJournalItemData = false;

    protected $listeners = ['refreshJournalEntry' => '$refresh'];

    public $showModal = false;

    public $mediaIdToDelete;

    public $mediaList;

    public $searchAccount, $account_name_selected;

    public $isOpenDropdown = false, $isContactDropdownOpen = false, $addUser = false, $isCountryDropdownOpen = false, $searchCountry, $country_name_selected;

    public $customer_type, $customer_company_name, $customer_company_phone_no, $customer_registration_no, $customer_name, $customer_company_email, $customer_company_state, $customer_company_postcode, $customer_company_city, $customer_company_country, $customer_company_address;

    public $searchAccountType, $searchAccountDetail, $searchAccountParent;

    public $account_type_id, $subaccount;

    public $isAccountTypeOpenDropdown = false, $isAccountDetailOpenDropdown = false, $isAccountParentOpenDropdown = false;

    public $searchContact, $contact_name_selected;

    public $listItemDeleteArr = [];

    public function mount(JournalEntry $journalEntry)
    {
        $this->journalEntry = $journalEntry;
        $this->journalEntry['date'] = Carbon::parse($this->journalEntry['date'])->format('Y-m-d');
        $this->mediaList = $journalEntry->getMedia('journal_entry_files');
        $this->journalItemArr();
        $this->initListsForFields();
    }

    public function selectedContact($contact_id, $contact_name)
    {
        $this->contact_id = $contact_id;
        $this->contact_name_selected = $contact_name;
        $this->searchContact = $contact_name;
        $this->isContactDropdownOpen = false;
    }

    public function updatedSearchContact()
    {
        // Retrieve all contact types (assuming you have a ContactType model)
        $typesToGroupBy = ['Customer', 'Supplier', 'Employee', 'Other'];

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

    public function addUser($value)
    {
        $this->addUser = $value;
        $this->reset([
            'customer_company_name',
            'customer_name',
            'customer_registration_no',
            'customer_type',
            'customer_company_email',
            'customer_company_phone_no',
            'customer_company_address',
            'customer_company_city',
            'customer_company_state',
            'customer_company_postcode',
            'customer_company_country',
        ]);
    }

    public function saveUser()
    {
        $this->validate([
            'customer_company_name' => [
                'required',
                'string',
            ],
            'customer_name' => [
                'nullable',
                'string',
            ],
            'customer_type' => [
                'required',
                'string',
            ],
            'customer_company_email' => [
                'nullable',
                'email:rfc',
            ],
            'customer_company_phone_no' => [
                'nullable',
                'string',
            ],
        ], [
            'customer_company_name.required' => 'The company name field is required.',
            'customer_company_name.string' => 'The company name must be a string.',
            'customer_name.required' => 'The name field is required.',
            'customer_name.string' => 'The name must be a string.',
            'customer_type.required' => 'The customer type field is required.',
            'customer_type.string' => 'The customer type must be a string.',
            'customer_company_email.required' => 'The email field is required.',
            'customer_company_email.email' => 'The email must be a valid email address.',
            'customer_company_phone_no.required' => 'The phone number field is required.',
            'customer_company_phone_no.string' => 'The phone number must be a string.',
        ]);

        $contact = Contact::create([
            'company_name' => $this->customer_company_name,
            'name' => $this->customer_name,
            'registration_no' => $this->customer_registration_no,
            'type' => $this->customer_type,
            'email' => $this->customer_company_email,
            'phone_no' => $this->customer_company_phone_no,
            'address' => $this->customer_company_address,
            'city' => $this->customer_company_city,
            'state' => $this->customer_company_state,
            'postcode' => $this->customer_company_postcode,
            'country' => $this->searchCountry,
            'team_id' => auth()->user()->team_id,
        ]);

        $this->contact_id = $contact->id;
        $this->selectedContact($contact->id, $contact->company_name);

        $this->reset([
            'customer_company_name',
            'customer_name',
            'customer_registration_no',
            'customer_type',
            'customer_company_email',
            'customer_company_phone_no',
            'customer_company_address',
            'customer_company_city',
            'customer_company_state',
            'customer_company_postcode',
            'customer_company_country',
        ]);

        $this->addUser = false;
        $this->initListsForFields();
    }

    public function closeModalUpdateJournalEntry()
    {
        $this->showModal = false;
    }

    public function showModalUpdateJournalEntry($mediaId)
    {
        $this->mediaIdToDelete = $mediaId;
        $this->showModal = true;
    }

    public function removeFileUpload($mediaId)
    {
        $media = Media::find($mediaId);

        if ($media) {
            $media->delete();
            session()->flash('success', 'Document upload deleted successfully.');
        }

        // Update the mediaList property by filtering out the deleted item.
        $this->mediaList = $this->mediaList->filter(function ($item) use ($mediaId) {
            return $item->id !== $mediaId;
        });

        $this->showModal = false;
    }

    public function removeFile($index)
    {
        if (isset($this->files[$index])) {
            unset($this->files[$index]);
            $this->files = array_values($this->files); // Reindex the array
        }
    }

    protected function journalItemArr(): void
    {
        foreach($this->journalEntry->journalEntryItems as $journalEntryItem){
            array_push($this->listJournalItemArr, [
                'account_id'=> $journalEntryItem->account_id,
                'account_name' => $journalEntryItem->account->name,
                'description' => $journalEntryItem->description,
                'debit_amount' => $journalEntryItem->debit_amount,
                'credit_amount' => $journalEntryItem->credit_amount,
                'transaction_id' => $journalEntryItem->transaction_id,
                'contact_id' => $journalEntryItem->contact_id,
                'contact_name' => $journalEntryItem->contact_id ? $journalEntryItem->contact->company_name : '-',
                'journalEntryItem' => $journalEntryItem->id,
            ]);

            // Calculate totals
            $this->totalDebit += $journalEntryItem->debit_amount;
            $this->totalCredit += $journalEntryItem->credit_amount;
        }
    }

    public function generateRandomCode()
    {
        do {
            // Generate a random 5-digit number
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $this->randomCode = 'JE-' . $randomNumber;

            // Check if the generated code already exists in the database
            $exists = JournalEntry::where('code', $this->randomCode)->exists();
        } while ($exists);

        return $this->randomCode;
    }

    public function submit()
    {
        $this->validate();
        
        if (round($this->totalDebit, 2) !== round($this->totalCredit, 2)) {
            $this->addError('totalDebit', 'Debit and credit must be the same.');
            return;
        }

        if (!empty($this->listJournalItemArr)) {
            // Get the first item from the array
            $firstItem = reset($this->listJournalItemArr);

            // Assign its 'description' value to $this->journalEntry['description']
            $this->journalEntry['description'] = $firstItem['description'];
        }

        $dateTimeFormat = Carbon::createFromFormat('Y-m-d', $this->journalEntry['date'])
                           ->setTime(Carbon::now()->hour, Carbon::now()->minute, Carbon::now()->second);

        $this->journalEntry['date'] = $dateTimeFormat;
        $this->journalEntry['amount'] = $this->totalDebit;
        $this->journalEntry->save();

         // Handle the uploaded files
        foreach ($this->files as $file) {
            // Process and store each file here
            $this->journalEntry->addMedia($file)->toMediaCollection('journal_entry_files');
        }

        foreach ($this->listJournalItemArr as $listJournalItem) {
            JournalEntryItem::updateOrCreate(
                [
                    'journal_entry_id' => $this->journalEntry->id,
                    'id' => $listJournalItem['journalEntryItem'],
                    'description' => $listJournalItem['description'],
                ],
                [
                    'journal_entry_id' => $this->journalEntry->id,
                    'account_id' => $listJournalItem['account_id'],
                    'contact_id' => $listJournalItem['contact_id'],
                    'description' => $listJournalItem['description'],
                    'debit_amount' => $listJournalItem['debit_amount'],
                    'credit_amount' => $listJournalItem['credit_amount'],
                    'team_id' => $this->journalEntry->team_id,
                    'transaction_id' => $this->journalEntry->transaction_id,
                ]
            );
        }

        // Delete items that were removed
        JournalEntryItem::where('journal_entry_id', $this->journalEntry->id)
        ->whereIn('id', collect($this->listItemDeleteArr)->pluck('journalEntryItem'))
        ->delete();

        $entryDate = Carbon::parse($this->journalEntry->date)->format('Y'); // Convert to Carbon instance

        if (Carbon::now()->gt(Carbon::parse($this->journalEntry->date))) {
            // Run the code if the transaction date is before today
            RecalculateData::updateOrCreate([
                'company_id' => auth()->user()->company_id,
                'status' => 'pending'
            ], [
                'year' => $entryDate
            ]);
        }

        session()->flash('success', 'Journal Entries edited!');
        return redirect()->route('user.accounting.journal-entries.edit', $this->journalEntry);
    }

    protected function rules(): array
    {
        return [
            // 'journalEntry.code' => [
            //     'integer',
            //     'min:-2147483648',
            //     'max:2147483647',
            //     'nullable',
            // ],
            'journalEntry.date' => [
                'required',
                'date',
                'before_or_equal:' . now()->format('Y-m-d'),
            ],
            'journalEntry.description' => [
                'string',
                'nullable',
            ],
            'journalEntry.reference_number' => [
                'string',
                'nullable',
            ],
            'journalEntry.remark' => [
                'string',
                'nullable',
            ],
            'journalEntry.status' => [
                'nullable',
                // 'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
            // 'totalDebit' => [
            //     'same:totalCredit'
            // ],
            'listJournalItemArr' => [
                'required',
            ],
        ];
    }

    protected function messages()
    {
        return [
            'journalEntry.date.required' => 'The date field is required.',
            'journalEntry.date.date' => 'The Date field must be a valid date.',
            'journalEntry.date.before_or_equal' => 'The Date must be before or equal to today.',
            'totalDebit.same' => 'Total debit and credit amounts must be equal.'
        ];
    }

    public function selectedAccount($account_id, $account_name)
    {
        $this->searchAccount = $account_name;
        $this->account = $account_id;
        $this->account_name_selected = $account_name;
        $this->isOpenDropdown = false;
    }

    public function updatedSearchAccount()
    {
        // Retrieve all account types
        $accountTypes = AccountType::all();

        // Initialize an empty array to hold the grouped accounts
        $groupedAccounts = [];

        // Retrieve all accounts
        $accountsQuery = Account::with(['accountType', 'type', 'parentAccount', 'team']);

        // Apply search if the search term is provided
        if ($this->searchAccount) {
            $accountsQuery->where('name', 'like', '%' . $this->searchAccount . '%');
        }

        $accounts = $accountsQuery->get();

        // Check if the result set is empty
        if ($accounts->isEmpty()) {
            // Handle the case where no data is found
            $this->listsForFields['account'] = [];
            // You can also display a message to the user
            $this->noDataMessage = 'No accounts found for the given search criteria.';
        } else {
            foreach ($accountTypes as $accountType) {
                $typeName = $accountType->name;

                // Check if the group already exists; if not, create it
                if (!isset($groupedAccounts[$typeName])) {
                    $groupedAccounts[$typeName] = [];
                }

                // Loop through the accounts and add them to the appropriate group
                foreach ($accounts as $key => $account) {
                    if ($accountType->id == $account->account_type_id) {
                        // Use the account ID as the key
                        $groupedAccounts[$typeName][$account->id] = $account->name;
                    }
                }

                // Remove account type if it has no associated accounts after searching
                if (empty($groupedAccounts[$typeName])) {
                    unset($groupedAccounts[$typeName]);
                }
            }

            $this->listsForFields['account'] = $groupedAccounts;
        }
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['countries'] = Country::pluck('name', 'id')->toArray();

        // Retrieve all contact types (assuming you have a ContactType model)
        $typesToGroupBy = ['Customer', 'Supplier', 'Employee','Other'];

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

        // Retrieve all account types
        $accountTypes = AccountType::all();

        // Retrieve all accounts
        $accounts = Account::with(['accountType', 'type', 'parentAccount', 'team'])->get();

        foreach ($accountTypes as $accountType) {
            $typeName = $accountType->name;

            // Check if the group already exists; if not, create it
            if (!isset($groupedAccounts[$typeName])) {
                $groupedAccounts[$typeName] = [];
            }

            // Loop through the accounts and add them to the appropriate group
            foreach ($accounts as $key => $account) {
                if ($accountType->id == $account->account_type_id) {
                    // Use the account ID as the key
                    $groupedAccounts[$typeName][$account->id] = $account->name;
                }
            }
        }

        $this->listsForFields['account'] = $groupedAccounts;
    }

    public function recalculateTotals()
    {
        $this->totalDebit = 0;
        $this->totalCredit = 0;

        foreach ($this->listJournalItemArr as $item) {
            $this->totalDebit += $item['debit_amount'];
            $this->totalCredit += $item['credit_amount'];
        }
    }

    public function deleteJournalItemData($index)
    {
       if (isset($this->listJournalItemArr[$index])) {
        $this->listItemDeleteArr[] = ['journalEntryItem' => $this->listJournalItemArr[$index]['journalEntryItem']];

        unset($this->listJournalItemArr[$index]);
        // Re-index the array keys if needed
        $this->listJournalItemArr = array_values($this->listJournalItemArr);

        // Recalculate totals
        $this->recalculateTotals();
       }
    }

    public function updatedDebitAmount()
    {
        if (empty($this->debit_amount)) {
            $this->debit_amount = 0;
        } else {
            $this->credit_amount = 0;
        }
    }

    public function updatedCreditAmount()
    {
        if (empty($this->credit_amount)) {
            $this->credit_amount = 0;
        } else {
            $this->debit_amount = 0;
        }
    }

    public function editJournalItemData($index)
    {
        // Make sure the index is valid and within the array bounds
        if (isset($this->listJournalItemArr[$index])) {
            $this->editingJournalItemData = true;
            $this->account = $this->listJournalItemArr[$index]['account_id'];
            $this->description = $this->listJournalItemArr[$index]['description'];
            $this->debit_amount = $this->listJournalItemArr[$index]['debit_amount'];
            $this->credit_amount = $this->listJournalItemArr[$index]['credit_amount'];
            $this->contact_id = $this->listJournalItemArr[$index]['contact_id'];
            $this->account_name_selected = $this->listJournalItemArr[$index]['account_name'];
            $this->searchAccount = $this->listJournalItemArr[$index]['account_name'];
            $this->searchContact = $this->listJournalItemArr[$index]['contact_name'];
            $this->uniqueIdentifier = $index;
        }
    }

    public function updateSelectedRow($uniqueIdentifier)
    {
        $this->validate([
                'account' => 'required',
                'description' => 'required',
                'debit_amount' => 'required_unless:credit_amount,0',
                'credit_amount' => 'required_unless:debit_amount,0',
                'contact_id' => 'nullable|exists:contacts,id',
            ],
            [
                'account.required' => 'The account field is required.',
                'description.required' => 'The description field is required.',
                'debit_amount.required_unless' => 'The debit amount or credit amount is required.',
                'credit_amount.required_unless' => 'The debit amount or credit amount is required.',
            ]);

            $account_name = Account::find($this->account);
            $account_contact = Contact::find($this->contact_id);

            // Update the data for the selected row
            $this->listJournalItemArr[$uniqueIdentifier]['account_id'] = $this->account;
            $this->listJournalItemArr[$uniqueIdentifier]['account_name'] = $account_name->name;
            $this->listJournalItemArr[$uniqueIdentifier]['description'] = $this->description;
            $this->listJournalItemArr[$uniqueIdentifier]['debit_amount'] = $this->debit_amount;
            $this->listJournalItemArr[$uniqueIdentifier]['credit_amount'] = $this->credit_amount;
            $this->listJournalItemArr[$uniqueIdentifier]['contact_id'] = $this->contact_id;
            $this->listJournalItemArr[$uniqueIdentifier]['contact_name'] =  $account_contact ? $account_contact->company_name : '-';

            // Recalculate totals
            $this->recalculateTotals();

            // Reset form fields or any other necessary actions
            $this->resetFormFields();

            $this->editingJournalItemData = false;
    }

    public function exitUpdateSelectedRow()
    {
        $this->editingJournalItemData = false;
        // Reset form fields or any other necessary actions
        $this->resetFormFields();
    }

    public function saveJournalItemData()
    {
        $this->validate([
                'account' => 'required',
                'description' => 'required',
                'debit_amount' => 'required_unless:credit_amount,0',
                'credit_amount' => 'required_unless:debit_amount,0',
                'contact_id' => 'nullable|exists:contacts,id',
            ],
            [
                'account.required' => 'The account field is required.',
                'description.required' => 'The description field is required.',
                'debit_amount.required_unless' => 'The debit amount or credit amount is required.',
                'credit_amount.required_unless' => 'The debit amount or credit amount is required.',
            ]);

        $account_name = Account::find($this->account);
        $account_contact = Contact::find($this->contact_id);

        array_push($this->listJournalItemArr, ['account_id'=>$this->account, 'account_name' => $account_name->name,
        'description' => $this->description, 'debit_amount' => $this->debit_amount, 'credit_amount' =>
        $this->credit_amount, 'contact_id' => $this->contact_id, 'contact_name' =>
        $account_contact ? $account_contact->company_name : '-', 'journalEntryItem' => null]);

        // Calculate totals
        $this->totalDebit += $this->debit_amount;
        $this->totalCredit += $this->credit_amount;

        // Reset the form fields
        $this->resetFormFields();
    }

    public function resetFormFields()
    {
        $this->account = null;
        $this->description = null;
        $this->contact_id = null;
        $this->debit_amount = 0;
        $this->credit_amount = 0;
        $this->account_name_selected = null;
        $this->searchAccount = null;
        $this->searchContact = null;
    }

    public function render()
    {
        return view('livewire.userview.journal-entry.edit');
    }
}