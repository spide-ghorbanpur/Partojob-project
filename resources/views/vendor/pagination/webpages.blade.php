@if ($paginator->hasPages())
    <nav>
        <div class="pagination flex gap-3 mt-10 font-bold">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <div class="disabled opacity-60 flex justify-center items-center w-[46px] h-[57px] border border-gray-200 rounded-[5px] bg-white text-center leading-[57px] text-[15px] duration-[.2s]" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <x-web-pages.icons.icon name="arrow-left" class="w-3 h-3 rotate-180" />
                </div>
            @else
                <div>
                    <a class="flex justify-center items-center w-[46px] h-[57px] border border-gray-200 rounded-[5px] bg-white text-center leading-[57px] text-[15px] duration-[.2s]" wire:navigate href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                        <x-web-pages.icons.icon name="arrow-left" class="w-3 h-3 rotate-180" />
                    </a>
                </div>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <div class="disabled opacity-60" aria-disabled="true"><span>{{ $element }}</span></div>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <div class="active pt-1 flex justify-center items-center w-[46px] h-[57px] border border-gray-200 rounded-[5px] bg-white text-center leading-[57px] text-[15px] duration-[.2s]" aria-current="page"><span>{{ $page }}</span></div>
                        @else
                            <div><a class="flex pt-1 justify-center items-center w-[46px] h-[57px] border border-gray-200 rounded-[5px] bg-white text-center leading-[57px] text-[15px] duration-[.2s]" wire:navigate href="{{ $url }}">{{ $page }}</a></div>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <div>
                    <a class="flex justify-center items-center w-[46px] h-[57px] border border-gray-200 rounded-[5px] bg-white text-center leading-[57px] text-[15px] duration-[.2s]" wire:navigate href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                        <x-web-pages.icons.icon name="arrow-left" class="w-3 h-3" />
                    </a>
                </div>
            @else
                <div class="disabled opacity-60 flex justify-center items-center w-[46px] h-[57px] border border-gray-200 rounded-[5px] bg-white text-center leading-[57px] text-[15px] duration-[.2s]" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <x-web-pages.icons.icon name="arrow-left" class="w-3 h-3" />
                </div>
            @endif
        </div>
    </nav>
@endif
