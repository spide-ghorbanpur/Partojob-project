<div>
    <div class="bg-blue-50 xl:pt-[70px] pt-10 sm:overflow-auto overflow-hidden">
        <div class="relative after:absolute after:-top-[1px] after:left-0 after:w-[400px] after:h-[1px] after:from-[35%] after:bg-gradient-to-r after:from-blue-50 after:to-transparent before:absolute before:-top-[1px] before:right-0 before:w-[400px] before:h-[1px] before:from-[35%] before:bg-gradient-to-l before:from-blue-50 before:to-transparent">

            <div class="relative overflow-hidden lg:mb-0 mb-[80px] lg:pb-20">
                <div class="sm:!block !hidden">
                    <livewire:webpages::web-pages.widget.hero-section/>
                </div>

                <div class="sm:!block !hidden bg-gradient-marquee absolute w-[1300px] h-[800px] -mt-10 top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 z-[2] bg-blue-50 blur-[160px] rounded-full"></div>
                <div class="sm:absolute right-0 -top-10 w-full h-full flex justify-center items-center z-[2]">
                    <div class="xl:max-w-[355px] sm:max-w-[65%] max-w-[90%]">
                        <div class="flex flex-col justify-center items-center" style="padding-top: 60px;">
                            <img class="w-[230px] lg:w-[355px] mb-2 lg:mb-0 hidden sm:block" src="{{ asset('assets/images/logos/parto-job-logo.svg') }}" alt="پرتوجاب">
                            <div class="mb-5 lg:mb-7 font-semibold font-YekanBakh sm:text-[16px] text-[14px] text-gray-600"><span class="text-blue-600">ـــــپلتـفرمــی</span> بــرای <span class="text-blue-300">کــــاریــابــی</span> در مـــراکز تـــصویـر بـرداریــــ</div>
                             <div class="flex items-center gap-3 w-full text-center font-YekanBakh pb-20 sm:pb-0">
                                @guest()
                                    <a href="{{ url(route('panel.advertisements.create')) }}" wire:navigate class="w-full bg-blue-300 text-white p-3 pt-3.5 rounded-[10px] font-bold text-[16px] duration-200 hover:saturate-150 shadow-[0px_7px_15px_0_rgba(39,202,197,0.25)]">ثبت نام مرکز</a>
                                     <a href="{{ url(route('panel.resume.builder')) }}" wire:navigate class="w-full bg-blue-600 text-white p-3 pt-3.5 rounded-[10px] font-bold text-[16px] duration-200 hover:bg-blue-800 shadow-[0px_7px_15px_0_rgba(5,84,142,0.25)]">ثبت نام همکار</a>
                                @else
                                    @role('job_seeker')
                                    <a href="{{ url(route('panel.resume.builder')) }}" wire:navigate class="w-full bg-blue-300 text-white p-3 pt-3.5 rounded-[10px] font-bold text-[16px] duration-200 hover:saturate-150 shadow-[0px_7px_15px_0_rgba(39,202,197,0.25)]">رزومــــــه مــن</a>
                                    <a href="{{ url(route('advertisements')) }}" wire:navigate class="w-full bg-blue-600 text-white p-3 pt-3.5 rounded-[10px] font-bold text-[16px] duration-200 hover:bg-blue-800 shadow-[0px_7px_15px_0_rgba(5,84,142,0.25)]">فرصت‌های شغلی</a>
                                    @endrole
                                    @role('employer')
                                    <a href="{{ url(route('panel.advertisements.create')) }}" wire:navigate class="w-full bg-blue-300 text-white p-3 pt-3.5 rounded-[10px] font-bold text-[16px] duration-200 hover:saturate-150 shadow-[0px_7px_15px_0_rgba(39,202,197,0.25)]">ایـجاد آگـــهی</a>
                                     <a href="{{ url(route('panel.company.edit')) }}" wire:navigate class="w-full bg-blue-600 text-white p-3 pt-3.5 rounded-[10px] font-bold text-[16px] duration-200 hover:bg-blue-800 shadow-[0px_7px_15px_0_rgba(5,84,142,0.25)]">پــروفایل مـــرکز</a>
                                    @endrole
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container relative z-[2] -mt-20 sm:mt-0">
                <div class="flex gap-2 flex-col mb-8">
                    <div class="text-[18px] font-black text-blue-700">آمادهٔ جهش شغلی هستید؟</div>
                    <div class="text-blue-600/90 font-semibold sm:text-[14px] text-[12px] leading-[2]">در پرتو جاب،مراکز تصویربرداری براحتی نیروی مورد نظر خود را انتخاب می‌کنند و همکاران،فرصت‌های مناسب با مهارت و زمانبندی خود را پیدا میکنند.</div>
                </div>
                <div class="mb-[100px]">
                    <div class="flex-auto">
                        <form action="{{ route('search') }}">
                            <div class="flex items-center gap-4 flex-col sm:flex-row">
                                <div class="flex-auto sm:w-auto w-full">
                                    <input name="title" class="border font-IranSans border-gray-300 rounded-[10px] h-14 px-5 w-full text-gray-700 font-medium" type="text" placeholder="دنبال چه شغلی هستید ..."/>
                                </div>
                                <div class="flex-auto lg:block hidden sm:w-auto w-full">
                                    <select name="job_group_id"
                                            class="border border-gray-300 font-IranSans rounded-[10px] h-14 px-5 w-full text-gray-700 font-medium bg-white">
                                        <option value="">همه دسته های شغلی</option>
                                        @foreach(\Modules\JobGroup\Models\JobGroup::all() as $item)
                                            <option class="font-IranSans" value="{{ $item->id }}">{{ $item->job_group_name }}</option>
                                        @endforeach
                                    </select>
                                 </div>
                                <div class="flex-auto lg:block hidden sm:w-auto w-full">
                                    <select name="city_id"
                                            class="border border-gray-300 font-IranSans rounded-[10px] h-14 px-5 w-full text-gray-700 font-medium bg-white">
                                        <option value="">همه استان ها</option>
                                        @foreach(\Modules\City\Models\City::all() as $item)
                                            <option class="font-IranSans" value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="sm:w-auto w-full">
                                    <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 h-14 rounded-[10px] text-[14px] font-bold px-8 duration-200">جستجو در مشاغل</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="relative z-[2] pb-[70px]">
                    <div class="flex items-center justify-between gap-10 relative mb-4">
                        <div class="text-blue-700 font-black text-[15px] relative -top-[1px]   sm:pl-6 flex items-center gap-3" style="color: #46c9cc;font-weight: bold" >
                            جـدیـدتـریـن فــرصـت هـای شغــلی ثـبت شـده</div>
                        <div ><a href="{{ url(route('advertisements')) }}" wire:navigate class="font-semibold text-blue-600 duration-200 hover:text-red-400">مشاهده همه</a></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="relative z-[1] h-20 bg-gradient-to-b from-blue-50 to-white"></div>

    <div class="container -mt-[120px] relative z-[2]">
        {{-- Advertisements --}}
        <div>
            <livewire:webpages::web-pages.widget.advertisements-carousel-card/>
        </div>
        <div class="relative z-[2]  ">
            <div class="flex items-center justify-between gap-10 relative mb-4">
                <div class="text-blue-700 font-black text-[15px] relative -top-[1px]  sm:pl-6 flex items-center gap-3" style="color: #46c9cc;font-weight: bold">
                    جـدیـدتـریـن درخواست های نیرو جایگزین (پرتویار)</div>
                <div ><a href="{{ url(route('webpage.partoyar.list')) }}" wire:navigate class="font-semibold text-blue-600 duration-200 hover:text-red-400">مشاهده همه</a></div>
            </div>
        </div>
        <div>
            <livewire:webpages::web-pages.widget.partoyars-carousel-card-slide/>
        </div>
        {{-- Compaies --}}
        <div class="mb-[100px] mt-5">
            <div class="relative z-[2] sm:pb-[60px] pb-10">
                <div class="flex items-center sm:justify-between justify-center gap-10 relative">
                    <div class="text-blue-700 font-black text-[17px] relative -top-[1px] bg-white sm:pl-6 flex items-center gap-3"
                    style="color: #46c9cc;font-weight: bold">
                        <x-web-pages.icons.icon name="company" stroke="2" class="hidden sm:block w-5 h-5 stroke-blue-600 mb-[1px]"/>
                        مـــراکز تصــویـربـرداری محبــوبــــ
                    </div>
                    {{--                    <div><a href="{{ url(route('advertisements')) }}" wire:navigate class="font-semibold text-blue-600 duration-200 hover:text-red-400 bg-white pr-6">مشاهده همه</a></div>--}}
                    <div class="hidden sm:block absolute translate-y-1/2 bottom-1/2 -z-[2] h-2 right-1 left-1" style="background: linear-gradient(135deg, #f3f7fa 0%, #f3f7fa 5%,transparent 5%, transparent 10%, #f3f7fa 10%, #f3f7fa 15%,transparent 15%,transparent 20%, #f3f7fa 20%, #f3f7fa 25%,transparent 25%,transparent 30%, #f3f7fa 30%, #f3f7fa 35%,transparent 35%,transparent 40%, #f3f7fa 40%, #f3f7fa 45%,transparent 45%,transparent 50%, #f3f7fa 50%, #f3f7fa 55%,transparent 55%,transparent 60%, #f3f7fa 60%, #f3f7fa 65%,transparent 65%,transparent 70%, #f3f7fa 70%, #f3f7fa 75%,transparent 70%,transparent 80%, #f3f7fa 80%, #f3f7fa 85%,transparent 85%,transparent 90%, #f3f7fa 90%, #f3f7fa 95%,transparent 95%);background-size: 2.3em 2.3em;"></div>
                </div>
            </div>
            <livewire:webpages::web-pages.widget.companies-carousel/>
        </div>

        {{-- Articles --}}
        <div>
            <div class="relative z-[2] sm:pb-[30px] pb-[10px]">
                <div class="flex items-center sm:justify-between justify-center gap-10 relative">
                    <div class="text-blue-700 font-black text-[15px] relative -top-[1px] bg-white sm:pl-6 flex items-center gap-3">
                        <x-web-pages.icons.icon name="book" stroke="2" class="hidden sm:block w-5 h-5 stroke-blue-600 mb-[1px]"/>
                        آخـــریـــن مطـــالـــب بـــــــلاگـــ
                    </div>
                    <div class="hidden sm:block"><a href="{{ url(route('article')) }}" wire:navigate class="font-semibold text-blue-600 duration-200 hover:text-red-400 bg-white pr-6">مشاهده همه</a></div>
                    <div class="hidden sm:block absolute translate-y-1/2 bottom-1/2 -z-[2] h-2 right-1 left-1" style="background: linear-gradient(135deg, #f3f7fa 0%, #f3f7fa 5%,transparent 5%, transparent 10%, #f3f7fa 10%, #f3f7fa 15%,transparent 15%,transparent 20%, #f3f7fa 20%, #f3f7fa 25%,transparent 25%,transparent 30%, #f3f7fa 30%, #f3f7fa 35%,transparent 35%,transparent 40%, #f3f7fa 40%, #f3f7fa 45%,transparent 45%,transparent 50%, #f3f7fa 50%, #f3f7fa 55%,transparent 55%,transparent 60%, #f3f7fa 60%, #f3f7fa 65%,transparent 65%,transparent 70%, #f3f7fa 70%, #f3f7fa 75%,transparent 70%,transparent 80%, #f3f7fa 80%, #f3f7fa 85%,transparent 85%,transparent 90%, #f3f7fa 90%, #f3f7fa 95%,transparent 95%);background-size: 2.3em 2.3em;"></div>
                </div>
            </div>
            <livewire:webpages::web-pages.widget.article-carousel/>
        </div>
    </div>
</div>
