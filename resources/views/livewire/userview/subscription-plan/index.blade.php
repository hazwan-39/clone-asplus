<div class="mx-auto max-w-7xl">
    <table class="min-w-full divide-y divide-gray-300">
      <thead class="bg-blueGray-100">
        <tr>
          <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Package Plan</th>
          <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Package Status</th>
          <th scope="col" class="hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell"> Amount</th>
          <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Payment Status</th>
          <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
            <span class="sr-only">Edit</span>
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 bg-white">
        @forelse($subscriptions as $key => $subscription)
            <tr>
                <td class="w-full max-w-0 py-4 px-3 text-sm text-gray-500 sm:w-auto sm:max-w-none align-top">
                    <p class="font-medium text-gray-900 uppercase">{{ $subscription->package->name ?? '-' }}</p>
                    <p class="whitespace-nowrap text-xs">{{ \Carbon\Carbon::parse($subscription->start_date)->format('d F Y') }} until {{ \Carbon\Carbon::parse($subscription->end_date)->format('d F Y') }}</p>
                    <dl class="font-normal lg:hidden text-xs">
                        <dt class="sr-only">package status</dt>
                        <dd class="mt-1 truncate text-gray-500">Package Status : {!! StatusHelper::statusSubscription($subscription->status) !!}</dd>
                        <dt class="sr-only sm:hidden">amount</dt>
                        <dd class="mt-3 truncate text-gray-500">Amount : RM {{  number_format($subscription->price, 2) }}</dd>
                        <dt class="sr-only">payment status</dt>
                        <dd class="mt-1 truncate text-gray-500">Payment Status : {!! StatusHelper::statusSubscriptionPayment($subscription->status_payment) !!}</dd>
                    </dl>
                </td>
                <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                    {!! StatusHelper::statusSubscription($subscription->status) !!}
                </td>
                <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                    RM {{ $subscription->price }}
                </td>
                <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                    {!! StatusHelper::statusSubscriptionPayment($subscription->status_payment) !!}
                </td>
                <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0 align-top">
                <div class="flex flex-none items-center gap-x-4">
                    <a href="{{ route('user.package-plan.index') }}"
                        class="rounded-md bg-blueGray-800 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-700">Upgrade
                        / Renew</a>
                    @if($subscription->status_payment == 'approved')
                        <a href="{{ route('user.subscription.show', $subscription->order_ref)}}" target="_blank"
                            class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block">View
                            receipt</a>
                    @endif
                </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-3 py-6 text-center text-sm font-medium">No entries found.</td>
            </tr>
        @endforelse
      </tbody>
    </table>

    <div class="">
        <div class="pt-3">
            {{ $subscriptions->links() }}
        </div>
    </div>
</div>
