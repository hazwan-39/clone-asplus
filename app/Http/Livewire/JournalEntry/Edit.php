<?php

namespace App\Http\Livewire\JournalEntry;

use App\Models\Contact;
use App\Models\JournalEntry;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public array $mediaToRemove = [];

    public array $listsForFields = [];

    public JournalEntry $journalEntry;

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
                ->update(['model_id' => $this->journalEntry->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(JournalEntry $journalEntry)
    {
        $this->journalEntry = $journalEntry;
        $this->initListsForFields();
        $this->mediaCollections = [

            'journal_entry_file' => $journalEntry->file,

        ];
    }

    public function render()
    {
        return view('livewire.journal-entry.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->journalEntry->save();
        $this->syncMedia();

        return redirect()->route('admin.journal-entries.index');
    }

    protected function rules(): array
    {
        return [
            'journalEntry.code' => [
                'nullable',
            ],
            'journalEntry.date' => [
                'nullable',
                'date_format:' . config('project.date_format'),
            ],
            'journalEntry.description' => [
                'string',
                'nullable',
            ],
            'journalEntry.reference_number' => [
                'string',
                'nullable',
            ],
            'journalEntry.contact_id' => [
                'integer',
                'exists:contacts,id',
                'nullable',
            ],
            'mediaCollections.journal_entry_file' => [
                'array',
                'nullable',
            ],
            'mediaCollections.journal_entry_file.*.id' => [
                'integer',
                'exists:media,id',
            ],
            'journalEntry.remark' => [
                'string',
                'nullable',
            ],
            'journalEntry.status' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['contact'] = Contact::pluck('company_name', 'id')->toArray();
        $this->listsForFields['status']  = $this->journalEntry::STATUS_SELECT;
    }
}
