<section>
    <div class="relative">
        <div class="swiper ArticlesCarousel" wire:ignore.self>
            <div class="swiper-wrapper">
                @forelse($Article as $item)
                    <div class="swiper-slide pt-[20px] pb-1">
                        <a href="{{ route('article.single', $item['slug']) }}" wire:navigate class="article-card-link rounded-[15px] p-[30px] border border-gray-100 inline-block w-full">
                            <span class="flex flex-col gap-3">
                                <span>
                                    <img class="rounded-[10px] w-full" alt="{{ $item['title'] }}" src="{{ $item['thumbnail'] && isset($item['thumbnail']['sizes']) ? $item['thumbnail']['sizes']['thumbnail'] : $item['thumbnail']['path'] }}" srcset="{{ $item['thumbnail'] && isset($item['thumbnail']['sizes']) ? $item['thumbnail']['sizes']['thumbnail'] : $item['thumbnail']['path'] }} 1x, {{ $item['thumbnail'] && isset($item['thumbnail']['sizes']) ? $item['thumbnail']['sizes']['thumbnail@2x'] : $item['thumbnail']['path'] }} 2x">
                                </span>
                                <span class="xl:text-[19px] text-[16px] text-blue-600 font-semibold truncate">{{ $item['title'] }}</span>
                                <span class="text-gray-700 leading-[2] xl:font-medium mb-1">{{ $item['content_text'] }}</span>
                                <span class="font-YekanBakhNum flex justify-between items-center">
                                    <span class="flex gap-2 items-center"><x-web-pages.icons.icon name="grid" class="w-3.5 h-3.5 stroke-blue-600 mb-[1px]" stroke="2.1" /> <span class="font-bold text-blue-600">{{ $item['category'] }}</span></span>
                                    <span class="flex items-center gap-4">
                                        <span class="flex gap-2 items-center"><span class="font-bold text-blue-600">{{ $item['visitor'] }} بازدید</span><x-web-pages.icons.icon name="eye" class="w-3.5 h-3.5 stroke-blue-600 mb-[1px]" stroke="2.1" /></span>
                                        <span class="flex gap-2 items-center"><span class="font-bold text-blue-600">{{ $item['watch_time'] }} دقیقه</span><x-web-pages.icons.icon name="clock-o" class="w-3.5 h-3.5 stroke-blue-600 mb-[1px]" stroke="2.1" /></span>
                                    </span>
                                </span>
                            </span>
                        </a>
                    </div>
                @empty
                @endforelse
            </div>
        </div>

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