<header class="page-header print:hidden @if(Request::routeIs('home')) bg-blue-50 @endif">
    <div class="container relative xl:pt-[60px] pt-5 z-[3]">

        <div class="flex items-center gap-5 justify-between">

            <!-- لوگو -->
            <div class="sm:pl-10 text-[0px]">
                <a href="{{ url('/') }}" wire:navigate class="inline-block z-[3] relative">
                    <img src="{{ asset('assets/images/logos/parto-job-logo.svg') }}" alt="پرتوجاب">
                </a>
            </div>

            <!-- 🔵 منوی اضافه‌شده -->



            <!-- سرچ فقط وقتی صفحه خانه نیست -->

        <!-- بخش کاربر و دکمه‌ها -->
            <div class="flex items-center justify-end lg:gap-5 gap-2 col-auto pr-1">

                <livewire:utils::off-canvas/>

                <div>
                    <a href="@if(auth()->check() && auth()->user()->getRoleNames()[0] == 'employer')
                    {{ url(route('panel.my-advertisements.list')) }}
                    @elseif(auth()->check() && auth()->user()->getRoleNames()[0] == 'job_seeker')
                    {{ url(route('panel.resume.builder')) }}
                    @elseif(auth()->check() && auth()->user()->getRoleNames()[0] == 'admin')
                    {{ url(route('dashboard')) }}
                    @else
                    {{ url('/auth/login') }}
                    @endif"
                       wire:navigate
                       class="text-blue-600 lg:bg-gray-300 bg-blue-600 duration-200 hover:saturate-150 hover:bg-gray-200 lg:px-5 px-3 h-[41px] leading-[41px] rounded-[10px] text-[14px] font-bold flex items-center">

                        @auth
                            <span class="hidden lg:block">پنل کاربری</span>
                            <span class="lg:hidden"><x-web-pages.icons.icon name="user" class="w-6 h-6 stroke-white"/></span>
                        @else
                            <span class="hidden lg:block">ورود / ثبت نام</span>
                            <span class="lg:hidden"><x-web-pages.icons.icon name="user" class="w-6 h-6 stroke-white"/></span>
                        @endauth
                    </a>
                </div>

                @role('employer')
                <div class="hidden lg:block">
                    <a href="{{ url(route('panel.advertisements.create')) }}" wire:navigate class="text-white bg-blue-600 px-2 h-[41px] flex items-center gap-2 leading-[41px] rounded-[10px] text-[14px] font-bold duration-200 hover:saturate-150">
                        <x-web-pages.icons.icon name="add-2" stroke="2.5" class="w-[16px] h-[16px] stroke-white"/>
                        <span>ثبت آگهی</span>
                    </a>
                </div>
                @endrole

                @role('job_seeker')
                <div class="hidden lg:block">
                    <a href="{{ url(route('panel.resume.builder')) }}" wire:navigate class="text-white bg-blue-600 px-2 h-[41px] inline-block leading-[41px] rounded-[10px] text-[14px] font-bold duration-200 hover:saturate-150">
                        <span>رزومه من</span>
                    </a>
                </div>
                @endrole

            </div>
        </div>
        <nav class="xs-hidden  lg:flex gap-8 text-[15px] font-bold text-gray-700 menutop" style="text-align: center;margin-top: 20px">
            <a href="{{ url('/') }}" class="hover:text-blue-600 mr-[10px]">صفحه اصلی</a>
            <a href="{{ url('/about-us') }}" style="margin-right: 20px;" class="hover:text-blue-600  mr-[10px]">درباره ما</a>
            <a href="{{ url('/contact-us') }}"  style="margin-right: 20px;" class="hover:text-blue-600  mr-[10px]">تماس با ما</a>
            <a href="{{ route('webpage.partoyar.list') }}"  style="margin-right: 20px;" class="hover:text-blue-600  mr-[10px]">    پرتویار</a>
            <a href="/comingsoon"  style="margin-right: 20px;" class="hover:text-blue-600  mr-[10px]">    دیدنی های روز مراکز</a>
            <a href="/comingsoon"  style="margin-right: 20px;" class="hover:text-blue-600  mr-[10px]">    فرصت های واگذاری</a>
            <a href="/comingsoon"  style="margin-right: 20px;" class="hover:text-blue-600  mr-[10px]">   تجهیزات و لوازم تصویربرداری</a>

        </nav>

    @if(!Request::routeIs('home'))
            <div class="flex-auto xl:block hidden" style="border-top: 1px solid #eee;margin-top: 20px;">
                <!-- سرچ ... (به همان شکل قبلی) -->
                <form action="{{ route('search') }}">
                    <div class="flex items-center">
                        <div class="flex-auto">
                            <input name="title" class="rounded-r-full h-10 px-5 w-full text-gray-700 font-medium" type="text" placeholder="دنبال چه شغلی هستید ..."/>
                        </div>
                        <span class="w-[1px] bg-gray-300 h-[19px]"></span>

                        <div class="flex-auto">
                            <select name="job_group_id" class="border-gray-300 font-IranSans rounded-[10px] h-14 px-5 w-full text-gray-700 font-medium bg-white">
                                <option value="">همه دسته های شغلی</option>
                                @foreach(\Modules\JobGroup\Models\JobGroup::all() as $item)
                                    <option class="font-IranSans" value="{{ $item->id }}">{{ $item->job_group_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <span class="w-[1px] bg-gray-300 h-[19px]"></span>

                        <div class="flex-auto">
                            <select name="city_id" class="border-gray-300 font-IranSans rounded-[10px] h-14 px-5 w-full text-gray-700 font-medium bg-white">
                                <option value="">همه استان ها</option>
                                @foreach(\Modules\City\Models\City::all() as $item)
                                    <option class="font-IranSans" value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <span class="w-[1px] bg-gray-300 h-[19px]"></span>

                        <div>
                            <button type="submit" class="text-blue-600/85 text-[14px] font-bold px-8 duration-200 hover:text-blue-600">
                                جستجو
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        <img class="hidden xl:block absolute -top-2 right-2 z-[1]" alt="پرتوجاب"
             src="{{ asset('assets/images/web-pages/top-logo-shape.png') }}"
             srcset="{{ asset('assets/images/web-pages/top-logo-shape.png') }} 1x, {{ asset('assets/images/web-pages/top-logo-shape@2x.png') }} 2x">
    </div>

    <div class="hidden xl:block w-full absolute top-0 right-0 h-[39px]
                bg-[url('../../../assets/images/web-pages/header-bg.png')]
                contrast-[.9] saturate-[2.1]"></div>

</header>
