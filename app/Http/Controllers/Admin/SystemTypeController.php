<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemType;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SystemTypeController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('system_type_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.system-type.index');
    }

    public function create()
    {
        abort_if(Gate::denies('system_type_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.system-type.create');
    }

    public function edit(SystemType $systemType)
    {
        abort_if(Gate::denies('system_type_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.system-type.edit', compact('systemType'));
    }

    public function show(SystemType $systemType)
    {
        abort_if(Gate::denies('system_type_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $systemType->load('team');

        return view('admin.system-type.show', compact('systemType'));
    }
}
