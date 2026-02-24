
<div x-data="AlpineSelect()">
    <x-admin.widget.page-heading title="رزومه" :breadcrumb="['dashboard']"/>

    <x-admin.widget.widget title="رزومه" class="widget-with-padding">

            <div class="inner-content">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div>
                                <img width="54" class="rounded-[15px]" alt="{{ $selectedResume['name'] }}"
                                     src="{{ asset($selectedResume['avatar']['x1']) }}"
                                     @if($selectedResume['avatar']['x2']) srcset="{{ asset($selectedResume['avatar']['x1']) }} 1x, {{ asset($selectedResume['avatar']['x2']) }} 2x" @endif>
                            </div>
                            <div class="flex flex-col gap-1">
                                <div class="flex gap-2 items-center">
                                    <div
                                        class=" text-blue-600 font-extrabold text-[17px]">{{ $selectedResume['name'] }}</div>
                                    @if($selectedResume['job_title'])
                                        <div class="text-gray-700 font-semibold">
                                            ({{ $selectedResume['job_title'] }})
                                        </div>
                                    @endif
                                </div>
                                <div class="flex items-center gap-4 custom-flex font-YekanBakhNum">

                                    @if($selectedResume['email'])
                                        <a href="mailto:{{ $selectedResume['email'] }}"
                                           class="flex items-center gap-2">
                                            <x-web-pages.icons.icon name="email" class="w-5 h-5 fill-blue-400"/>
                                            <span
                                                class="mt-1 text-gray-600 font-semibold smw100">{{ $selectedResume['email'] }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div>
                        </div>
                    </div>

                    <a href="{{ route('job_seeker.list',\request()->all()) }}" style="background: #900;padding: 10px;color: #fff;font-weight: bold">بازگشت</a>
                </div>

                <div class="max-h-[calc(100vh-250px)] overflow-y-auto font-YekanBakhNum">
                    <div class="flex custom-flex gap-10 w-full items-start">

                        <div class="w-full  smw100 flex flex-col gap-10">




                            {{-- اطلاعات فردی --}}
                            <div class="border border-gray-100 rounded-[6px]">
                                <div
                                    class="bg-blue-50/70 p-5 py-4 border-b border-gray-100 text-gray-900 font-bold text-[16px] flex items-center gap-2">
                                    <span>اطلاعات فردی</span>
                                </div>
                                <div class="p-5 last:border-none">

                                    @if($selectedResume['job_title'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">عنوان شعلی:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['job_title'] }}</div>
                                        </div>
                                    @endif
                                    @if($selectedResume['job_status'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">وضعیت شغلی:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['job_status'] }}</div>
                                        </div>
                                    @endif
                                    @if($selectedResume['email'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">ایمیل:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['email'] }}</div>
                                        </div>
                                    @endif

                                    @if($selectedResume['city'] || $selectedResume['neighborhood'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">محل سکونت:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['city'] }} {{ $selectedResume['neighborhood'] ? '('. $selectedResume['neighborhood'] . ')' : '' }}</div>
                                        </div>
                                    @endif
                                    @if($selectedResume['marital_status'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">وضعیت تاهل:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['marital_status'] }}</div>
                                        </div>
                                    @endif
                                    @if($selectedResume['plan'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">   وضعیت پایان طرح:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['plan'] }}</div>
                                        </div>
                                    @endif
                                    @if($selectedResume['military_status'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">وضعیت سربازی:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['military_status'] }}</div>
                                        </div>
                                    @endif
                                    @if($selectedResume['birth_year'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">سال تولد:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['birth_year'] }}</div>
                                        </div>
                                    @endif
                                    @if($selectedResume['gender'])
                                        <div
                                            class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                            <div class="text-gray-800 font-bold ">جنسیت:</div>
                                            <div
                                                class="text-blue-600 font-medium text-[14px]">{{ $selectedResume['gender'] }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            {{-- ترجیحات شغلی --}}
                            @if($selectedResume['salaryprice'] || $selectedResume['salaryprice'])
                                <div class="border border-gray-100 rounded-[6px]">
                                    <div
                                        class="bg-blue-50/70 p-5 py-4 border-b border-gray-100 text-gray-900 font-bold text-[16px] flex items-center gap-2">
                                        <span>  ترجیحات شغلی</span>
                                    </div>
                                    <div class="p-5 last:border-none">
                                        @if($selectedResume['salaryprice'])
                                            <div
                                                class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                                <div class="text-gray-800 font-bold ">حقوق درخواستی:</div>
                                                <div
                                                    class="text-blue-600 font-medium text-[14px]">{{  $selectedResume['salaryprice'] }}

                                                </div>
                                            </div>
                                        @endif
                                        @if($selectedResume['job_group'])
                                            <div
                                                class="flex items-center gap-2 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                                <div class="text-gray-800 font-bold ">زمینه شغلی:</div>
                                                <div class="text-blue-600 font-medium text-[14px]">
                                                    @forelse($selectedResume['job_group'] as $item)
                                                        <div>{{ $item->job_group_name }}</div>
                                                    @empty
                                                    @endforelse
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            {{-- درباره من --}}
                            @if($selectedResume['biography'])
                                <div class="border border-gray-100 rounded-[6px]">
                                    <div
                                        class="bg-blue-50/70 p-5 py-4 border-b border-gray-100 text-gray-900 font-bold text-[16px] flex items-center gap-2">
                                        <span>درباره من</span>
                                    </div>
                                    <div class="p-5 last:border-none">
                                        <p class="text-[14px] text-gray-800 leading-[2.38] text-justify">{{ $selectedResume['biography'] }}</p>
                                    </div>
                                </div>
                            @endif
                            {{-- سوابق شغلی --}}
                            @if($selectedResume['job_history'])
                                <div class="border border-gray-100 rounded-[6px]">
                                    <div
                                        class="bg-blue-50/70 p-5 py-4 border-b border-gray-100 text-gray-900 font-bold text-[16px] flex items-center gap-2">
                                        <span>سوابق شغلی</span>
                                    </div>
                                    <div class="p-5 last:border-none">
                                        @forelse($selectedResume['job_history'] as $item)
                                            <div
                                                class="flex flex-col gap-3 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                                <div
                                                    class="text-blue-600 text-[14px] font-bold ">{{ $item['job_title'] }}
                                                    در {{ $item['company_name'] }}</div>
                                                <div class="text-gray-800 font-medium text-[14px]">
                                                    از {{ $item['from'] }} تا @if($item['on_working'])
                                                        امروز
                                                    @else
                                                        {{ $item['to'] }}
                                                    @endif</div>
                                            </div>
                                        @empty
                                        @endforelse
                                    </div>
                                </div>
                            @endif
                            {{-- سوابق تحصیلی --}}
                            @if($selectedResume['education_history'])
                                <div class="border border-gray-100 rounded-[6px]">
                                    <div
                                        class="bg-blue-50/70 p-5 py-4 border-b border-gray-100 text-gray-900 font-bold text-[16px] flex items-center gap-2">
                                        <span>سوابق تحصیلی</span>
                                    </div>
                                    <div class="p-5 last:border-none">
                                        @forelse($selectedResume['education_history'] as $item)
                                            <div
                                                class="flex flex-col gap-3 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                                <div
                                                    class="text-blue-600 text-[14px] font-bold ">{{ $item['education'] }}
                                                    در {{ $item['field_if_study'] }}</div>
                                                <div class="text-gray-800 font-medium text-[14px]">در
                                                    دانشگاه {{ $item['university_name'] }} @if($item['to_date'])
                                                        در سال {{ $item['to_date'] }}
                                                    @endif </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    </div>
                                </div>
                            @endif
                            {{-- زبان --}}
                            @if($selectedResume['language_history'])
                                <div class="border border-gray-100 rounded-[6px]">
                                    <div
                                        class="bg-blue-50/70 p-5 py-4 border-b border-gray-100 text-gray-900 font-bold text-[16px] flex items-center gap-2">
                                        <span>زبان</span>
                                    </div>
                                    <div class="p-5 last:border-none">
                                        @forelse($selectedResume['language_history'] as $item)
                                            <div
                                                class="flex flex-col gap-3 border-b border-gray-100 pb-5 mb-5 last:border-none last:mb-0 last:pb-0">
                                                <div
                                                    class="text-blue-600 text-[14px] font-bold ">{{ $item['name'] }}</div>
                                                <div
                                                    class="text-gray-800 font-medium text-[14px]">{{ $item['level'] }}</div>
                                            </div>
                                        @empty
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                        </div>
                        <div class="flex-none smw100 w-[350px] sticky top-0">
                            @if($selectedResume['mobile'])
                                <div class="flex flex-col sm:flex-row gap-3 w-full mb-3">


                                    <!-- دکمه تماس -->
                                    <a href="tel:{{ $selectedResume['mobile'] }}"
                                       class="flex items-center justify-center gap-2 w-full sm:w-1/2 px-4 py-3 rounded-xl bg-blue-500 text-white font-semibold shadow  bg-blue-600 active:scale-95 transition">
                                        <x-web-pages.icons.icon name="call" class="w-5 h-5 fill-white"/>
                                        <span>{{ $selectedResume['mobile'] }}</span>
                                    </a>

                                </div>
                            @endif

                        </div>
                    </div>
                </div>

            </div>


    </x-admin.widget.widget>
</div>
