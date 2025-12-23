<?php

namespace App\Http\Livewire\Invoice;

use App\Models\Contact;
use App\Models\Invoice;
use App\Models\PaymentTerm;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public Invoice $invoice;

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
                ->update(['model_id' => $this->invoice->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(Invoice $invoice)
    {
        $this->invoice = $invoice;
        $this->initListsForFields();
        $this->mediaCollections = [

            'invoice_file' => $invoice->file,

        ];
    }

    public function render()
    {
        return view('livewire.invoice.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->invoice->save();
        $this->syncMedia();

        return redirect()->route('admin.invoices.index');
    }

    protected function rules(): array
    {
        return [
            'invoice.invoice_number' => [
                'string',
                'nullable',
            ],
            'invoice.issue_date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'invoice.customer_id' => [
                'integer',
                'exists:contacts,id',
                'required',
            ],
            'invoice.due_date' => [
                'required',
                'date_format:' . config('project.date_format'),
            ],
            'invoice.payment_term_id' => [
                'integer',
                'exists:payment_terms,id',
                'nullable',
            ],
            'invoice.subtotal' => [
                'numeric',
                'nullable',
            ],
            'invoice.total_amount' => [
                'numeric',
                'nullable',
            ],
            'invoice.remarks' => [
                'string',
                'nullable',
            ],
            'mediaCollections.invoice_file' => [
                'array',
                'nullable',
            ],
            'mediaCollections.invoice_file.*.id' => [
                'integer',
                'exists:media,id',
            ],
            'invoice.status' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['customer']     = Contact::pluck('company_name', 'id')->toArray();
        $this->listsForFields['payment_term'] = PaymentTerm::pluck('name', 'id')->toArray();
        $this->listsForFields['status']       = $this->invoice::STATUS_SELECT;
    }
}
