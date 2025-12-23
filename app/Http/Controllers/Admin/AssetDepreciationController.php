<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetDepreciation;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AssetDepreciationController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('asset_depreciation_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.asset-depreciation.index');
    }

    public function create()
    {
        abort_if(Gate::denies('asset_depreciation_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.asset-depreciation.create');
    }

    public function edit(AssetDepreciation $assetDepreciation)
    {
        abort_if(Gate::denies('asset_depreciation_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.asset-depreciation.edit', compact('assetDepreciation'));
    }

    public function show(AssetDepreciation $assetDepreciation)
    {
        abort_if(Gate::denies('asset_depreciation_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $assetDepreciation->load('asset', 'team');

        return view('admin.asset-depreciation.show', compact('assetDepreciation'));
    }
}
