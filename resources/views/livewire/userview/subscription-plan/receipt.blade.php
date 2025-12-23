<div class="px-0 md:px-10">
    <div class="space-y-2">
            <div class="">
                <div class="flex items-center justify-end gap-x-2 text-xs">
                    <button type="button" wire:click="downloadPdf"
                        class="rounded-md border border-blueGray-800  text-blueGray-800 px-3 py-1 font-semibold shadow-sm">Download</button>
                </div>
            </div>

        <div class="border-b border-gray-900/10 border rounded-lg p-4 shadow-lg">
            <div class="border-b border-blueGray-800 pb-4">
                <div class="flex justify-center mt-4">
                    <div class="text-sm">
                        <div class="md:block text-center mr-0 inline-block whitespace-nowrap text-sm uppercase font-bold py-2">
                            <img class="mx-auto h-12 w-auto" src="{{ asset('logo/logo.png') }}" alt="Your Company">
                        </div>

                        <p class="uppercase font-semibold text-gray-900  text-center">AS Plus Technology Sdn Bhd</p>

                        <p class="capitalize mt-1">L02-91, Menara Shaftsbury, Jalan Alamanda, Presint 14, 60000 Putrajaya.</p>

                        <div class="flex justify-between mt-2">
                            <span>Tel: 011-53503022 </span> <span> Email: akaunsimple.my@gmail.com</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:hidden text-sm py-4 border-b">
                <div>
                    <h2 class="text-2xl font-medium text-gray-900 uppercase">Receipt Subscription</h2>

                    <table class="min-w-full divide-y divide-gray-300">
                        <tr>
                            <th
                                class="w-2/12 pt-4 text-sm font-semibold text-gray-900 align-top text-left">
                                Reference </th>
                            <td class="w-6/12 pt-4 text-left text-sm text-gray-900 align-top">
                                : {{ $subscription->order_ref }}
                            </td>
                        </tr>
                        <tr>
                            <th
                                class="text-sm font-semibold text-gray-900 align-top text-left">
                                Receipt Date </th>
                            <td class="text-sm text-left text-gray-900 align-top">
                                : {{ $subscription->payment_paid_at ? \Carbon\Carbon::parse($subscription->payment_paid_at)->format('d F Y') : '-' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="flex justify-between text-sm pt-4">
                <div class="">
                    <div>
                        <h2 class="font-semibold leading-7 text-gray-500">Bill to</h2>
                        <p class="capitalize font-semibold leading-7 text-gray-800">{{ $subscription->company->name}} </p>
                        <p class="capitalize">{{ $subscription->company->address}} </p>
                        <p class="capitalize">{{ $subscription->company->city}} </p>
                        <p class="capitalize">{{ $subscription->company->state}} {{ $subscription->company->poscode }}</p>
                        <p class="capitalize">{{ $subscription->company->country}} </p>
                        <p>{{ $subscription->company->phone_no}} </p>
                        <p>{{ $subscription->company->email}} </p>

                    </div>
                </div>

                <div class="hidden md:block text-right">
                    <table class="min-w-full divide-y divide-gray-300">
                        <tr>
                            <th colspan="2"
                                class="py-0 md:py-3 text-sm font-semibold text-gray-900 align-top">
                                <p class="text-2xl font-medium text-gray-900 uppercase">Receipt Subscription</p></th>
                        </tr>
                        <tr>
                            <th
                                class="pt-4 text-sm font-semibold text-gray-900 align-top text-left">
                                Reference </th>
                            <td class="pt-4 text-left text-sm text-gray-900 align-top">
                                : {{ $subscription->order_ref }}
                            </td>
                        </tr>
                        <tr>
                            <th
                                class="text-sm font-semibold text-gray-900 align-top  text-left">
                                Receipt Date </th>
                            <td class="text-sm text-left text-gray-900 align-top">
                                : {{ $subscription->payment_paid_at ? \Carbon\Carbon::parse($subscription->payment_paid_at)->format('d F Y') : '-' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div>
                <div class="mt-4">
                    <p class="text-lg text-center font-semibold text-gray-900">Payment Information</p>
                </div>


                <div class="mt-6">
                    <p class="text-sm text-gray-900">Amount Paid : <span class="font-semibold">{{ number_format($subscription->price, 2)}}</span></p>
                    <p class="text-sm text-gray-900">For Payment Of : <span class="font-semibold">Payment for Subscription {{ $subscription->package->name }}</span></p>
                    <p class="text-sm text-gray-900">Payment Method : <span class="font-semibold capitalize">{{ $subscription->payment_type }}</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

