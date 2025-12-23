<div class="sm:col-span-2  md:col-span-2 lg:col-span-4 xl:col-span-2">
    <div class="h-full card shadow rounded-md p-4">
        <div class="card-header flex justify-between">
            <h4 class="font-medium dark:text-slate-300">Recent Invoice</h4>
            <a href="{{ route('user.sales.invoices.index', ['status' => 'All']) }}" class="text-sm font-semibold leading-6 text-blueGray-800">View all</a>
        </div>
        <div class="flex flex-col card-body">
            <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block py-2 min-w-full sm:px-6 lg:px-8">
                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-blueGray-100">
                              <tr>
                                  <th scope="col" class="w-1/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> No</th>
                                  <th scope="col" class="w-1/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Status</th>
                                  <th scope="col" class="w-2/12 hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell"> Date</th>
                                  <th scope="col" class="w-6/12 hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell"> Customer</th>
                                  <th scope="col" class="w-6/12 py-3.5 px-3 text-left text-sm font-semibold text-gray-900"> Customer Details</th>
                                  <th scope="col" class="w-2/12 hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Amount Due</th>
                                  <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                    <span class="sr-only">Edit</span>
                                  </th>
                              </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                              @forelse($invoices as $key => $invoice)
                                  <tr>
                                      <td class="px-3 py-4 text-sm text-gray-500 align-top">{{ $invoices->firstItem() + $key  }}</td>
                                      <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">{!! StatusHelper::statusinvoice($invoice->status) !!}</td>
                                      <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">{{ \Carbon\Carbon::parse($invoice->issue_date)->format('d/m/Y') }}</td>
                                      <td class="w-full max-w-0 py-4 px-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none align-top capitalize">
                                            {{ $invoice->customer->name ?? '-' }}
                                          <p class="text-gray-500 font-light normal-case">{{ $invoice->customer->company_name ?? '-' }}</p>
                                          <p class="text-gray-500 font-light lowercase">{{ $invoice->customer->email ?? '-' }}</p>
                                          <dl class="font-normal lg:hidden">
                                          <dt class="sr-only">status</dt>
                                          <dd class="mt-1 text-gray-700">Status : {!! StatusHelper::statusInvoice($invoice->status) !!}</dd>
                                          <dt class="sr-only sm:hidden">amount</dt>
                                          <dd class="mt-1 text-gray-500">Amount Due : RM {{  number_format($invoice->total_amount, 2) }}</dd>
                                          <dt class="sr-only sm:hidden">date</dt>
                                          <dd class="mt-1 text-gray-500">Date : {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d/m/Y') }}</dd>
                                          </dl>
                                      </td>
                                      <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell align-top">
                                          <div class="flex justify-between">
                                              <span> RM </span>
                                              <span> {{  number_format($invoice->total_amount, 2) }}</span>
                                          </div>
                                      </td>
                                      <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0 align-top">
                                          {{-- <a href="{{ route("user.sales.invoices.edit", $invoice) }}"
                                              class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                              </svg>
                                          <a> --}}
                                          <a href="{{ route("user.sales.invoices.show", $invoice) }}"
                                              class="text-blueGray-800 hover:text-blueGray-800 flex items-center space-x-2">
                                              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                                  <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                                                  <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z" clip-rule="evenodd" />
                                              </svg>
                                          <a>
                                      </td>
                                  </tr>
                              @empty
                                  <tr>
                                      <td colspan="6" class="px-3 py-6 text-center text-sm font-medium">No entries found.</td>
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
