<?php

namespace App\Http\Livewire\Userview\TeamMember;

use App\Jobs\SendWelcomeTeamMemberEmail;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;

class Create extends Component
{
    public User $user;
    public array $roles = [];

    public string $password = '';

    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function submit()
    {
        $this->validate();

        $this->password = Str::random(10);

        // dd($this->password);

        $this->user->password = $this->password;
        $this->user->team_id = auth()->user()->team_id;
        $this->user->company_id = auth()->user()->company_id;
        $this->user->save();

        // 1-admin/2-user
        $this->user->roles()->sync(2);

        // Dispatch the job to send the welcome email
        SendWelcomeTeamMemberEmail::dispatch($this->user, $this->password);

        session()->flash('success', 'User successfully added!');
        return redirect()->route('user.teams.index');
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
            // 'password' => [
            //     'required',
            //     'string',
            // ],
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

            // 'password.string' => 'The password must be a string.',
            // 'password.required' => 'The password field is required.',
        ];
    }

    public function render()
    {
        return view('livewire.userview.team-member.create');
    }
}
