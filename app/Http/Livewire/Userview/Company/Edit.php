<?php

namespace App\Http\Livewire\Userview\Company;

use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use Livewire\Component;
use App\Models\Company;
use App\Models\Country;
use App\Models\Industry;
use Carbon\Carbon;

class Edit extends Component
{
    public Company $company;

    public array $listsForFields = [];

    public $searchCountry;

    public $industry_id, $industry_name, $financial_end;

    public $isCountryDropdownOpen = false;

    public function mount(Company $company)
    {
        $company = Company::find(auth()->user()->company_id);
        $this->company = $company;
        $this->searchCountry = $this->company->country;
        $this->industry_id = $this->company->industry_id !== null ? $this->company->industry_id : 'Others';
        $this->industry_name = $this->industry_id == 'Others' ? $this->company->industry_name : '';
        $this->financial_end = $this->company->financial_end;
        $this->initListsForFields();
    }

    public function updatedIndustryId()
    {
        if ($this->industry_id != 'Others'){
            $this->industry_id = $this->industry_id;
        }
    }

    public function selectedCountry($country_id, $country_name)
    {
        $this->company->country = $country_name;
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
        $this->listsForFields['countries'] = Country::pluck('name', 'id')->toArray();
        $this->listsForFields['industries'] = Industry::pluck('name', 'id')->toArray();

        $this->listsForFields['monthly'] = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];
    }

    public function submit()
    {
        $this->validate();

        if($this->industry_id == 'Others'){
            $this->company->industry_id = null;
            $this->company->industry_name = $this->industry_name;
        } else {
            $this->company->industry_id = $this->industry_id;
            $this->company->industry_name = '';
        }

        $originalFinancialEnd = $this->company->financial_end;
        $this->company->financial_end = $this->financial_end;
        $carbonMonth = Carbon::createFromFormat('F', $this->financial_end);
        $this->company->financial_start = $carbonMonth->addMonths(13)->format('F');

        $this->company->save();

        // if ($originalFinancialEnd !== $this->company->financial_end) {
            RecalculateDataOlder::dispatch(auth()->user()->company_id)->onQueue('processing');
            RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id)->onQueue('processing');
            RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id)->onQueue('processing');
        // }


        session()->flash('success', 'Company profile successfully updated!');
        return redirect()->route('user.companies.edit', encrypt($this->company->team_id));
    }

    protected function rules(): array
    {
        return [
            'company.name' => [
                'required',
                'string',
            ],
            'company.registration_no' => [
                // 'required',
                'nullable',
            ],
            'company.phone_no' => [
                // 'required',
                'nullable',
            ],
            'company.website' => [
                // 'required',
                'nullable',
            ],
            'company.email' => [
                'nullable',
                'email:rfc',
            ],
            'company.address' => [
                'nullable',
                'string',
            ],
            'company.city' => [
                'nullable',
                'string',
            ],
            'company.state' => [
                'nullable',
                'string',
            ],
            'company.poscode' => [
                'nullable',
                // 'integer',
            ],
            'company.country' => [
                'nullable',
                'string',
            ],
            'industry_id' => ['required'],
            'industry_name' => ['required_if:industry_id,Others'],
        ];
    }

    public function messages()
    {
        return [
            'company.name.required' => 'The company name is required.',
            'company.name.string' => 'The company name must be a string.',
            'company.registration_no.required' => 'The registration number is required.',
            'company.registration_no.string' => 'The registration number must be a string.',
            'company.phone_no.required' => 'The phone number is required.',
            'company.phone_no.string' => 'The phone number must be a string.',
            'company.website.required' => 'The website is required.',
            'company.website.string' => 'The website must be a string.',
            'company.email.required' => 'The email address is required.',
            'company.email.email' => 'The email address must be a valid email address.',
            'company.address.required' => 'The address is required.',
            'company.address.string' => 'The address must be a string.',
            'company.city.required' => 'The city is required.',
            'company.city.string' => 'The city must be a string.',
            'company.state.required' => 'The state is required.',
            'company.state.string' => 'The state must be a string.',
            'company.poscode.required' => 'The postal code is required.',
            'company.poscode.integer' => 'The postal code must be an integer.',
            'company.poscode.min' => 'The postal code must be within the valid range.',
            'company.poscode.max' => 'The postal code must be within the valid range.',
            'company.country.required' => 'The country is required.',
            'company.country.string' => 'The country must be a string.',
            'industry_id.required'   => 'Please select an industry.',
            'industry_name.required_if'   => 'The other industry is required when industry is Others.',
        ];
    }

    public function render()
    {
        return view('livewire.userview.company.edit');
    }
}