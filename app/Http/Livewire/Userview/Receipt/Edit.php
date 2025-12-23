<?php

namespace App\Http\Livewire\Userview\Receipt;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Contact;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\Item;
use App\Models\Country;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use App\Jobs\CarryFowardCalculation;
use App\Jobs\GenerateJournalEntryForReceipt;

class Edit extends Component
{
    public array $listsForFields = [];

    public $listProductArr = [];

    public Receipt $receipt;

    public $isOpenDropdown = false, $addUser = false, $showProduct = false, $editingProductData = false, $isCountryDropdownOpen = false, $isContactDropdownOpen = false;

    public $addItemProduct, $item_name, $item_description, $item_price, $item_income_account_id, $item_expense_account_id, $searchProduct, $searchCountry, $country_name_selected, $searchContact;

    public $item, $description, $quantity, $price = 0, $amount = 0, $discount = 0, $account_name, $account_id;

    public $customer_type, $customer_company_name, $customer_company_phone_no, $customer_registration_no, $customer_name, $customer_company_email, $customer_company_state, $customer_company_postcode, $customer_company_city, $customer_company_country, $customer_company_address;

    public $total_amount, $total_price, $total_discount, $payment_account_id, $receipt_number;

    public $listProductItemDeleteArr = [];

    public function mount(Receipt $receipt)
    {
        $this->receipt = $receipt;
        $this->receipt->date = Carbon::parse($this->receipt->date)->format('Y-m-d');
        $this->productItemArr();
        $this->contactReceipt();
        $this->initListsForFields();
    }

    protected function productItemArr(): void
    {
        foreach($this->receipt->receiptItems as $receiptItem){
            array_push($this->listProductArr, [
                'name'=> $receiptItem->product->name,
                'description' => $receiptItem->description,
                'quantity' => $receiptItem->quantity,
                'price' => $receiptItem->price,
                // 'amount' => $receiptItem->total,
                'amount' => $receiptItem->price * $receiptItem->quantity,
                'product_id' => $receiptItem->product_id,
                'account_name' => $receiptItem->account_id ? $receiptItem->account->name : null,
                'account_id' => $receiptItem->account_id ? $receiptItem->account->id : null,
                'discount' => $receiptItem->discount,
                'receipt_id' => $receiptItem->id,
            ]);
        }

        $this->recalculateTotals();
    }

    protected function contactReceipt(): void
    {
        if ($this->receipt->customer_id) {
            $contact = Contact::find($this->receipt->customer_id);
            $this->searchContact = $contact->company_name;
            $this->contact_id = $this->receipt->customer_id;
        }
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

    public function updatedSearchProduct()
    {
        // Retrieve all products
        $productsQuery = Item::query();

        // Add search functionality
        if ($this->searchProduct) {
            $productsQuery->where('name', 'like', '%' . $this->searchProduct . '%');
        }

        $products = $productsQuery->get();

        $this->listsForFields['product'] = $products;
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

        $this->receipt->customer_id = $contact->id;
        $this->searchContact = $this->customer_company_name;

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
        $this->showUserList = false;
        $this->initListsForFields();
    }

    public function addUserReceipt($value)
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

    public function selectedContact($contact_id, $contact_name)
    {
        $this->receipt->customer_id = $contact_id;
        $this->contact_name_selected = $contact_name;
        $this->searchContact = $contact_name;
        $this->isContactDropdownOpen = false;
    }

    public function updatedSearchContact()
    {
        // Retrieve all contact types
        $typesToGroupBy = ['Customer', 'Employee', 'Other'];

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

    public function submit()
    {
        $this->validate();

        $dateTimeFormat = Carbon::createFromFormat('Y-m-d', $this->receipt->date)
                           ->setTime(Carbon::now()->hour, Carbon::now()->minute, Carbon::now()->second);

        $this->receipt->date = $dateTimeFormat;
        $this->receipt->subtotal = $this->total_price;
        $this->receipt->total_amount = $this->total_amount;
        $this->receipt->save();

        foreach ($this->listProductArr as $listProduct) {
            ReceiptItem::updateOrCreate(
                [
                    'id' => $listProduct['receipt_id'],
                    'receipt_id' => $this->receipt->id,
                    'product_id' => $listProduct['product_id'],
                    'description' => $listProduct['description'],
                ],
                [
                    'quantity' => $listProduct['quantity'],
                    'price' => $listProduct['price'],
                    'total' => $listProduct['price'] * $listProduct['quantity'] - $listProduct['discount'],
                    'discount' => $listProduct['discount'],
                    'team_id' => $this->receipt->team_id,
                    'receipt_id' => $this->receipt->id,
                    'account_id' => $listProduct['account_id'],
                ]
            );
        }

        // Delete items that were removed
        ReceiptItem::where('receipt_id', $this->receipt->id)
        ->whereIn('id', collect($this->listProductItemDeleteArr)->pluck('receipt_id'))
        ->delete();

        // Dispatch the job to generate account default
        GenerateJournalEntryForReceipt::dispatch($this->receipt->id, $this->receipt->payment_account_id);

        session()->flash('success', 'Receipt added!');
        return redirect()->route('user.sales.receipts.show', $this->receipt);
    }

    protected function rules(): array
    {
        return [
            'receipt.customer_id' => [
                'required',
                'integer',
                'exists:contacts,id',
            ],
            'receipt.date' => [
                'required',
            ],
            'receipt.description' => [
                'nullable',
            ],
            'receipt.payment_account_id' => [
                'required',
                'numeric',
            ],
            'receipt.remarks' => [
                'string',
                'nullable',
            ],
            'listProductArr' => [
                'required',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'receipt.customer_id.required' => 'The contact is required.',
            'receipt.customer_id.integer' => 'The contact must be an integer.',
            'receipt.customer_id.exists' => 'The selected contact is invalid.',
            'receipt.date.required' => 'The date is required.',
            'receipt.payment_account_id.required' => 'The payment received is required.',
            'listProductArr.required' => 'The item is required.',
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

        $this->listsForFields['payment_account'] = Account::where('type_id', 1)->pluck('name', 'id')->toArray();

        // Retrieve all contact types
        $typesToGroupBy = ['Customer', 'Employee', 'Other'];

        // Initialize an empty array to hold the grouped contacts
        $groupedContacts = [];

        // Retrieve all contacts with team filtering and sort alphabetically
        $contacts = Contact::with(['team'])
            ->where('team_id', auth()->user()->team_id)
            ->orderBy('company_name', 'asc')
            ->get();

        foreach ($typesToGroupBy as $type) {
            $groupedContacts[$type] = [];

            // Loop through the contacts and add them to the appropriate group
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

    public function updateSelectedRow($uniqueIdentifier)
    {
        if (empty($this->discount)) {
            $this->discount = 0;
        }
        
        if (empty($this->quantity)) {
            $this->quantity = 0;
        }

        $this->validate([
            'description' => 'required|string',
            'quantity' => 'required|numeric',
            'price' => 'required|numeric',
            'amount' => 'required|numeric',
            'searchAccount' => 'required',
        ], [
            'description.required' => 'The description field is required.',
            'quantity.required' => 'The quantity field is required.',
            'price.required' => 'The price field is required.',
            'amount.required' => 'The amount field is required.',
            'searchAccount.required' => 'The account field is required.',
        ]);

        // Update the data for the selected row
        $this->listProductArr[$uniqueIdentifier]['description'] = $this->description;
        $this->listProductArr[$uniqueIdentifier]['quantity'] = $this->quantity;
        $this->listProductArr[$uniqueIdentifier]['price'] = $this->price;
        $this->listProductArr[$uniqueIdentifier]['amount'] = $this->amount;
        $this->listProductArr[$uniqueIdentifier]['discount'] = $this->discount;
        $this->listProductArr[$uniqueIdentifier]['account_name'] = $this->searchAccount;
        $this->listProductArr[$uniqueIdentifier]['account_id'] = $this->account;

        // // Reset form fields or any other necessary actions
        $this->reset(['description', 'quantity', 'price', 'amount','account_id',]);

        $this->editingProductData = false;
        $this->recalculateTotals();
    }

    public function addProduct($value)
    {
        $this->editingProductData = false;
        $this->listsForFields['product']   = Item::query()->get();
        $this->showProduct = $value;
    }

    public function selectedProduct($selectedproduct)
    {
        $this->showProduct = false;
        $product  = Item::find($selectedproduct);

        $account_name = Account::with(['team'])->where('admin_name', 'Sales')->first();

        array_push($this->listProductArr,
        [
            'name'=> $product->name,
            'description' => $product->description,
            'quantity' => 1,
            'price' => $product->price,
            'amount' => $product->price,
            'product_id' => $product->id,
            'account_name' => $account_name->name,
            'account_id' => $account_name->id,
            'discount' => 0.00,
            'receipt_id' => null,
        ]);

        $this->recalculateTotals();
    }

    public function editProductData($key)
    {
        $this->showProduct = false;
        if (isset($this->listProductArr[$key])) {
            $this->editingProductData = true;
            $this->editingKey = $key;
            $this->description = $this->listProductArr[$key]['description'];
            $this->quantity = $this->listProductArr[$key]['quantity'];
            $this->price = $this->listProductArr[$key]['price'];
            $this->amount = $this->listProductArr[$key]['amount'];
            $this->account_name = $this->listProductArr[$key]['account_name'];
            $this->discount = $this->listProductArr[$key]['discount'];
            $this->account = $this->listProductArr[$key]['account_id'];
            $this->uniqueIdentifier = $key;
            $this->searchAccount =  $this->listProductArr[$key]['account_name'];
        }
    }

    public function deleteProductData($index)
    {
        if (isset($this->listProductArr[$index])) {
            $this->listProductItemDeleteArr[] = ['receipt_id' => $this->listProductArr[$index]['receipt_id']];

            unset($this->listProductArr[$index]);
            // Re-index the array keys if needed
            $this->listProductArr = array_values($this->listProductArr);

            // Recalculate totals
            $this->recalculateTotals();
        }
    }

    public function updatedQuantity()
    {
        // if (!$this->quantity) {
        //     $this->quantity = 0;
        // }

        if ($this->quantity == 0) {
            $this->amount = $this->quantity * $this->price;
        }

        if ($this->quantity) {
            $this->amount = $this->quantity * $this->price;
        }
    }

    public function updatedPrice()
    {
        if (!$this->price) {
            $this->price = 0;
        }

        if ($this->price == 0) {
            $this->amount = $this->quantity * $this->price;
        }

        if ($this->price) {
             $this->amount = $this->quantity * $this->price;
        }
    }

    public function closeEditProduct()
    {
        $this->editingProductData = false;
    }

    public function recalculateTotals()
    {
        // $this->total_amount = 0;
        // $this->total_discount = 0;

        // foreach ($this->listProductArr as $item) {
        //     $this->total_amount += $item['amount'];
        //     $this->total_discount += $item['discount'];
        // }
        $this->total_amount = 0;
        $this->total_discount = 0;
        $this->total_price = 0;

        foreach ($this->listProductArr as $item) {
            $this->total_price += $item['price'] * $item['quantity'];
            $this->total_discount += $item['discount'];
        }

        $this->total_amount = $this->total_price - $this->total_discount;
    }

    public function render()
    {
        return view('livewire.userview.receipt.edit');
    }
}