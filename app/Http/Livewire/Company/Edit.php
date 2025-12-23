<?php

namespace App\Http\Livewire\Company;

use App\Models\Company;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public Company $company;

    public array $mediaToRemove = [];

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
                ->update(['model_id' => $this->company->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(Company $company)
    {
        $this->company          = $company;
        $this->mediaCollections = [

            'company_logo' => $company->logo,

        ];
    }

    public function render()
    {
        return view('livewire.company.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->company->save();
        $this->syncMedia();

        return redirect()->route('admin.companies.index');
    }

    protected function rules(): array
    {
        return [
            // 'company.code' => [
            //     'integer',
            //     'min:-2147483648',
            //     'max:2147483647',
            //     'nullable',
            // ],
            'company.name' => [
                'string',
                'nullable',
            ],
            'company.registration_no' => [
                'string',
                'nullable',
            ],
            'company.email' => [
                'email:rfc',
                'nullable',
            ],
            'company.phone_no' => [
                'string',
                'nullable',
            ],
            'company.website' => [
                'string',
                'nullable',
            ],
            'mediaCollections.company_logo' => [
                'array',
                'nullable',
            ],
            'mediaCollections.company_logo.*.id' => [
                'integer',
                'exists:media,id',
            ],
            'company.address' => [
                'string',
                'nullable',
            ],
            'company.city' => [
                'string',
                'nullable',
            ],
            'company.state' => [
                'string',
                'nullable',
            ],
            'company.poscode' => [
                'nullable',
            ],
            'company.country' => [
                'string',
                'nullable',
            ],
            'company.is_billing' => [
                'boolean',
            ],
            'company.is_shipping' => [
                'boolean',
            ],
            'company.financial_year_end' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
        ];
    }
}
