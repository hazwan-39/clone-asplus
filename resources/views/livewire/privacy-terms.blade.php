<div>
    <button wire:click="openTerms(true)" type="button" class="font-semibold">Terms of Service</button>


    @if ($show)
        <div class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div
                        class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                        <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                            <button type="button" wire:click="openTerms(false)"
                                class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:ml-2 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">
                                    Terms & Conditions</h3>
                                <div class="mt-2 space-y-2">
                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">Introduction</p>
                                        <p class="text-sm text-slate-500 text-justify">These Terms & Conditions govern
                                            your use of the AkaunSimple cloud-based accounting software and services in
                                            Malaysia. By accessing or using our services, you agree to be bound by these
                                            terms.</p>
                                    </div>

                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">User Accounts</p>
                                        <p class="text-sm text-slate-500 text-justify">To access our services, you must
                                            create an account. You are responsible for
                                            maintaining the confidentiality of your account credentials and for all
                                            activities
                                            that occur under your account.</p>
                                    </div>

                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">Payments and Billing</p>
                                        <p class="text-sm text-slate-500 text-justify">Our services may require you to
                                            pay subscription fees or other charges. You agree to
                                            pay all applicable fees and taxes, and you authorize us to charge your
                                            payment
                                            method on file. We reserve the right to modify our pricing at any time.</p>
                                    </div>

                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">Intellectual Property</p>
                                        <p class="text-sm text-slate-500 text-justify">All intellectual property rights
                                            in the AkaunSimple software and services are owned
                                            by AkaunSimple or its licensors. You may not modify, reproduce, distribute,
                                            or
                                            create derivative works from our services without prior written consent.</p>
                                    </div>

                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">Prohibited Activities</p>
                                        <p class="text-sm text-slate-500 text-justify">You may not use our services for
                                            any illegal or unauthorized purposes, including but
                                            not limited to activities that infringe upon intellectual property rights,
                                            engage in
                                            fraudulent or deceptive practices, or compromise the security of our
                                            systems.</p>
                                    </div>

                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">Limitation of Liability</p>
                                        <p class="text-sm text-slate-500 text-justify">AkaunSimple shall not be liable
                                            for any direct, indirect, incidental, consequential,
                                            or exemplary damages arising from your use of our services, including but
                                            not
                                            limited to damages for loss of profits, data, or other intangible losses.
                                        </p>
                                    </div>

                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">Service Modifications and
                                            Termination</p>
                                        <p class="text-sm text-slate-500 text-justify">We reserve the right to modify,
                                            suspend, or discontinue our services at any time,
                                            with or without notice. We may also terminate your access to the services if
                                            you
                                            violate these Terms & Conditions.</p>
                                    </div>

                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">Amendments to Terms</p>
                                        <p class="text-sm text-slate-500 text-justify">We may update these Terms &
                                            Conditions from time to time to reflect changes in our
                                            practices or for other operational, legal, or regulatory reasons. The
                                            updated terms
                                            will be effective upon posting, and your continued use of our services
                                            constitutes
                                            acceptance of the revised terms.</p>
                                    </div>

                                    <div class="text-justify">
                                        <p class="text-sm font-semibold text-slate-700">Governing Law</p>
                                        <p class="text-sm text-slate-500 text-justify">These Terms & Conditions shall be
                                            governed by and construed in accordance with the
                                            laws of Malaysia.</p>
                                    </div>
                                </div>
                                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                    <button type="button" wire:click="openTerms(false)"
                                        class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
