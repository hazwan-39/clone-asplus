<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalEntry;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class JournalEntryController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('journal_entry_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.journal-entry.index');
    }

    public function create()
    {
        abort_if(Gate::denies('journal_entry_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.journal-entry.create');
    }

    public function edit(JournalEntry $journalEntry)
    {
        abort_if(Gate::denies('journal_entry_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.journal-entry.edit', compact('journalEntry'));
    }

    public function show(JournalEntry $journalEntry)
    {
        abort_if(Gate::denies('journal_entry_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $journalEntry->load('contact', 'team');

        return view('admin.journal-entry.show', compact('journalEntry'));
    }

    public function storeMedia(Request $request)
    {
        abort_if(Gate::none(['journal_entry_create', 'journal_entry_edit']), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->has('size')) {
            $this->validate($request, [
                'file' => 'max:' . $request->input('size') * 1024,
            ]);
        }

        $model                     = new JournalEntry();
        $model->id                 = $request->input('model_id', 0);
        $model->exists             = true;
        $media                     = $model->addMediaFromRequest('file')->toMediaCollection($request->input('collection_name'));
        $media->wasRecentlyCreated = true;

        return response()->json(compact('media'), Response::HTTP_CREATED);
    }
}
