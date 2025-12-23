<!DOCTYPE html>
<html class="h-full">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#000000" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('css/user-app.css') }}" />
    <title>Akaun Simple | Saas</title>

    @include('includes.favicon')

    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.2/dist/alpine.min.js" defer></script>
    <style>
        /* Hide the mobile menu by default */
        #mobile-menu {
            display: none;
        }

        /* Show the mobile menu when the "hidden" class is not applied */
        #mobile-menu:not(.hidden) {
            display: block;
        }
    </style>
    @livewireStyles
    @stack('styles')


</head>

<body class="text-blueGray-800 h-full">

     <div id="app">
        <div class="relative">
            {{-- <x-user-nav /> --}}

            <div class="relative px-4 md:px-10 md:pt-2 w-full min-h-full mx-auto max-w-7xl ">

                @yield('content')

                <x-footer-user />
            </div>
        </div>
    </div>

    <form id="logoutform" action="{{ route('logout') }}" method="POST" style="display: none;">
        {{ csrf_field() }}
    </form>
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.js"></script>
    @livewireScripts
        @yield('scripts')
        @stack('scripts')
        <script>
            function closeAlert(event){
                let element = event.target;
                while(element.nodeName !== "BUTTON"){
                element = element.parentNode;
                }
                element.parentNode.parentNode.removeChild(element.parentNode);
            }
        </script>
</body>

</html>
