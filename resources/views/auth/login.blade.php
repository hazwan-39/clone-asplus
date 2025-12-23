@extends('layouts.app')

@section('content')
<div class="flex min-h-screen">
    <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
        <div class="mx-auto w-full max-w-sm lg:w-96">
            <div>
                <div class="flex justify-center">
                    <img class="h-24 w-auto" src="{{ asset('logo/logo.png') }}" alt="akaunsimple">
                </div>
                <h2 class="mt-2 text-2xl font-bold leading-9 tracking-tight text-gray-900 text-center">Sign in to your account</h2>
            </div>

            <div class="mt-10">
                <div>
                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email address</label>
                            <div class="mt-2">
                                <input id="email" name="email" type="email" autocomplete="email" required autofocus value="{{ old('email') }}" class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                                @error('email')
                                    <div class="text-red-500">
                                        <small>{{ $message }}</small>
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium leading-6 text-gray-900">Password</label>
                            <div class="mt-2">
                                <div class="mt-2 flex relative">
                                    <input id="password" name="password" type="password" autocomplete="current-password" required class="block w-full inline-flex items-center border border-r-0 border-gray-300 px-3 text-gray-500 sm:text-sm">
                                    <span class="min-w-0 flex-grow rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-blueGray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-sky-500 sm:text-sm sm:leading-6 px-4">
                                        <i class="far fa-eye text-gray-600 cursor-pointer" onclick="togglePasswordVisibility()" id="togglePasswordIcon"></i>
                                    </span>
                                </div>
                                @error('password')
                                    <span class="text-red-500">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blueGray-600 focus:ring-blueGray-600" {{ old('remember-me') ? 'checked' : '' }} >
                                <label for="remember-me" class="ml-3 block text-sm leading-6 text-gray-700">Remember me</label>
                            </div>

                            <div class="text-sm leading-6">
                                <a href="{{ route('password.request') }}" class="font-semibold text-blueGray-600 hover:text-blueGray-500">Forgot password?</a>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="flex w-full justify-center rounded-md bg-blueGray-800 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-blueGray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-600">Sign in</button>
                        </div>
                    </form>
                </div>

                <p class="text-center text-sm leading-6 text-gray-500 py-4">
                    Don't have an account yet?
                    <a href="{{ route('register') }}" class="font-semibold text-blueGray-600 hover:text-blueGray-500">Register now</a>
                </p>
            </div>
        </div>
    </div>

    <div class="relative hidden w-0 flex-1 lg:block">
        <img class="absolute inset-0 h-full w-full object-cover" src="{{ asset('img.jpg') }}" alt="">
    </div>
</div>
@endsection