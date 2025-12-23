<div class="lg:hidden">
    <label for="selected-tab" class="sr-only">Select a tab</label>
    <select id="selected-tab" name="selected-tab"
        class="mt-1 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-purple-500 text-sm">
        <option value="{{ route('profile.show') }}" {{ request()->is('profile') ? 'selected' : '' }}>
            My Profile
        </option>
        <option value="{{ route('user.companies.edit', encrypt(auth()->user()->team->id)) }}"
            {{ request()->is('companies/*') ? 'selected' : '' }}>
            Company Settings
        </option>
        <option value="{{ route('user.subscription.index') }}"
            {{ request()->is('subscription*') || request()->is('subscription-*') ? 'selected' : '' }}>
            Subscription
        </option>
        <option value="{{ route('user.teams.index') }}" {{ request()->is('teams*') ? 'selected' : '' }}>
            Team Members
        </option> 
        <option value="{{ route('user.teams.index') }}" {{ request()->is('teams*') ? 'selected' : '' }}>
            Prefix
        </option>
    </select>
</div>
<div class="hidden lg:block">
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('profile.show') }}"
                class="{{ request()->is('profile') ? 'border-blueGray-500 text-blueGray-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">My
                Profile</a>
            <a href="{{ route('user.companies.edit', encrypt(auth()->user()->team->id)) }}"
                class="{{ request()->is('companies*') ? 'border-blueGray-800 text-blueGray-800' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">Company
                Settings</a>
            <a href="{{ route('user.subscription.index') }}"
                class="{{ request()->is('subscription*') || request()->is('subscription-*') ? 'border-blueGray-800 text-blueGray-800' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">Subscription</a>

            {{-- @if (auth()->user()->company->activeSubscription && auth()->user()->company->activeSubscription->package->max_employee > 1) --}}
            <a href="{{ route('user.teams.index') }}"
                class="{{ request()->is('teams*') ? 'border-blueGray-800 text-blueGray-800' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">Team
                Members</a> 
            {{-- @endif --}}

            <a href="{{ route('user.companies.edit-prefix', encrypt(auth()->user()->team->id)) }}"
                class="{{ request()->is('prefix/*') ? 'border-blueGray-800 text-blueGray-800' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Prefix</a>
        </nav>
    </div>
</div>


@push('scripts')
    <script>
        // Add JavaScript to handle select change event and navigate to the selected page
        const selectTab = document.getElementById("selected-tab");
        selectTab.addEventListener("change", function() {
            window.location.href = selectTab.value;
        });
    </script>
@endpush