<?php

namespace App\Http\Livewire\Quotation;

use App\Models\Contact;
use App\Models\PaymentTerm;
use App\Models\Quotation;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public Quotation $quotation;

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
                ->update(['model_id' => $this->quotation->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(Quotation $quotation)
    {
        $this->quotation = $quotation;
        $this->initListsForFields();
        $this->mediaCollections = [

            'quotation_file' => $quotation->file,

        ];
    }

    public function render()
    {
        return view('livewire.quotation.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->quotation->save();
        $this->syncMedia();

        return redirect()->route('admin.quotations.index');
    }

    protected function rules(): array
    {
        return [
            'quotation.code' => [
                'nullable',
            ],
            'quotation.quotation_number' => [
                'string',
                'nullable',
            ],
            'quotation.customer_id' => [
                'integer',
                'exists:contacts,id',
                'nullable',
            ],
            'quotation.issue_date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'quotation.expiry_date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'quotation.payment_term_id' => [
                'integer',
                'exists:payment_terms,id',
                'nullable',
            ],
            'quotation.status' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
            'quotation.total_amount' => [
                'numeric',
                'nullable',
            ],
            'quotation.description' => [
                'string',
                'nullable',
            ],
            'mediaCollections.quotation_file' => [
                'array',
                'nullable',
            ],
            'mediaCollections.quotation_file.*.id' => [
                'integer',
                'exists:media,id',
            ],
            'quotation.remark' => [
                'string',
                'nullable',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['customer']     = Contact::pluck('company_name', 'id')->toArray();
        $this->listsForFields['payment_term'] = PaymentTerm::pluck('name', 'id')->toArray();
        $this->listsForFields['status']       = $this->quotation::STATUS_SELECT;
    }
}
