<div class="">
    <div class="flex items-center text-sm font-medium capitalize text-gray-500 sm:mr-6 space-x-4 truncate">
        <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" viewBox="0 0 20 20"
            fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd"
                d="M4 16.5v-13h-.25a.75.75 0 010-1.5h12.5a.75.75 0 010 1.5H16v13h.25a.75.75 0 010 1.5h-3.5a.75.75 0 01-.75-.75v-2.5a.75.75 0 00-.75-.75h-2.5a.75.75 0 00-.75.75v2.5a.75.75 0 01-.75.75h-3.5a.75.75 0 010-1.5H4zm3-11a.5.5 0 01.5-.5h1a.5.5 0 01.5.5v1a.5.5 0 01-.5.5h-1a.5.5 0 01-.5-.5v-1zM7.5 9a.5.5 0 00-.5.5v1a.5.5 0 00.5.5h1a.5.5 0 00.5-.5v-1a.5.5 0 00-.5-.5h-1zM11 5.5a.5.5 0 01.5-.5h1a.5.5 0 01.5.5v1a.5.5 0 01-.5.5h-1a.5.5 0 01-.5-.5v-1zm.5 3.5a.5.5 0 00-.5.5v1a.5.5 0 00.5.5h1a.5.5 0 00.5-.5v-1a.5.5 0 00-.5-.5h-1z"
                clip-rule="evenodd" />
        </svg>
        {{ auth()->user()->company->name }}

    </div>
    <div class="text-xs font-semibold leading-6 pt-2">
       Subscription : <span class="text-xs font-semibold leading-6 bg-blueGray-800 rounded-lg p-1 px-2 text-white hover:bg-blueGray-800 hover:text-white"> {{ auth()->user()->company->lastSubscribed->package->name }}</span><br>
       Expiry: 
       @if(auth()->user()->company->lastSubscribed->package->is_lifetime == 0)
            {{ \Carbon\Carbon::parse(auth()->user()->company->lastSubscribed->end_date)->format('d/m/Y') }}
        @else
            -
        @endif
    </div>
    <div class="lg:flex lg:flex-1 lg:justify-start pt-4">
        <a href="{{ route('user.companies.edit', encrypt(auth()->user()->team->id)) }}"
            class="flex items-center text-xs font-semibold leading-6 border border-blueGray-500 rounded-lg px-1 py-1 text-blueGray-800">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
              </svg>
            Edit Profile</a>
        <a href="https://support.asplus.my/" target="_blank"
            class="flex items-center text-xs font-semibold leading-6 border border-blueGray-500 rounded-lg px-1 py-1 text-blueGray-800 ml-sm-1 mt-sm-1">
            <i class="fa fa-question-circle"></i>
            &nbsp;Help Center</a>
    </div>
</div>