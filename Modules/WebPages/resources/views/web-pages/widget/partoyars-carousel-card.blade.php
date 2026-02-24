<section class="mb-[90px]">
    <div class="swiper partoyarsCarouselCard" wire:ignore.self>
        <div class="swiper-wrapper">
            @forelse($lists as $item)
                <div class="swiper-slide max-w-[280px] ">
                    @include('webpages::web-pages.widget.partoyar_item')
                </div>
            @empty
                @endonce
        </div>
        <div class="swiper-pagination hidden sm:block"></div>
    </div>
</section>
