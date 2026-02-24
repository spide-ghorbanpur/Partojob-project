<div x-data="{open: false, categories: false}" class="overflow-hidden border-t border-gray-100 mt-10 pt-14 relative after:absolute after:-top-[1px] after:left-0 after:w-[400px] after:h-[1px] after:from-[35%] after:bg-gradient-to-r after:from-white after:to-transparent before:absolute before:-top-[1px] before:right-0 before:w-[400px] before:h-[1px] before:from-[35%] before:bg-gradient-to-l before:from-white before:to-transparent">
    <div class="container">
        <div class="flex justify-between items-center mb-6 xl:mb-14">
            <div class="flex items-center gap-5">
                <div>
                    <x-web-pages.icons.icon name="job" stroke="2.3" class="w-5 h-5 stroke-blue-600"/>
                </div>
                <div class="flex items-end text-blue-600 gap-2.5">
                    <span class="font-IranSansNum font-semibold text-[30px] h-[20px] leading-[20px]">{{ $Advertisements->total() }}</span>
                    <span class="font-semibold text-[14px] -mb-1">فرصت شغلی یافت شد.</span>
                </div>
            </div>
        </div>

        <div @click.stop="open = true" class="mb-6 xl:hidden text-center text-blue-600 bg-blue-500/10 border border-blue-500/10 duration-200 hover:saturate-150 hover:bg-gray-200 lg:px-5 px-3 h-[41px] leading-[41px] rounded-[10px] text-[14px] font-bold">
            تنظیم فیلتر
        </div>


        <div class="flex xl:flex-row gap-8">
            <div class="hidden xl:block flex-none w-[290px]">
                <div class="sticky top-10 flex flex-col gap-2.5">
                    @if(count($selectedJobGroups) > 0)
                        <div class="border border-gray-100 rounded-[15px] p-7">
                            <div class="flex items-center justify-between mb-5">
                                <div class="text-gray-800 font-semibold text-[12px]">فیلتر های اعمال شده</div>
                                <div wire:click="$set('selectedJobGroups', [])" class="stroke-blue-600 duration-200 hover:stroke-red-600 cursor-pointer">
                                    <x-web-pages.icons.icon name="delete" class="w-[14px] h-[14px]" stroke="2.2"/>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1">
                                @foreach($selectedJobGroups as $groupId)
                                    @php
                                        $group = $JobGroup->firstWhere('id', $groupId)
                                    @endphp

                                    @if($group)
                                        <div wire:click="removeFilter({{ $groupId }})" class="flex items-center justify-between bg-blue-50 px-2.5 py-1 rounded-[6px] text-[12px] font-semibold text-blue-600 stroke-blue-600 duration-200 hover:stroke-red-600 cursor-pointer">
                                            <div>{{ $group->job_group_name }}</div>
                                            <div>
                                                <x-web-pages.icons.icon name="close-2" stroke="4" class="w-3 h-3"/>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="border border-gray-100 rounded-[15px] p-7">
                        <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-5">
                            <div class="text-gray-800 font-semibold text-[12px]">دسته بندی شغل</div>
                        </div>

                        @if($JobGroup && count($JobGroup))
                            <div class="overflow-auto max-h-[200px] text-blue-600 font-semibold text-[12px]">
                                <div class="flex flex-col gap-[18px]">
                                    @foreach($JobGroup as $item)
                                        <x-admin.form.check-box-field name="selectedJobGroups" value="{{ $item->id }}" lazy="selectedJobGroups" id="job_group_{{ $item->id }}" title="{{ $item->job_group_name }}"/>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="w-full relative">
                <div class="relative" wire:loading.class="opacity-50" wire:target="selectedJobGroups">
                    <!-- نشانگر لودینگ -->
                    <div wire:loading.flex wire:target="selectedJobGroups"
                         class="absolute inset-0 bg-white rounded-[15px] -right-1 -left-1 -top-1 -bottom-1 bg-opacity-50 backdrop-blur-[4px] z-50 justify-center items-center">
                        <div class="spinner">
                            <!-- اسپینر سفارشی یا استفاده از اسپینر بوت استرپ -->
                            <div class="animate-spin rounded-full h-12 w-12 border-4 border-blue-500 border-t-transparent"></div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-6">
                        @forelse($Advertisements as $item)
                            <div class="flex flex-col lg:flex-row gap-6 lg:gap-2 justify-between items-center odd:bg-[#f7fafc] rounded-[10px] border border-gray-200 odd:border-transparent odd:shadow-[0px_2px_0_0_rgba(185,202,214,0.25)] p-7">
                                <div class="flex flex-col lg:flex-row items-center gap-6">
                                    <div class="flex-none w-[45px] overflow-hidden rounded-[5px] h-11">
                                        <img width="45" alt="{{ $item['title'] }}" src="{{ asset($item['avatar']['x1']) }}" @if($item['avatar']['x2']) srcset="{{ asset($item['avatar']['x1']) }} 1x, {{ asset($item['avatar']['x2']) }} 2x" @endif>
                                    </div>
                                    <div>
                                        <div class="flex flex-col sm:flex-row items-center gap-2"><a href="{{ url(route('advertisements.show', $item['slug'])) }}" wire:navigate class="text-blue-600 font-semibold text-[16px] sm:text-[18px] mb-0.5 duration-200 hover:text-red-600">{{ $item['title'] }}</a><span class="text-gray-800 font-medium text-[12px] font-IranSansNum">( {{ $item['created_at'] }} )</span></div>
                                        @if($item['company_name'])
                                            <div class="flex items-center gap-1 justify-center sm:justify-start">
                                                <span class="font-medium text-blue-100">در مرکز</span>
                                                <div class="text-blue-600/80 hover:text-blue-600 duration-200 font-medium">{{ $item['company_name'] }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex-none sm:w-[450px] flex gap-12 items-center justify-between">
                                    <div class="hidden sm:block"><a href="{{ url(route('advertisements.show', $item['slug'])) }}" wire:navigate class="duration-200 text-blue-600 font-semibold border border-gray-200 px-5 rounded-[6px] py-3 hover:text-white hover:bg-blue-600 hover:border-blue-600">ارسـال رزومــه</a></div>
                                    <div class="font-semibold text-blue-600/80 flex flex-col gap-0.5 cursor-default">
                                        <div class="flex items-center"><span class=" w-1 h-[11px] bg-blue-600/20 rounded-full inline-block ml-2.5"></span><span>{{ $item['gender'] != '1' ? $item['gender'] : 'آقا و خانم' }}</span></div>
                                        <div class="flex items-center font-IranSansNum"><span class=" w-1 h-[11px] bg-blue-600/20 rounded-full inline-block ml-2.5"></span><span>{{ $item['salary_name'] }}</span></div>
                                    </div>
                                    <div class="font-semibold text-blue-600/80 flex flex-col gap-0.5 cursor-default">
                                        <div class="flex items-center"><span class=" w-1 h-[11px] bg-blue-600/20 rounded-full inline-block ml-2.5"></span><span>{{ $item['contract_type_name'] }}</span></div>
                                        <div class="flex items-center"><span class=" w-1 h-[11px] bg-blue-600/20 rounded-full inline-block ml-2.5"></span><span>{{ $item['province_name'] }} . {{ $item['city_name'] }}</span></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col gap-10 items-center justify-center">
                                <div class="text-[42px] text-gray-400/70 font-semibold">نتیجه ای یافت نشد!</div>
                                <div><a class="border border-blue-600/30 text-blue-600/70 rounded-[6px] px-8 py-2 font-semibold text-[16px] duration-200 hover:border-blue-600 hover:bg-blue-600 hover:text-white" href="{{ url(route('advertisements')) }}" wire:navigate>حذف فیلتر ها</a></div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div @click.stop.outside="open = false" x-bind:class="{'!right-0 !blur-none opacity-100 z-[20] pointer-events-auto' : open}" class="w-full sm:w-[391px] fixed h-full top-0 sm:-right-[391px] -right-[100vw] bg-white -z-[1] pointer-events-none duration-200">
        <div class="flex flex-col justify-between py-7 h-full">
            <div class="flex flex-col gap-12 h-full">
                <div class="flex justify-between items-center px-6">
                    <div class="font-bold text-[16px] text-blue-600">جستجو پیشرفته</div>
                    <div @click.stop="open = false">
                        <x-web-pages.icons.icon name="close" class="w-6 h-6 stroke-blue-600"/>
                    </div>
                </div>

                <div class="px-10">
                    @if(count($selectedJobGroups) > 0)
                        <div class="border border-gray-100 rounded-[15px] p-7">
                            <div class="flex items-center justify-between mb-5">
                                <div class="text-gray-800 font-semibold text-[12px]">فیلتر های اعمال شده</div>
                                <div wire:click="$set('selectedJobGroups', [])" class="stroke-blue-600 duration-200 hover:stroke-red-600 cursor-pointer">
                                    <x-web-pages.icons.icon name="delete" class="w-[14px] h-[14px]" stroke="2.2"/>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1">
                                @foreach($selectedJobGroups as $groupId)
                                    @php
                                        $group = $JobGroup->firstWhere('id', $groupId)
                                    @endphp

                                    @if($group)
                                        <div wire:click="removeFilter({{ $groupId }})" class="flex items-center justify-between bg-blue-50 px-2.5 py-1 rounded-[6px] text-[12px] font-semibold text-blue-600 stroke-blue-600 duration-200 hover:stroke-red-600 cursor-pointer">
                                            <div>{{ $group->job_group_name }}</div>
                                            <div>
                                                <x-web-pages.icons.icon name="close-2" stroke="4" class="w-3 h-3"/>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="border border-gray-100 rounded-[15px] p-7">
                        <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-5">
                            <div class="text-gray-800 font-semibold text-[12px]">دسته بندی شغل</div>
                        </div>

                        @if($JobGroup && count($JobGroup))
                            <div class="overflow-auto max-h-[200px] text-blue-600 font-semibold text-[12px]">
                                <div class="flex flex-col gap-[18px]">
                                    @foreach($JobGroup as $item)
                                        <x-admin.form.check-box-field name="selectedJobGroups" value="{{ $item->id }}" lazy="selectedJobGroups" id="job_group_{{ $item->id }}" title="{{ $item->job_group_name }}"/>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div click.stop.outside="open = false" x-bind:class="{'!z-[19] !opacity-100 !backdrop-blur-[5px] !bg-white/70 pointer-events-auto' : open}" class="fixed w-full h-full right-0 top-0 bg-white/100 backdrop-blur-[0] opacity-0 -z-[1] pointer-events-none"></div>

</div>
