<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <title>@hasSection('title')
            @yield('title'){{ ' - پرتوجاب' }}
        @else
            {{ 'پرتوجاب | کاریابی تخصصی تصویر برداری' }}
        @endif</title>
    <link rel="icon" href="/favicon.svg" type="image/x-icon" sizes="270x264">

    @php
    $whitelist = array('127.0.0.1','::1','localhost');
    @endphp
    {{-- @if(in_array($_SERVER['REMOTE_ADDR'], $whitelist))
        @vite(['public/assets/styles/app/app.min.css', 'public/assets/js/webpages.js'])
    @else --}}
        <link href='{{asset('assets/styles/app/app.min.css')}}' rel="stylesheet">

        <script type="module" src="{{ asset('assets/js/webpages.js') }}"></script>
    {{-- @endif --}}
    <link rel="stylesheet" href="{{ asset('assets/plugins/swiper/swiper-bundle.min.css') }}">
    <link href='{{asset('assets/styles/app/custome.css?v='.date('d'))}}' rel="stylesheet"  >
    @yield('header')
    @livewireStyles
    @stack('head')
    <style>

        @media (max-width: 1000px) {
            .xs-hidden
            {
                display: none !important;
            }
            .grid-cols-ms-fw{
                grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
            }
        }

    </style>
</head>

<body class="font-IranSans @yield('bodyClass') bg-white" dir="rtl">
@include('livewire.layouts.web-pages.header.page-header')

<main class="min-h-[450px] pb-20">
    {{$slot}}
</main>
@include('livewire.layouts.web-pages.footer.page-footer')

<x-toaster-hub/>

{{-- @include('livewire.utils.offline-mode') --}}

@yield('footer')
@livewireScripts
<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/plugins/swiper/swiper-bundle.min.js') }}"></script>
<script>
 

window.initAllSwipers = function () {

    // Destroy old instances if exist
    document.querySelectorAll('.swiper').forEach(el => {
        if (el.swiper) {
            el.swiper.destroy(true, true);
        }
    });

    // گزینه عمومی Swiper
    const swiperOptions = {
        spaceBetween: 24,
        slidesPerView: 'auto',
        rtl: true,
        simulateTouch: true,
        preventClicks: true,             // جلوگیری از کلیک اشتباهی هنگام drag
        preventClicksPropagation: true,  // جلوگیری از propagation کلیک هنگام drag
        touchStartPreventDefault: false,
        slideToClickedSlide: false,      // کلیک روی اسلاید فقط وقتی drag نشده
        navigation: {
            nextEl: ".nav-swiper.button-next",
            prevEl: ".nav-swiper.button-prev",
        },
    };

    // همه کاروسل‌ها
    const carousels = [
        '.ArticlesCarousel',
        '.partoyarsCarouselCard',
        '.CompaniesCarousel',
        '.AdvertisementsCarouselCard',
        '.MarqueeCards'
    ];

    carousels.forEach(selector => {
        if (document.querySelector(selector)) {
            new Swiper(selector, selector === '.ArticlesCarousel' ? {
                ...swiperOptions,
                slidesPerView: 1,
                breakpoints: { 767: { slidesPerView: 2 }, 991: { slidesPerView: 3 } }
            } : swiperOptions);
        }
    });

    // جلوگیری از کلیک لینک هنگام drag
    document.querySelectorAll('.swiper-slide a').forEach(link => {
        let isDragging = false;

        link.addEventListener('mousedown', () => isDragging = false);
        link.addEventListener('mousemove', () => isDragging = true);
        link.addEventListener('click', e => {
            if (isDragging) e.preventDefault(); // لغو کلیک هنگام کشیدن
        });
    });

};




  
    document.addEventListener('DOMContentLoaded', () => {
        initAllSwipers();
    });

    document.addEventListener('livewire:navigated', () => {
        initAllSwipers();
    });

    Livewire.on('initSomething', () => {
        initAllSwipers();
    });






</script>

@stack('scripts')
<div class="cresta-whatsapp-chat-box onBoth" onclick="$('.cresta-whatsapp-chat-container').slideToggle()">
    <svg id="whatsapp-msng-icon" data-name="whatsapp icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800"><path d="M519 454c4 2 7 10-1 31-6 16-33 29-49 29-96 0-189-113-189-167 0-26 9-39 18-48 8-9 14-10 18-10h12c4 0 9 0 13 10l19 44c5 11-9 25-15 31-3 3-6 7-2 13 25 39 41 51 81 71 6 3 10 1 13-2l19-24c5-6 9-4 13-2zM401 200c-110 0-199 90-199 199 0 68 35 113 35 113l-20 74 76-20s42 32 108 32c110 0 199-89 199-199 0-111-89-199-199-199zm0-40c133 0 239 108 239 239 0 132-108 239-239 239-67 0-114-29-114-29l-127 33 34-124s-32-49-32-119c0-131 108-239 239-239z" transform="scale(1.2, 1.2), translate(-65 -65)" style="fill:#ffffff"></path></svg>
    <svg id="close-icon" data-name="close icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 39.98 39.99"><path d="M48.88,11.14a3.87,3.87,0,0,0-5.44,0L30,24.58,16.58,11.14a3.84,3.84,0,1,0-5.44,5.44L24.58,30,11.14,43.45a3.87,3.87,0,0,0,0,5.44,3.84,3.84,0,0,0,5.44,0L30,35.45,43.45,48.88a3.84,3.84,0,0,0,5.44,0,3.87,3.87,0,0,0,0-5.44L35.45,30,48.88,16.58A3.87,3.87,0,0,0,48.88,11.14Z" transform="translate(-10.02 -10.02)" style="fill:#ffffff"></path></svg>
</div>
<div class="cresta-whatsapp-chat-container">
    <div class="cresta-whatsapp-chat-top-header"><span>پشتیبانی ما در واتس آپ</span></div>

    <form action="https://wa.me/{{ (\Modules\AppSetting\Models\AppSetting::where('meta_key','whatsapp')->first())->meta_value }}" method="get" id="ws" target="_blank" style="text-align: right;direction: rtl">
        <div class="cresta-whatsapp-inner">
            <textarea  name="text" rows="4" class="cresta-whatsapp-textarea" placeholder="پیام شما"></textarea>
        </div>
        <div class="cresta-whatsapp-to-send">
            <div onclick="$('#ws').submit()" class="cresta-whatsapp-send">ارسال<svg version="1.1" id="whatsapp-msng-icon-send" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="20px" height="12px" viewBox="0 0 14 26" enable-background="new 0 0 14 26" xml:space="preserve"> <path d="M1,0c0.256,0,0.512,0.098,0.707,0.293l12,12c0.391,0.391,0.391,1.023,0,1.414l-12,12c-0.391,0.391-1.023,0.391-1.414,0s-0.391-1.023,0-1.414L11.586,13L0.293,1.707c-0.391-0.391-0.391-1.023,0-1.414C0.488,0.098,0.744,0,1,0z" style="fill: none; stroke-width:3; stroke:#ffffff"></path></svg></div>
        </div>
    </form>
</div>

</body>
</html>
