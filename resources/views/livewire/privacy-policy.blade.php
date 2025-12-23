<div>
    <button wire:click="openPrivacy(true)" type="button" class="font-semibold">and
        Privacy Policy</button>


    @if ($show)
    <div class="relative z-10"  aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div
                    class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                    <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                        <button type="button" wire:click="openPrivacy(false)"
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
                                Privacy Policy</h3>
                            <div class="mt-2 space-y-2">
                                <div class="text-justify">
                                    <p class="text-sm font-semibold text-slate-700">Introduction</p>
                                    <p class="text-sm text-slate-500 text-justify">At AkaunSimple, we are
                                        committed to protecting the privacy of our customers and users of our
                                        cloud-based accounting software services in Malaysia. This Privacy
                                        Policy outlines how we collect, use, disclose, and safeguard the
                                        personal information you provide when using our services.</p>
                                </div>

                                <div class="text-justify">
                                    <p class="text-sm font-semibold text-slate-700">Information Collection</p>
                                    <p class="text-sm text-slate-500 text-justify">We may collect personal
                                        information such as your name, email address, contact details, company
                                        information, and payment details when you register for an account, make
                                        a purchase, or interact with our services. We may also collect technical
                                        information such as your IP address, browser type, and usage data for
                                        analytical purposes.</p>
                                </div>

                                <div class="text-justify">
                                    <p class="text-sm font-semibold text-slate-700">Information Usage</p>
                                    <p class="text-sm text-slate-500 text-justify">The information we collect is
                                        used to provide and improve our accounting
                                        software services, process transactions and billing, communicate with you
                                        regarding updates and promotions, and personalize your experience. We may
                                        also
                                        use aggregated and anonymized data for statistical analysis and marketing
                                        purposes.</p>
                                </div>

                                <div class="text-justify">
                                    <p class="text-sm font-semibold text-slate-700">Information Disclosure</p>
                                    <p class="text-sm text-slate-500 text-justify">We do not sell, trade, or rent
                                        your personal information to third parties.
                                        However, we may disclose your information to trusted third-party service
                                        providers who assist us in operating our business or providing services to
                                        you.
                                        We may also disclose information if required by law or to protect our rights
                                        and
                                        property.</p>
                                </div>

                                <div class="text-justify">
                                    <p class="text-sm font-semibold text-slate-700">Data Security</p>
                                    <p class="text-sm text-slate-500 text-justify">We implement industry-standard
                                        security measures to protect your personal
                                        information from unauthorized access, use, or disclosure. However, no method
                                        of
                                        transmission over the internet or electronic storage is 100% secure, and we
                                        cannot guarantee absolute security.</p>
                                </div>

                                <div class="text-justify">
                                    <p class="text-sm font-semibold text-slate-700">Access and Correction</p>
                                    <p class="text-sm text-slate-500 text-justify">You have the right to access and
                                        update your personal information stored in our
                                        systems. You can review and make changes to your account details through
                                        your
                                        account settings.</p>
                                </div>

                                <div class="text-justify">
                                    <p class="text-sm font-semibold text-slate-700">External Links</p>
                                    <p class="text-sm text-slate-500 text-justify">Our website may contain links to
                                        third-party websites, which have their own
                                        privacy policies. We are not responsible for the privacy practices or
                                        content of
                                        such websites.</p>
                                </div>

                                <div class="text-justify">
                                    <p class="text-sm font-semibold text-slate-700"> Changes to Privacy Policy</p>
                                    <p class="text-sm text-slate-500 text-justify">We may update this Privacy
                                        Policy from time to time to reflect changes in our
                                        practices or for other operational, legal, or regulatory reasons. Any
                                        changes
                                        will be posted on this page, and we encourage you to review it periodically.
                                    </p>
                                </div>
                            </div>
                            <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                <button type="button" wire:click="openPrivacy(false)" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
