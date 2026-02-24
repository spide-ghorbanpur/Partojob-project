<section>
    <div class="relative">
        {{-- Swiper container --}}
        <div class="swiper CompaniesCarousel" wire:ignore.self>
            <div class="swiper-wrapper">
                @forelse($Companies as $item)
                    <div class="swiper-slide max-w-[280px] pt-[20px] font-YekanBakhNum pb-1">
                        {{-- لینک فقط با wire:navigate --}}
                        <a href="{{ route('companies.show', $item['slug']) }}" wire:navigate
                           class="bg-blue-50 p-[30px] pt-0 rounded-[15px] inline-block w-full shadow-[0_2px_0_0_#e6edf0]">
                           
                            <span>
                                <span class="flex flex-col items-center -mt-[20px] mb-9">
                                    <span class="mb-5">
                                        <img width="45" class="rounded-[10px]" alt="{{ $item['name'] }}"
                                             src="{{ asset($item['avatar']['x1']) }}"
                                             @if($item['avatar']['x2']) srcset="{{ asset($item['avatar']['x1']) }} 1x, {{ asset($item['avatar']['x2']) }} 2x" @endif>
                                    </span>
                                    <span class="text-[17px] text-blue-600 font-semibold mb-1.5">{{ $item['name'] }}</span>
                                    <span class="text-gray-600 font-medium">{{ $item['subtitle'] }}</span>
                                </span>
                                
                                <span class="flex justify-between gap-5">
                                    <span class="w-full">
                                        <span class="flex justify-between items-center">
                                            <x-web-pages.icons.icon name="user" stroke="2.4" class="w-[17px] h-[17px] stroke-blue-600"/>
                                            <span class="text-blue-600 text-[27px] h-[27px] leading-[27px] font-semibold inline-block">{{ $item['advertisements_count'] }}</span>
                                        </span>
                                        <span class="text-[12px] text-blue-600 font-semibold mt-2 text-center inline-block">فرصت های شغلی</span>
                                    </span>
                                    <span class="w-[1px] h-11 bg-blue-70"></span>
                                    <span class="w-full">
                                        <span class="flex justify-between items-center">
                                            <x-web-pages.icons.icon name="user" stroke="2.4" class="w-[17px] h-[17px] stroke-blue-300"/>
                                            <span class="text-blue-300 text-[27px] h-[27px] leading-[27px] font-semibold inline-block">{{ $item['personnel'] }}</span>
                                        </span>
                                        <span class="text-[12px] text-blue-300 font-semibold mt-2 text-center inline-block">کارکنـــــــان کنونی</span>
                                    </span>
                                </span>

                                @if($item['desc'])
                                    <span class="mt-[30px] text-justify text-[12px] leading-[1.83] text-[#91a8ba] font-medium inline-block w-full">{{ $item['desc'] }}</span>
                                @endif
                            </span>
                        </a>
                    </div>
                @empty
                @endforelse
            </div>
        </div>

        {{-- Swiper navigation --}}
        <div class="absolute top-0 right-0 w-full h-full hidden sm:block">
            <div class="nav-swiper button-next">
                <x-web-pages.icons.icon name="arrow-left" class="rotate-180 fill-blue-600 w-4 h-4"/>
            </div>
            <div class="nav-swiper button-prev">
                <x-web-pages.icons.icon name="arrow-left" class="fill-blue-600 w-4 h-4"/>
            </div>
        </div>
    </div>
   
</section>