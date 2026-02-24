<div class="overflow-hidden border-t print:border-none border-gray-100 mt-10 pt-14 relative after:absolute after:-top-[1px] after:left-0 after:w-[400px] after:h-[1px] after:from-[35%] after:bg-gradient-to-r after:from-white after:to-transparent before:absolute before:-top-[1px] before:right-0 before:w-[400px] before:h-[1px] before:from-[35%] before:bg-gradient-to-l before:from-white before:to-transparent">
    <div class="container">
        <div class="flex gap-10">
            <div class="flex-grow">

                <section class="flex flex-col md:flex-row gap-6 justify-between items-center mb-10">
                    <div class="flex items-center gap-3">
                        <x-web-pages.icons.icon name="book" class="w-6 h-6 stroke-blue-600" stroke="2.2"/>
                        <div class="text-[20px] font-bold text-blue-600">{{ isset($category['title']) ? $category['title'] : 'لیست مقالات' }}</div>
                    </div>
                    <div class="flex-none">
{{--                        <form class="form-group w-full" wire:offline.attr="disabled" wire:submit.prevent="searchSubmit" wire:loading.attr="disabled">--}}
{{--                            <div class="flex">--}}
{{--                                <div class="w-[200px]">--}}
{{--                                    <x-admin.form.text-field name="form.search" class="field-box" title="جستجو در مقالات" placeholder="نام مقاله و یا کلمه کلیدی..."/>--}}
{{--                                </div>--}}
{{--                                <button wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class=""><span wire:loading.remove wire:target="formSubmit"><x-web-pages.icons.icon name="search" class="w-6 h-6 stroke-blue-600"/></span><span wire:loading wire:target="formSubmit">درحال جستجو</span></button>--}}
{{--                            </div>--}}
{{--                        </form>--}}
                    </div>
                </section>

                <!-- Description -->
                @isset($category['description'])
                    <section class="text-[#958a83] leading-[31px] text-justify mb-[35px]">{!! $category['description'] !!}</section>
                @endisset

                <!-- Articles -->
                <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[35px]">
                    @foreach ($articles as $item)
                        <article>
                            <a href="{{ url(route('article.single', $item['slug'])) }}" wire:navigate class="article-card-link rounded-[15px] p-[30px] border border-gray-100 inline-block w-full">
                            <span class="flex flex-col gap-3 pointer-events-none">
                                <span>
                                    <img class="rounded-[10px] w-full" alt="{{ $item['title'] }}" src="{{ $item['thumbnail'] && isset($item['thumbnail']['sizes']) ? url($item['thumbnail']['sizes']['thumbnail']) : url($item['thumbnail']['path']) }}" srcset="{{ $item['thumbnail'] && isset($item['thumbnail']['sizes']) ? url($item['thumbnail']['sizes']['thumbnail']) : url($item['thumbnail']['path']) }} 1x, {{ $item['thumbnail'] && isset($item['thumbnail']['sizes']) ? url($item['thumbnail']['sizes']['thumbnail@2x']) : url($item['thumbnail']['path']) }} 2x">
                                </span>
                                <span class="text-[16px] md:text-[19px] text-blue-600 font-semibold">{{ $item['title'] }}</span>
                                <span class="text-gray-700 leading-[2] font-medium mb-1">{{ $item['content_text'] }}</span>
                                <span class="font-YekanBakhNum flex justify-between items-center">
                                    <span class="flex gap-2 items-center"><x-web-pages.icons.icon name="grid" class="hidden sm:block w-3.5 h-3.5 stroke-blue-600 mb-[1px]" stroke="2.1"/> <span class="font-bold text-blue-600">{{ $item['category'] }}</span></span>
                                    <span class="flex items-center gap-4">
                                        <span class="flex gap-2 items-center"><span class="font-bold text-blue-600">{{ $item['visitor'] }} بازدید</span><x-web-pages.icons.icon name="eye" class="hidden sm:block w-3.5 h-3.5 stroke-blue-600 mb-[1px]" stroke="2.1"/></span>
                                        <span class="flex gap-2 items-center"><span class="font-bold text-blue-600">{{ $item['watch_time'] }} دقیقه</span><x-web-pages.icons.icon name="clock-o" class="hidden sm:block w-3.5 h-3.5 stroke-blue-600 mb-[1px]" stroke="2.1"/></span>
                                    </span>
                                </span>
                            </span>
                            </a>
                        </article>
                    @endforeach
                </section>

                @empty($articles)
                    موردی یافت نشد
                @else
                    <div class="pt-10 flex justify-center text-blue-600/80 [&_path]:fill-blue-600/80 [&_.active]:text-white [&_.active]:border-blue-600 [&_.active]:bg-blue-600 font-YekanBakhNum">
                        {{$articles->links('vendor.pagination.webpages')}}
                    </div>
                @endempty
            </div>
        </div>
    </div>
</div>
