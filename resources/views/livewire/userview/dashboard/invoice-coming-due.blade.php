<div class="md:col-span-2 lg:col-span-2 xl:col-span-1">
    <div class="bg-white border dark:bg-slate-800 shadow-lg rounded-md w-full px-2 py-4 relative overflow-hidden">
        <div class="flex justify-between xl:gap-x-2 items-center">
            <div wire:loading>
                <svg class="animate-spin mr-3 h-8 w-8 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                    </circle>
                    <path class="opacity-70" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>

            <div class="ml-auto text-right">
                <h3 class="my-1 font-semibold text-2xl text-blueGray-800" wire:loading.remove>
                    @if($readyFirst)
                        <div wire:init="loadPosts">
                            RM {{ $this->formattedTotalInvoice() }}
                        </div>
                    @else
                        RM {{ $this->formattedTotalInvoice() }}
                    @endif
                </h3>
                <p class="text-gray-400 mb-0 font-medium text-sm">Invoice (Coming Due)</p>
            </div>
        </div>
    </div>
</div>
