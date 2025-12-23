<nav class="md:left-0 md:block md:fixed md:top-0 md:bottom-0 md:overflow-y-auto md:flex-row md:flex-nowrap md:overflow-hidden shadow-xl flex flex-wrap items-center justify-between relative md:w-64 z-10 py-4 px-6">
    <div class="md:flex-col md:items-stretch md:min-h-full md:flex-nowrap px-0 flex flex-wrap items-center justify-between w-full mx-auto">
        <button class="cursor-pointer text-black opacity-50 md:hidden px-3 py-1 text-xl leading-none bg-transparent rounded border border-solid border-transparent" type="button" onclick="toggleNavbar('example-collapse-sidebar')">
            <i class="fas fa-bars"></i>
        </button>
        <a class="md:block text-left mr-0 inline-block whitespace-nowrap text-sm uppercase font-bold" href="{{ route('admin.home') }}">
            <img class="mx-auto h-16 w-auto" src="{{ asset('logo/logo.png') }}" alt="Your Company">
        </a>
        <div class="md:flex md:flex-col md:items-stretch md:opacity-100 md:relative md:mt-4 md:shadow-none shadow absolute top-0 left-0 right-0 z-40 overflow-y-auto overflow-x-hidden h-auto items-center flex-1 rounded hidden" id="example-collapse-sidebar">
            <div class="md:min-w-full md:hidden block pb-4 mb-4">
                <div class="flex flex-wrap">
                    <div class="w-6/12">
                        <a class="md:block text-left md:pb-2 text-blueGray-700 mr-0 inline-block whitespace-nowrap text-sm uppercase font-bold p-4 px-0" href="{{ route('admin.home') }}">
                            <img class="mx-auto h-10 w-auto" src="{{ asset('logo/logo.png') }}" alt="Your Company">
                        </a>
                    </div>
                    <div class="w-6/12 flex justify-end">
                        <button type="button" class="cursor-pointer text-black opacity-50 md:hidden px-3 py-1 text-xl leading-none bg-transparent rounded border border-solid border-transparent" onclick="toggleNavbar('example-collapse-sidebar')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>



            <!-- Divider -->
            {{-- <div class="flex md:hidden">
                @if(file_exists(app_path('Http/Livewire/LanguageSwitcher.php')))
                    <livewire:language-switcher />
                @endif
            </div> --}}
            <hr class="mb-6 md:min-w-full" />
            <!-- Heading -->

            <ul class="md:flex-col md:min-w-full flex flex-col list-none">
                <li class="items-center">
                    <a href="{{ route("admin.home") }}" class="{{ request()->is("admin") ? "sidebar-nav-active" : "sidebar-nav" }}">
                        <i class="fas fa-tv"></i>
                        {{ trans('global.dashboard') }}
                    </a>
                </li>

                @can('user_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/users*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.users.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-user">
                            </i>
                            {{ trans('cruds.user.title') }}
                        </a>
                    </li>
                @endcan
                
                @can('company_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/companies*") || request()->is("admin/company*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.companies.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-building">
                            </i>
                            {{ trans('cruds.company.title') }}
                        </a>
                    </li>
                @endcan

                @can('subscription_plan_access')
                    <li class="items-center">
                        <a class="has-sub {{ request()->is("admin/packages*")||request()->is("admin/subscriptions*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="#" onclick="window.openSubNav(this)">
                            <i class="fa-fw fas c-sidebar-nav-icon fa-cogs">
                            </i>
                            {{ trans('cruds.subscriptionPlan.title') }}
                        </a>
                        <ul class="ml-4 subnav hidden">
                            @can('package_access')
                                <li class="items-center">
                                    <a class="{{ request()->is("admin/packages*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.packages.index") }}">
                                        <i class="fa-fw c-sidebar-nav-icon fas fa-cogs">
                                        </i>
                                        {{ trans('cruds.package.title') }}
                                    </a>
                                </li>
                            @endcan
                            @can('subscription_access')
                                <li class="items-center">
                                    <a class="{{ request()->is("admin/subscriptions*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.subscriptions.index") }}">
                                        <i class="fa-fw c-sidebar-nav-icon fas fa-cogs">
                                        </i>
                                        {{ trans('cruds.subscription.title') }}
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                @can('accounting_access')
                    <li class="items-center">
                        <a class="has-sub {{ request()->is("admin/account-defaults*") || request()->is("admin/account-types*") || request()->is("admin/account-categories*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="#" onclick="window.openSubNav(this)">
                            <i class="fa-fw fas c-sidebar-nav-icon fa-cogs">
                            </i>
                            Settings
                        </a>
                        <ul class="ml-4 subnav hidden">
                            @can('account_access')
                                <li class="items-center">
                                    <a class="{{ request()->is("admin/account-defaults*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.account-defaults.index") }}">
                                        <i class="fa-fw c-sidebar-nav-icon fas fa-cogs">
                                        </i>
                                        {{ trans('cruds.account.title') }}
                                    </a>
                                </li>
                            @endcan
                            @can('account_type_access')
                                <li class="items-center">
                                    <a class="{{ request()->is("admin/account-types*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.account-types.index") }}">
                                        <i class="fa-fw c-sidebar-nav-icon fas fa-cogs">
                                        </i>
                                        {{ trans('cruds.accountType.title') }}
                                    </a>
                                </li>
                            @endcan
                            @can('account_category_access')
                                <li class="items-center">
                                    <a class="{{ request()->is("admin/account-categories*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.account-categories.index") }}">
                                        <i class="fa-fw c-sidebar-nav-icon fas fa-cogs">
                                        </i>
                                        {{ trans('cruds.accountCategory.title') }}
                                    </a>
                                </li>
                            @endcan

                        </ul>
                    </li>
                @endcan

                @if(file_exists(app_path('Http/Controllers/Auth/UserProfileController.php')))
                    @can('auth_profile_edit')
                        <li class="items-center">
                            <a href="{{ route("profile.show") }}" class="{{ request()->is("profile") ? "sidebar-nav-active" : "sidebar-nav" }}">
                                <i class="fa-fw c-sidebar-nav-icon fas fa-user-circle"></i>
                                {{ trans('global.my_profile') }}
                            </a>
                        </li>
                    @endcan
                @endif

                <li class="items-center">
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logoutform').submit();" class="sidebar-nav">
                        <i class="fa-fw fas fa-sign-out-alt"></i>
                        {{ trans('global.logout') }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>