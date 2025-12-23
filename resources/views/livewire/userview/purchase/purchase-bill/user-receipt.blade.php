<div class="px-0 md:px-10">
    <div class="space-y-2">
            <div class="">
                <div class="flex items-center justify-end gap-x-2 text-xs">
                    <button type="button" wire:click="downloadPdf"
                        class="rounded-md border border-blueGray-800  text-blueGray-800 px-3 py-1 font-semibold shadow-sm">Download</button>

                    @auth
                        <button onclick="copyLinkToClipboard()"
                        class="rounded-md border border-blueGray-800 bg-blueGray-800 px-3 py-1 font-semibold text-white shadow-sm">Copy Link</button>
                    @endauth
                </div>
            </div>

        <div class="border-b border-gray-900/10 border rounded-lg p-4 shadow-lg">
            <div class="border-b border-blueGray-800 pb-4">
                <div class="flex justify-center mt-4">
                    <div class="text-sm">
                        <div class="md:block text-center mr-0 inline-block whitespace-nowrap text-sm uppercase font-bold py-2">
                            @if (!$company->getLogoAttribute()->isEmpty() || (isset($company->logo[0]) && file_exists($company->logo[0]['preview_thumbnail'])))
                                <img src="{{ $company->logo[0]['preview_thumbnail'] }}" alt="Company Logo" class="mx-auto h-12 w-auto" style="border: 2px solid #000; border-radius: 50%;">
                            @endif
                        </div>

                        <p class="uppercase font-semibold text-gray-900  text-center">{{ $company->name }}</p>

                        @if($company->address)
                        <span
                            style="text-transform: capitalize;">{{ $company->address ? $company->address : '' }}
                        </span>
                        <br />
                        @endif

                        @if($company->poscode || $company->city)
                        <span
                            style="text-transform: capitalize;">{{ $company->poscode ? $company->poscode : '' }} {{ $company->city ? $company->city : '' }}
                        </span>
                        <br />
                        @endif

                        @if($company->state)
                        <span
                            style="text-transform: capitalize;">{{ $company->state ? $company->state : '' }}
                            </span>
                        <br />
                        @endif

                        @if($company->country)
                        <span
                            style="text-transform: capitalize;">{{ $company->country ? $company->country : '' }}
                        </span>
                        <br/>
                        @endif

                        <div class="flex justify-between mt-2">
                            <span>Tel: {{ $company->phone_no ?? '-' }}</span> <span> Email: {{ $company->email ?? '-'}}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:hidden text-sm py-4 border-b">
                <div>
                    <h2 class="text-2xl font-medium text-gray-900 uppercase">Payment Voucher</h2>

                    <table class="min-w-full divide-y divide-gray-300">
                        <tr>
                            <th
                                class="w-2/12 pt-4 text-sm font-semibold text-gray-900 align-top text-left">
                                Reference </th>
                            <td class="w-6/12 pt-4 text-left text-sm text-gray-900 align-top">
                                : {{ $payment->purchaseBill->order_number}}
                            </td>
                        </tr>
                        <tr>
                            <th
                                class="text-sm font-semibold text-gray-900 align-top text-left">
                                Receipt Date </th>
                            <td class="text-sm text-left text-gray-900 align-top">
                                : {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d F Y') : '-' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="flex justify-between text-sm pt-4">
                <div class="">
                    <div>
                        <h2 class="font-semibold leading-7 text-gray-500">Payment To</h2>
                        <p class="capitalize font-semibold leading-7 text-gray-800">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->company_name : '' }} </p>
                        <p class="capitalize">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->name : '' }} </p>
                        <p class="capitalize">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->address : '' }} </p>
                        <p class="capitalize">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->postcode : '' }} {{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->city : '' }} </p>
                        <p class="capitalize">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->state : '' }} </p>
                        <p class="capitalize">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->country : '' }} </p>
                        <p>{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->phone_no : '' }} </p>
                        <p>{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->email : '' }} </p>

                    </div>
                </div>

                <div class="hidden md:block text-right">
                    <table class="min-w-full divide-y divide-gray-300">
                        <tr>
                            <th colspan="2"
                                class="py-0 md:py-3 text-sm font-semibold text-gray-900 align-top">
                                <p class="text-2xl font-medium text-gray-900 uppercase">Payment Voucher</p></th>
                        </tr>
                        <tr>
                            <th
                                class="pt-4 text-sm font-semibold text-gray-900 align-top text-left">
                                Reference </th>
                            <td class="pt-4 text-left text-sm text-gray-900 align-top">
                                : {{ $payment->purchaseBill->order_number}}
                            </td>
                        </tr>
                        <tr>
                            <th
                                class="text-sm font-semibold text-gray-900 align-top text-left">
                                Receipt Date </th>
                            <td class="text-sm text-left text-gray-900 align-top">
                                : {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d F Y') : '-' }}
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
                    <p class="text-sm text-gray-900">Paid By : <span class="font-semibold">{{ $payment->purchaseBill->supplier->name}}</span></p>
                    <p class="text-sm text-gray-900">Amount Paid : <span class="font-semibold">{{ number_format($payment->payment_amount, 2)}}</span></p>
                    <p class="text-sm text-gray-900">For Payment Of : <span class="font-semibold">Payment for Bill {{ $payment->purchaseBill->order_number }}</span></p>
                    <p class="text-sm text-gray-900">Payment Method : <span class="font-semibold capitalize">{{ $payment->payment_method }}</span></p>
                </div>

                <div>
                    <div class="mt-4 flow-root">
                        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <div class="overflow-hidden">
                                    <table class="min-w-full text-right">
                                        <tbody>
                                            <tr class="border-t">
                                                <td
                                                    class="w-6/12 pt-4 px-3 text-right text-sm text-gray-900">
                                                    Total Amount
                                                </td>
                                                <td
                                                    class="w-1/12 pt-4 px-3 text-left text-sm text-gray-900 whitespace-nowrap">
                                                    : <span class="font-semibold">RM {{ number_format($payment->purchaseBill->total_amount,2) }}

                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    class="px-3 text-right text-sm text-gray-900">
                                                    Amount Paid
                                                </td>
                                                <td
                                                    class="px-3 text-left text-sm text-gray-900 whitespace-nowrap">
                                                    : <span class="font-semibold">RM {{ number_format($payment->payment_amount,2) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    class="px-3 text-right text-sm text-gray-900">
                                                    Remaining Balance
                                                </td>
                                                <td
                                                    class="px-3 text-left text-sm text-gray-900 whitespace-nowrap">
                                                    : <span class="font-semibold">RM {{ number_format($this->countBalance(),2) }}

                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyLinkToClipboard() {
        // Construct the complete URL using the environment variable APP_URL and company name / random number
        var link = '{{ route("invoice-company.viewReceiptPurchasePayment", [$company->name, $payment->random_number]) }}';

        var inputElement = document.createElement('input');
        inputElement.setAttribute('value', link);
        document.body.appendChild(inputElement);

        inputElement.select();
        inputElement.setSelectionRange(0, 99999); // For mobile devices

        document.execCommand('copy');

        document.body.removeChild(inputElement);

        // Create a div for the success notification message
        var successNotificationDiv = document.createElement('div');
        successNotificationDiv.className = 'rounded-md bg-green-50 p-2 mb-2';
        successNotificationDiv.innerHTML = `
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">Link copied to clipboard</p>
                </div>
            </div>
        `;

        // Prepend the success notification message before the "Copy Link" button
        var copyLinkButton = document.querySelector('button[onclick="copyLinkToClipboard()"]');
        copyLinkButton.parentNode.insertBefore(successNotificationDiv, copyLinkButton);

        // Remove the success notification message after 5 seconds
        setTimeout(function() {
            successNotificationDiv.remove();
        }, 5000); // 5000 milliseconds = 5 seconds
    }
</script>
@endpush