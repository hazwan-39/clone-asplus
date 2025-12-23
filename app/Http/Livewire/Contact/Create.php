<?php

namespace App\Http\Livewire\Contact;

use App\Models\Contact;
use Livewire\Component;

class Create extends Component
{
    public Contact $contact;

    public array $listsForFields = [];

    public function mount(Contact $contact)
    {
        $this->contact              = $contact;
        $this->contact->is_billing  = false;
        $this->contact->is_shipping = false;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.contact.create');
    }

    public function submit()
    {
        $this->validate();

        $this->contact->save();

        return redirect()->route('admin.contacts.index');
    }

    protected function rules(): array
    {
        return [
            'contact.code' => [
                'nullable',
            ],
            'contact.company_name' => [
                'string',
                'nullable',
            ],
            'contact.name' => [
                'string',
                'nullable',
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
                'email:rfc',
                'nullable',
            ],
            'contact.phone_no' => [
                'string',
                'nullable',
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
            'contact.is_billing' => [
                'boolean',
            ],
            'contact.is_shipping' => [
                'boolean',
            ],
            'contact.remark' => [
                'string',
                'nullable',
            ],
            'contact.is_active' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['is_active'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['type']      = $this->contact::TYPE_SELECT;
        $this->listsForFields['is_active'] = $this->contact::IS_ACTIVE_SELECT;
    }
}
