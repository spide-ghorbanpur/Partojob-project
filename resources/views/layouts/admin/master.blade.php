<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <title>@hasSection('title')
            @yield('title'){{' - پنل مدیریت'}}
        @else
            {{'پنل مدیریت'}}
        @endif</title>
    <link rel="icon" href="/favicon.svg" type="image/x-icon" sizes="270x264">

    @yield('header')
    @livewireStyles
    @stack('head')
    <link href='{{asset('assets/styles/admin/admin.min.css?v='.date('d'))}}' rel="stylesheet">
    <script type="module" src="{{ asset('/assets/js/admin.js') }}"></script>

    {{--    <script src="{{ asset('') }}" defer></script>--}}
    {{--    <script src="{{ asset('/assets/plugins/virtual-select/virtual-select.min.js') }}"></script>--}}
    {{--    <script src="{{ asset('assets/plugins/choices/choices.min.js') }}"></script>--}}

    @php
        $whitelist = array('127.0.0.1','::1','localhost');
    @endphp
    @if(in_array($_SERVER['REMOTE_ADDR'], $whitelist))
        @vite(['public/assets/styles/admin/admin.min.css', 'public/assets/js/admin.js'])
    @endif
    <style>
        .hide
        {
            display: none;
        }
        .show
        {
            display: block;
        }
    </style>
    <style>
        .custom-flex {
            display: flex;
            flex-direction: column; /* پیش‌فرض موبایل */
            gap: 16px; /* فاصله بین فرزندان */
        }

        /* بالای 1000px افقی شود */
        @media (min-width: 1000px) {
            .custom-flex {
                flex-direction: row;
            }

        }
        @media (max-width: 1000px) {

            .smw100
            {
                width: 100% !important;
            }
        }
    </style>
    @stack('css')
    {{--        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>--}}
</head>
<body class="font-IranSans bg-gray-bg">
<main x-data="{ open: window.matchMedia('(max-width: 768px)').matches }"  class="flex">

    <livewire:layouts.admin.sidebar.sidebar/>
    <div
        class="relative w-full z-[2] bg-gray-bg duration-300"
        :class="{ 'mr-0':  open, 'mr-[280px]': !open }"
        class="md:mr-[280px]">
        {{-- Page Header --}}
        <livewire:layouts.admin.header.header/>

        {{-- Main Content --}}
        <div class="p-5 relative w-full">
            {{$slot}}
        </div>
    </div>
</main>

<livewire:utils.offline-mode />

<livewire:layouts.admin.footer.footer/>
<x-toaster-hub/>

@yield('footer')
@livewireScripts
@stack('scripts')
@stack('js')
<!-- DataTables JS -->

</body>
</html>
