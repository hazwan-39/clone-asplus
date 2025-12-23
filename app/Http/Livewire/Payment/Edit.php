<?php

namespace App\Http\Livewire\Payment;

use App\Models\Account;
use App\Models\Invoice;
use App\Models\Payment;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public Payment $payment;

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
                ->update(['model_id' => $this->payment->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(Payment $payment)
    {
        $this->payment = $payment;
        $this->initListsForFields();
        $this->mediaCollections = [

            'payment_file' => $payment->file,
        ];
    }

    public function render()
    {
        return view('livewire.payment.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->payment->save();
        $this->syncMedia();

        return redirect()->route('admin.payments.index');
    }

    protected function rules(): array
    {
        return [
            'payment.invoice_id' => [
                'integer',
                'exists:invoices,id',
                'required',
            ],
            'payment.payment_date' => [
                'required',
                'date_format:' . config('project.date_format'),
            ],
            'payment.payment_amount' => [
                'numeric',
                'required',
            ],
            'payment.payment_method' => [
                'required',
                'in:' . implode(',', array_keys($this->listsForFields['payment_method'])),
            ],
            'payment.payment_reference' => [
                'string',
                'required',
            ],
            'payment.account_id' => [
                'integer',
                'exists:accounts,id',
                'required',
            ],
            'payment.status' => [
                'required',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
            'payment.remark' => [
                'string',
                'nullable',
            ],
            'mediaCollections.payment_file' => [
                'array',
                'nullable',
            ],
            'mediaCollections.payment_file.*.id' => [
                'integer',
                'exists:media,id',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['invoice']        = Invoice::pluck('invoice_number', 'id')->toArray();
        $this->listsForFields['payment_method'] = $this->payment::PAYMENT_METHOD_SELECT;
        $this->listsForFields['account']        = Account::pluck('name', 'id')->toArray();
        $this->listsForFields['status']         = $this->payment::STATUS_SELECT;
    }
}
