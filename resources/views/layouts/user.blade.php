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

<body class="text-blueGray-800 h-full bg-blueGray-50">

    <div id="app">
        <x-user-nav />
        <div class="relative bg-blueGray-50 pt-20 md:pt-10">


            <div class="relative pt-5 px-4 md:px-10 md:pt-8 mx-auto w-full min-h-full max-w-7xl ">
                @livewire('userview.subscription-inactive')
            </div>

            <div class="relative px-2 md:px-10 pt-0 md:pt-8 mx-auto w-full max-h-full max-w-7xl py-4">

                @yield('content')

            </div>

            <div class="pb-14">

            </div>
        </div>
        <x-footer />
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
