<?php

namespace App\Http\Livewire\Userview\Profile;

use Livewire\Component;
use Hash;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UpdatePassword extends Component
{
     use AuthorizesRequests;

    public $state = [];

    protected $validationAttributes = [
        'state.current_password' => 'current password',
        'state.password'         => 'new password',
    ];

    public function mount()
    {
        $this->resetState();
    }

    public function updatePassword()
    {
        
        $this->authorize('auth_profile_edit');

        $this->resetErrorBag();

        $this->validate();

        auth()->user()->update([
            'password' => Hash::make($this->state['password']),
        ]);

        $this->resetState();

        session()->flash('success', 'Password successfully change!');
        return redirect()->route('profile.show');
    }

    protected function rules()
    {
        return [
            'state.current_password' => ['required', 'current_password'],
            'state.password'         => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    protected function resetState()
    {
        $this->state = [
            'current_password'      => '',
            'password'              => '',
            'password_confirmation' => '',
        ];
    }

    public function render()
    {
        return view('livewire.userview.profile.update-password');
    }
}
