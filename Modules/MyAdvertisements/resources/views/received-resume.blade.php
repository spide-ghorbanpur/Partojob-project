<div>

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

                .smw100
                {
                    width: 100% !important;
                }
            }
        </style>
        @endpush
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9 mb-5 overflow-hidden">
        <div class="flex items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">{{ $Advertisement->title }}</div>
            </div>

            <div class="flex items-center gap-[11px]">
                <a href="{{ url(route('advertisements.show', $Advertisement->slug )) }}" wire:navigate
                   class="p-2 px-5 border border-gray-100 text-blue-600 rounded-[6px] text-[12px] font-semibold">مشاهده
                    آگهی</a>
            </div>
        </div>

        <div class="flex custom-flex  gap-4">
            <div class="w-full md:w-[250px] border-l border-gray-200 pl-7 ">
                <div class="sticky top-7 flex flex-col">
                    <div class="flex flex-col gap-10">
                        <div class="text-gray-700">
                            <div class="text-[17px] font-bold mb-6 text-gray-900">وضعیت رزومه</div>
                            <div class="flex flex-col gap-6 font-semibold">
                                @foreach($StatusList as $key => $item)
                                    <div class="relative">
                                        <x-admin.form.check-box-field name="status" value="{{ $key }}"
                                                                      lazy="selectedStatus" id="status_{{$key}}"
                                                                      title="{{$item['name']}}"/>
                                        <span
                                            class="pointer-events-none absolute left-0 -top-[1px] font-bold px-2 pt-[2px] rounded-[4px] font-YekanBakhNum"
                                            style="background-color: {{ $item['color'] }}30; color: {{ $item['color'] }};">{{ $item['count'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full">
                <div class="relative" wire:loading.class="opacity-50" wire:target="selectedStatus">
                    <div wire:loading.flex wire:target="selectedStatus"
                         class="absolute inset-0 bg-white rounded-[15px] -right-1 -left-1 -top-1 -bottom-1 bg-opacity-50 backdrop-blur-[4px] z-50 justify-center items-center">
                        <div class="spinner">
                            <div
                                class="animate-spin rounded-full h-12 w-12 border-4 border-blue-500 border-t-transparent"></div>
                        </div>
                    </div>
                    <div>
                        @if(isset($Resume) && count($Resume))
                            <div class="flex flex-col gap-2">
                                @foreach($Resume as $item)
                                    <div
                                        wire:click="showResumeDetails({{ $item['id'] }})"
                                        class="cursor-pointer flex flex-col md:flex-row md:justify-between group w-full border border-gray-200 p-4 rounded-[10px] items-start md:items-center
    @if($item['status'] == 'reviewed') bg-yellow-500/5 border-yellow-500/40
    @elseif($item['status'] == 'not-reviewed') bg-blue-400/5 border-blue-400/30
    @elseif($item['status'] == 'rejected') bg-red-400/5 border-red-400/20
    @elseif($item['status'] == 'accepted') bg-green-400/5 border-green-400/40
    @endif
                                            gap-4 md:gap-0"
                                    >
                                        {{-- بخش اطلاعات کاربر --}}
                                        <div class="flex items-center gap-4 w-full md:w-auto">
                                            <img width="54" class="rounded-[15px] flex-shrink-0"
                                                 alt="{{ $item['name'] }}"
                                                 src="{{ asset($item['avatar']['x1']) }}"
                                                 @if($item['avatar']['x2'])
                                                 srcset="{{ asset($item['avatar']['x1']) }} 1x, {{ asset($item['avatar']['x2']) }} 2x"
                                                @endif
                                            >
                                            <div class="flex flex-col gap-1">
            <span class="text-[14px] font-bold text-gray-900 flex flex-wrap items-center gap-2">
                {{ $item['name'] }}
                <span
                    class="text-[12px] font-semibold px-2 py-0.5 rounded-[4px] font-YekanBakhNum"
                    style="background-color: {{ $this->getStatusText($item['status'])['color'] }}20; color: {{ $this->getStatusText($item['status'])['color'] }}"
                >
                    {{ $this->getStatusText($item['status'])['name'] }}
                </span>
            </span>
                                                <span class="text-gray-700 text-[12px] font-semibold mt-1">
                {{ $item['job_title'] }}
            </span>
                                            </div>
                                        </div>

                                        {{-- بخش دکمه و زمان --}}
                                        <div
                                            class="flex flex-col md:flex-row justify-between md:justify-end items-start md:items-center gap-3 md:gap-7 w-full md:w-auto">
        <span class="font-YekanBakhNum font-semibold text-gray-700 text-[13px] md:text-[14px]">
            {{ $item['created_at'] }}
        </span>
                                            <span
                                                class="bg-blue-700 text-white text-center font-bold p-2 px-4 rounded-[6px] text-[13px] md:text-[14px] w-full md:w-auto duration-200 group-hover:bg-blue-750"
                                            >
            مشاهده رزومه
        </span>
                                        </div>
                                    </div>




                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-col my-10 py-10 gap-10 items-center justify-center w-full">
                                <div class="text-[42px] text-gray-400/70 font-semibold">نتیجه ای یافت نشد!</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-section">
        <div x-show="isOpen"
             {{--                 x-data="{ isOpen: @entangle('showResumeModal') }"--}}
             x-cloak
             x-data="{
                    isOpen: @entangle('showResumeModal'),
                     init() {
                         // مدیریت اسکرول هنگام باز/بسته شدن مودال
                         this.$watch('isOpen', (value) => {
                             if (value) {
                                 document.body.classList.add('body-no-scroll');
                             } else {
                                 document.body.classList.remove('body-no-scroll');
                             }
                         });

                         // گوش دادن به رویداد بستن از کامپوننت
                         Livewire.on('resumeModalClosed', () => {
                             document.body.classList.remove('body-no-scroll');
                         });
                     }
                 }"
             x-init="if(isOpen) {document.body.classList.add('body-no-scroll')}"
             x-on:close-resume-modal.window="document.body.classList.remove('body-no-scroll')"
             @keydown.escape.window="isOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click.away="closeResumeModal"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-25 backdrop-blur-[7px]">

            <div x-show="isOpen"
                 x-on:close-modal.window="isOpen = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="modal-content w-[80%] bg-white p-6 rounded-lg shadow-lg">

                {{--                    <livewire:myadvertisements::received-resume-show :data="$selectedResume" />--}}

                @if($showResumeModal && $selectedResume)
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

                            <div @click="isOpen = !isOpen" @keydown.escape="isOpen = !isOpen"
                                 class="relative group cursor-pointer">
                                <x-web-pages.icons.icon name="close"
                                                        class="w-7 h-7 stroke-gray-600 group-hover:stroke-red-400 duration-200"/>
                            </div>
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

                                            <!-- دکمه واتس‌اپ -->
                                            <a target="_blank"
                                               href="https://wa.me/98{{ $selectedResume['mobile'] }}?text=سلام {{ $selectedResume['name'] }} وقتتون بخیر رزومه ‌تون رو از طریق پرتوجاب برای مرکز ما ارسال کردین (فرصت شغلی {{ $selectedResume['advertisement_title'] }}) در مرکز {{ $selectedResume['company_name'] }})"
                                               class="flex items-center justify-center gap-2 w-full sm:w-1/2 px-4 py-3 rounded-xl bg-green-500 text-white font-semibold shadow  bg-green-600 active:scale-95 transition">
                                                <x-web-pages.icons.icon name="whatsapp-2" class="w-5 h-5 fill-white"/>
                                                <span>واتس‌ اپ</span>
                                            </a>

                                            <!-- دکمه تماس -->
                                            <a href="tel:{{ $selectedResume['mobile'] }}"
                                               class="flex items-center justify-center gap-2 w-full sm:w-1/2 px-4 py-3 rounded-xl bg-blue-500 text-white font-semibold shadow  bg-blue-600 active:scale-95 transition">
                                                <x-web-pages.icons.icon name="call" class="w-5 h-5 fill-white"/>
                                                <span>{{ $selectedResume['mobile'] }}</span>
                                            </a>

                                        </div>
                                    @endif
                                        <hr>
                                    <div class="sticky top-6 mt-4">

                                        <div class="flex flex-col gap-3">
                                            <div wire:click="acceptRequest"
                                                 class="flex items-center gap-4 bg-green-100/50 hover:bg-green-100/80 p-4 hover duration-200  rounded-[6px] text-green-500 border border-green-500/10 font-bold text-[14px] cursor-pointer">
                                                <x-web-pages.icons.icon name="like-fill"
                                                                        class="w-6 h-6 fill-green-400"/>
                                                <span>تایید برای مصاحبه</span>
                                            </div>
                                            <div wire:click="rejectRequest"
                                                 class="flex items-center gap-4 bg-red-100/50  hover:bg-red-100/80 text-red-500 border-red-500/10 border p-4 hover duration-200 rounded-[6px] font-bold text-[14px] cursor-pointer">
                                                <x-web-pages.icons.icon name="dislike-fill"
                                                                        class="w-6 h-6 fill-red-400"/>
                                                <span>رد درخواست</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif

            </div>
        </div>
    </div>

</div>
