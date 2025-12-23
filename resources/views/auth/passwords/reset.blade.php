@extends('layouts.app')

@section('content')
<div class="flex min-h-screen">
    <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
        <div class="mx-auto w-full max-w-sm lg:w-96">
            <div>
                <div class="flex justify-center">
                    <img class="h-24 w-auto" src="{{ asset('logo/logo.png') }}" alt="akaunsimple">
                </div>
                <h2 class="mt-2 text-2xl font-bold leading-9 tracking-tight text-gray-900 text-center">{{ __('global.reset_password') }}</h2>
            </div>

            <div class="mt-10">
                <div>
                    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <div>
                            <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email address</label>
                            <div class="mt-2">
                                <input id="email" name="email" type="email" autocomplete="email" required autofocus value="{{ $email }}" class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                                @error('email')
                                    <div class="text-red-500">
                                        <small>{{ $message }}</small>
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium leading-6 text-gray-900">{{ __('global.login_password') }}</label>
                            <div class="mt-2 flex relative">
                                <input id="password" name="password" type="password" required class="block w-full inline-flex items-center border border-r-0 border-gray-300 px-3 text-gray-500 sm:text-sm">
                                <span class="min-w-0 flex-grow rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-blueGray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-sky-500 sm:text-sm sm:leading-6 px-4">
                                    <i class="far fa-eye text-gray-600 cursor-pointer" onclick="togglePasswordVisibility()" id="togglePasswordIcon"></i>
                                </span>
                            </div>
                            {{-- <p class="text-sm leading-6 text-gray-600">Minimum length is 8 characters.</p> --}}
                            @error('password')
                                <span class="text-red-500">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium leading-6 text-gray-900">{{ __('global.confirm_password') }}</label>
                            <div class="mt-2 flex relative">
                                <input id="password_confirmation" name="password_confirmation" type="password" required class="block w-full inline-flex items-center border border-r-0 border-gray-300 px-3 text-gray-500 sm:text-sm">
                                <span class="min-w-0 flex-grow rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-blueGray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-sky-500 sm:text-sm sm:leading-6 px-4">
                                    <i class="far fa-eye text-gray-600 cursor-pointer" onclick="togglePasswordVisibility2()" id="togglePasswordIcon2"></i>
                                </span>
                            </div>
                            {{-- <p class="text-sm leading-6 text-gray-600">Minimum length is 8 characters.</p> --}}
                            @error('password')
                                <span class="text-red-500">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>

                        <div class="">
                            <button type="submit" class="flex w-full justify-center rounded-md bg-blueGray-800 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-blueGray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-600">{{ __('global.reset_password') }}</button>
                        </div>

                        <p class="text-center text-sm leading-6 text-gray-500">
                            Already register?
                            <a href="{{ route('login') }}" class="font-semibold text-blueGray-600 hover:text-blueGray-500">Login now</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="relative hidden w-0 flex-1 lg:block">
        <img class="absolute inset-0 h-full w-full object-cover" src="{{ asset('img.jpg') }}" alt="">
    </div>
</div>
@endsection
