<div class="">
   @if(session('success'))
        <div class="notification-container" id="notificationContainer">
            <div aria-live="assertive"
                class="pointer-events-none fixed inset-0 flex items-end px-4 py-4 sm:items-start sm:p-6"
                style="padding-top: 80px;margin-right: 10px;">
                <div class="flex w-full flex-col items-center space-y-4 sm:items-end">
                    <div
                        class="pointer-events-auto w-full max-w-sm overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5">
                        <div class="p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-3 w-0 flex-1 pt-0.5">
                                    <p class="text-sm font-medium text-gray-900">Successfully saved!</p>
                                    <p class="mt-1 text-sm text-gray-500">{{ session('success') }}</p>
                                </div>
                                <div class="ml-4 flex flex-shrink-0">
                                    <button type="button"
                                        class="inline-flex rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                        onclick="hideNotification()">
                                        <span class="sr-only">Close</span>
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

  <div class="mx-auto max-w-7xl px-6 lg:px-8">

    <div class="mx-auto max-w-4xlr text-center">
      <p class="mt-8 text-4xl font-bold tracking-tight text-gray-900">Choose the right plan for you</p>
      <p class="py-4 italic"> Current Plan : <span id="tier-basic" class="text-base font-semibold leading-7 text-gray-900 uppercase"> {{ $package_user->package->name }}</span>  <span class="capitalize text-xs"> ({{  $package_user->package_type }})</span> (until {{ \Carbon\Carbon::parse($package_user->end_date)->format('d F Y H:i:s') }})</p>
    </div>

    <div class="mt-4">
        <div>
            <div class="sm:hidden">
                <label for="tabs" class="sr-only">Select a tab</label>
                <!-- Use an "onChange" listener to redirect the user to the selected tab URL. -->
                <select id="selected-tab" name="selected-tab"
                    class="mt-1 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-purple-500 text-sm"
                    wire:model="type">
                    <option value="monthly"
                        {{ $type == 'monthly' ? 'selected' : '' }}>
                        Monthly
                    </option>
                    <option value="annually"
                        {{ $type == 'annually' ? 'selected' : '' }}>
                        Annually
                    </option>
                </select>
            </div>
            <div class="hidden sm:block">
                <nav class="isolate flex divide-x divide-gray-200 rounded-lg shadow" aria-label="Tabs">
                    <button wire:click="setType('monthly')"
                        class="{{ $type == 'monthly'? 'text-gray-900' : 'text-gray-500 hover:text-gray-700' }} rounded-l-lg group relative flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
                        <span>Monthly</span>
                        <span aria-hidden="true"
                            class="{{ $type == 'monthly' ? 'bg-blueGray-800 absolute inset-x-0 bottom-0 h-0.5' : 'bg-transparent absolute inset-x-0 bottom-0 h-0.5' }}"></span>
                    </button>
                    <button wire:click="setType('annually')"
                        class="{{ $type == 'annually' ? 'text-gray-900' : 'text-gray-500 hover:text-gray-700' }} group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
                        <span>Annually</span>
                        <span aria-hidden="true"
                            class="{{ $type == 'annually' ? 'bg-blueGray-800 absolute inset-x-0 bottom-0 h-0.5' : 'bg-transparent absolute inset-x-0 bottom-0 h-0.5' }}"></span>
                    </button>
                </nav>

            </div>
        </div>

    </div>

    <div class="mt-10 lg:grid lg:grid-cols-3 lg:gap-8">
        <div class="lg:col-span-2">
            <div class="isolate -mt-16 grid max-w-sm grid-cols-1 gap-y-4 divide-y divide-gray-100 sm:mx-auto lg:-mx-8 lg:mt-0 lg:max-w-none lg:grid-cols-{{ $packages->count() > 3 ? 3 : $packages->count() }} lg:divide-x lg:divide-y-0 xl:-mx-4">
                @foreach ($packages as $package)
                    @if ($package->type == 'free' || ($type == 'monthly' && $package->price > 0) || ($type == 'annually' && $package->annual_price > 0))
                        <div class="pt-12 lg:px-8 lg:pt-0 xl:px-14 {{ $selectedPackageId === $package->id ? 'border border-blueGray-800 rounded-lg shadow' : '' }}">
                            <h3 id="tier-basic" class="text-base font-semibold leading-7 text-gray-900 uppercase">{{ $package->name}}</h3>
                            <p class="mt-6 flex items-baseline gap-x-1">
                            <span class="text-4xl font-bold tracking-tight text-gray-900">RM
                                {{ $this->packagePrice($package->id, $type) }}
                            </span>
                            <span class="text-sm font-semibold leading-6 text-gray-600">/
                                @if($type == 'monthly' && $package->is_lifetime == 0) Monthly
                                @elseif(($type == 'monthly' || $type == 'annually') && $package->is_lifetime == 1) Lifetime
                                @elseif($type == 'annually' && $package->is_lifetime == 0) Annually
                                @endif
                            </span>
                            </p>

                            @if ($package->type == 'free')
                            <a href="#" aria-describedby="tier-basic" class="mt-10 block rounded-md text-blueGray-800 px-3 py-2 text-center text-sm font-semibold leading-6 border border-blueGray-800 shadow-sm">Free plan</a>
                            @else
                            <button wire:click="selectPackage({{ $package->id }})" aria-describedby="tier-basic" class="mt-10 w-full rounded-md bg-blueGray-800 px-3 py-2 text-center text-sm font-semibold leading-6 text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">{{ $selectedPackageId === $package->id ? 'Selected' : 'Select plan' }}</button>
                            @endif

                            @if ($package->type == 'free')
                            <ul role="list" class="mt-6 space-y-3 text-sm leading-6 text-gray-600">
                                <li class="flex gap-x-3">
                                <svg class="h-6 w-5 flex-none text-blueGray-800" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                </svg>
                                Trial period 30 days
                                </li>
                            </ul>
                            @else
                            <div class="grid grid-cols-1 gap-x-2 mt-6 text-sm">
                                @php
                                    $decodedModules = json_decode($package->modules, true);
                                @endphp

                                @foreach ($this->listsForFields['modules'] as $key => $value)
                                    @if (array_key_exists($key, $decodedModules) && is_array($decodedModules[$key]) && array_key_exists('id', $decodedModules[$key]) && $decodedModules[$key]['id'] === true)
                                        <div class="flex items-center gap-2">
                                            <svg class="h-6 w-5 flex-none text-blueGray-800" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                            </svg>
                                            Module {{ $value }}
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5  text-red-500">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                                            </svg>
                                            Module {{ $value }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            @endif
                        </div>
                    @else
                    <div class="pt-12 lg:px-8 lg:pt-0 xl:px-14">
                        <h3 id="tier-basic" class="text-base font-semibold leading-7 text-gray-900 uppercase">{{ $package->name }}</h3>

                        <button type="button" aria-describedby="tier-basic" class="mt-10 w-full rounded-md bg-red-600 px-3 py-2 text-center text-sm font-semibold leading-6 text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">No plan available</button>

                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="mt-10 lg:mt-0">
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900">Cart summary</h3>
                <dl class="mt-4 space-y-3 text-sm text-gray-700">
                    <div class="flex justify-between">
                        <dt>Selected package</dt>
                        <dd class="font-medium text-gray-900">
                            @if($selectedPackageId)
                                {{ optional($packages->firstWhere('id', $selectedPackageId))->name }}
                            @else
                                None
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Billing cycle</dt>
                        <dd class="capitalize font-medium text-gray-900">{{ $type }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Subtotal</dt>
                        <dd class="font-medium text-gray-900">RM {{ number_format($subtotal, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Discount</dt>
                        <dd class="font-medium text-gray-900">- RM {{ number_format($discountAmount, 2) }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-gray-200 pt-3 text-base font-semibold text-gray-900">
                        <dt>Total</dt>
                        <dd>RM {{ number_format($total, 2) }}</dd>
                    </div>
                </dl>

                <div class="mt-6 space-y-3">
                    <label for="discountCode" class="block text-sm font-medium text-gray-700">Discount code</label>
                    <div class="flex gap-2">
                        <input id="discountCode" type="text" wire:model.defer="discountCode" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blueGray-800 focus:ring-blueGray-800" placeholder="Enter code">
                        <button type="button" wire:click="applyDiscountCode" class="rounded-md bg-blueGray-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Apply</button>
                        @if($appliedDiscount)
                            <button type="button" wire:click="removeDiscountCode" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Remove</button>
                        @endif
                    </div>
                    @error('discountCode')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @if($appliedDiscount)
                        <p class="text-sm text-green-600">Applied code: {{ $appliedDiscount['code'] }} ({{ $appliedDiscount['type'] === 'percent' ? $appliedDiscount['value'].'%' : 'RM '.$appliedDiscount['value'] }})</p>
                    @endif
                </div>

                <div class="mt-6">
                    <button type="button" wire:click="buyPlan" class="w-full rounded-md bg-blueGray-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800" {{ $selectedPackageId ? '' : 'disabled' }}>
                        Proceed to checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>
