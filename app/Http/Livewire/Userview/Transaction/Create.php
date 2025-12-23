<?php

namespace App\Http\Livewire\Userview\Transaction;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Transaction;
use App\Models\Contact;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\AccountCategory;
use App\Models\BankAccount;
use App\Models\Country;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use App\Jobs\CarryFowardCalculation;
use App\Models\RecalculateData;

class Create extends Component
{
    use WithFileUploads;

    public Transaction $transaction;

    public array $mediaToRemove = [];

    public array $listsForFields = [];

    public array $mediaCollections = [];

    public $type, $randomCode, $file;

    public $searchAccount, $account_name_selected, $searchContact, $contact_name_selected, $searchCountry, $country_name_selected;

    public $searchAccountType, $account_type_name_selected, $searchAccountDetail, $account_detail_name_selected, $searchAccountParent, $account_parent_name_selected;

    public $customer_type, $customer_company_name, $customer_company_phone_no, $customer_registration_no, $customer_name, $customer_company_email, $customer_company_state, $customer_company_postcode, $customer_company_city, $customer_company_country, $customer_company_address;

    public $account_type_id, $account_detail_id, $account_name, $account_description, $subaccount, $account_parent_account_id;

    public $isOpenDropdown = false, $isContactDropdownOpen  =false, $isAccountDropdown  =false, $isAccountTypeOpenDropdown = false, $isAccountDetailOpenDropdown = false, $isAccountParentOpenDropdown = false, $isCountryDropdownOpen = false;

    public $accounttype = '', $descriptionAccountType = '';

    public $editcompany = false, $addUser = false, $addAccount = false, $showUserList = false, $editUserList = false, $showProduct = false, $editingProductData = false;

    public function mount(Transaction $transaction, $type)
    {
        $this->transaction = $transaction;
        $this->type = $type;
        $this->searchContact = ''; // Initialize the property to prevent Livewire error
        $this->initListsForFields();
    }

    public function generateRandomCode()
    {
        do {
            // Generate a random 5-digit number
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $this->randomCode = ($this->type == 'income' ? ' MI-' : 'MO-') . $randomNumber;

            // Check if the generated code already exists in the database
            $exists = Transaction::where('code', $this->randomCode)->exists();
        } while ($exists);

        return $this->randomCode;
    }

    public function generateRandomCodeJournalEntry()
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

        $dateTimeFormat = Carbon::createFromFormat('Y-m-d', $this->transaction['date'])
                           ->setTime(Carbon::now()->hour, Carbon::now()->minute, Carbon::now()->second);

        $this->transaction['date'] = $dateTimeFormat;
        $this->transaction['code'] = $this->generateRandomCode();
        $this->transaction['transaction_type'] = $this->type;
        $this->transaction->save();

        if ($this->file)
        {
            $this->transaction->addMedia($this->file)->toMediaCollection('transaction_files');
        }

        // Create a new journal entry
        $journalEntry = JournalEntry::create([
                'code' => $this->generateRandomCodeJournalEntry(),
                'date' => $this->transaction->date,
                'description' => $this->transaction->description,
                'reference_number' => $this->transaction->reference_number, // or some other logic
                'amount' => $this->transaction->amount,
                'remark' => 'Auto-generated from transaction',
                // 'status' => 'posted',
                'contact_id' => $this->transaction->contact_id,
                'team_id' => $this->transaction->team_id,
                'transaction_id' => $this->transaction->id,
            ]);

        // Create a new journal entry item for income
        if ($this->type == 'income') {
            // Create a new journal entry item for income
            // Create a new journal entry item 1st
            JournalEntryItem::create([
                'journal_entry_id' => $journalEntry->id,
                'account_id' => $this->transaction->account_id,
                'description' => $this->transaction->description,
                'debit_amount' => 0,
                'credit_amount' => $this->transaction->amount,
                'team_id' => $this->transaction->team_id,
                'transaction_id' => $this->transaction->id,
            ]);

            // Create a new journal entry item 2nd
            JournalEntryItem::create([
                'journal_entry_id' => $journalEntry->id,
                'account_id' => $this->transaction->payment_account_id,
                'description' => $this->transaction->description,
                'debit_amount' => $this->transaction->amount,
                'credit_amount' => 0,
                'team_id' => $this->transaction->team_id,
                'transaction_id' => $this->transaction->id,
            ]);
        } else {
            // Create a new journal entry item 1st
            JournalEntryItem::create([
                'journal_entry_id' => $journalEntry->id,
                'account_id' => $this->transaction->account_id,
                'description' => $this->transaction->description,
                'debit_amount' => $this->transaction->amount,
                'credit_amount' => 0,
                'team_id' => $this->transaction->team_id,
                'transaction_id' => $this->transaction->id,
            ]);

            // Create a new journal entry item 2nd
            JournalEntryItem::create([
                'journal_entry_id' => $journalEntry->id,
                'account_id' => $this->transaction->payment_account_id,
                'description' => $this->transaction->description,
                'debit_amount' => 0,
                'credit_amount' => $this->transaction->amount,
                'team_id' => $this->transaction->team_id,
                'transaction_id' => $this->transaction->id,
            ]);
        }

        $entryDate = Carbon::parse($this->transaction->date)->format('Y'); // Convert to Carbon instance

        if (Carbon::now()->gt(Carbon::parse($this->transaction->date))) {
            // Run the code if the transaction date is before today
            RecalculateData::updateOrCreate([
                'company_id' => auth()->user()->company_id,
                'status' => 'pending'
            ], [
                'year' => $entryDate
            ]);
        }

        session()->flash('success', 'Transaction added!');
        return redirect()->route("user.transaction.transactions.type", ['type' => $this->type]);
    }

    protected function rules(): array
    {
        return [
            'transaction.date' => [
                'required',
                // 'date_format:' . config('project.date_format'),
            ],
            'transaction.account_id' => [
                'required',
                'integer',
                'exists:accounts,id',
            ],
            'transaction.description' => [
               'required',
               'string',
            ],
            'transaction.amount' => [
                'required',
                'numeric',
            ],
            'transaction.payment_account_id' => [
                'required',
                'integer',
                'exists:accounts,id',
            ],
            'transaction.reference_number' => [
                'string',
                'nullable',
            ],
            'transaction.contact_id' => [
                'integer',
                'exists:contacts,id',
                'nullable',
            ],
            'file' => [
                'nullable',
                'mimes:png,jpg,jpeg,pdf',
                'max:1024',
            ],
        ];
    }

    public function messages()
    {
        return [
            'transaction.date.required' => 'The transaction date is required.',
            'transaction.date.date_format' => 'The transaction date must match the format: ' . config('project.date_format'),
            'transaction.account_id.required' => 'The account is required.',
            'transaction.account_id.integer' => 'The account must be an integer.',
            'transaction.account_id.exists' => 'The selected account does not exist in the database.',
            'transaction.description.required' => 'The transaction description is required.',
            'transaction.description.string' => 'The transaction description must be a string.',
            'transaction.amount.required' => 'The transaction amount is required.',
            'transaction.amount.numeric' => 'The transaction amount must be a numeric value.',
            'transaction.payment_account_id.required' => 'The payment ' . ($this->type == 'income' ? ' received' : 'made') . ' is required.',
            'transaction.payment_account_id.integer' => 'The payment ' . ($this->type == 'income' ? 'received' : 'made') . ' must be an integer.',
            'transaction.payment_account_id.exists' => 'The selected payment ' . ($this->type == 'income' ? 'received' : 'made') . ' does not exist in the database.',
            'transaction.reference_number.string' => 'The reference number must be a string.',
            'transaction.contact_id.integer' => 'The contact ID must be an integer.',
            'transaction.contact_id.exists' => 'The selected contact ID does not exist in the database.',
            'file.mimes' => 'The file upload format must in png, jpg, jpeg or pdf only.',
        ];
    }

    public function selectedCountry($country_id, $country_name)
    {
        $this->country_name_selected = $country_name;
        $this->searchCountry = $country_name;
        $this->isCountryDropdownOpen = false;
    }

    public function updatedSearchCountry()
    {
        $countries = Country::query()
            ->where('name', 'like', '%' . $this->searchCountry . '%')
            ->pluck('name', 'id')
            ->toArray();

        $this->listsForFields['countries'] = $countries;
    }

    public function selectedAccount($account_id, $account_name)
    {
        $this->transaction->account_id = $account_id;
        $this->account_name_selected = $account_name;
        $this->searchAccount = $account_name;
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

        // Retrieve all contact types
        $typesToGroupBy = ['Customer', 'Supplier', 'Employee', 'Other'];

        // Initialize an empty array to hold the grouped contacts
        $groupedContacts = [];

        // Retrieve all contacts with team filtering and sort alphabetically
        $contacts = Contact::with(['team'])
            ->where('team_id', auth()->user()->team_id)
            ->orderBy('company_name', 'asc')
            ->get();

        foreach ($typesToGroupBy as $type) {
            $groupedContacts[$type] = [];

            // Loop through the contacts and add them to the appropriate group in sorted order
            foreach ($contacts as $contact) {
                if ($contact->type == $type) {
                    // Use indexed array structure to preserve order
                    $groupedContacts[$type][] = [
                        'id' => $contact->id,
                        'name' => $contact->company_name
                    ];
                }
            }

            // Sort by name alphabetically (case-insensitive)
            if (!empty($groupedContacts[$type])) {
                usort($groupedContacts[$type], function ($a, $b) {
                    return strcasecmp($a['name'], $b['name']);
                });
            }
        }

        $this->listsForFields['contact'] = $groupedContacts;

        // Retrieve all account types
        $accountTypes = AccountType::all();

        // Initialize an empty array to hold the grouped accounts
        // $groupedAccounts = [][];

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

        $this->listsForFields['payment_account'] = Account::where('type_id', 1)->pluck('name', 'id')->toArray();
        $this->listsForFields['transaction_type'] = $this->transaction::TRANSACTION_TYPE_SELECT;

        $this->listsForFields['account_type']   = AccountType::pluck('name', 'id')->toArray();
        $this->listsForFields['type']           = AccountCategory::pluck('name', 'id')->toArray();
        $this->listsForFields['parent_account'] = Account::pluck('name', 'id')->toArray();
    }

    public function selectedContact($contact_id, $contact_name)
    {
        $this->transaction->contact_id = $contact_id;
        $this->contact_name_selected = $contact_name;
        $this->searchContact = $contact_name;
        $this->isContactDropdownOpen = false;
    }

    public function updatedSearchContact()
    {
        // Retrieve all contact types
        $typesToGroupBy = ['Customer', 'Supplier', 'Employee', 'Other'];

        // Initialize an empty array to hold the grouped contacts
        $groupedContacts = [];

        // Build the query with team filtering
        $contactsQuery = Contact::with(['team'])
            ->where('team_id', auth()->user()->team_id);

        // If search term is provided
        if (!empty($this->searchContact)) {
            $searchTerm = trim($this->searchContact);

            // If it's a single character, search for names starting with that letter
            // Otherwise, use contains search
            if (strlen($searchTerm) == 1) {
                $contactsQuery->where('company_name', 'like', $searchTerm . '%');
            } else {
                $contactsQuery->where('company_name', 'like', '%' . $searchTerm . '%');
            }
        }

        // Get contacts and sort alphabetically
        $contacts = $contactsQuery->orderBy('company_name', 'asc')->get();

        // Group contacts by type - use indexed arrays to preserve order
        foreach ($typesToGroupBy as $type) {
            $groupedContacts[$type] = [];

            // Filter and add contacts of this type in sorted order
            foreach ($contacts as $contact) {
                if ($contact->type == $type) {
                    $groupedContacts[$type][] = [
                        'id' => $contact->id,
                        'name' => $contact->company_name
                    ];
                }
            }

            // Sort by name alphabetically (case-insensitive)
            if (!empty($groupedContacts[$type])) {
                usort($groupedContacts[$type], function ($a, $b) {
                    return strcasecmp($a['name'], $b['name']);
                });
            } else {
                // Remove empty groups
                unset($groupedContacts[$type]);
            }
        }

        $this->listsForFields['contact'] = $groupedContacts;
    }

    public function addUserInvoice($value)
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

    public function saveUserInvoice()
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

        $this->addUser = false;
        $this->showUserList = false;
        $this->transaction->contact_id = $contact->id;
        $this->contact_name_selected = $contact->company_name;
        $this->searchContact = $contact->company_name;
        $this->initListsForFields();

        $this->reset([
            'customer_type',
            'customer_company_name',
            'customer_company_phone_no',
            'customer_registration_no',
            'customer_name',
            'customer_company_email',
            'customer_company_state',
            'customer_company_postcode',
            'customer_company_city',
            'customer_company_country',
            'customer_company_address',
        ]);
    }

    public function addNewAccount($value)
    {
        $this->addAccount = $value;
        $this->isOpenDropdown = false;
    }

    public function selectedAccountType($accounttype_id, $accounttype_name)
    {
        $this->account_type_id = $accounttype_id;
        $this->account_type_selected = $accounttype_name;
        $this->searchAccountType = $accounttype_name;
        $this->isAccountTypeOpenDropdown = false;
        $this->listsForFields['type'] = AccountCategory::where('account_type_id', $accounttype_id)->pluck('name','id')->toArray();
        $this->listsForFields['parent_account'] = Account::where('account_type_id', $accounttype_id)->pluck('name', 'id')->toArray();
    }

    public function updatedSearchAccountType()
    {
        // Retrieve all account types
        $accountTypesQuery = AccountType::query();

        if ($this->searchAccountType) {
            $accountTypesQuery->where('name', 'like', '%' . $this->searchAccountType . '%');
        }

        $this->listsForFields['account_type'] = $accountTypesQuery->pluck('name', 'id')->toArray();
    }

    public function selectedAccountDetail($accountdetail_id, $accountdetail_name)
    {
        $this->account_detail_id = $accountdetail_id;
        $this->account_detail_selected = $accountdetail_name;
        $this->searchAccountDetail = $accountdetail_name;
        $this->isAccountDetailOpenDropdown = false;
    }

    public function updatedSearchAccountDetail()
    {
        // Retrieve all account categories
        $accountCategoriesQuery = AccountCategory::query();

        if ($this->searchAccountDetail) {
            $accountCategoriesQuery->where('name', 'like', '%' . $this->searchAccountDetail . '%');
        }

        if ($this->account_type_id)
        {
            $accountCategoriesQuery->where('account_type_id', $this->account_type_id);
        }

        $this->listsForFields['type'] = $accountCategoriesQuery->pluck('name', 'id')->toArray();
    }

    public function saveAccount()
    {
        $this->validate([
            'account_detail_id' => 'required',
            'account_type_id' => 'required',
            'account_name' => 'required|string',
            'account_description' => 'nullable',
            'account_parent_account_id' => 'required_if:is_subaccount,true',
        ], [
            'account_detail_id.required' => 'The account detail is required.',
            'account_type_id.required' => 'The account type is required.',
            'account_name.required' => 'The account name is required.',
            'account_name.string' => 'The account name must be a string.',
            'account_parent_account_id.required_if' => 'The parent account is required when creating a subaccount.',
        ]);

        $account = Account::create([
            'account_type_id' => $this->account_type_id,
            'type_id' => $this->account_detail_id,
            'name' => $this->account_name,
            'description' => $this->account_description,
            'parent_account_id' => $this->account_parent_account_id,
            'team_id' => auth()->user()->team_id,
        ]);

        if ($this->account_type_id == 1 && $this->account_detail_id == 1) {
            $bankAccount = BankAccount::create([
                'account_holder_name' => $this->account_name,
                'account_id' => $account->id,
                'account_category_id' => $this->account_detail_id,
            ]);

            $account->bank_account_id = $bankAccount->id;
            $account->save();
        }

        $this->createOpeningBalance($account->id);

        $this->addAccount = false;
        $this->transaction->account_id = $account->id;
        $this->account_name_selected = $account->name;
        $this->searchAccount = $account->name;
        $this->isOpenDropdown = false;

        $this->reset([
            'account_type_id',
            'account_detail_id',
            'account_name',
            'account_description',
            'subaccount',
            'account_parent_account_id',
        ]);
    }

    public function createOpeningBalance($account_id)
    {
       $journal = JournalEntry::where('is_openbalance', '1')->with(['contact', 'team'])->first();

       if ($journal)
       {
            $journal_item = JournalEntryItem::where('is_openbalance', '1')->where('account_id', $account_id)->first();

            if (!$journal_item) {
                JournalEntryItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $account_id,
                    'description' => $journal->description,
                    'debit_amount' => 0.00,
                    'credit_amount' => 0.00,
                    'team_id' => auth()->user()->team_id,
                    'is_openbalance' => '1', // Don't use quotes for boolean values
                ]);
            }
       }
    }

    public function selectedAccountParent($accountparent_id, $accountparent_name)
    {
        $this->account_parent_account_id = $accountparent_id;
        $this->account_parent_selected = $accountparent_name;
        $this->searchAccountParent = $accountparent_name;
        $this->isAccountParentOpenDropdown = false;
    }

    public function updatedSearchAccountParent()
    {
        // Retrieve all parent accounts
        $parentAccountsQuery = Account::query();

        if ($this->searchAccountParent) {
            $parentAccountsQuery->where('name', 'like', '%' . $this->searchAccountParent . '%');
        }

        if ($this->account_type_id)
        {
            $parentAccountsQuery->where('account_type_id', $this->account_type_id);
        }

        $this->listsForFields['parent_account'] = $parentAccountsQuery->pluck('name', 'id')->toArray();
    }

    public function render()
    {
        return view('livewire.userview.transaction.create');
    }
}
