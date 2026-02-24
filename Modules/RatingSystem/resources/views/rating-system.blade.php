<div>
    <div class="flex justify-between items-end mb-10">
        <div class="font-bold text-[14px] text-[#493f39]">امتیاز این مطلب</div>
        <div class="flex gap-[8px] rating-block">
            <div class="text-green-base font-IranSansNum font-bold text-[43px] leading-[43px] h-[35px]">{{ $rating['rating'] ? number_format($rating['rating'], 1) : 0 }}</div>
            <div class="pt-1">
                <div class="font-IranSansNum text-[#9d9087] mb-1 block text-[11px]">{{ $rating['rateCount'] }} رای</div>

                <div class="flex">
                    <div class="flex items-center rating-stars" dir="ltr">
                        @for($i = 1; $i <= 5; $i++)
                            <div wire:click="storeRating({{$i}})" class="rating-item cursor-pointer relative">
                                <div class="absolute inset-0 overflow-hidden" style="width: {{ $rating['rating'] >= $i ? 100 : max(0, ($rating['rating'] - $i + 1) * 100) }}%">
                                    <x-web-pages.icons.icon name="star" class="w-[14px] h-[13px] mx-0.5 fill-green-base absolute"/>
                                </div>
                                <x-web-pages.icons.icon name="star" class="w-[14px] h-[13px] mx-0.5 fill-gray-stroke"/>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cursor-default group shadow-[0_1px_2px_rgba(169,164,160,0.75)] bg-[#f3f2f1] rounded-[10px] flex justify-center gap-[10px] p-[12px] items-center w-full">
        <div>
            <x-web-pages.icons.icon name="heart" class="w-[18px] h-[16px] inline-block fill-[#c1bfbc] duration-[.2s]"/>
        </div>
        <div class="font-IranSansNum text-[15px] text-gray-text">{{ $rating['rateCount'] }} </div>
        <span class="text-[14px] font-normal text-[#928780]">نفر دوست داشته اند</span>
    </div>
</div>
