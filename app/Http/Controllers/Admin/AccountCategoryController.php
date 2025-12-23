<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountCategory;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AccountCategoryController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('account_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-category.index');
    }

    public function create()
    {
        abort_if(Gate::denies('account_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-category.create');
    }

    public function edit(AccountCategory $accountCategory)
    {
        abort_if(Gate::denies('account_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.account-category.edit', compact('accountCategory'));
    }

    public function show(AccountCategory $accountCategory)
    {
        abort_if(Gate::denies('account_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $accountCategory->load('accountType');

        return view('admin.account-category.show', compact('accountCategory'));
    }
}
