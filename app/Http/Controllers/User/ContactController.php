<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use Symfony\Component\HttpKernel\Exception\HttpException;

class ContactController extends Controller
{
    public function index($type)
    {
        abort_if(Gate::denies('contact_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (!in_array($type, ['Customer', 'Supplier', 'Employee', 'Other'])) {
            throw new HttpException(Response::HTTP_FORBIDDEN, '403 Forbidden');
            // abort(403);
        }

        return view('userview.contact.index', compact('type'));
    }

    public function create($type)
    {
        abort_if(Gate::denies('contact_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (!in_array($type, ['Customer', 'Supplier', 'Employee', 'Other'])) {
            throw new HttpException(Response::HTTP_FORBIDDEN, '403 Forbidden');
        }

        return view('userview.contact.create', compact('type'));
    }

    public function edit($contact, $type)
    {
        $data = Contact::find($contact);

        if (!$data || $data->team_id !== auth()->user()->team_id) {
            abort(Response::HTTP_FORBIDDEN, '403 Forbidden');
        }

        abort_if(Gate::denies('contact_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (!in_array($type, ['Customer', 'Supplier', 'Employee', 'Other'])) {
            throw new HttpException(Response::HTTP_FORBIDDEN, '403 Forbidden');
        }

        return view('userview.contact.edit', compact('contact','type'));
    }

    public function show(Contact $contact)
    {
        abort_if(Gate::denies('contact_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $contact->load('team');

        return view('userview.contact.show', compact('contact'));
    }
}
