<div class="card bg-white rounded-[8px] {{ $class }}">
    @if($title)
        <div class="border-b border-stroke-darken p-6 font-semibold text-gray-heading-text">
            {{ $title }}
        </div>
    @endif

    <div class="content-block">
        {{ $slot }}
    </div>
</div>
