<div class="px-0 md:px-10">
    <div class="space-y-2">
        <div class="">
            <div class="flex items-center justify-end gap-x-2 text-xs">
                <button type="button" wire:click="downloadPdf"
                    class="rounded-md border border-blueGray-800  text-blueGray-800 px-3 py-1 font-semibold shadow-sm">Download</button>
            </div>
        </div>

        <div class="border-b border-gray-900/10 border rounded-lg p-4 shadow-lg">
            {{-- <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 px-6"> --}}
            <div class="border-b border-blueGray-800 pb-4">
                <div class="flex justify-between mt-4">
                    <div>
                        @if (!$company->getLogoAttribute()->isEmpty() || (isset($company->logo[0]) && file_exists($company->logo[0]['preview_thumbnail'])))
                            <img src="{{ $company->logo[0]['preview_thumbnail'] }}" alt="Company Logo"
                                style="border: 2px solid #000; border-radius: 50%;">
                        @endif
                    </div>

                    <div class="text-right text-sm">
                        <p class="uppercase font-semibold text-gray-900  ">{{ $company->name }}</p>

                        <p class="capitalize">{{ $company->address }}</p>
                        <p class="capitalize">{{ $company->poscode }} {{ $company->city }}</p>
                        <p class="capitalize">{{ $company->state }}
                            </p>
                        <p class="capitalize">{{ $company->country }}</p>

                        <p>{{ $company->phone_no }}</p>
                        <p>{{ $company->email }}</p>
                    </div>
                </div>
            </div>

            <div class="md:hidden text-sm py-4 border-b">
                <div>
                    <h2 class="text-2xl font-medium text-gray-900 uppercase">{{ $quotation->quotation_number }}</h2>
                    <p class="capitalize leading-7 text-gray-800 pt-2"><span class="font-semibold"> Quotation Date :
                        </span>{{ $quotation->issue_date ? \Carbon\Carbon::parse($quotation->issue_date)->format('d F Y') : '-' }}
                    </p>
                    <p class="capitalize leading-7 text-gray-800"><span class="font-semibold"> Valid Until : </span>
                        {{ $quotation->issue_date ? \Carbon\Carbon::parse($quotation->due_date)->format('d F Y') : '-' }}
                    </p>
                </div>
            </div>

            <div class="flex justify-between text-sm pt-4">
                <div>
                    <h2 class="font-semibold leading-7 text-gray-500">To</h2>
                    <p class="capitalize font-semibold leading-7 text-gray-800">
                        {{ $quotation->customer_id ? $quotation->customer->company_name : '' }} </p>
                    <p class="capitalize">{{ $quotation->customer_id ? $quotation->customer->name : '' }} </p>
                    <p class="capitalize">{{ $quotation->customer_id ? $quotation->customer->address : '' }} </p>
                    <p class="capitalize">{{ $quotation->customer_id ? $quotation->customer->postcode : '' }} {{ $quotation->customer_id ? $quotation->customer->city : '' }} </p>
                    <p class="capitalize">{{ $quotation->customer_id ? $quotation->customer->state : '' }}
                        </p>
                    <p class="capitalize">{{ $quotation->customer_id ? $quotation->customer->country : '' }} </p>
                    <p>{{ $quotation->customer_id ? $quotation->customer->phone_no : '' }} </p>
                    <p>{{ $quotation->customer_id ? $quotation->customer->email : '' }} </p>
                </div>

                <div class="hidden md:block text-right">
                    <table class="min-w-full divide-y divide-gray-300">
                        <tr>
                            <th colspan="2" class="text-sm font-semibold text-gray-900 align-top">
                                <p class="text-2xl font-medium text-gray-900">{{ $quotation->quotation_number }}</p>
                            </th>
                        </tr>
                        <tr>
                            <th class="pt-4 text-sm font-semibold text-gray-900 align-top">
                                Quotation Date :</th>
                            <td class="pt-4 text-left text-sm text-gray-900 align-top">
                                {{ $quotation->issue_date ? \Carbon\Carbon::parse($quotation->issue_date)->format('d F Y') : '-' }}
                            </td>
                            </th>
                        <tr>
                            <th class="pt-4 text-sm font-semibold text-gray-900 align-top">
                                Valid Until :</th>
                            <td class="pt-4 text-left text-sm text-gray-900 align-top">
                                {{ $quotation->issue_date ? \Carbon\Carbon::parse($quotation->expiry_date)->format('d F Y') : '-' }}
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
                                        @if ($quotation->quotationItems->count() > 0)
                                            @foreach ($quotation->quotationItems as $quotationItem)
                                                <tr class="border-b">
                                                    <td
                                                        class="w-6/12 px-3 py-1.5 text-left text-sm capitalize align-top">
                                                        <p class="font-semibold text-gray-900">
                                                            {{ $quotationItem->product->name }}</p>

                                                        <p class="py-2 hidden lg:table-cell">
                                                            {!! nl2br(e($quotationItem->description)) !!}</p>

                                                        <div class="whitespace-nowrap lg:hidden py-2">
                                                            <div
                                                                class="whitespace-nowrap h-40 w-full overflow-y-auto rounded-md border p-2">
                                                                {!! nl2br(e($quotationItem->description)) !!}</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td
                                                        class=" px-3 py-1.5 text-center text-sm align-top whitespace-nowrap">
                                                        {{ $quotationItem->quantity }}</td>
                                                    <td
                                                        class="w-2/12 px-3 py-1.5 text-center text-sm align-top whitespace-nowrap">
                                                        RM
                                                        {{ number_format($quotationItem->price, 2) }}
                                                    </td>
                                                    <td
                                                        class="w-2/12 px-3 py-1.5 text-sm text-center align-top whitespace-nowrap">
                                                        RM {{ number_format($quotationItem->discount, 2) }}</td>
                                                    <td
                                                        class="w-2/12 px-3 py-1.5 text-sm text-center align-top whitespace-nowrap">
                                                        RM {{ number_format($quotationItem->total_amount, 2) }}</td>

                                                </tr>
                                                @php
                                                    $total_price += $quotationItem->price * $quotationItem->quantity;
                                                    $total_amount += $quotationItem->total_amount;
                                                    $total_discount += $quotationItem->discount;
                                                @endphp
                                            @endforeach
                                        @else
                                            <tr class="border-b">
                                                <td colspan="5" class="px-3 py-1.5 text-center text-xs">
                                                    <p class="italic text-gray-900">

                                                        You have not added any items.</p>

                                                </td>
                                            </tr>

                                        @endif

                                        <tr class="border-t">
                                            <td colspan="4" class="pt-4 px-3 text-right text-sm text-gray-500">
                                                Sub Total
                                            </td>
                                            <td class="pt-4 px-3 text-center text-sm text-gray-500 whitespace-nowrap">
                                                RM {{ number_format($total_price, 2) }}

                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="4" class="px-3 text-right text-sm text-gray-500">
                                                Discount
                                            </td>
                                            <td class="px-3 text-center text-sm text-gray-500 whitespace-nowrap">
                                                RM {{ number_format($total_discount, 2) }}

                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="4"
                                                class="px-3 text-right text-sm font-semibold text-gray-900">
                                                Total
                                            </td>
                                            <td class="px-3 text-center text-sm text-gray-900 whitespace-nowrap">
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

            @if ($quotation->remark)
                <div>
                    <div class="">
                        <label for="price" class="block text-sm font-medium leading-6 text-gray-900">Notes /
                            Terms</label>
                        <div class="mt-2">
                            <p class="text-sm">{!! nl2br(e($quotation->remark)) !!}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- <div>
                    <div class="text-center">
                        <div class="mt-2 text-gray-500">
                            <p class="text-sm">{!! nl2br(e($quotation->remarks)) !!}</p>
                        </div>
                    </div>
                </div> --}}
            {{-- </div> --}}
        </div>
    </div>
</div>