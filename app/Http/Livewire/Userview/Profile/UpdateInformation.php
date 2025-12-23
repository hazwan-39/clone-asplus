<?php

namespace App\Http\Livewire\Userview\Profile;

use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UpdateInformation extends Component
{
    use AuthorizesRequests;

    public $state = [];

    protected $validationAttributes = [
        'state.name'  => 'name',
        'state.email' => 'email',
    ];

    public function mount()
    {
        $this->state = auth()->user()->withoutRelations()->toArray();
    }

    public function updateProfileInformation()
    {
        $this->authorize('auth_profile_edit');

        $this->resetErrorBag();

        $validatedData = $this->validate();

        auth()->user()->update($validatedData['state']);

        session()->flash('success', 'Profile successfully updated!');
        return redirect()->route('profile.show');
    }

    protected function rules()
    {
        return [
            'state.name'  => ['required', 'string', 'max:255'],
            'state.email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email,' . auth()->id(),
            ],
        ];
    }

    public function render()
    {
        return view('livewire.userview.profile.update-information');
    }
}
