<div>
    <form wire:submit.prevent="submit">
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Create Team Member</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">This information will be displayed
                    publicly so be careful what you share. (<span
                                class="text-red-500">*</span> Required to fill)</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">

                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" wire:model.defer="user.name"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('user.name'))
                            <div class="text-red-500 text-sm">{{ $errors->first('user.name') }}</div>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Email</label>
                        <div class="mt-2">
                            <input type="email" name="email" id="email" wire:model.defer="user.email"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('user.email'))
                            <div class="text-red-500 text-sm">{{ $errors->first('user.email') }}</div>
                        @endif
                    </div>

                    {{-- <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Password</label>
                        <div class="mt-2">
                            <input type="text" name="password" id="password" wire:model.defer="password"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('password'))
                            <div class="text-red-500 text-sm">{{ $errors->first('password') }}</div>
                        @endif
                    </div> --}}

                    {{-- <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900"><span class="text-red-500">*</span> Role</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" autocomplete="name" wire:model.defer="account.name"
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blueGray-800 text-sm">
                        </div>
                        @if($errors->has('account.name'))
                            <div class="text-red-500 text-sm">{{ $errors->first('account.name') }}</div>
                        @endif
                    </div>   --}}
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="submit"
                class="rounded-md bg-blueGray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blueGray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blueGray-800">Save</button>
        </div>
    </form>
</div>
