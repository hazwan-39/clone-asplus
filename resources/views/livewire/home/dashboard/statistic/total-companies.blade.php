<div>
    <div wire:init="loadPosts" class="flex justify-end text-2xl font-semibold text-gray-900">
        @if (!$readyToLoad)
            <div class="ml-auto">
                <svg class="animate-spin mr-3 h-6 w-6 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2">
                    </circle>
                    <path class="opacity-70" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
        @else
          {{ $company }}
        @endif
    </div>
    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
        <div class="text-sm">
            <a href="{{ route("admin.companies.index") }}" class="font-medium text-blueGray-800 hover:text-blueGray-800">View all</a>
        </div>
    </div>
</div>
