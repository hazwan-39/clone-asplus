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
                    @if(session('status'))
                    <div class="text-white px-6 py-2 border-0 rounded relative mb-4 bg-green-500 flex space-x-2 items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                            <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                          </svg>
                        <span class="inline-block align-middle mr-8 text-sm">
                            {{ session('status') }}
                        </span>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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

                        <div class="">
                            <button type="submit" class="flex w-full justify-center rounded-md bg-blueGray-800 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-blueGray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-600">{{ __('global.send_password') }}</button>
                        </div>

                        <p class="text-center text-sm leading-6 text-gray-500">
                            {{-- Already register? --}}
                            <a href="{{ route('login') }}" class="font-semibold text-blueGray-600 hover:text-blueGray-500">Back to sign in</a>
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
