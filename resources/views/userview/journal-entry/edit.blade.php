@extends('layouts.user')
@section('content')
<div class="row bg-white rounded-lg py-2">
    <div class="md:py-0">
        <div class="px-4">
            <div class="flex flex-col">
                <div class="relative">
                    <div class="flex mt-2">
                        <a href="{{ route("user.accounting.journal-entries.index") }}" class="flex items-center rounded-md border border-blueGray-800 blueGray-800 px-3 py-1 text-sm font-semibold shadow-sm hover:bg-blueGray-800  hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                    <path fill-rule="evenodd" d="M20.25 12a.75.75 0 01-.75.75H6.31l5.47 5.47a.75.75 0 11-1.06 1.06l-6.75-6.75a.75.75 0 010-1.06l6.75-6.75a.75.75 0 111.06 1.06l-5.47 5.47H19.5a.75.75 0 01.75.75z" clip-rule="evenodd" />
                                </svg>
                                Back
                        </a>
                    </div>
                    <div class="mt-4">
                        <div class="space-y-4">
                            @livewire('userview.journal-entry.edit', [$journalEntry])
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
