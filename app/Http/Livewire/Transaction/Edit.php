<?php

namespace App\Http\Livewire\Transaction;

use App\Models\Account;
use App\Models\Transaction;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public Transaction $transaction;

    public array $mediaToRemove = [];

    public array $listsForFields = [];

    public array $mediaCollections = [];

    public function addMedia($media): void
    {
        $this->mediaCollections[$media['collection_name']][] = $media;
    }

    public function removeMedia($media): void
    {
        $collection = collect($this->mediaCollections[$media['collection_name']]);

        $this->mediaCollections[$media['collection_name']] = $collection->reject(fn ($item) => $item['uuid'] === $media['uuid'])->toArray();

        $this->mediaToRemove[] = $media['uuid'];
    }

    public function getMediaCollection($name)
    {
        return $this->mediaCollections[$name];
    }

    protected function syncMedia(): void
    {
        collect($this->mediaCollections)->flatten(1)
            ->each(fn ($item) => Media::where('uuid', $item['uuid'])
                ->update(['model_id' => $this->transaction->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(Transaction $transaction)
    {
        $this->transaction = $transaction;
        $this->initListsForFields();
        $this->mediaCollections = [

            'transaction_file' => $transaction->file,
        ];
    }

    public function render()
    {
        return view('livewire.transaction.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->transaction->save();
        $this->syncMedia();

        return redirect()->route('admin.transactions.index');
    }

    protected function rules(): array
    {
        return [
            'transaction.code' => [
                'nullable',
            ],
            'transaction.date' => [
                'required',
                'date_format:' . config('project.date_format'),
            ],
            'transaction.account_id' => [
                'integer',
                'exists:accounts,id',
                'required',
            ],
            'transaction.description' => [
                'string',
                'required',
            ],
            'transaction.amount' => [
                'numeric',
                'required',
            ],
            'transaction.payment_account_id' => [
                'integer',
                'exists:accounts,id',
                'required',
            ],
            'transaction.total_amount' => [
                'numeric',
                'nullable',
            ],
            'transaction.transaction_type' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['transaction_type'])),
            ],
            'mediaCollections.transaction_file' => [
                'array',
                'nullable',
            ],
            'mediaCollections.transaction_file.*.id' => [
                'integer',
                'exists:media,id',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['account']          = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['payment_account']  = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['transaction_type'] = $this->transaction::TRANSACTION_TYPE_SELECT;
    }
}
