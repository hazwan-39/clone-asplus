<?php

namespace App\Http\Livewire\User;

use App\Jobs\GenerateAccountDefault;
use App\Jobs\SendWelcomeEmail;
use App\Models\Company;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Livewire\Component;

class Create extends Component
{
    public User $user;

    public Company $company;

    public array $roles = [];

    public string $password = '';

    public function mount(User $user, Company $company)
    {
        $this->user = $user;
        $this->company = $company;
    }

    public function render()
    {
        return view('livewire.user.create');
    }

    public function submit()
    {
        $this->validate();

        $team = Team::create([
            'name' => $this->company->name,
        ]);

        $this->user->password = $this->password;
        $this->user->team_id = $team->id;
        $this->user->save();

        $this->company->save();

        $this->company->update([
            'team_id' => $team->id,
        ]);

        $team->update([
            'owner_id' => $this->user->id,
        ]);

        // 1-admin/2-user
        $this->user->roles()->sync(2);

        // Dispatch the job to send the welcome email
        SendWelcomeEmail::dispatch($this->user);

        // Dispatch the job to generate account default
        GenerateAccountDefault::dispatch($team->id);

        session()->flash('success', 'User successfully added!');
        return redirect()->route('admin.users.index');
    }

    protected function rules(): array
    {
        return [
            'user.name' => [
                'required',
                'string',
            ],
            'user.email' => [
                'required',
                'email:rfc',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
            ],
            'company.name' => [
                'required',
                'string',
            ],
            'company.registration_no' => [
                'required',
                'string',
            ],
            'company.phone_no' => [
                'required',
                'string',
            ],
            'company.website' => [
                'required',
                'string',
            ],
            'company.email' => [
                'required',
                'email:rfc',
            ],
            'company.address' => [
                'required',
                'string',
            ],
            'company.city' => [
                'required',
                'string',
            ],
            'company.state' => [
                'required',
                'string',
            ],
            'company.poscode' => [
                'required',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'company.country' => [
                'required',
                'string',
            ],
        ];
    }

    protected function messages()
    {
        return [
            'user.name.required' => 'The user name field is required.',
            'user.name.string' => 'The user name must be a string.',

            'user.email.email' => 'The user email must be a valid email address according to RFC standards.',
            'user.email.required' => 'The user email field is required.',
            'user.email.unique' => 'The user email has already been taken.',

            'password.string' => 'The password must be a string.',
            'password.required' => 'The password field is required.',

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
        ];
    }
}
