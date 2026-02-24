<div x-data="{open: false, categories: false}" class="text-white">
    <div @click.stop="open = true" class="stroke-blue-primary px-[14px] py-3 rounded-[10px] border text-center border-blue-primary cursor-pointer hover:stroke-white hover:bg-blue-primary">
        <x-web-pages.icons.icon name="menu" class="w-[20px] h-[20px]"/>
    </div>

    <div @click.stop.outside="open = false" x-bind:class="{'!left-0 !blur-none opacity-100' : open}" class="w-[251px] fixed h-full top-0 -left-[400px] bg-blue-primary text-white z-[20] duration-200 blur-3xl opacity-0">
        <div class="flex flex-col justify-between py-7 h-full">
            <div class="flex flex-col gap-10 h-full">
                <div class="flex justify-between items-center px-6">
                    <div><a href="{{ url('') }}" wire:navigate><img class="w-[100px]" src="{{ asset('assets/images/toplicant-white.svg') }}" alt="پرتوجاب"></a></div>
                    <div @click.stop="open = false">
                        <x-web-pages.icons.icon name="close" class="w-6 h-6 stroke-white"/>
                    </div>
                </div>

                <div class="text-[13px] px-3.5 h-full overflow-auto relative pb-6">
                    <div class="absolute bg-gradient-to-b from-blue-primary to-transparent right-0 duration-[1s] top-0 opacity-0 pointer-events-none w-full h-10" id="sidebar-shadow"></div>

                    <div class="flex flex-col gap-5 h-full overflow-auto" id="navigation-sidebar">
                        <div class="flex flex-col gap-6 px-2">
                            <a href="{{ url(route('home')) }}" class="flex items-center gap-[8px]">
{{--                                <x-web-pages.icons.icon name="home" class="w-[18px] h-[18px] stroke-white"/>--}}
                                <span class="mt-1">صفحه‌اصلی</span>
                            </a>
                            <a href="#about-us" class="flex items-center gap-[5px]">
{{--                                <x-web-pages.icons.icon name="advertisement" class="w-[18px] h-[18px] stroke-white"/>--}}
                                <span class="mt-1">معرفی</span>
                            </a>
                            <a href="#service" class="flex items-center gap-[5px]">
{{--                                <x-web-pages.icons.icon name="custom-recruitment" class="w-[18px] h-[18px] stroke-white"/>--}}
                                <span class="mt-1">خدمات</span>
                            </a>
                            <a href="#events" wire:navigate class="flex items-center gap-[5px]">
{{--                                <x-web-pages.icons.icon name="blog" class="w-[18px] h-[18px] stroke-white"/>--}}
                                <span class="mt-1">رویدادها</span>
                            </a>
                            <a href="#contact-us" wire:navigate class="flex items-center gap-[5px]">
{{--                                <x-web-pages.icons.icon name="regulations" class="w-[18px] h-[18px] stroke-white"/>--}}
                                <span class="mt-1">تماس‌باما</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center gap-6 items-center">
                    <a href="https://www.linkedin.com/company/toplicant">
                        <x-web-pages.icons.icon name="linkedin" class="w-5 h-5 fill-white"/>
                    </a>
                    <a href="https://t.me/toplicant">
                        <x-web-pages.icons.icon name="facebook" class="w-5 h-5 stroke-white"/>
                    </a>
                    <a href="https://www.instagram.com/toplicant/">
                        <x-web-pages.icons.icon name="instagram" class="w-5 h-5 stroke-white"/>
                    </a>
                    <a href="https://www.aparat.com/telegram">
                        <x-web-pages.icons.icon name="telegram" class="w-5 h-5 fill-white"/>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div click.stop.outside="open = false" x-bind:class="{'!z-[19] !opacity-100 !backdrop-blur-[5px] !bg-white/70' : open}" class="fixed w-full h-full right-0 top-0 bg-white/100 backdrop-blur-[0] opacity-0 z-[-10]"></div>
</div>
