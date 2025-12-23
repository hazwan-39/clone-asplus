<?php

namespace App\Http\Livewire\CompanyUser;

use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Role;
use App\Models\User;
use Livewire\Component;

class Create extends Component
{
    public CompanyUser $companyUser;

    public array $listsForFields = [];

    public function mount(CompanyUser $companyUser)
    {
        $this->companyUser = $companyUser;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.company-user.create');
    }

    public function submit()
    {
        $this->validate();

        $this->companyUser->save();

        return redirect()->route('admin.company-users.index');
    }

    protected function rules(): array
    {
        return [
            'companyUser.company_id' => [
                'integer',
                'exists:companies,id',
                'nullable',
            ],
            'companyUser.user_id' => [
                'integer',
                'exists:users,id',
                'nullable',
            ],
            'companyUser.role_id' => [
                'integer',
                'exists:roles,id',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['company'] = Company::pluck('name', 'id')->toArray();
        $this->listsForFields['user']    = User::pluck('name', 'id')->toArray();
        $this->listsForFields['role']    = Role::pluck('title', 'id')->toArray();
    }
}
