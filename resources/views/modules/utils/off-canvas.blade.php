<div x-data="{open: false, categories: false}" class="text-white">
    <div @click.stop="open = true" class="lg:hidden text-blue-600 bg-blue-600/10 duration-200 hover:saturate-150 hover:bg-gray-200 lg:px-5 px-3 h-[41px] leading-[41px] rounded-[10px] text-[14px] font-bold flex items-center">
        <span class="lg:hidden"><x-web-pages.icons.icon name="grid" class="w-6 h-6 stroke-blue-600"/></span>
    </div>


    <div @click.stop.outside="open = false" x-bind:class="{'!right-0 !blur-none opacity-100 z-[20] pointer-events-auto' : open}" class="w-full sm:w-[291px] fixed h-full top-0 sm:-right-[300px] -right-[100vw] bg-blue-600 text-white -z-[1] pointer-events-none duration-200">
        <div class="flex flex-col justify-between py-7 h-full">
            <div class="flex flex-col gap-12 h-full">
                <div class="flex justify-between items-center px-6">
                    <div><a href="{{ url('') }}" wire:navigate><img class="w-[100px]" src="{{ asset('assets/images/logos/parto-job-white.svg') }}" alt="پرتوجاب"></a></div>
                    <div @click.stop="open = false">
                        <x-web-pages.icons.icon name="close" class="w-6 h-6 stroke-white"/>
                    </div>
                </div>




                <div class="text-[13px] px-3.5 h-full overflow-auto relative pb-6">
                    <div class="absolute bg-gradient-to-b from-blue-primary to-transparent right-0 duration-[1s] top-0 opacity-0 pointer-events-none w-full h-10" id="sidebar-shadow"></div>

                    <div class="flex flex-col gap-5 h-full overflow-auto font-medium" id="navigation-sidebar">
                        <div class="flex flex-col gap-6 px-2">

                            @if(auth()->check())



                                <a href="{{ url(route('panel.account.alarms')) }}" wire:navigate class="flex items-center gap-[8px]">
                                    <span><x-web-pages.icons.icon name="chat" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                    <span>   پیام ها&nbsp;&nbsp;{{ \Modules\Alarm\Models\Alarm::where('user_id',auth()->user()->id)->where('status',0)->orderBy('id','desc')->count() }}  </span>
                                </a>

                            @role('job_seeker')
                            <a href="{{ url(route('panel.resume.builder')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span><x-web-pages.icons.icon name="personal" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                <span>رزومه من</span>
                            </a>
                                <a href="{{ url(route('panel.jobseeker.partoyar.list')) }}" wire:navigate class="flex items-center gap-[8px]">
                                    <span><x-web-pages.icons.icon name="personal" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                    <span>  پرتویار</span>
                                </a>
                            <a href="{{ url(route('advertisements')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span><x-web-pages.icons.icon name="job" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                <span>مشاغل پیشنهاد شده</span>
                            </a>
                            @endrole
                            @role('employer')
                            <a href="{{ url(route('panel.my-advertisements.list')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span><x-web-pages.icons.icon name="job" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                <span>آگهی های شغلی من</span>
                            </a>
                            <a href="{{ url(route('panel.company.edit')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span><x-web-pages.icons.icon name="job" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                <span>پروفایل مرکز</span>
                            </a>
                                <a href="{{ url(route('panel.employer.partoyar.list')) }}" wire:navigate class="flex items-center gap-[8px]">
                                    <span><x-web-pages.icons.icon name="personal" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                    <span>  پرتویار</span>
                                </a>

                            <a href="{{ url(route('panel.my-teams.list')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span><x-web-pages.icons.icon name="job" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                <span>  همکاران ما</span>
                            </a>

                            @endrole
                            <a href="{{ url(route('panel.account.security')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span><x-web-pages.icons.icon name="lock" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                <span>تنظیمات امنیتی</span>
                            </a>
                            <a href="{{ url(route('logout')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span><x-web-pages.icons.icon name="logout" class="w-[18px] h-[18px] stroke-white group-hover:stroke-red-400 duration-200"/></span>
                                <span>خروج از حساب</span>
                            </a>
                                <hr>
                            @endauth

                            <a href="{{ url(route('home')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span class="mt-1">صفحه‌اصلی</span>
                            </a>
                                <a href="{{ url('/about-us') }}"   class="flex items-center gap-[8px]"><span class="mt-1">درباره ما</span></a>
                                <a href="{{ url('/contact-us') }}"   class="flex items-center gap-[8px]"><span class="mt-1">تماس با ما</span></a>

                                <a href="{{ route('webpage.partoyar.list') }}"   class="hover:text-blue-600  mr-[10px]">    پرتویار</a>
                                <a href="/comingsoon"   class="hover:text-blue-600  mr-[10px]">    دیدنی های روز مراکز</a>
                                <a href="/comingsoon"   class="hover:text-blue-600  mr-[10px]">    فرصت های واگذاری</a>
                                <a href="/comingsoon"   class="hover:text-blue-600  mr-[10px]">   تجهیزات و لوازم تصویربرداری</a>
                            <a href="{{ url(route('advertisements')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span class="mt-1">آگهی های شغلی</span>
                            </a>
                            <a href="{{ url(route('article')) }}" wire:navigate class="flex items-center gap-[8px]">
                                <span class="mt-1">بلاگ پرتوجاب</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center gap-6 items-center">
                    <a href="#">
                        <x-web-pages.icons.icon name="whatsapp" class="w-5 h-5 stroke-white"/>
                    </a>
                    <a href="#">
                        <x-web-pages.icons.icon name="facebook" class="w-5 h-5 stroke-white"/>
                    </a>
                    <a href="#">
                        <x-web-pages.icons.icon name="instagram" class="w-5 h-5 stroke-white"/>
                    </a>
                    <a href="#">
                        <x-web-pages.icons.icon name="telegram" class="w-5 h-5 stroke-white"/>
                    </a>
                    <a href="#">
                        <x-web-pages.icons.icon name="x-social" class="w-5 h-5 stroke-white"/>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div click.stop.outside="open = false" x-bind:class="{'!z-[19] !opacity-100 !backdrop-blur-[5px] !bg-white/70 pointer-events-auto' : open}" class="fixed w-full h-full right-0 top-0 bg-white/100 backdrop-blur-[0] opacity-0 -z-[1] pointer-events-none"></div>
</div>
