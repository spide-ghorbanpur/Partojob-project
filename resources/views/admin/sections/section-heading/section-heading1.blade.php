<div class="flex flex-col gap-3 mb-7 {{ $class }}">
    @if($breadcrumb)
        @section('title', $title)

        <div class="flex items-center text-[13px] text-gray-text gap-2">
            @foreach($breadcrumb as $item)
                @if($loop->last)
                    <div class="opacity-75">{{$item['name']}}</div>
                @else
                    <div class="flex items-center gap-2">
                        <a wire:navigate.hover class="hover:text-blue-primary duration-100" href="{{ url($item['url']) }}">{{$item['name']}}</a>
                        <span><x-admin.icons.icon name="arrow-left" class="w-2.5 h-2.5 stroke-gray-text"/></span>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    <h2 class="font-bold text-[24px] text-gray-heading-text">{{ $title }}</h2>
</div>
