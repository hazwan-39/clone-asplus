<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Team;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CompanyController extends Controller
{
    public function create()
    {
        abort_if(Gate::denies('company_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.company.create');
    }

    // public function edit(Company $company)
    public function edit($team)
    {
        // abort_if(Gate::denies('company_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $company = Company::where('team_id', decrypt($team))->first();

        return view('userview.company.edit', compact('company'));
    }

    public function show(Company $company)
    {
        abort_if(Gate::denies('company_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $company->load('team');

        return view('userview.company.show', compact('company'));
    }

    public function notificationIndex()
    {
        // abort_if(Gate::denies('company_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.notification.index');
    }

    public function notificationView()
    {
        // abort_if(Gate::denies('company_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('userview.notification.view');
    }

    public function editPrefix($team)
    {
        // abort_if(Gate::denies('company_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $company = Company::where('team_id', decrypt($team))->first();

        return view('userview.company.edit-prefix', compact('company'));
    }
}
