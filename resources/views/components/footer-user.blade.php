<footer class="block py-4">
    <div class="container mx-auto px-4">
        <hr class="mb-4 border-b-1 border-blueGray-200">
        <div class="flex flex-wrap items-center md:justify-between justify-center">
            <div class="w-full  px-4 text-center">
                <a class="md:block text-left mr-0 inline-block whitespace-nowrap text-sm uppercase font-bold"
                    href="{{ config('app.url') }}" target="_blank">
                    <img class="mx-auto h-12 w-auto" src="{{ asset('logo/logo.png') }}"
                        alt="Your Company">
                </a>
                {{--
                <p class="text-sm text-gray-900"> Generate your FREE invoice at <a href="{{ config('app.url') }}" class="text-blueGray-900 font-semibold" target="_blank"><u>{{ config('app.url') }}</u></a></p>
                --}}
            </div>
        </div>
    </div>
</footer>