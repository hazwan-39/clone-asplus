<div>
    <form wire:submit.prevent="updatePassword" class="">
        <div class="space-y-12">
            <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Update Password</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">This information will be
                        displayed publicly so be careful what you share.</p>
                </div>

                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-4">
                        <label for="current_password" class="block text-sm font-medium leading-6 text-gray-900">Current
                            Password</label>
                        <div class="mt-2">
                            <input id="current_password" type="password" wire:model.defer="state.current_password"
                                autocomplete="current-password"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @error('state.current_password')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="sm:col-span-4">
                        <label for="new_password" class="block text-sm font-medium leading-6 text-gray-900">New
                            Password</label>
                        <div class="mt-2">
                            <input id="new_password" type="password" wire:model.defer="state.password"
                                autocomplete="new-password"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                        @error('state.password')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sm:col-span-4">
                        <label for="password_confirmation"
                            class="block text-sm font-medium leading-6 text-gray-900">Confirm Password</label>
                        <div class="mt-2">
                            <input id="password_confirmation" type="password"
                                wire:model.defer="state.password_confirmation" autocomplete="new-password"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 text-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="submit"
                class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Save</button>
        </div>
    </form>
</div>
