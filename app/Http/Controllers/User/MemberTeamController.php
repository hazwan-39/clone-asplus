<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MemberTeamController extends Controller
{
    public function index()
    {
        // abort_if(Gate::denies('account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $data['fullEmps'] = (int) (auth()->user()->company->latestSubscription && (auth()->user()->company->latestSubscription->package->max_employee <= auth()->user()->company->totalEmployees()));
        return view('userview.team-member.index', $data);
    }

    public function create()
    {
        // abort_if(Gate::denies('account_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.team-member.create');
    }

    public function edit(User $user)
    {
        // abort_if(Gate::denies('account_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.team-member.edit', compact('user'));
    }
}