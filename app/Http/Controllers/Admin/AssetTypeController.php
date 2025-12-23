<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetType;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AssetTypeController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('asset_type_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.asset-type.index');
    }

    public function create()
    {
        abort_if(Gate::denies('asset_type_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.asset-type.create');
    }

    public function edit(AssetType $assetType)
    {
        abort_if(Gate::denies('asset_type_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.asset-type.edit', compact('assetType'));
    }

    public function show(AssetType $assetType)
    {
        abort_if(Gate::denies('asset_type_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $assetType->load('team');

        return view('admin.asset-type.show', compact('assetType'));
    }
}
