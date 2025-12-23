@extends('layouts.app')

@section('content')
    <div class="flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
        {{-- <div>
        <div class="flex justify-center">
            <img class="h-20 w-auto" src="{{ asset('logo/logo.png') }}" alt="akaunsimple">
        </div>
    </div> --}}

        <div class="sm:mx-auto sm:w-full sm:max-w-[480px]">
            <div class="bg-white px-6 py-1 shadow sm:rounded-lg">
                <div class="flex justify-center">
                    <img class="h-20 w-auto" src="{{ asset('logo/logo.png') }}" alt="akaunsimple">
                </div>
                {{-- <div class="flex justify-center">
                <img  src="{{ asset('logo/akaunsimple-register.jpeg') }}" alt="akaunsimple">
            </div>

            <div class="flex justify-center">
                <img  src="{{ asset('logo/akaunsimple-register-2.jpeg') }}" alt="akaunsimple">
            </div>

            <div class="flex justify-center">
                <img  src="{{ asset('logo/akaunsimple-register-3.jpeg') }}" alt="akaunsimple">
            </div> --}}

                <h2 class="mt-2 text-xl font-bold leading-9 tracking-tight text-gray-900 text-center">Register
                    account</h2>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Your Name</label>
                        <div class="mt-2">
                            <input id="name" name="name" type="text" autocomplete="name" autofocus
                                value="{{ old('name') }}"
                                class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                            @error('name')
                                <div class="text-red-500">
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email
                            address</label>
                        <div class="mt-2">
                            <input id="email" name="email" type="email" autocomplete="email" autofocus
                                value="{{ old('email') }}"
                                class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                            @error('email')
                                <div class="text-red-500">
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="industry_id" class="block text-sm font-medium leading-6 text-gray-900">Industry</label>
                        <div class="mt-2">
                            <select id="industry_id" name="industry_id"
                                class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6"
                                onchange="checkOther(this)">
                                <option value="">Select Industry</option>
                                @foreach ($industries as $industry)
                                    <option value="{{ $industry->id }}"
                                        {{ old('industry_id') == $industry->id ? 'selected' : '' }}>{{ $industry->name }}
                                    </option>
                                @endforeach
                                <option value="Others" {{ old('industry_id') == 'Others' ? 'selected' : '' }}>Others
                                </option>
                            </select>
                            <div id="otherIndustryInput"
                                style="display: {{ old('industry_id') == 'Others' ? 'block' : 'none' }}">
                                <label for="other_industry"
                                    class="block text-sm font-medium leading-6 text-gray-900 mt-2">Other Industry</label>
                                <input id="other_industry" name="other_industry" type="text"
                                    class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6"
                                    value="{{ old('other_industry') }}">
                            </div>
                            @error('industry_id')
                                <div class="text-red-500">
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            @error('other_industry')
                                <div class="text-red-500">
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="financial_end" class="block text-sm font-medium leading-6 text-gray-900">Financial Year
                            End</label>
                        <div class="mt-2">
                            <select id="financial_end" name="financial_end"
                                class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                                <option value="">Select Month</option>
                                @foreach ($listMonthly as $month)
                                    <option value="{{ $month }}"
                                        {{ old('financial_end') == $month ? 'selected' : '' }}
                                        {{ $month == 'December' ? 'selected' : '' }}>{{ $month }}</option>
                                @endforeach
                            </select>
                            @error('financial_end')
                                <div class="text-red-500">
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="company_name" class="block text-sm font-medium leading-6 text-gray-900">Company
                            Name</label>
                        <div class="mt-2">
                            <input id="company_name" name="company_name" type="text" autocomplete="company_name"
                                autofocus value="{{ old('company_name') }}"
                                class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6">
                            @error('company_name')
                                <div class="text-red-500">
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- <div>
                        <label for="url"
                            class="block text-sm font-medium leading-6 text-gray-900">URL/Subdomain</label>
                        <div class="mt-2 flex relative">
                            <span
                                class="min-w-0 flex-grow rounded-none rounded-l-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-blueGray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-xs sm:leading-6 px-2 pr-8">
                                https://
                            </span>
                            <input id="url" name="url" type="text" value="{{ old('url') }}"
                                class="block w-full inline-flex items-center border border-r-0 border-l-0 border-gray-300 px-3 text-gray-500 sm:text-sm focus:ring-blueGray-600 ">
                            <span
                                class="min-w-0 flex-grow rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-blueGray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-xs sm:leading-6 px-2 pr-20">
                                {{ request()->getHost() }}
                            </span>
                        </div>
                        @error('url')
                            <div class="text-red-500">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div> --}}

                    <div>
                        <label for="password" class="block text-sm font-medium leading-6 text-gray-900">Password</label>
                        <div class="mt-2 flex relative items-center ">
                            <input id="password" name="password" type="password"
                                class="block w-full inline-flex items-center border border-r-0 border-gray-300 px-3 text-gray-500 sm:text-sm focus:ring-blueGray-600 ">
                            <span
                                class="min-w-0 flex-grow rounded-none rounded-r-md border-0 py-3 text-gray-900 ring-1 ring-inset ring-blueGray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6 px-4">
                                <i class="far fa-eye text-gray-600 cursor-pointer" onclick="togglePasswordVisibility()"
                                    id="togglePasswordIcon"></i>
                            </span>
                        </div>
                        <p class="text-sm leading-6 text-gray-600">Minimum length is 8 characters.</p>
                        @error('password')
                            <span class="text-red-500">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium leading-6 text-gray-900">Confirmation Password</label>
                        <div class="mt-2 flex relative items-center ">
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                class="block w-full inline-flex items-center border border-r-0 border-gray-300 px-3 text-gray-500 sm:text-sm focus:ring-blueGray-600 ">
                            <span
                                class="min-w-0 flex-grow rounded-none rounded-r-md border-0 py-3 text-gray-900 ring-1 ring-inset ring-blueGray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-600 sm:text-sm sm:leading-6 px-4">
                                <i class="far fa-eye text-gray-600 cursor-pointer" onclick="togglePasswordVisibility2()"
                                    id="togglePasswordIcon2"></i>
                            </span>
                        </div>
                        {{-- <p class="text-sm leading-6 text-gray-600">Minimum length is 8 characters.</p> --}}
                        @error('password')
                            <span class="text-red-500">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    {{-- <div class="border-t py-4 border-b">
                        <fieldset>
                            <legend class="block text-sm font-medium leading-6 text-gray-900">Plan Subscribe Offer</legend>
                            <div class="space-y-5 pt-2">
                                @foreach ($packages as $package)
                                    <div class="flex items-center space-x-4">
                                        @if ($package->price > 0)
                                            <div class="relative flex items-start py-1">
                                                <div class="flex h-6 items-center">
                                                    <input type="radio" id="plan_monthly_{{ $package->id }}"
                                                        name="plan" value="{{ $package->id }}"
                                                        onchange="updateType('monthly')"
                                                        {{ old('plan') == $package->id ? 'checked' : '' }}
                                                        class="h-4 w-4 border-blueGray-800 text-blueGray-800 focus:ring-blueGray-800">
                                                </div>
                                                <div
                                                    class="ml-3 text-sm leading-6 rounded-md border text-blueGray-800 border-blueGray-800 px-2">
                                                    <label for="plan_monthly_{{ $package->id }}"
                                                        class="text-sm">{{ $package->name }} - Monthly</label>
                                                    <p>RM {{ number_format($package->price) }} Per Month</p>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($package->annual_price > 0)
                                            <div class="relative flex items-start py-1">
                                                <div class="flex h-6 items-center">
                                                    <input type="radio" id="plan_yearly_{{ $package->id }}"
                                                        name="plan" value="{{ $package->id }}"
                                                        onchange="updateType('yearly')"
                                                        {{ old('plan') == $package->id ? 'checked' : '' }}
                                                        class="h-4 w-4 border-blueGray-800 text-blueGray-800 focus:ring-blueGray-800">
                                                </div>
                                                <div
                                                    class="ml-3 text-sm leading-6 rounded-md border text-blueGray-800 border-blueGray-800 px-2">
                                                    <label for="plan_yearly_{{ $package->id }}"
                                                        class="text-sm">{{ $package->name }} - Yearly</label>
                                                    <p>RM {{ number_format($package->annual_price) }} Per Year</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <input type="hidden" name="type" id="type" value="monthly"> <!-- Default value -->
                        </fieldset>
                        @error('plan')
                            <span class="text-red-500">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                        <p class="text-xs text-gray-500 py-1">Note : You will be taken to the online payment gateway after
                            this.</p>
                    </div> --}}
                    
                    {{-- <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <strong>ReCaptcha:</strong>
                                <div class="g-recaptcha" data-sitekey="6LfJ9ZkrAAAAABIhVwWOSPttelzzB1EM0Giklc56"></div>
                                    @if ($errors->has('g-recaptcha-response'))
                                        <span class="text-red-500">
                                            <small>{{ $errors->first('g-recaptcha-response') }}</small>
                                        </span>
                                    @endif
                                </div>  
                            </div>
                        </div>
                    <div> --}}

                    <div>
                        <div class="relative flex items-start py-1">
                            <div class="flex h-6 items-center">
                                <input id="agreement" name="agreement" type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 text-blueGray-800 focus:ring-blueGray-800">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="agreement" class="text-xs">By clicking Register Now, you agree to the
                                    AkaunSimple

                                   <span class="flex gap-x-1"> @livewire('privacy-terms') @livewire('privacy-policy')</span>


                                </label>
                            </div>
                        </div>
                        @error('agreement')
                            <div class="text-red-500">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="">
                        <button type="submit"
                            class="flex w-full justify-center rounded-md bg-blueGray-800 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-blueGray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-600">Register
                            Now</button>
                    </div>

                    <p class="text-center text-sm leading-6 text-gray-500">
                        Already register?
                        <a href="{{ route('login') }}"
                            class="font-semibold text-blueGray-600 hover:text-blueGray-500">Login now</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
@endsection
<script src='https://www.google.com/recaptcha/api.js'></script>
<script>
    function checkOther(select) {
        var otherIndustryInput = document.getElementById('otherIndustryInput');
        if (select.value === 'Others') {
            otherIndustryInput.style.display = 'block';
        } else {
            otherIndustryInput.style.display = 'none';
            document.getElementById('other_industry').value = ''; // Clear the input field
        }
    }

    function updateType(type) {
        document.getElementById('type').value = type;
    }
</script>