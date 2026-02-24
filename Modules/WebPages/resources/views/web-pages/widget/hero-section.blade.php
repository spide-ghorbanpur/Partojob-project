<section>
    <div class="hero-section mb-1">
        <div class="swiper MarqueeCards mb-6">
            <div class="swiper-wrapper font-YekanBakhNum">
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">مرکز تصویر سلامت</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-5.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم و آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">تهران</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">فناوران پزشکی نوین</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-2.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">کرج</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">مرکز تصویر طب</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-4.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">پاره وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم و آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">تهران</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">نگاران سلامت سینا</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-3.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">گرگان</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">رادینو مد</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-6.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">پاره وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">اصفهان</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">پژواک تصویر طب</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-8.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">مشهد</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">تابش نگاران امید</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-7.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم و آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">اهواز</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">دنتال اسکن پارس</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-9.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">تهران</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
            </div>
        </div>
        <div class="swiper MarqueeCards" dir="ltr" wire:ignore.self>
            <div class="swiper-wrapper font-YekanBakhNum">
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">مرکز تصویر سلامت</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-5.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم و آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">تهران</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">فناوران پزشکی نوین</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-2.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">کرج</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">مرکز تصویر طب</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-4.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">پاره وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم و آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">تهران</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">نگاران سلامت سینا</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-3.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">گرگان</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">رادینو مد</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-6.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">پاره وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">اصفهان</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">پژواک تصویر طب</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-8.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">مشهد</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">تابش نگاران امید</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-7.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم و آقا</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">اهواز</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
                <div class="swiper-slide advertisement-card max-w-[290px] border border-gray-400/40">
                    <div class="flex justify-between items-center gap-4 mb-8">
                        <div class="flex flex-col">
                            <div class="text-[15px] font-bold text-blue-600">{{ (\Modules\JobGroup\Models\JobGroup::inRandomOrder()->first())->job_group_name }}</div>
                            <div class="font-medium text-gray-800">دنتال اسکن پارس</div>
                        </div>
                        <div>
                            <img width="42" class="rounded-[10px]" src="{{ asset('assets/images/example/ex-9.jpeg') }}">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">قرارداد</div>
                            <div class="text-blue-600">تمام وقت</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">جنسیت</div>
                            <div class="text-blue-600">خانم</div>
                        </div>
                        <div class="flex flex-col items-center gap-0.5">
                            <div class="text-gray-800 text-[12px]">شهر</div>
                            <div class="text-blue-600">تهران</div>
                        </div>
                    </div>

                    <div class="w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/40 text font-black text-gray-800">ارسال رزومه</div>
                </div>
            </div>
        </div>
    </div> 
</section>
