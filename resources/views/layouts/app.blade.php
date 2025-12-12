<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {!! SEOMeta::generate() !!}

        <link rel="stylesheet" href="/style.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="/swiper-bundle.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>


    <body class="font-YekanBakh-Regular text-sm bg-white text-gray-800">
    @include('layouts.header')
        <div class="min-h-screen mt-3 ">
            <main class="flex-1 container mx-auto max-w-7xl px-2 pb-20">
                @yield('content')
            </main>
        </div>

        @include('layouts.footer')


    </body>

    @yield('scripts')
    @include('sweetalert::alert')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../node_modules/swiper/swiper-bundle.min.js"></script>
    <script src="../src/js/main.js"></script>

</html>
