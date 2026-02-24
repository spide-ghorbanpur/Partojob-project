@push('head')

    <style>
        .custom-flex {
            display: flex;
            flex-direction: column; /* پیش‌فرض موبایل */
            gap: 16px; /* فاصله بین فرزندان */
        }

        /* بالای 1000px افقی شود */
        @media (min-width: 1000px) {
            .custom-flex {
                flex-direction: row;
            }

        }
        @media (max-width: 1000px) {
            .custom-flex *{
               font-size: 12px;
            }
            .custom-flex .num{
               font-size: 18px;
            }
            .smw100
            {
                width: 100% !important;
            }
        }
    </style>
@endpush
<div>
    <div class="bg-white md:shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] md:rounded-[10px] p-6 sm:p-9 mb-5 overflow-hidden">
        <div class="flex gap-3 flex-col sm:flex-row items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">آگهی‌های شغلی من</div>
            </div>

            <div class="flex items-center gap-[11px]">
                <div><a href="{{ url(route('panel.advertisements.create')) }}" wire:navigate target="_blank" class="group hover:text-blue-600 duration-200 text-blue-600 font-bold p-1.5 px-6 border border-gray-200 hover:border-blue-600/40 hover:bg-blue-600/5 rounded-full flex items-center gap-2"><span><x-web-pages.icons.icon name="add-2" stroke="2.5" class="w-[15px] h-[15px] stroke-blue-600 group-hover:stroke-blue-600 duration-200"/></span><span>ایجاد آگهی شغلی</span></a></div>
            </div>
        </div>


        <div class="flex flex-col">
            @forelse($Advertisements as $item)
                <div class="flex flex-col gap-7 border border-gray-200/60 bg-gray-200/15 p-2 rounded-[10px] mb-7 last:mb-0">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-5">
                        <div class="flex items-center sm:items-start flex-col gap-2">
                            <a href="{{ url(route('panel.resume-received.list', $item['id'])) }}" wire:navigate class="text-[15px] sm:text-[20px] font-semibold text-blue-700 text-center sm:text-start">{{ $item['title'] }}</a>
                            <div class="flex items-center gap-3 font-semibold">
                                <span class="text-blue-700" style="color: {{ $item['status_handle']['color'] }}">{{ $item['status_handle']['title'] }}</span>
                                @if($item['status'] == 'published')
                                    <span class="font-IranSansNum text-gray-850"><span>{{ $item['expire_at'] > 0 ? $item['expire_at'] : 0 }}</span> روز تا پایان نمایش</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-6">
                            <a href="{{ url(route('panel.advertisements.edit', $item['id'])) }}" wire:navigate class="flex flex-col gap-3 items-center text-gray-800 font-semibold group cursor-pointer duration-200 hover:text-blue-600">
                                <span>
                                    <x-web-pages.icons.icon name="edit" stroke="2" class="w-[18px] h-[18px] stroke-gray-800 group-hover:stroke-blue-600 duration-200"/>
                                </span>
                                <span>ویرایش</span>
                            </a>
                            @if($item['status'] == 'published')
                                {{--                                <div class="flex flex-col gap-3 items-center text-gray-800 font-semibold group cursor-pointer duration-200 hover:text-blue-600">--}}
                                {{--                                    <div>--}}
                                {{--                                        <x-web-pages.icons.icon name="reload" stroke="2" class="w-[18px] h-[18px] stroke-gray-800 group-hover:stroke-blue-600 duration-200"/>--}}
                                {{--                                    </div>--}}
                                {{--                                    <div>تمدید</div>--}}
                                {{--                                </div>--}}
                                {{--                                <div class="flex flex-col gap-3 items-center text-gray-800 font-semibold group cursor-pointer duration-200 hover:text-blue-600">--}}
                                {{--                                    <div>--}}
                                {{--                                        <x-web-pages.icons.icon name="stop" stroke="2" class="w-[18px] h-[18px] stroke-gray-800 group-hover:stroke-blue-600 duration-200"/>--}}
                                {{--                                    </div>--}}
                                {{--                                    <div>غیرفعال</div>--}}
                                {{--                                </div>--}}
                                <a href="{{ url(route('advertisements.show', $item['slug'])) }}" target="_blank" class="flex flex-col gap-3 items-center text-gray-800 font-semibold group cursor-pointer duration-200 hover:text-blue-600">
                                <span>
                                    <x-web-pages.icons.icon name="eye" stroke="2" class="w-[18px] h-[18px] stroke-gray-800 group-hover:stroke-blue-600 duration-200"/>
                                </span>
                                    <span>مشاهده</span>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-2 xl:grid-cols-4 items-center gap-5">
                        <a href="{{ url(route('panel.resume-received.list', $item['id'])) }}" wire:navigate class="custom-flex  bg-white/40 border border-gray-200 rounded-[8px] p-4 flex justify-between items-center gap-5 group duration-200 hover:bg-gray-600/5">
                            <span class="font-IranSansNum num text-[43px] font-bold text-gray-800 leading-9 pt-1 group-hover:text-gray-900 duration-200">{{ $item['all_resumes'] }}</span>
                            <span class="flex flex-col gap-1 font-semibold items-end">
                            <span class="text-gray-900">   رزومـه دریافت شـده</span>
                            <span class="text-blue-600 flex items-center gap-2"><span>مشاهـده لـیست</span><x-web-pages.icons.icon name="arrow-left" class="w-2 h-2 fill-blue-600"/></span>
                        </span>
                        </a>
                        <a href="{{ url(route('panel.resume-received.list', [$item['id'], 'selectedStatus[0]=not-reviewed'])) }}" wire:navigate class="custom-flex  bg-white/40 border border-gray-200 rounded-[8px] p-4 flex justify-between items-center gap-5 group duration-200 hover:border-blue-400/30 hover:bg-blue-400/5">
                            <span class="font-IranSansNum  num text-[43px] font-bold text-gray-800 leading-9 pt-1 group-hover:text-blue-400 duration-200">{{ $item['not_reviewed_resumes'] }}</span>
                            <span class="flex flex-col gap-1 font-semibold items-end">
                            <span class="text-gray-900">بــــررسی نــــشده</span>
                            <span class="text-blue-600 flex items-center gap-2"><span>مشاهـده لـیست</span><x-web-pages.icons.icon name="arrow-left" class="w-2 h-2 fill-blue-600"/></span>
                        </span>
                        </a>
                        <a href="{{ url(route('panel.resume-received.list', [$item['id'], 'selectedStatus[0]=reviewed'])) }}" wire:navigate class=" custom-flex  bg-white/40 border border-gray-200 rounded-[8px] p-4 flex justify-between items-center gap-5 group duration-200 hover:border-yellow-800/30 hover:bg-yellow-800/5">
                            <span class="font-IranSansNum num text-[43px] font-bold text-gray-800 leading-9 pt-1 group-hover:text-yellow-800 duration-200">{{ $item['reviewed_resumes'] }}</span>
                            <span class="flex flex-col gap-1 font-semibold items-end">
                            <span class="text-gray-900">تعیین وضعیت نشده</span>
                            <span class="text-blue-600 flex items-center gap-2"><span>مشاهـده لـیست</span><x-web-pages.icons.icon name="arrow-left" class="w-2 h-2 fill-blue-600"/></span>
                        </span>
                        </a>
                        <a href="{{ url(route('panel.resume-received.list', [$item['id'], 'selectedStatus[0]=accepted'])) }}" wire:navigate class=" custom-flex  bg-white/40 border border-gray-200 rounded-[8px] p-4 flex justify-between items-center gap-5 group duration-200 hover:border-green-500/30 hover:bg-green-500/5">
                            <span class="font-IranSansNum  num text-[43px] font-bold text-gray-800 leading-9 pt-1 group-hover:text-green-500 duration-200">{{ $item['accepted_resumes'] }}</span>
                            <span class="flex flex-col gap-1 font-semibold items-end">
                            <span class="text-gray-900">تاییـد برای مصـاحبه</span>
                            <span class="text-blue-600 flex items-center gap-2"><span>مشاهـده لـیست</span><x-web-pages.icons.icon name="arrow-left" class="w-2 h-2 fill-blue-600"/></span>
                        </span>
                        </a>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>
</div>
