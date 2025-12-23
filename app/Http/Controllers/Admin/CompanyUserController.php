<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyUser;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CompanyUserController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('company_user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.company-user.index');
    }

    public function create()
    {
        abort_if(Gate::denies('company_user_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.company-user.create');
    }

    public function edit(CompanyUser $companyUser)
    {
        abort_if(Gate::denies('company_user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.company-user.edit', compact('companyUser'));
    }

    public function show(CompanyUser $companyUser)
    {
        abort_if(Gate::denies('company_user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $companyUser->load('company', 'user', 'role', 'team');

        return view('admin.company-user.show', compact('companyUser'));
    }
}
