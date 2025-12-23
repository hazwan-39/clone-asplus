<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalEntryItem;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class JournalEntryItemController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('journal_entry_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.journal-entry-item.index');
    }

    public function create()
    {
        abort_if(Gate::denies('journal_entry_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.journal-entry-item.create');
    }

    public function edit(JournalEntryItem $journalEntryItem)
    {
        abort_if(Gate::denies('journal_entry_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.journal-entry-item.edit', compact('journalEntryItem'));
    }

    public function show(JournalEntryItem $journalEntryItem)
    {
        abort_if(Gate::denies('journal_entry_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $journalEntryItem->load('journalEntry', 'account', 'team');

        return view('admin.journal-entry-item.show', compact('journalEntryItem'));
    }
}
