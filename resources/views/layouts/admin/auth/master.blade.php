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
    @php
        $whitelist = array('127.0.0.1','::1','localhost');
    @endphp
    {{-- @if(in_array($_SERVER['REMOTE_ADDR'], $whitelist))
        @vite(['public/assets/styles/admin/admin.min.css', 'public/assets/js/admin.js'])
    @else --}}
        <link rel="stylesheet" href='{{asset('assets/styles/admin/admin.min.css')}}' data-navigate-once/>
        <script type="module" src="{{ asset('/assets/js/admin.js') }}"></script>
    {{-- @endif --}}
    @yield('header')
    @livewireStyles
    @stack('head')
</head>
<body class="font-IranSans overflow-x-hidden h-full bg-gray-bg relative">

<main class="flex justify-center min-h-screen items-center sm:p-10">
    <span class="bg-yellow-primary w-[300px] h-[300px] fixed -right-2 top-[50px] rounded-full blur-[120px] opacity-[.18]"></span>
    <span class="bg-red-primary w-[300px] h-[300px] fixed -left-10 -bottom-10 rounded-full blur-[140px] opacity-[.2]"></span>
    <span class="bg-green-primary w-[200px] h-[220px] fixed left-[200px] bottom-[220px] rounded-full blur-[100px] opacity-[.2]"></span>

    <div class="bg-white shaped relative sm:border sm:border-[#e8eaee] sm:rounded-[11px]">
        {{$slot}}

        <span class="item-shape hidden shape-top-filled bg-blue-primary opacity-[0.08] rounded-[10px]"></span>
        <span class="item-shape hidden shape-bottom-outline border border-dashed border-blue-primary opacity-[0.16] rounded-[10px]"></span>
    </div>
</main>

<livewire:utils.offline-mode/>
<x-toaster-hub/>

@yield('footer')
@livewireScripts
@stack('scripts')
</body>
</html>
