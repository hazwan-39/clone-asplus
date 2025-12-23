<form wire:submit.prevent="updateProfileInformation" class="border-b border-gray-900/10 pb-4">
  <div class="space-y-12">
    <div class="grid grid-cols-1 gap-x-8 gap-y-10 md:grid-cols-3">
      <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">My Profile</h2>
        <p class="mt-1 text-sm leading-6 text-gray-600">My Profile Details</p>
      </div>

      <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
        <div class="sm:col-span-3">
           <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Name</label>
            <div class="mt-2">
                <input type="text" id="name" type="text" wire:model.defer="state.name" autocomplete="name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
          @if($errors->has('state.name'))
              <div class="text-red-500 text-sm">{{ $errors->first('state.name') }}</div>
          @endif
        </div>

        <div class="sm:col-span-4">
            <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email</label>
            <div class="mt-2">
                <input id="email" type="text" wire:model.defer="state.email" autocomplete="email" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
          @if($errors->has('state.email'))
              <div class="text-red-500 text-sm">{{ $errors->first('state.email') }}</div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="mt-6 flex items-center justify-end gap-4">
    <button type="submit" class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-600">Update</button>
  </div>
</form>
