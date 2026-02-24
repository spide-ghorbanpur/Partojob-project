@if ($paginator->hasPages())
    <nav>
        <ul class="pagination flex items-center [&>li]:border-[1px] [&>li]:border-l-0 [&>li:last-child]:border-l-[1px] [&>li:last-child]:rounded-l-[6px] [&>li:first-child]:rounded-r-[6px] [&>li>*]:inline-block [&>li]:w-[35px] [&>li>a]:w-[35px] [&>li]:text-center [&>li>a]:h-[35px] [&>li]:leading-[35px] [&>li]:text-gray-stroke font-IranSansNumFa [&>li>a]:text-blue-primary">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="opacity-50" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span aria-hidden="true">&lsaquo;</span>
                </li>
            @else
                <li>
                    <a wire:navigate href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="opacity-50" aria-disabled="true"><span>{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active bg-blue-primary !text-white border-blue-primary" aria-current="page"><span>{{ $page }}</span></li>
                        @else
                            <li><a wire:navigate href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a wire:navigate href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                </li>
            @else
                <li class="opacity-50" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span aria-hidden="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
