<div class="sm:col-span-2  md:col-span-2 lg:col-span-4 xl:col-span-1 ">
    <div class="h-full card shadow rounded-md p-4">
        <div class="card-header flex justify-between">
            <h4 class="font-medium dark:text-slate-300">Recent Money In</h4>
            <a href="{{ route('user.transaction.transactions.type', ['type' => 'income']) }}" class="text-sm font-semibold leading-6 text-blueGray-800">View all</a>
        </div>
        <div class="flex flex-col card-body">
            <div class="overflow-x-auto">
                <div class="inline-block py-2 min-w-full">
                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-blueGray-100">
                                <tr>
                                    <th scope="col" class="w-1/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> No</th>
                                    <th scope="col" class="w-2/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Ref No.</th>
                                    <th scope="col" class="w-1/12 hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell"> Date</th>
                                    <th scope="col" class="w-6/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Description</th>
                                    <th scope="col" class="w-2/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Amount</th>
                                </tr>
                            </thead>
                          <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($transactions as $key => $transaction)
                                <tr>
                                    <td class="px-3 py-4 text-sm text-gray-500 align-top">{{ $transactions->firstItem() + $key  }}</td>
                                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">{{ $transaction->reference_number ?? '-'}}</td>
                                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">{{ \Carbon\Carbon::parse($transaction->date)->format('d/m/Y') }}</td>
                                    <td class="w-full max-w-0 py-4 px-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top capitalize">
                                        {{ $transaction->description ?? '-' }}
                                        <dl class="font-normal lg:hidden">
                                            <dt class="sr-only">reference no</dt>
                                            <dd class="mt-1 truncate text-gray-700">Reference No : {{ $transaction->reference_number ?? '-'}}</dd>
                                            <dt class="sr-only sm:hidden">amount</dt>
                                            <dd class="mt-1 truncate text-gray-500">Amount : RM {{  number_format($transaction->amount, 2) }}</dd>
                                            <dt class="sr-only sm:hidden">date</dt>
                                            <dd class="mt-1 text-gray-500">Date : {{ \Carbon\Carbon::parse($transaction->date)->format('d/m/Y') }}</dd>
                                        </dl>
                                    </td>
                                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                                        <div class="flex justify-between">
                                            <span> RM </span>
                                            <span> {{  number_format($transaction->amount, 2) }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-6 text-center text-sm font-medium">No entries found.</td>
                                </tr>
                            @endforelse
                          </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> <!--end inner-grid-->
</div>
