<div class="mt-10 relative">
    <div class="container">
        <div class="mb-[5px]">
            <div class="relative">
                <div class="overflow-hidden rounded-[15px] relative h-[185px] z-[1]">
                    <div class="image-container w-full h-full">
                        <div class="clipped-image  absolute bottom-0 left-1/2 transform -translate-x-1/2">
                            <div class="h-full img-cover bg-center" style=" background-image: url('/assets/images/banner_01.jpg')"></div>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-5 opacity-80 left-0 w-full -z-1 blur-[10px] transform scale-x-[0.97] scale-y-[.8] overflow-hidden rounded-[15px] h-[185px]">
                    <div class="image-container w-full h-full">
                        <div class="clipped-image absolute bottom-0 left-1/2 transform -translate-x-1/2">
                            <div class="h-full    bg-center" style="background-size: contain;background-image: url('/assets/images/banner_01.jpg')"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center flex-col -mt-[60px] relative z-[1]">
                <img width="74" alt="{{ isset($Advertisement->company->name) ? $Advertisement->company->name : '' }}" class="rounded-[10px]" src="{{ asset($Advertisement->avatar['x1']) }}" @if($Advertisement->avatar['x2']) srcset="{{ asset($Advertisement->avatar['x1']) }} 1x, {{ asset($Advertisement->avatar['x2']) }} 2x" @endif>
                <div class="relative rounded-t-[10px] text-[0] mt-1.5">
                    <div class="overflow-hidden h-7">
                        <img width="74" alt="{{ isset($Advertisement->company->name) ? $Advertisement->company->name : '' }}" class="rounded-[10px]" src="{{ asset($Advertisement->avatar['x1']) }}">
                    </div>
                    <span class="backdrop-blur-[3px] rounded-t-[9px] absolute -top-[1px] -right-[1px] -left-[1px] -bottom-[1px] bg-gradient-to-t from-white to-white/60 to-[270%] inline-block"></span>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center mb-[55px]">
            <div class="text-blue-600 font-semibold text-[25px] md:text-[35px] mb-3">{{ $Advertisement->title }}</div>
            <div class="flex items-center gap-1 text-[15px] font-bold font-YekanBakh">
                @if($Advertisement->company->name)
                    <span class="text-blue-100">در</span>
                    <a href="{{ url(route('companies.show', $Advertisement->company->slug)) }}" wire:navigate>
                        <span class="text-blue-600/80 hover:text-blue-600 duration-200">{{ $Advertisement->company->name }}</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="flex md:flex-row flex-col md:gap-[49px]">
            <div class="flex-none md:w-[315px] md:pt-[55px] order-1 md:order-0">
                <div class="sticky md:top-10 flex flex-col gap-2.5">
                    <div class="xl:hidden mb-6">
                        @if(auth()->guest() || auth()->user()->hasRole('job_seeker'))
                            @guest()
                                <a href="{{ url(route('login')) }}" wire:navigate class="w-full inline-block bg-blue-600 hover:bg-blue-700 mb-4 p-6 rounded-[15px] text-center cursor-pointer shadow-[0_12px_10px_-10px_#044a839e] duration-200 hover:shadow-[0_7px_10px_-10px_#044a839e]">
                            <span class="text-[19px]">
                                <span class="font-black text-white">ارسال روزمه</span>
                                <span class="text-white/80">به این آگهی</span>
                            </span>
                                </a>
                            @else
                                @if($ResumeSend)
                                    <div class="bg-green-100/50 rounded-[15px] p-6">
                                        <div class="flex justify-center mb-6">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 24 24" fill="none">
                                                <path opacity=".4" d="M21.65 10.03c-.39-.56-1.08-.88-1.87-.88h-4.1c-.27 0-.52-.11-.69-.31-.18-.2-.25-.48-.21-.77l.51-3.28c.22-.98-.43-2.08-1.41-2.41-.91-.34-1.98.12-2.41.77L7.25 9.42l-.12.2v8.84l.15.15 3.17 2.45c.42.42 1.37.65 2.04.65h3.9c1.34 0 2.69-1.01 2.99-2.24l2.46-7.49c.26-.71.19-1.4-.19-1.95Z" fill="#0bc75a"></path>
                                                <path d="M5.21 6.379H4.18c-1.55 0-2.18.6-2.18 2.08v10.06c0 1.48.63 2.08 2.18 2.08h1.03c1.55 0 2.18-.6 2.18-2.08V8.459c0-1.48-.63-2.08-2.18-2.08Z" fill="#0bc75a"></path>
                                            </svg>
                                        </div>
                                        <div class="text-center text-green-400 font-semibold text-[15px]">شما به این آگهی شغلی رزومه ارسال کرده اید.</div>
                                    </div>
                                @else
                                    @if(in_array($Advertisement->job_group_id,auth()->user()->resume->job_group_tbl->pluck('id')->toArray()))

                                        <div wire:click="sendResume" class="w-full inline-block bg-blue-600 hover:bg-blue-700 mb-4 p-6 rounded-[15px] text-center cursor-pointer shadow-[0_12px_10px_-10px_#044a839e] duration-200 hover:shadow-[0_7px_10px_-10px_#044a839e]">
                                            <div class="text-[19px]">
                                                <span class="font-black text-white">ارسال روزمه</span>
                                                <span class="text-white/80">به این آگهی</span>
                                            </div>
                                        </div>
                                    @else
                                        <div   class="border-4  0   mb-4 p-6 rounded-[5px] text-center   ">
                                            <div class="text-[13px]">

                                                <span class=" ">امکان ارسال رزومه به این آگهی برای شما امکان پذیر نیست</span>
                                                <br>
                                                <hr>
                                                <br>
                                                <span class=" ">دسته شغلی اگهی جزء دسته های شغلی انتخابی شما نیست</span>
                                            </div>
                                        </div>

                                    @endif

                                @endif
                            @endguest
                        @endif
                    </div>


                    {{--                    <div class="-mx-[9px] mb-3 1grayscale-[10] 1opacity-30">--}}
                    {{--                        <img alt="میخوره" src="{{ asset('assets/images/mikhore.png') }}" srcset="{{ asset('assets/images/mikhore.png') }} 1x, {{ asset('assets/images/mikhore@2x.png') }} 2x">--}}
                    {{--                    </div>--}}

                    <div class="flex items-center justify-between font-YekanBakhNum text-blue-600 font-bold mb-6">
                        <div class="text-[19px]">حقــــوق </div>
                        <div class="flex items-end gap-0.5">
                            <span class="text-[32px] h-[32px] leading-[32px] tracking-tighter">{{ !empty($Advertisement->salaryprice) ? $Advertisement->salaryprice : 'نامشخص' }}</span>

                        </div>
                    </div>

                    <div class="mb-4">
                        @if($Advertisement->job_group)
                            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                                <div class="text-[#829aac] font-semibold">دسته‌بندی شغلی</div>
                                <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">{{ $Advertisement->job_group->job_group_name }}</div>
                            </div>
                        @endif
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                            <div class="text-[#829aac] font-semibold">نوع همکاری</div>
                            <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                {{--                                <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
                                {{ $Advertisement->contract->contract_type_name }}
                            </div>
                        </div>
{{--                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">--}}
{{--                            <div class="text-[#829aac] font-semibold">موقعیت مکانی</div>--}}
{{--                            <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">{{ $Advertisement->city->province }} . {{ $Advertisement->city->name }}</div>--}}
{{--                        </div>--}}
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                            <div class="text-[#829aac] font-semibold">حداقل سابقه کار</div>
                            <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                {{--                                <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
                                {{ $Advertisement->work_experience->title }}
                            </div>
                        </div>
                       <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                            <div class="text-[#829aac] font-semibold">حقوق(تومان)</div>
                            <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                {{--                                <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
                                {{ $Advertisement->salaryprice }}
                            </div>
                        </div>

                            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                                <div class="text-[#829aac] font-semibold">پرکیس</div>
                                <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                    {{--                                <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
                                    {{ $Advertisement->percase != null  ?  $Advertisement->percase ==1 ? 'دارد' : 'ندارد' : 'نامشخصی' }}
                                </div>
                            </div>
                            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                                <div class="text-[#829aac] font-semibold">وضعیت پایان طرح</div>
                                <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                    {{--                                <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
                                    {{ $Advertisement->plan != null  ?  $Advertisement->plan  : 'نامشخصی' }}
                                </div>
                            </div>


                            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                            <div class="text-[#829aac] font-semibold">حداقل سابقه کار</div>
                            <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                {{--                                <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
                                {{ $Advertisement->work_experience->title }}
                            </div>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                            <div class="text-[#829aac] font-semibold">جنسیت</div>
                            <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                {{--                                <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
                                {{ $Advertisement->gender != 1 ?$Advertisement->gender : 'مهم نیست' }}
                            </div>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                            <div class="text-[#829aac] font-semibold">وضعیت نظام وظیفه</div>
                            <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">{{ $Advertisement->military->title }}</div>
                        </div>
{{--                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">--}}
{{--                            <div class="text-[#829aac] font-semibold">حداقل مدرک تحصیلی</div>--}}
{{--                            <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">--}}
{{--                                --}}{{--                                <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
{{--                                {{ $Advertisement->education->title }}--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </div>

                    {{--                    <div class="font-semibold text-blue-600 flex items-center gap-1">مـوارد دارای نشـان--}}
                    {{--                        <x-web-pages.icons.icon name="tick-2" class="w-4 h-4 fill-green-200"/>--}}
                    {{--                        دقیقا مطابـق رزومـه شمـا می باشـد.--}}
                    {{--                    </div>--}}

{{--                    <div class="xl:hidden">--}}
{{--                        <a href="{{ url(route('panel.resume.builder')) }}" wire:navigate class="relative">--}}
{{--                            <img class="w-full relative z-[1]" src="{{ asset('assets/images/ads-1.png') }}" srcset="{{ asset('assets/images/ads-1.png') }} 1x, {{ asset('assets/images/ads-1@2x.png') }} 2x" alt="پرتو جاب">--}}
{{--                            <img class="w-full absolute top-2 left-0 blur-[15px] opacity-80" src="{{ asset('assets/images/ads-1.png') }}" alt="پرتو جاب">--}}
{{--                        </a>--}}
{{--                    </div>--}}
                </div>
            </div>
            <div class="w-full order-0 md:order-1">
                <div class="mb-5 relative before:absolute before:h-[1px] before:w-full before:bg-gray-100 before:top-1/2 before:left-0">
                    <span class="relative z-[1] bg-white pl-10 text-[17px] font-YekanBakh font-bold text-blue-600">موقعیت شغلی</span>
                </div>
                {{-- Advertisements Content --}}
                <div class="text-[14px] font-semibold text-gray-800 leading-[2.21] text-justify ads-content">
                    {!! $Advertisement->description !!}
                </div>

                {{-- Banner --}}
                @if(!auth()->check() || (auth()->check() && auth()->user()->getRoleNames()[0] == 'employer'))
                    <div class="mb-[50px]">
                        <a href="{{ url(route('panel.advertisements.create')) }}" wire:navigate>
                            <img alt="استخدام کنید" src="{{asset('assets/images/banner/baner-horizontal.png')}}" srcset="{{asset('assets/images/banner/baner-horizontal.png')}} 1x, {{asset('assets/images/banner/baner-horizontal@2x.png')}} 2x"/>
                        </a>
                    </div>
                @endif
                {{-- Relatted --}}
                {{--                <div>--}}
                {{--                    <div class="flex items-center justify-between font-YekanBakh mb-6">--}}
                {{--                        <div class="flex items-center gap-3">--}}
                {{--                            <div>--}}
                {{--                                <x-web-pages.icons.icon name="repeat" class="w-4 h-4 stroke-blue-600" stroke="2.3"/>--}}
                {{--                            </div>--}}
                {{--                            <div class="text-[14px] font-bold text-blue-600">آگهی‌های استخدام مشابه</div>--}}
                {{--                        </div>--}}
                {{--                        <a href="#" wire:navigate class="flex gap-2 text-blue-600 stroke-blue-600 duration-200 hover:text-red-600 hover:stroke-red-600">--}}
                {{--                            <span class="font-bold">مشاهده همه</span>--}}
                {{--                            <x-web-pages.icons.icon name="export" class="w-3 h-3 mt-0.5"/>--}}
                {{--                        </a>--}}
                {{--                    </div>--}}

                {{--                    <div class="flex flex-col gap-3 rounded-[20px] bg-[#f7fafc] p-5">--}}
                {{--                        <div class="bg-white p-6 rounded-[10px] shadow-[0px_2px_0_0_rgba(185,202,214,0.25]">--}}
                {{--                            <div class="flex items-center">--}}
                {{--                                <div></div>--}}
                {{--                            </div>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                </div>--}}
            </div>
            <div class="flex-none w-[316px] pt-[55px] xl:block hidden order-3">
                <div class="sticky top-10 flex flex-col gap-2.5">
                    @if(auth()->guest() || auth()->user()->hasRole('job_seeker'))
                        @guest()
                            <a href="{{ url(route('login')) }}" wire:navigate class="w-full bg-blue-600 hover:bg-blue-700 mb-4 p-6 rounded-[15px] text-center cursor-pointer shadow-[0_12px_10px_-10px_#044a839e] duration-200 hover:shadow-[0_7px_10px_-10px_#044a839e]">
                                <span class="text-[19px]">
                                    <span class="font-black text-white">ارسال روزمه</span>
                                    <span class="text-white/80">به این آگهی</span>
                                </span>
                            </a>
                        @else




                            @if($ResumeSend)
                                <div class="bg-green-100/50 rounded-[15px] p-6">
                                    <div class="flex justify-center mb-6">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 24 24" fill="none">
                                            <path opacity=".4" d="M21.65 10.03c-.39-.56-1.08-.88-1.87-.88h-4.1c-.27 0-.52-.11-.69-.31-.18-.2-.25-.48-.21-.77l.51-3.28c.22-.98-.43-2.08-1.41-2.41-.91-.34-1.98.12-2.41.77L7.25 9.42l-.12.2v8.84l.15.15 3.17 2.45c.42.42 1.37.65 2.04.65h3.9c1.34 0 2.69-1.01 2.99-2.24l2.46-7.49c.26-.71.19-1.4-.19-1.95Z" fill="#0bc75a"></path>
                                            <path d="M5.21 6.379H4.18c-1.55 0-2.18.6-2.18 2.08v10.06c0 1.48.63 2.08 2.18 2.08h1.03c1.55 0 2.18-.6 2.18-2.08V8.459c0-1.48-.63-2.08-2.18-2.08Z" fill="#0bc75a"></path>
                                        </svg>
                                    </div>
                                    <div class="text-center text-green-400 font-semibold text-[15px]">شما به این آگهی شغلی رزومه ارسال کرده اید.</div>
                                </div>
                            @else
                                @if(in_array($Advertisement->job_group_id,auth()->user()->resume->job_group_tbl->pluck('id')->toArray()))

                                <div wire:click="sendResume" class="bg-blue-600 hover:bg-blue-700 mb-4 p-6 rounded-[15px] text-center cursor-pointer shadow-[0_12px_10px_-10px_#044a839e] duration-200 hover:shadow-[0_7px_10px_-10px_#044a839e]">
                                    <div class="text-[19px]">
                                        <span class="font-black text-white">ارسال روزمه</span>
                                        <span class="text-white/80">به این آگهی</span>
                                    </div>
                                </div>
                                @else
                                    <div   class="border-4  0   mb-4 p-6 rounded-[5px] text-center   ">
                                        <div class="text-[13px]">

                                            <span class=" ">امکان ارسال رزومه به این آگهی برا شما امکان پذیر نیست</span>
                                            <br>
                                            <hr>
                                            <br>
                                            <span class=" ">دسته شغلی اگهی جزء دسته های شغلی انتخابی شما نیست</span>
                                        </div>
                                    </div>

                                    @endif
                            @endif
                        @endguest
                    @endif

{{--                    <a href="{{ url(route('panel.resume.builder')) }}" wire:navigate class="relative">--}}
{{--                        <img class="relative z-[1]" src="{{ asset('assets/images/ads-1.png') }}" srcset="{{ asset('assets/images/ads-1.png') }} 1x, {{ asset('assets/images/ads-1@2x.png') }} 2x" alt="پرتو جاب">--}}
{{--                        <img class="absolute top-2 left-0 blur-[15px] opacity-80" src="{{ asset('assets/images/ads-1.png') }}" alt="پرتو جاب">--}}
{{--                    </a>--}}
                </div>
            </div>
        </div>
    </div>
</div>
