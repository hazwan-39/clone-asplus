<div class="px-0 md:px-10">
    <div class="flex items-center justify-end gap-x-2 pb-2">
        <button onclick="copyLinkToClipboard()"
            class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Copy
            Link</button>
        <a href="{{ route('user.purchases.purchase-orders.edit', $purchaseOrder) }}"
            class="btn rounded-md border border-blueGray-800 text-blueGray-800 px-3 py-2 text-sm font-semiboldshadow-sm hover:bg-blueGray-800 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Edit</a>
        <button type="button" wire:click="showPdf"
            class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Download</button>
    </div>
    <div class="space-y-4">
        <div class="border-b border-gray-900/10 border rounded-lg p-4 shadow-lg">
            {{-- <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 px-6"> --}}
                <div class="border-b border-blueGray-800 pb-4">
                    <div class="flex justify-between mt-4">
                        <div>
                            @if (!auth()->user()->company->getLogoAttribute()->isEmpty() || (isset(auth()->user()->company->logo[0]) && file_exists(auth()->user()->company->logo[0]['preview_thumbnail'])))
                                <img src="{{ auth()->user()->company->logo[0]['preview_thumbnail'] }}" alt="Company Logo" style="border: 2px solid #000; border-radius: 50%;">
                            @endif
                        </div>

                        <div class="text-right text-sm">
                            <p class="uppercase font-semibold text-gray-900  ">{{ auth()->user()->company->name }}</p>

                            <p class="capitalize">{{ auth()->user()->company->address }}</p>
                            <p class="capitalize">{{ auth()->user()->company->poscode }} {{ auth()->user()->company->city }}</p>
                            <p class="capitalize">{{ auth()->user()->company->state }}
                                </p>
                            <p class="capitalize">{{ auth()->user()->company->country }}</p>

                            <p>{{ auth()->user()->company->phone_no }}</p>
                            <p>{{ auth()->user()->company->email }}</p>
                        </div>
                    </div>
                </div>

                <div class="md:hidden text-sm py-4 border-b">
                    <div>
                        <h2 class="text-2xl font-medium text-gray-900 uppercase">{{ $purchaseOrder->order_number}}</h2>
                        <table class="min-w-full divide-y divide-gray-300">
                            <tr>
                                <th
                                    class="w-3/12 pt-4 text-sm font-semibold text-gray-900 align-top text-left">
                                    Purchase Date</th>
                                <td class="w-6/12 pt-4 text-left text-sm text-gray-900 align-top">
                                    : {{ $purchaseOrder->order_date ? \Carbon\Carbon::parse($purchaseOrder->order_date)->format('d F Y') : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th
                                    class="text-sm font-semibold text-gray-900 align-top text-left">
                                    Valid Until </th>
                                <td class="text-sm text-left text-gray-900 align-top">
                                    : {{ $purchaseOrder->expected_delivery_date ? \Carbon\Carbon::parse($purchaseOrder->expected_delivery_date)->format('d F Y') : '-' }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="flex justify-between text-sm pt-4">
                    <div>
                        <h2 class="font-semibold leading-7 text-gray-500">To</h2>
                        <p class="capitalize font-semibold leading-7 text-gray-800">{{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->company_name : '' }} </p>
                        <p class="capitalize">{{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->name : '' }} </p>
                        <p class="capitalize">{{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->address : '' }} </p>
                        <p class="capitalize">{{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->postcode : '' }} {{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->city : '' }} </p>
                        <p class="capitalize">{{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->state : '' }} </p>
                        <p class="capitalize">{{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->country : '' }} </p>
                        <p>{{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->phone_no : '' }} </p>
                        <p>{{ $purchaseOrder->supplier_id ? $purchaseOrder->supplier->email : '' }} </p>
                    </div>

                    <div class="hidden md:block text-right">
                        <table class="min-w-full divide-y divide-gray-300">
                            <tr>
                                <th colspan="2"
                                    class="text-sm font-semibold text-gray-900 align-top">
                                    <p class="text-2xl font-medium text-gray-900">{{ $purchaseOrder->order_number}}</p></th>
                            </tr>
                            <tr>
                                <th
                                class="pt-4 text-sm font-semibold text-gray-900 align-top">
                                    Purchase Date </th>
                                <td class="pt-4 text-left text-sm text-gray-900 align-top">
                                    : {{ $purchaseOrder->order_date ? \Carbon\Carbon::parse($purchaseOrder->order_date)->format('d F Y') : '-' }}
                                </td>
                            </th>
                            <tr>
                                <th
                                    class="pt-4 text-sm font-semibold text-gray-900 align-top">
                                    Valid Until </th>
                                <td class="pt-4 text-left text-sm text-gray-900 align-top">
                                    : {{ $purchaseOrder->expected_delivery_date ? \Carbon\Carbon::parse($purchaseOrder->expected_delivery_date)->format('d F Y') : '-' }}
                                </td>
                            </th>
                        </table>
                    </div>
                </div>

                <div>
                    <div class="mt-8 flow-root">
                        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <div class="overflow-hidden">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-blueGray-800">
                                            <tr>
                                                <th scope="col"
                                                    class="w-6/12 px-3 py-2 text-left text-sm font-semibold text-white hidden lg:table-cell ">
                                                    Items</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-center text-sm font-semibold text-white hidden lg:table-cell ">
                                                    Quantity</th>
                                                <th scope="col"
                                                    class="w-2/12 px-3 py-2 text-center text-sm font-semibold text-white hidden lg:table-cell ">
                                                    Price</th>
                                                <th scope="col"
                                                    class="w-2/12 px-3 py-2 text-sm font-semibold text-white hidden lg:table-cell  text-center">
                                                    Discount</th>
                                                <th scope="col"
                                                    class="w-2/12 px-3 py-2 text-sm font-semibold text-white hidden lg:table-cell  text-center">
                                                    Amount</th>
                                            </tr>

                                            <tr class="lg:hidden">
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Items</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Quantity</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Price</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Discount</th>
                                                <th scope="col"
                                                    class="px-3 py-2 text-left text-sm font-semibold text-white">
                                                    Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white">
                                            @php
                                                $total_amount = 0;
                                                $total_price = 0;
                                                $total_discount = 0;
                                            @endphp
                                            @if ($purchaseOrder->purchaseOrderItems->count() > 0)
                                                @foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem)
                                                    <tr class="border-b">
                                                        <td
                                                            class="w-6/12 px-3 py-1.5 text-left text-sm capitalize align-top">
                                                            <p class="font-semibold text-gray-900">
                                                            {{ $purchaseOrderItem->product->name}}</p>

                                                            <p class="py-2 hidden lg:table-cell">
                                                                {!! nl2br(e($purchaseOrderItem->description)) !!}</p>

                                                            <div class="whitespace-nowrap lg:hidden py-2">
                                                                <div class="whitespace-nowrap h-40 w-full overflow-y-auto rounded-md border p-2">
                                                                    {!! nl2br(e($purchaseOrderItem->description)) !!}</p>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td
                                                            class=" px-3 py-1.5 text-center text-sm align-top whitespace-nowrap">
                                                            {{ $purchaseOrderItem->quantity }}</td>
                                                        <td
                                                            class="w-2/12 px-3 py-1.5 text-center text-sm align-top whitespace-nowrap">
                                                            RM {{ number_format($purchaseOrderItem->price_per_unit, 2) }}</td>
                                                        <td
                                                            class="w-2/12 px-3 py-1.5 text-sm text-center align-top whitespace-nowrap">
                                                            RM {{ number_format($purchaseOrderItem->discount, 2) }}</td>
                                                        <td
                                                            class="w-2/12 px-3 py-1.5 text-sm text-center align-top whitespace-nowrap">
                                                            RM {{ number_format($purchaseOrderItem->total, 2) }}</td>

                                                    </tr>
                                                    @php
                                                        $total_price += $purchaseOrderItem->price_per_unit * $purchaseOrderItem->quantity;
                                                        $total_amount += $purchaseOrderItem->total;
                                                        $total_discount += $purchaseOrderItem->discount;
                                                    @endphp
                                                @endforeach
                                            @else
                                                <tr class="border-b">
                                                    <td colspan="5"
                                                        class="px-3 py-1.5 text-center text-xs">
                                                        <p class="italic text-gray-900">

                                                            You have not added any items.</p>

                                                    </td>
                                                </tr>

                                            @endif

                                            <tr class="border-t">
                                                <td colspan="4"
                                                    class="pt-4 px-3 text-right text-sm text-gray-500">
                                                    Sub Total
                                                </td>
                                                <td
                                                    class="pt-4 px-3 text-center text-sm text-gray-500 whitespace-nowrap">
                                                    RM {{ number_format($total_price, 2) }}

                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="4"
                                                    class="px-3 text-right text-sm text-gray-500">
                                                    Discount
                                                </td>
                                                <td
                                                    class="px-3 text-center text-sm text-gray-500 whitespace-nowrap">
                                                    RM {{ number_format($total_discount, 2) }}

                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="4"
                                                    class="px-3 text-right text-sm font-semibold text-gray-900">
                                                    Total
                                                </td>
                                                <td
                                                    class="px-3 text-center text-sm text-gray-900 whitespace-nowrap">
                                                    RM {{ number_format($total_amount, 2) }}

                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($purchaseOrder->notes)
                <div>
                    <div class="">
                        <label for="price" class="block text-sm font-medium leading-6 text-gray-900">Notes /
                            Terms</label>
                        <div class="mt-2">
                            <p class="text-sm">{!! nl2br(e($purchaseOrder->notes)) !!}</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- <div>
                    <div class="text-center">
                        <div class="mt-2 text-gray-500">
                            <p class="text-sm">{!! nl2br(e($purchaseOrder->terms)) !!}</p>
                        </div>
                    </div>
                </div> --}}
            {{-- </div> --}}
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyLinkToClipboard() {
        var link = '{{ route("invoice-company.viewPurchaseOrder", [auth()->user()->company->name, $purchaseOrder->code]) }}';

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