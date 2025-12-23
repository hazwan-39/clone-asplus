<nav class="flex-none px-4 sm:px-6 lg:px-0">
  <ul role="list" class="flex gap-x-3 gap-y-1 whitespace-nowrap lg:flex-col">
    <li>
      <a href="{{ route('admin.companies.edit', encrypt($company->id)) }}" 
        class="{{ request()->is("admin/companies*") ? "bg-blueGray-300 text-blueGray-800 " : "text-gray-700 hover:text-blueGray-800 hover:bg-blueGray-300" }} group flex gap-x-3 rounded-md py-2 pl-2 pr-3 text-sm leading-6 font-semibold">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
          class="h-6 w-6 shrink-0 {{ request()->is("admin/companies*") ? "text-blueGray-800" : "text-gray-400 group-hover:text-blueGray-800" }}">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
        </svg>
        Company Details
      </a>
    </li>
    {{-- <li>
      <a href="{{ route('admin.company-accounts.index', encrypt($company->id)) }}" 
        class="{{ request()->is("admin/company-accounts*") ? "bg-blueGray-300 text-blueGray-800 " : "text-gray-700 hover:text-blueGray-800 hover:bg-blueGray-300" }} group flex gap-x-3 rounded-md py-2 pl-2 pr-3 text-sm leading-6 font-semibold">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
          class="h-6 w-6 shrink-0 {{ request()->is("admin/company-accounts*") ? "text-blueGray-800" : "text-gray-400 group-hover:text-blueGray-800" }}">
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
        </svg>
        Company Bank Account
      </a>
    </li>
    <li>
      <a href="{{ route('admin.company-stocks.index', encrypt($company->id)) }}" 
        class="{{ request()->is("admin/company-stocks*") ? "bg-blueGray-300 text-blueGray-800 " : "text-gray-700 hover:text-blueGray-800 hover:bg-blueGray-300" }} group flex gap-x-3 rounded-md py-2 pl-2 pr-3 text-sm leading-6 font-semibold">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
         class="h-6 w-6 shrink-0 {{ request()->is("admin/company-stocks*") ? "text-blueGray-800" : "text-gray-400 group-hover:text-blueGray-800" }}">
          <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
        </svg>
        Company Stock
      </a>
    </li> --}}
    <li>
      <a href="#" class="{{ request()->is("plan") ? "bg-blueGray-300 text-blueGray-800" : "text-gray-700 hover:text-blueGray-800 hover:bg-blueGray-300" }} group flex gap-x-3 rounded-md py-2 pl-2 pr-3 text-sm leading-6 font-semibold">
        <svg class="h-6 w-6 shrink-0 {{ request()->is("plan") ? "text-blueGray-800" : "text-gray-400 group-hover:text-blueGray-800" }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
        </svg>
        Plan Subscribe
      </a>
    </li>
    {{-- <li>
      <a href="#" class="{{ request()->is("billing") ? "bg-blueGray-300 text-blueGray-800 " : "text-gray-700 hover:text-blueGray-800 hover:bg-blueGray-300" }} group flex gap-x-3 rounded-md py-2 pl-2 pr-3 text-sm leading-6 font-semibold">
        <svg class="h-6 w-6 shrink-0 {{ request()->is("billing") ? "text-blueGray-800" : "text-gray-400 group-hover:text-blueGray-800" }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
        </svg>
        Billing
      </a>
    </li> --}}
    <li>
      <a href="#"  class="{{ request()->is("admin/company-users*") ? "bg-blueGray-300 text-blueGray-800 " : "text-gray-700 hover:text-blueGray-800 hover:bg-blueGray-300" }} group flex gap-x-3 rounded-md py-2 pl-2 pr-3 text-sm leading-6 font-semibold">
        <svg class="h-6 w-6 shrink-0 {{ request()->is("admin/company-users*") ? "text-blueGray-800" : "text-gray-400 group-hover:text-blueGray-800" }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
        </svg>
        Users
      </a>
    </li>
  </ul>
</nav>