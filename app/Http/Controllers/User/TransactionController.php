<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class TransactionController extends Controller
{
    public function index($type)
    {
        // Check for permission using Gate
        abort_if(Gate::denies('transaction_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (!in_array($type, ['income', 'expenses'])) {
            throw new HttpException(Response::HTTP_FORBIDDEN, '403 Forbidden');
        }

        return view('userview.transaction.index', compact('type'));
    }

    public function create($type)
    {
        abort_if(Gate::denies('transaction_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (!in_array($type, ['income', 'expenses'])) {
            throw new HttpException(Response::HTTP_FORBIDDEN, '403 Forbidden');
        }

        return view('userview.transaction.create', compact('type'));
    }

    public function edit($transaction, $type)
    {
        $data = Transaction::find($transaction);

        if (!$data || $data->team_id !== auth()->user()->team_id) {
            abort(Response::HTTP_FORBIDDEN, '403 Forbidden');
        }

        abort_if(Gate::denies('transaction_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (!in_array($type, ['income', 'expenses'])) {
            throw new HttpException(Response::HTTP_FORBIDDEN, '403 Forbidden');
        }

        return view('userview.transaction.edit', compact('transaction','type'));
    }

    public function show(Transaction $transaction)
    {
        abort_if(Gate::denies('transaction_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $transaction->load('account', 'paymentAccount', 'team');

        return view('userview.transaction.show', compact('transaction'));
    }

    public function storeMedia(Request $request)
    {
        abort_if(Gate::none(['transaction_create', 'transaction_edit']), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->has('size')) {
            $this->validate($request, [
                'file' => 'max:' . $request->input('size') * 1024,
            ]);
        }

        $model                     = new Transaction();
        $model->id                 = $request->input('model_id', 0);
        $model->exists             = true;
        $media                     = $model->addMediaFromRequest('file')->toMediaCollection($request->input('collection_name'));
        $media->wasRecentlyCreated = true;

        return response()->json(compact('media'), Response::HTTP_CREATED);
    }
}
