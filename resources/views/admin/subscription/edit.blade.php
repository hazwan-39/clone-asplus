@extends('layouts.admin')
@section('content')
<div class="row">
    <section class="flex flex-col my-4">
        <ol class="list-none p-0 inline-flex text-sm mb-2">
            <li class="flex items-center text-gray-800 hover:text-gray-600">
                <a href="">
                    Home
                </a>
            </li>
            <li class="flex items-center text-gray-800">
                <svg class="fill-current w-3 h-3 mx-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path
                        d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z" />
                </svg>
            <li class="flex items-center text-gray-800 hover:text-gray-600">
                <a href="">
                   {{ trans('global.edit') }}
                    {{ trans('cruds.subscription.title_singular') }}
                </a>
            </li>
        </ol>
    </section>

     <div class="py-12 md:py-0">
        <div class=" lg:flex lg:gap-x-16 lg:px-8 bg-white border rounded-lg p-4">
            <div class="lg:flex-auto py-4 md:py-0">
                <div class="mx-auto max-w-2xl space-y-16 sm:space-y-20 lg:mx-0 lg:max-w-none">
                    @livewire('subscription.edit', [$subscription])
                </div>
            </div>
        </div>
     </div>
</div>
@endsection