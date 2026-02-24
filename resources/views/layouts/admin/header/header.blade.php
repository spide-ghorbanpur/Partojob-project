<div class="sticky top-0 z-[1] w-full rounded-[7px] bg-gray-bg/75 backdrop-blur-[5px] mb-3 p-5">
    <div class="flex justify-between items-center">
        <div>
            <button
                @click="open = !open"
                class="p-2  text-white rounded md:hidden fixed top-2 right-2 z-[60]">
                <x-admin.icons.icon name="hamburger-menu" class="w-6 h-6 stroke-gray-stroke"/>
            </button>

        </div>
        <div class="relative" x-data="{ isProfileOpen: false}">
            <div class="cursor-pointer" @click="isProfileOpen = !isProfileOpen" @keydown.escape="isProfileOpen = false"><img class="rounded-full" width="38" src="{{ asset('assets/images/avatar.svg') }}"></div>

            <div x-show="isProfileOpen" @click.away="isProfileOpen = false" class="absolute bg-white card-shadow w-[300px] p-7 left-0 top-[50px]">
                <div class="flex gap-4 border-b pb-4 mb-4 border-gray-stroke-light">
                    <div class="flex-none"><img class="rounded-full" width="38" src="{{ asset('assets/images/avatar.svg') }}"></div>
                    <div class="flex flex-col gap-0.5">
                        <div class="font-bold text-gray-heading-text">{{ $UserData->first_name . ' ' . $UserData->last_name }}</div>
                        <div class="text-gray-stroke text-[12px]">{{ $UserData->email }}</div>
                    </div>
                </div>

                <div class="flex flex-col">
                    <ul class="flex flex-col gap-2">
                        <li>
                            <a href="{{ url(route('users-edit', $UserData->id)) }}" wire:navigate class="cursor-pointer flex items-center gap-2 text-gray-stroke stroke-gray-stroke hover:text-blue-primary hover:border-gray-stroke hover:stroke-blue-primary p-3 px-4 duration-100 rounded-[7px]">
                                <span><x-admin.icons.icon name="setting-o" class="w-5 h-5"/></span>
                                <span>تنظیمات حساب کاربری</span>
                            </a>
                        </li>
                        <li>
                            <a href="/auth/logout" class="cursor-pointer flex items-center gap-2 text-gray-stroke stroke-gray-stroke hover:text-blue-primary hover:stroke-blue-primary p-3 px-4 duration-100 rounded-[7px]">
                                <span><x-admin.icons.icon name="exit" class="w-5 h-5"/></span>
                                <span>خروج از حساب</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
