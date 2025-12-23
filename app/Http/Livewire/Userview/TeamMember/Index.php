<?php

namespace App\Http\Livewire\Userview\TeamMember;

use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class Index extends Component
{
    public $showDeleteModal = false;

    public $deleteUserId, $user_id, $user;

    public function closeModalDelete()
    {
        $this->showDeleteModal = false;
    }

    public function showModal($user_id)
    {
        $this->showDeleteModal = true;
        $this->user_id = $user_id;

        $this->user = User::find($user_id);
    }

    public function deleteUser($user_id)
    {
        User::find($user_id)->forceDelete();

        session()->flash('success', 'User has been deleted!');
        return redirect()->route('user.teams.index');
    }

    public function render()
    {
        $query = User::where('id', '!=', auth()->user()->id)->where('team_id', auth()->user()->team_id)->with(['team']);

        // if($this->search)
        // {
        // $query = $query->where('description', 'LIKE', '%' . $this->search . '%');
        // }

        $teams = $query->paginate(10);

        return view('livewire.userview.team-member.index', compact('query', 'teams'));
    }
}
