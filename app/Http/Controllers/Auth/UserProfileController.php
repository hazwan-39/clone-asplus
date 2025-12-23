<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function show(Request $request)
    {
        $this->authorize('auth_profile_edit');

        if (auth()->user()->is_user) {
            return view('userview.profile.show');
        }
        return view('profile.show');
    }
}
