<div>
    <div class="pb-4 mx-auto grid grid-cols-1 gap-px  lg:grid-cols-3 gap-x-4 gap-y-4" wire:init="loadPosts">
        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-2 border rounded-lg bg-white shadow-lg px-4 py-4 sm:px-6 xl:px-8">
            <div class="text-sm font-medium leading-6 text-gray-500">Total Bill</div>
            <div class="w-full flex justify-start space-x-2 text-3xl font-medium leading-10 tracking-tight text-gray-900"><span>RM</span>
                <div class="text-blueGray-900 text-center">
                    <svg class="animate-spin mr-3 h-8 w-8 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" wire:loading>
                        <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-70" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>

                <div wire:loading.remove>
                    {{ number_format($this->totalPurchaseBill,2) }}
                </div>
            </div>
        </div>
        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-2 border rounded-lg bg-white shadow-lg px-4 py-4 sm:px-6 xl:px-8">
            <div class="text-sm font-medium leading-6 text-gray-500">Overdue Bill</div>
            <div class="w-full flex justify-start space-x-2 text-3xl font-medium leading-10 tracking-tight text-gray-900"><span>RM</span>
                <div class="text-blueGray-900 text-center">
                    <svg class="animate-spin mr-3 h-8 w-8 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" wire:loading>
                        <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-70" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>

                <div wire:loading.remove>
                    {{ number_format($this->overduePurchaseBill,2) }}
                </div>
            </div>
        </div>
        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-2 border rounded-lg bg-white shadow-lg px-4 py-4 sm:px-6 xl:px-8">
            <div class="text-sm font-medium leading-6 text-gray-500">Total Paid</div>
            <div class="w-full flex justify-start space-x-2  text-3xl font-medium leading-10 tracking-tight text-gray-900"><span>RM</span>
                <div class="text-blueGray-900 text-center">
                    <svg class="animate-spin mr-3 h-8 w-8 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" wire:loading>
                        <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-70" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>

                <div wire:loading.remove>
                    {{ number_format($this->totalPaid,2) }}
                </div>
            </div>
        </div>
    </div>
</div>
