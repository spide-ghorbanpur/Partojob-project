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
                <img width="74" alt="{{ $data['company_name'] }}" class="rounded-[10px]" src="{{ asset($data['avatar']['x1']) }}"     >
                <div class="relative rounded-t-[10px] text-[0] mt-1.5">
                    <div class="overflow-hidden h-7">
                        <img width="74" alt="{{ $data['company_name'] }}" class="rounded-[10px]" src="{{ asset($data['avatar']['x1']) }}">
                    </div>
                    <span class="backdrop-blur-[3px] rounded-t-[9px] absolute -top-[1px] -right-[1px] -left-[1px] -bottom-[1px] bg-gradient-to-t from-white to-white/60 to-[270%] inline-block"></span>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center mb-[55px]">
            <div class="text-blue-600 font-semibold text-[25px] md:text-[35px] mb-3">{{ $data['title'] }}</div>
            <div class="flex items-center gap-1 text-[15px] font-bold font-YekanBakh">

                    <span class="text-blue-100">در</span>
                    <a href="{{ url(route('companies.show',  $data['company_id']  )) }}" wire:navigate>
                        <span class="text-blue-600/80 hover:text-blue-600 duration-200">{{ $data['company_name'] }}</span>
                    </a>

            </div>
        </div>
        <div class="flex flex-col md:flex-row md:gap-[49px] w-full">

            <!-- ستون اصلی -->
            <div class="w-full md:flex-1 md:pt-[55px] order-1 md:order-0" >

            <div class="sticky md:top-10 flex flex-col gap-2.5">
                    <div class="xl:hidden mb-6">
                        @if(auth()->guest() || auth()->user()->hasRole('job_seeker'))
                            @guest()
                                <a href="{{ url(route('login')) }}" wire:navigate class="w-full inline-block bg-blue-600 hover:bg-blue-700 mb-4 p-6 rounded-[15px] text-center cursor-pointer shadow-[0_12px_10px_-10px_#044a839e] duration-200 hover:shadow-[0_7px_10px_-10px_#044a839e]">
                            <span class="text-[19px]">
                                <span class="font-black text-white">اعلام آمادگی</span>
                            </span>
                                </a>
                            @else
                                @if(false)
                                    <div class="bg-green-100/50 rounded-[15px] p-6">
                                        <div class="flex justify-center mb-6">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 24 24" fill="none">
                                                <path opacity=".4" d="M21.65 10.03c-.39-.56-1.08-.88-1.87-.88h-4.1c-.27 0-.52-.11-.69-.31-.18-.2-.25-.48-.21-.77l.51-3.28c.22-.98-.43-2.08-1.41-2.41-.91-.34-1.98.12-2.41.77L7.25 9.42l-.12.2v8.84l.15.15 3.17 2.45c.42.42 1.37.65 2.04.65h3.9c1.34 0 2.69-1.01 2.99-2.24l2.46-7.49c.26-.71.19-1.4-.19-1.95Z" fill="#0bc75a"></path>
                                                <path d="M5.21 6.379H4.18c-1.55 0-2.18.6-2.18 2.08v10.06c0 1.48.63 2.08 2.18 2.08h1.03c1.55 0 2.18-.6 2.18-2.08V8.459c0-1.48-.63-2.08-2.18-2.08Z" fill="#0bc75a"></path>
                                            </svg>
                                        </div>
                                        <div class="text-center text-green-400 font-semibold text-[15px]">شما به این آگهی اعلام آمادگی کرده اید.</div>
                                    </div>
                                @else

                                        <div wire:click="sendResume" class="w-full inline-block bg-blue-600 hover:bg-blue-700 mb-4 p-6 rounded-[15px] text-center cursor-pointer shadow-[0_12px_10px_-10px_#044a839e] duration-200 hover:shadow-[0_7px_10px_-10px_#044a839e]">
                                            <div class="text-[19px]">
                                                <span class="font-black text-white">اعلام آمادگی</span>
                                            </div>
                                        </div>


                                @endif
                            @endguest
                        @endif
                    </div>


                    <div class="mb-4">

                            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                                <div class="text-[#829aac] font-semibold">توضیحات</div>
                                <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                    <span class="mt-2 text-blue-600">  {{  $data['description'] }}</span>
                                </div>
                            </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                                <div class="text-[#829aac] font-semibold">حقــــوق به ازای هر ساعت</div>
                                <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">{{ !empty($data['price']) ? number_format( $data['price']).' تومان ' : 'نامشخص' }}</div>
                            </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                                <div class="text-[#829aac] font-semibold">تاریخ</div>
                                <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                    <span class="text-blue-600" style="direction: ltr">{{   $data['date_to'] }} از {{  $data['date_from']  }} تا </span>

                                </div>
                            </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                                <div class="text-[#829aac] font-semibold">ساعت</div>
                                <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                    <span class="text-blue-600" style="direction: ltr">{{   $data['time_to'] }} از {{  $data['time_from']  }} تا </span>
                                </div>
                            </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2.5 mb-2.5 last:mb-0 last:pb-0 last:border-none">
                                <div class="text-[#829aac] font-semibold">پرکیس</div>
                                <div class="font-semibold text-blue-600 text-[14px] flex items-center gap-1">
                                    <span class="text-blue-600" style="direction: ltr"> {{  $data['percace']==1 ? 'دارد' : 'ندارد'  }}  </span>
                                </div>
                            </div>

                    </div>

                </div>
            </div>
            <div class="w-full md:w-[316px] xl:block hidden order-3 md:order-1"  style="padding-right: 200px" >
                <div class="sticky top-10 flex flex-col gap-2.5">
                    @if(auth()->guest() || auth()->user()->hasRole('job_seeker'))
                        @guest()
                            <a href="{{ url(route('login')) }}" wire:navigate class="w-full inline-block bg-blue-600 hover:bg-blue-700 mb-4 p-6 rounded-[15px] text-center cursor-pointer shadow-[0_12px_10px_-10px_#044a839e] duration-200 hover:shadow-[0_7px_10px_-10px_#044a839e]">
                            <span class="text-[19px]">
                                <span class="font-black text-white">اعلام آمادگی</span>
                            </span>
                            </a>
                        @else
                            @if(\Modules\Partoyar\Models\Partoyar_rel::where('user_id',Auth::user()->id)->where('partoyar_id',$data['id'])->exists())
                                <div class="bg-green-100/50 rounded-[15px] p-6">
                                    <div class="flex justify-center mb-6">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 24 24" fill="none">
                                            <path opacity=".4" d="M21.65 10.03c-.39-.56-1.08-.88-1.87-.88h-4.1c-.27 0-.52-.11-.69-.31-.18-.2-.25-.48-.21-.77l.51-3.28c.22-.98-.43-2.08-1.41-2.41-.91-.34-1.98.12-2.41.77L7.25 9.42l-.12.2v8.84l.15.15 3.17 2.45c.42.42 1.37.65 2.04.65h3.9c1.34 0 2.69-1.01 2.99-2.24l2.46-7.49c.26-.71.19-1.4-.19-1.95Z" fill="#0bc75a"></path>
                                            <path d="M5.21 6.379H4.18c-1.55 0-2.18.6-2.18 2.08v10.06c0 1.48.63 2.08 2.18 2.08h1.03c1.55 0 2.18-.6 2.18-2.08V8.459c0-1.48-.63-2.08-2.18-2.08Z" fill="#0bc75a"></path>
                                        </svg>
                                    </div>
                                    <div class="text-center text-green-400 font-semibold text-[15px]">شما به این آگهی اعلام آمادگی کرده اید.</div>
                                </div>
                            @else
                                @if(in_array( $data['job_group_id'],auth()->user()->resume->job_group_tbl->pluck('id')->toArray()))

                                <div wire:click="sendResume" class="w-full inline-block bg-blue-600 hover:bg-blue-700 mb-4 p-6 rounded-[15px] text-center cursor-pointer shadow-[0_12px_10px_-10px_#044a839e] duration-200 hover:shadow-[0_7px_10px_-10px_#044a839e]">
                                    <div class="text-[19px]">
                                        <span class="font-black text-white">اعلام آمادگی</span>
                                    </div>
                                </div>
                                @else
                                    <div   class="border-4  0   mb-4 p-6 rounded-[5px] text-center   ">
                                        <div class="text-[13px]">

                                            <span class=" ">امکان اعلام آمادگی به این آگهی برای شما امکان پذیر نیست</span>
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
            </div>
        </div>
    </div>
</div>
