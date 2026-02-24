<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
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
        <link href='{{asset('assets/styles/app/app.min.css?v='.date('d'))}}' rel="stylesheet" data-navigate-once>
        <script type="module" src="{{ asset('assets/js/webpages.js') }}"></script>
    {{-- @endif --}}
    @yield('header')
    @livewireStyles
    @stack('head')
    @stack('css')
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

<body class="font-IranSans @yield('bodyClass')">
<livewire:layouts.web-pages.header.page-header/>
<main class="py-10">
    <div class="container px-0 md:px-5">
        <div class="md:flex md:gap-[20px] lg:gap-[30px]">
            <div class="md:min-w-[240px] lg:min-w-[286px] w-[286px] md:block hidden">
                <livewire:layouts.panel.sidebar/>
            </div>

            <div class="flex-auto">
                {{$slot}}
            </div>
        </div>
    </div>
</main>
<livewire:layouts.web-pages.footer.page-footer/>

<x-toaster-hub/>

<livewire:utils.offline-mode/>

@yield('footer')
@livewireScripts
@stack('scripts')
@stack('js')
</body>
</html>
