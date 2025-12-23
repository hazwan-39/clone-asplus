<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-12">
            <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Prefix Configuration</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">This information will be
                        displayed publicly so be careful what you share.</p>
                </div>

                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-3">
                        <label for="prefix_invoice" class="block text-sm font-medium leading-6 text-gray-900">Invoice</label>
                        <div class="mt-2">
                            <input type="text" name="company_prefix_invoice" id="company_prefix_invoice" wire:model.defer="company.prefix_invoice"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.prefix_invoice'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.prefix_invoice') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="prefix_quotation" class="block text-sm font-medium leading-6 text-gray-900">Quotation</label>
                        <div class="mt-2">
                            <input type="text" name="prefix_quotation" id="prefix_quotation"
                                wire:model.defer="company.prefix_quotation"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.prefix_quotation'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.prefix_quotation') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="prefix_purchase_order" class="block text-sm font-medium leading-6 text-gray-900">Purchase Order</label>
                        <div class="mt-2">
                            <input type="text" name="company_prefix_purchase_order" id="company_prefix_purchase_order" autocomplete="prefix_purchase_order"
                                wire:model.defer="company.prefix_purchase_order"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if ($errors->has('company.prefix_purchase_order'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.prefix_purchase_order') }}
                            </div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="prefix_purchase_bill" class="block text-sm font-medium leading-6 text-gray-900">Bill</label>
                        <div class="mt-2">
                            <input id="prefix_purchase_bill" name="company_prefix_purchase_bill" type="text"
                                wire:model.defer="company.prefix_purchase_bill" autocomplete="prefix_purchase_bill"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.prefix_purchase_bill'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.prefix_purchase_bill') }}
                            </div>
                        @endif
                    </div>



                    <div class="sm:col-span-3">
                        <label for="prefix_receipt" class="block text-sm font-medium leading-6 text-gray-900">Receipt</label>
                        <div class="mt-2">
                            <input type="text" name="company_prefix_receipt" id="company_prefix_receipt"
                                wire:model.defer="company.prefix_receipt"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @if ($errors->has('company.prefix_receipt'))
                            <div class="text-red-500 text-sm">
                                {{ $errors->first('company.prefix_receipt') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="submit"
                class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Save</button>
        </div>
    </form>
</div>
