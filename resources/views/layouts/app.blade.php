<!DOCTYPE html>
<html class="h-full">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('css/user-app.css') }}" />
    <title>Akaun Simple | Saas</title>
    <link rel="stylesheet" href="{{ asset('css/user-app.css') }}" />

    @include('includes.favicon')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">


    @livewireStyles
    @stack('styles')
</head>

<body class="">
    {{-- <main> --}}
        @yield('content')
    {{-- </main> --}}

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("password");
            const togglePasswordIcon = document.getElementById("togglePasswordIcon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                togglePasswordIcon.classList.remove("far", "fa-eye");
                togglePasswordIcon.classList.add("far", "fa-eye-slash");
            } else {
                passwordInput.type = "password";
                togglePasswordIcon.classList.remove("far", "fa-eye-slash");
                togglePasswordIcon.classList.add("far", "fa-eye");
            }
        }

        function togglePasswordVisibility2() {
            const passwordInput = document.getElementById("password_confirmation");
            const togglePasswordIcon = document.getElementById("togglePasswordIcon2");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                togglePasswordIcon.classList.remove("far", "fa-eye");
                togglePasswordIcon.classList.add("far", "fa-eye-slash");
            } else {
                passwordInput.type = "password";
                togglePasswordIcon.classList.remove("far", "fa-eye-slash");
                togglePasswordIcon.classList.add("far", "fa-eye");
            }
        }
    </script>
     @livewireScripts
     @yield('scripts')
     @stack('scripts')

</body>

</html>
