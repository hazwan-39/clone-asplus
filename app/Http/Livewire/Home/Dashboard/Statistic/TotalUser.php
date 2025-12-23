<?php

namespace App\Http\Livewire\Home\Dashboard\Statistic;

use Livewire\Component;
use App\Models\User;

class TotalUser extends Component
{
    public $user;
    public $readyToLoad = false;

    public function loadPosts()
    {
        $this->user = User::whereHas('roles', function ($q) {
                            $q->where('title', 'User');
                        })->count();

        $this->readyToLoad = true;
    }

    public function render()
    {
        return view('livewire.home.dashboard.statistic.total-user');
    }
}
