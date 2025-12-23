<?php

namespace App\Http\Livewire\Userview\Contact;

use Livewire\Component;
use App\Models\Contact;
use App\Models\Country;

class Create extends Component
{
    public Contact $contact;

    public array $listsForFields = [];

    public $isCountryDropdownOpen = false;

    public $type, $searchCountry, $country_name_selected;

    public function mount(Contact $contact, $type)
    {
        $this->type = $type;
        $this->contact              = $contact;
        $this->contact->type = $type;
        $this->contact->is_active = 'active';
        $this->contact->is_billing  = false;
        $this->contact->is_shipping = false;
        $this->contact->country = 'Malaysia';
        $this->searchCountry = 'Malaysia';
        $this->initListsForFields();
    }

    public function selectedCountry($country_id, $country_name)
    {
        $this->contact->country = $country_name;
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

    protected function initListsForFields(): void
    {
        $this->listsForFields['type']      = $this->contact::TYPE_SELECT;
        $this->listsForFields['is_active'] = $this->contact::IS_ACTIVE_SELECT;
        $this->listsForFields['countries'] = Country::pluck('name', 'id')->toArray();
    }

    protected function rules(): array
    {
        return [
            'contact.company_name' => [
                // 'required',
                'required_unless:type,Employee',
                // 'string',
            ],
            'contact.employee_id' => [
                // 'required_if:type,Employee',
                // 'string',
            ],
            'contact.name' => [
                'required_if:type,Employee',
                'nullable',
                'string',
            ],
            'contact.registration_no' => [
                'string',
                'nullable',
            ],
            'contact.type' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['type'])),
            ],
            'contact.email' => [
                // 'required_if:type,Employee',
                'nullable',
                'email:rfc',
            ],
            'contact.phone_no' => [
                // 'required_if:type,Employee',
                'nullable',
                'string',
            ],
            'contact.address' => [
                'string',
                'nullable',
            ],
            'contact.city' => [
                'string',
                'nullable',
            ],
            'contact.state' => [
                'string',
                'nullable',
            ],
            'contact.postcode' => [
                'nullable',
            ],
            'contact.country' => [
                'string',
                'nullable',
            ],
            'contact.department' => [
                // 'required_if:type,Employee',
                'nullable',
                'string',
            ],
        ];
    }

    protected function messages()
    {
        return [
            'contact.employee_id.required_if' => 'The employee id field is required.',
            'contact.company_name.required_unless' => 'The field is required.',
            'contact.name.required_if' => 'The name field is required.',
            'contact.type.in' => 'The selected type is invalid.',
            'contact.email.email' => 'Please enter a valid email address.',
            'contact.email.required_if' => 'The email field is required.',
            'contact.phone_no.required_if' => 'The phone number field is required.',
            'contact.postcode.integer' => 'Please enter a valid integer for the postcode.',
            'contact.department.required_if' => 'The department field is required.',
        ];
    }

    public function submit()
    {
        $this->validate();
        
        if(!$this->contact->postcode){
            $this->contact->postcode = null;
        }
        $this->contact->save();

        session()->flash('success', 'Contact '.$this->type.' added!');
        return redirect()->route("user.contact.contacts.type", ['type' => $this->type]);
    }

    public function render()
    {
        return view('livewire.userview.contact.create');
    }
}