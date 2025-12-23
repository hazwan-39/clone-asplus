<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseBill;

use App\Models\AccountType;
use App\Models\Contact;
use App\Models\Item;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Company;
use App\Models\Country;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use App\Jobs\GenerateJournalEntryForPurchaseBill;
use App\Models\Account;
use App\Models\PurchaseBill;
use App\Models\PurchaseBillItem;
use Illuminate\Support\Str;

class Edit extends Component
{
    use WithFileUploads;

    public PurchaseBill $purchaseBill;

    public array $listsForFields = [];

    public $listProductArr = [];

    public $isOpenDropdown = false, $editcompany = false, $addUser = false, $showUserList = false, $editUserList = false, $showProduct = false, $editingProductData = false, $isCountryDropdownOpen = false;

    public $item, $description, $quantity, $price = 0, $amount = 0, $total_amount, $file;

    public $editingKey, $searchContact, $searchProduct, $searchCountry, $country_name_selected;

    public $company_name, $company_phone_no, $company_email, $company_state, $company_poscode, $company_city, $company_country, $company_address, $company_website;

    public $customer_type, $customer_company_name, $customer_company_phone_no, $customer_registration_no, $customer_name, $customer_company_email, $customer_company_state, $customer_company_postcode, $customer_company_city, $customer_company_country, $customer_company_address;

    public $contact_id, $contact_name, $contact_email, $contact_phone_no, $contact_company_name, $contact_address, $contact_state, $contact_postcode, $contact_city, $contact_country;

    public $account, $searchAccount, $account_name_selected;

    public $discount = 0.00, $total_discount, $total_price;

    public $addItemProduct, $item_name, $item_description, $item_price, $item_income_account_id, $item_expense_account_id;

    public $sellthis = false, $buythis = false;

    public $listProductItemDeleteArr = [];

    public function mount(PurchaseBill $purchaseBill)
    {
        $this->purchaseBill = $purchaseBill;
        $this->purchaseBill->order_date = Carbon::parse($this->purchaseBill['order_date'])->format('Y-m-d');
        $this->purchaseBill->expected_delivery_date = Carbon::parse($this->purchaseBill['expected_delivery_date'])->format('Y-m-d');
        $this->productItemArr();
        $this->contactPurchaseOrder();
        $this->initListsForFields();
    }

    protected function productItemArr(): void
    {
        foreach($this->purchaseBill->purchaseBillItems as $purchaseBillItem){
            array_push($this->listProductArr, [
                'name'=> $purchaseBillItem->product->name,
                'description' => $purchaseBillItem->description,
                'quantity' => $purchaseBillItem->quantity,
                'price' => $purchaseBillItem->price_per_unit,
                'amount' => $purchaseBillItem->price_per_unit * $purchaseBillItem->quantity,
                'discount' => $purchaseBillItem->discount,
                'product_id' => $purchaseBillItem->product_id,
                'account_name' => $purchaseBillItem->account_id ? $purchaseBillItem->account->name : null,
                'account_id' => $purchaseBillItem->account_id ? $purchaseBillItem->account->id : null,
                'item_id' => $purchaseBillItem->id,
            ]);

            // Calculate totals
            $this->total_amount += $purchaseBillItem->total;
        }
    }

    protected function contactPurchaseOrder(): void
    {
        if ($this->purchaseBill->supplier_id) {
            $contact = Contact::find($this->purchaseBill->supplier_id);

            $this->contact_name = $contact->name;
            $this->contact_email = $contact->email;
            $this->contact_company_name = $contact->company_name;
            $this->contact_address =  $contact->address;
            $this->contact_city = $contact->city;
            $this->contact_state =  $contact->state;
            $this->contact_postcode =  $contact->postcode;
            $this->contact_country =  $contact->country;
            $this->contact_phone_no =  $contact->phone_no;

            $this->contact_id = $this->purchaseBill->supplier_id;
        }
    }

    public function updatedFile()
    {
        $this->validate([
            'file' => [
                'required',
                'image',  // Ensure the file is an image
                'mimes:jpeg,png,jpg,gif,svg',  // Allow specific image MIME types
                'max:1024',  // Set a maximum file size limit (adjust as needed)
            ],
        ], [
            'file.required' => 'The file is required.',
            'file.image' => 'The file must be an image.',
            'file.mimes' => 'The file must be of type: jpeg, png, jpg, gif, svg.',
            'file.max' => 'The file may not be greater than 1 mb.',
        ]);

        $company = Company::find(auth()->user()->company_id);

        if ($company->logo)
        {
            // Delete existing logo
            $existingLogo = $company->getFirstMedia('company_logo');

            if ($existingLogo) {
                $existingLogo->delete();
            }
        }

        if ($this->file)
        {
            $company->addMedia($this->file)->toMediaCollection('company_logo');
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

    public function updatedSearchContact()
    {
        // Retrieve all contact types (assuming you have a ContactType model)
        $typesToGroupBy = ['Supplier', 'Other'];

        // Initialize an empty array to hold the grouped contacts
        $groupedContacts = [];

        // Retrieve all contacts
        $contactsQuery = Contact::with(['team']);

        // Add search functionality
        if ($this->searchContact) {
            $contactsQuery->where('company_name', 'like', '%' . $this->searchContact . '%');
        }

        $contacts = $contactsQuery->get();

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

    public function updatedSearchProduct()
    {
        // Retrieve all products
        $productsQuery = Item::query()->where('buy_this', 1);

        // Add search functionality
        if ($this->searchProduct) {
            $productsQuery->where('name', 'like', '%' . $this->searchProduct . '%');
        }

        $products = $productsQuery->get();

        $this->listsForFields['product'] = $products;
    }

    public function showPreview()
    {
        $this->validate([
            'contact_id' => [
                'required',
                'integer',
                'exists:contacts,id',
            ],
            'purchaseBill.order_date' => [
                'required',
            ],
            'purchaseBill.expected_delivery_date' => [
                'required',
                'after_or_equal:purchaseBill.order_date',
            ],
        ], [
            'contact_id.required' => 'The customer is required.',
            'purchaseBill.order_date.required' => 'The order date is required.',
            'purchaseBill.expected_delivery_date.required' => 'The expected delivery date is required.',
            'purchaseBill.expected_delivery_date.after_or_equal' => 'The expected delivery date must be after or equal to the order date.',
        ]);

        $dateIssue = Carbon::parse($this->purchaseBill->order_date)
        ->setTime(Carbon::now()->hour, Carbon::now()->minute, Carbon::now()->second);

        $this->purchaseBill->order_date = $dateIssue;
        $this->purchaseBill->total_amount = $this->total_amount;
        $this->purchaseBill->supplier_id = $this->contact_id;
        $this->purchaseBill->save();

        if($this->listProductArr) {
            foreach ($this->listProductArr as $listProduct) {
                PurchaseBillItem::updateOrCreate(
                    [
                        'purchase_bill_id' => $this->purchaseBill->id,
                        'product_id' => $listProduct['product_id'],
                        'description' => $listProduct['description'],
                    ],
                    [
                        'quantity' => $listProduct['quantity'],
                        'price_per_unit' => $listProduct['price'],
                        'total' => $listProduct['price'] * $listProduct['quantity'] - $listProduct['discount'],
                        'team_id' => $this->purchaseBill->team_id,
                        'purchase_bill_id' => $this->purchaseBill->id,
                        'account_id' => $listProduct['account_id'],
                        'discount' => $listProduct['discount'],
                    ]
                );
            }

            // Delete items that were removed
            PurchaseBillItem::where('purchase_bill_id', $this->purchaseBill->id)
                ->whereIn('id', collect($this->listProductItemDeleteArr)->pluck('item_id'))
                ->delete();
        }

        $entryDate = Carbon::parse($this->purchaseBill->expected_delivery_date)->format('Y'); // Convert to Carbon instance
        $currentYear = Carbon::now()->format('Y');

        if ($currentYear > $entryDate) {
            $this->invoice->status = 'overdue';
            $this->invoice->save();

            GenerateJournalEntryForPurchaseBill::dispatch($this->invoice->id);
        }

        return redirect()->route('user.purchases.purchase-bills.show', $this->purchaseBill);
    }

    public function submit()
    {
        $this->validate();

        $dateIssue = Carbon::parse($this->purchaseBill->order_date)
            ->setTime(Carbon::now()->hour, Carbon::now()->minute, Carbon::now()->second);

        $this->purchaseBill->order_date = $dateIssue;
        $this->purchaseBill->total_amount = $this->total_amount;
        $this->purchaseBill->supplier_id = $this->contact_id;
        $this->purchaseBill->save();

        if($this->listProductArr) {
            foreach ($this->listProductArr as $listProduct) {
                PurchaseBillItem::updateOrCreate(
                    [
                        'purchase_bill_id' => $this->purchaseBill->id,
                        'product_id' => $listProduct['product_id'],
                        'description' => $listProduct['description'],
                    ],
                    [
                        'quantity' => $listProduct['quantity'],
                        'price_per_unit' => $listProduct['price'],
                        'total' => $listProduct['price'] * $listProduct['quantity'] - $listProduct['discount'],
                        'team_id' => $this->purchaseBill->team_id,
                        'purchase_bill_id' => $this->purchaseBill->id,
                        'account_id' => $listProduct['account_id'],
                        'discount' => $listProduct['discount'],
                    ]
                );
            }

            // Delete items that were removed
            PurchaseBillItem::where('purchase_bill_id', $this->purchaseBill->id)
                ->whereIn('id', collect($this->listProductItemDeleteArr)->pluck('item_id'))
                ->delete();
        }

        $entryDate = Carbon::parse($this->purchaseBill->expected_delivery_date)->format('Y'); // Convert to Carbon instance
        $currentYear = Carbon::now()->format('Y');

        if ($currentYear > $entryDate) {
            $this->purchaseBill->status = 'overdue';
            $this->purchaseBill->save();

            GenerateJournalEntryForPurchaseBill::dispatch($this->purchaseBill->id);
        }

        if ($this->purchaseBill->status !== 'draft') {
            GenerateJournalEntryForPurchaseBill::dispatch($this->purchaseBill->id);
        }

        session()->flash('success', 'Bill updated!');
        return redirect()->route('user.purchases.purchase-bills.show', $this->purchaseBill);
    }

    protected function rules(): array
    {
        return [
            'contact_id' => [
                'integer',
                'exists:contacts,id',
                'required',
            ],
            'purchaseBill.order_date' => [
                'required',
            ],
            'purchaseBill.expected_delivery_date' => [
                'required',
                'after_or_equal:purchaseBill.order_date',
            ],
            'total_amount' => [
                'numeric',
                'required',
            ],
            'purchaseBill.notes' => [
                'nullable',
            ],
            'purchaseBill.terms' => [
                'nullable',
            ],
            'listProductArr' => [
                'required',
            ],
        ];
    }

    public function messages()
    {
        return [
            'contact_id.integer' => 'Supplier must be an integer.',
            'contact_id.exists' => 'Selected supplier does not exist.',
            'contact_id.required' => 'Supplier is required.',
            'purchaseBill.order_date.required' => 'Order date is required.',
            'purchaseBill.expected_delivery_date.required' => 'Expected delivery date is required.',
            'purchaseBill.expected_delivery_date.after_or_equal' => 'Expected delivery date must be after or equal to order date.',
            'total_amount.numeric' => 'Total amount must be numeric.',
            'total_amount.required' => 'Total amount is required.',
            'purchaseBill.notes.nullable' => 'Notes must be nullable.',
            'purchaseBill.terms.nullable' => 'Terms must be nullable.',
            'listProductArr.required' => 'The item is required.',
        ];
    }

    public function editCompany($value)
    {
        $this->editcompany = $value;
        $this->editUserList = false;
        $this->showUserList = false;
        $this->showProduct = false;
        $company = Company::find(auth()->user()->company_id);

        $this->company_name = $company->name;
        $this->company_phone_no = $company->phone_no;
        $this->company_state = $company->state;
        $this->company_poscode = $company->poscode;
        $this->company_city = $company->city;
        $this->searchCountry = $company->country;
        $this->company_address = $company->address;
        $this->company_website = $company->website;
        $this->company_email = $company->email;
    }

    public function updateCompany()
    {
        Company::find(auth()->user()->company_id)->update([
            'name' => $this->company_name,
            'phone_no' => $this->company_phone_no,
            'state' => $this->company_state,
            'poscode' => $this->company_poscode,
            'city' => $this->company_city,
            'country' => $this->searchCountry,
            'address' => $this->company_address,
            'website' => $this->company_website,
            'email' => $this->company_email,
        ]);

        $this->editcompany = false;
    }

    public function addUserPurchaseBill($value)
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

    public function saveUserPurchaseBill()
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

        $this->contact_name =$this->customer_name;
        $this->contact_email = $this->customer_company_email;
        $this->contact_company_name = $this->customer_company_name;
        $this->contact_address = $this->customer_company_name;
        $this->contact_city = $this->customer_company_city;
        $this->contact_state = $this->customer_company_state;
        $this->contact_postcode = $this->customer_company_postcode;
        $this->contact_country = $this->searchCountry;
        $this->contact_phone_no = $this->customer_company_phone_no;
        $this->contact_id = $contact->id;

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

    public function showUserList($value)
    {
        $this->showUserList = $value;
        $this->showProduct = false;
    }

    public function editUserList($value)
    {
        $this->editUserList = $value;
        $this->showUserList = false;
        $this->showProduct = false;

        $contact = Contact::find($this->contact_id);

        $this->customer_company_name = $contact->company_name;
        $this->customer_name = $contact->name;
        $this->customer_registration_no = $contact->registration_no;
        $this->customer_type = $contact->type;
        $this->customer_company_email = $contact->email;
        $this->customer_company_phone_no = $contact->phone_no;
        $this->customer_company_address = $contact->address;
        $this->customer_company_city = $contact->city;
        $this->customer_company_state = $contact->state;
        $this->customer_company_postcode = $contact->postcode;
        $this->searchCountry = $contact->country;
    }

    public function updateUserPurchaseBill()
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

        Contact::find($this->contact_id)->update([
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

        $this->contact_name =$this->customer_name;
        $this->contact_email = $this->customer_company_email;
        $this->contact_company_name = $this->customer_company_name;
        $this->contact_address = $this->customer_company_address;
        $this->contact_city = $this->customer_company_city;
        $this->contact_state = $this->customer_company_state;
        $this->contact_postcode = $this->customer_company_postcode;
        $this->contact_country = $this->searchCountry;
        $this->contact_phone_no = $this->customer_company_phone_no;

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

        $this->editUserList = false;
        $this->initListsForFields();
    }

    public function selectedUser($value)
    {
        $this->purchaseBill['supplier_id'] = $this->contact_id;
        $this->contact_id = $value;
        $this->showUserList = false;

        $contact = Contact::find($this->contact_id);

        $this->contact_name = $contact->name;
        $this->contact_email = $contact->email;
        $this->contact_company_name = $contact->company_name;
        $this->contact_address =  $contact->address;
        $this->contact_city = $contact->city;
        $this->contact_state =  $contact->state;
        $this->contact_postcode =  $contact->postcode;
        $this->contact_country =  $contact->country;
        $this->contact_phone_no =  $contact->phone_no;

    }

    public function addProduct($value)
    {
        $this->editUserList = false;
        $this->showUserList = false;
        $this->editingProductData = false;
        $this->listsForFields['product']   = Item::query()->where('buy_this', 1)->get();
        $this->showProduct = $value;
    }

    public function closeEditProduct()
    {
        $this->editingProductData = false;
    }

    public function selectedProduct($selectedproduct)
    {
        $this->showProduct = false;
        $product  = Item::find($selectedproduct);

        $account_name = Account::with(['team'])->where('admin_name', 'General Expenses')->first();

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
            'item_id' => null,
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

        // dd($this->listProductArr[$uniqueIdentifier]);

        // // Reset form fields or any other necessary actions
        $this->reset(['description', 'quantity', 'price', 'amount','account']);

        $this->editingProductData = false;
        $this->recalculateTotals();
    }

    public function recalculateTotals()
    {
        $this->total_amount = 0;
        $this->total_discount = 0;
        $this->total_price = 0;

        foreach ($this->listProductArr as $item) {
            $this->total_price += $item['price'] * $item['quantity'];
            $this->total_discount += $item['discount'];
        }

        $this->total_amount = $this->total_price - $this->total_discount;
    }

    public function deleteProductData($index)
    {
        if (isset($this->listProductArr[$index])) {
            // Assuming $this->listProductArr[$index]['item_id'] is the item_id value
            $this->listProductItemDeleteArr[] = ['item_id' => $this->listProductArr[$index]['item_id']];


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

    public function selectedAccount($account_id, $account_name)
    {
        $this->searchAccount = $account_name;
        $this->account = $account_id;
        $this->isOpenDropdown = false;
    }

    public function addItem($value)
    {
        $this->showProduct = false;
        $this->addItemProduct = $value;

        $this->listsForFields['income_account']  = Account::with(['accountType', 'type', 'parentAccount', 'team'])->where('account_type_id', 6)->pluck('name', 'id')->toArray();
        $this->listsForFields['expense_account'] = Account::with(['accountType', 'type', 'parentAccount', 'team'])->whereIn('account_type_id', [8,9])->orderBy('account_type_id')->pluck('name', 'id')->toArray();

        $this->reset([
            'item_name',
            'item_price',
            'item_description',
            'item_income_account_id',
            'item_expense_account_id',
        ]);
    }

    public function saveProductItem()
    {
        $rules = [
            'item_name' => 'required|string',
            'item_price' => 'required|numeric',
            'item_description' => 'required|string',
        ];

        if ($this->sellthis) {
            $rules['item_income_account_id'] = [
                'required',
                'integer',
                'exists:accounts,id',
            ];
        }

        if ($this->buythis) {
            $rules['item_expense_account_id'] = [
                'required',
                'integer',
                'exists:accounts,id',
            ];
        }

        $this->validate($rules, [
            'item_name.required' => 'The item name is required.',
            'item_name.string' => 'The item name must be a string.',

            'item_description.required' => 'The item description is required.',
            'item_description.string' => 'The item description must be a string.',

            'item_price.required' => 'The item price is required.',
            'item_price.numeric' => 'The item price must be a number.',

            'item_income_account_id.required' => 'The income account is required.',
            'item_income_account_id.integer' => 'The income account must be an integer.',
            'item_income_account_id.exists' => 'The selected income account does not exist.',

            'item_expense_account_id.required' => 'The expense account is required.',
            'item_expense_account_id.integer' => 'The expense account must be an integer.',
            'item_expense_account_id.exists' => 'The selected expense account does not exist.',
        ]);

        $item = Item::create([
            'name' => $this->item_name,
            'price' => $this->item_price,
            'description' => $this->item_description,
        ]);

        if ($this->sellthis == false)
        {
            $item->sell_this = 0;
            $item->income_account_id = null;
        } else {
            $item->income_account_id = $this->item_income_account_id;
            $item->sell_this = 1;
        }

        if ($this->buythis == false)
        {
            $item->buy_this = 0;
            $item->expense_account_id = null;
        } else {
            $item->expense_account_id = $this->item_expense_account_id;
            $item->buy_this = 1;
        }

        $item->save();

        $account_name = Account::with(['team'])->where('admin_name', 'General Expenses')->first();

        array_push($this->listProductArr,
        [
            'name'=> $item->name,
            'description' => $item->description,
            'quantity' => 1,
            'price' => $item->price,
            'amount' => $item->price,
            'product_id' => $item->id,
            'account_name' => $account_name->name,
            'account_id' => $account_name->id,
            'discount' => 0.00,
            'item_id' => null,
        ]);

        $this->recalculateTotals();

        $this->reset([
            'item_name',
            'item_price',
            'item_description',
            'item_income_account_id',
            'item_expense_account_id',
            'sellthis',
            'buythis',
        ]);

        $this->initListsForFields();
        $this->addItemProduct = false;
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
    }

    public function render()
    {
        return view('livewire.userview.purchase.purchase-bill.edit');
    }
}