<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('journalEntry.code') ? 'invalid' : '' }}">
        <label class="form-label" for="code">{{ trans('cruds.journalEntry.fields.code') }}</label>
        <input class="form-control" type="number" name="code" id="code" wire:model.defer="journalEntry.code" step="1">
        <div class="validation-message">
            {{ $errors->first('journalEntry.code') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntry.fields.code_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntry.date') ? 'invalid' : '' }}">
        <label class="form-label" for="date">{{ trans('cruds.journalEntry.fields.date') }}</label>
        <x-date-picker class="form-control" wire:model="journalEntry.date" id="date" name="date" picker="date" />
        <div class="validation-message">
            {{ $errors->first('journalEntry.date') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntry.fields.date_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntry.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.journalEntry.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="journalEntry.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('journalEntry.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntry.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntry.reference_number') ? 'invalid' : '' }}">
        <label class="form-label" for="reference_number">{{ trans('cruds.journalEntry.fields.reference_number') }}</label>
        <input class="form-control" type="text" name="reference_number" id="reference_number" wire:model.defer="journalEntry.reference_number">
        <div class="validation-message">
            {{ $errors->first('journalEntry.reference_number') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntry.fields.reference_number_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntry.contact_id') ? 'invalid' : '' }}">
        <label class="form-label" for="contact">{{ trans('cruds.journalEntry.fields.contact') }}</label>
        <x-select-list class="form-control" id="contact" name="contact" :options="$this->listsForFields['contact']" wire:model="journalEntry.contact_id" />
        <div class="validation-message">
            {{ $errors->first('journalEntry.contact_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntry.fields.contact_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.journal_entry_file') ? 'invalid' : '' }}">
        <label class="form-label" for="file">{{ trans('cruds.journalEntry.fields.file') }}</label>
        <x-dropzone id="file" name="file" action="{{ route('admin.journal-entries.storeMedia') }}" collection-name="journal_entry_file" max-file-size="2" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.journal_entry_file') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntry.fields.file_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntry.remark') ? 'invalid' : '' }}">
        <label class="form-label" for="remark">{{ trans('cruds.journalEntry.fields.remark') }}</label>
        <textarea class="form-control" name="remark" id="remark" wire:model.defer="journalEntry.remark" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('journalEntry.remark') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntry.fields.remark_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('journalEntry.status') ? 'invalid' : '' }}">
        <label class="form-label">{{ trans('cruds.journalEntry.fields.status') }}</label>
        <select class="form-control" wire:model="journalEntry.status">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['status'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('journalEntry.status') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.journalEntry.fields.status_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.journal-entries.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>