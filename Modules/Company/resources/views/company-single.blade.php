<div class="mt-11">
    <div class="container">
        <div class="-mb-6 sm:mb-[65px] relative">
            <img class="rounded-[15px] relative z-[1]" src="{{ asset($Company->cover['x1']) }}" @if($Company->cover['x2']) srcset="{{ asset($Company->cover['x1']) }} 1x, {{ asset($Company->cover['x2']) }} 2x" @endif alt="{{ $Company->name }}">
            <img class="rounded-[15px] absolute blur-[6px] -z-[1] top-1 right-0 scale-[.99] opacity-65" src="{{ asset($Company->cover['x1']) }}" alt="{{ $Company->name }}">
        </div>
        <div class="flex md:flex-row flex-col gap-7 justify-between items-center mb-12 relative z-[1]">
            <div class="flex items-center gap-6 flex-col sm:flex-row">
                <div>
                    <img class="rounded-[5px]" src="{{ asset($Company->avatar['x1']) }}" @if($Company->avatar['x2']) srcset="{{ asset($Company->avatar['x1']) }} 1x, {{ asset($Company->avatar['x2']) }} 2x" @endif alt="{{ $Company->name }}">
                </div>
                <div class="font-YekanBakhNum text-center sm:text-start mt-4">
                    <div class="text-blue-600 text-[24px] lg:text-[30px] font-semibold">{{ $Company->name }}</div>
                    <div class="text-gray-700 font-medium">{{ $Company->subtitle }}</div>
                </div>
            </div>
            <div class="flex gap-7 lg:gap-10 sm:flex-row-reverse items-end flex-col">
                @if($Company->website)
                    <div class="mb-1 text-center sm:text-start">
                        <a href="{{ $Company->website }}" target="_blank" rel="nofollow" class="mb-1 flex items-center flex-row-reverse min-w-[160px] justify-between group hover:text-red-400 duration-200 text-blue-600">
                            <x-web-pages.icons.icon name="export" class="sm:block hidden w-[13px] h-[13px] stroke-blue-600 duration-200 group-hover:stroke-red-400"/>
                            <span class="lg:text-[14px] font-medium w-full">www.{{ $Company->website_show }}</span>
                        </a>
                        <div class="text-[12px] text-gray-700 font-medium">وب سایت {{ $Company->name }}</div>
                    </div>
                    <span class="sm:block hidden w-[1px] h-11 bg-gray-200 relative after:absolute after:h-1/2 after:w-full after:right-0 after:bottom-0 after:bg-gradient-to-t after:from-white after:to-gray-200 before:absolute before:h-1/2 before:w-full before:right-0 before:top-0 before:bg-gradient-to-b before:from-white before:to-gray-200"></span>
                @endif
                <div class="flex items-center gap-10 font-YekanBakhNum">
                    <div class="flex flex-col justify-center items-center">
                        <div class="text-[24px] lg:text-[34px] flex gap-1.5 -mb-2.5"><span class="font-semibold text-blue-600">{{ $Company->personnel }}</span><span class="font-medium text-green-300">+</span></div>
                        <div class="text-[#5580a1] font-medium">پــــرسنـــل</div>
                    </div>
                    <div class="flex flex-col justify-center items-center">
                        <div class="text-[24px] lg:text-[34px] flex gap-1.5 -mb-2.5"><span class="font-semibold text-blue-600">{{ $Company->advertisements->count() }}</span><span class="font-medium text-green-300">+</span></div>
                        <div class="text-[#5580a1] font-medium">فــرصــــت ها</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-10 lg:flex-row flex-col">
            <div class="w-full lg:w-[665px] xl:w-[865px] flex-none">
                <div class="border-b border-gray-100 flex gap-3 mb-7">
                    <span class="border-b-2 border-b-red-400 -mb-[1px] pb-4 pl-4 text-blue-600 font-semibold text-[14px]">معرفی مرکز</span>
                </div>
                <div class="ads-content font-YekanBakhNum leading-[2.38] text-gray-800 font-medium text-justify mb-10">{!! $Company->biography !!}</div>


                <div class="border-b border-gray-100 flex gap-3 mb-7">
                    <span class="border-b-2 border-b-red-400 -mb-[1px] pb-4 pl-4 text-blue-600 font-semibold text-[14px]">  بخش ها:</span>
                </div>
                <div class="ads-content font-YekanBakhNum leading-[2.38] text-gray-800 font-medium text-justify mb-10">
                    <i class="fa fa"></i>
                    @foreach (\Modules\SectionGroup\Models\SectionGroup::all() as $item)
                        {!!  is_array(json_decode($Company->sections)) && in_array($item->id,json_decode($Company->sections)) ? '- '.$item->section_group_name.'<br>' : '' !!}
                    @endforeach
                </div>

                <div class="border-b border-gray-100 flex gap-3 mb-7">
                    <span class="border-b-2 border-b-red-400 -mb-[1px] pb-4 pl-4 text-blue-600 font-semibold text-[14px]">  همکاران ما:</span>
                </div>
                <div class="ads-content font-YekanBakhNum leading-[2.38] text-gray-800 font-medium text-justify mb-10">
                    <i class="fa fa"></i>
                    <div class="flex gap-6 flex-wrap justify-center">

                    @foreach (\Modules\Team\Models\Team::where('company_id', $Company->id)->orderBy('created_at', 'DESC')->get() as $item)

                            <div class="flex flex-col items-center p-4 bg-white rounded-lg shadow-md w-48" style="border: 1px solid #eee;border-radius: 5px;min-width: 250px;">
                                <img style="max-width: 170px;border: 1px solid #eee;padding: 5px;" src="\{{ $item['image'] }}" class="w-24 h-24 rounded-full object-cover mb-4">
                                <h5 style="font-size: 17px;" class="  text-gray-800 mb-1">{{ $item['title'] }}</h5>
                                <p class="text-sm text-gray-500">{{ $item['level'] }}</p>
                            </div>
                    @endforeach
                        <!-- می‌توان باکس‌های بیشتر اضافه کرد -->
                    </div>

                </div>


                <div class="border-b border-gray-100 flex gap-3 mb-7">
                    <span class="border-b-2 border-b-red-400 -mb-[1px] pb-4 pl-4 text-blue-600 font-semibold text-[14px]">تلفن مرکز</span>
                </div>
                <div class="ads-content font-YekanBakhNum leading-[2.38] text-gray-800 font-medium text-justify mb-10">{!! $Company->phone !!}</div>
                <div class="border-b border-gray-100 flex gap-3 mb-7">
                    <span class="border-b-2 border-b-red-400 -mb-[1px] pb-4 pl-4 text-blue-600 font-semibold text-[14px]">نشانی مرکز</span>
                </div>
                <div class="ads-content font-YekanBakhNum leading-[2.38] text-gray-800 font-medium text-justify mb-10">{!! $Company->address !!}</div>

            </div>
            <div class="w-full">
                <div class="flex justify-between items-center mb-6">
                    <div class="text-[14px] text-blue-600 font-semibold">جدیدترین فرصت های شغلی</div>
                </div>
                <div class="flex flex-col gap-3">
                    @forelse($Advertisements as $item)
                        <a href="{{ url(route('advertisements.show', $item->slug)) }}" wire:navigate class="p-[30px] rounded-[10px] bg-blue-50 duration-200 hover:saturate-150">
                            <div class="text-blue-600 text-[14px] font-semibold mb-3">{{ $item->title }}</div>
                            <div class="flex flex-col sm:flex-row gap-2 justify-between items-center text-gray-700 font-semibold">
                                <div class="flex items-center gap-5">
                                    <div>{{ $item->contract->contract_type_name }}</div>
                                    <div>{{ $item->city->province }} . {{ $item->city->name }}</div>
                                    <div>{{ $item->gender == 1 ? 'خانم و آقا' :$item->gender }}</div>
                                </div>

                                <div class="font-IranSansNum">{{ $item->salaryprice }}     </div>
                            </div>
                        </a>
                    @empty
                        <div class="bg-blue-50 p-10 rounded-[10px] text-center text-[14px] text-blue-100 font-semibold">هیچ فرصت شغلی ثبت نشده است</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
