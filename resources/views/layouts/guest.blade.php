<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', '7-Eleven Ampayon — Inventory & Sales') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 bg-gradient-to-br from-[#183123] via-[#2D6A4F] to-[#387D5E]">
            <div class="flex flex-col items-center text-center mb-6">
                <a href="/" class="transition-transform hover:scale-105">
                    <x-application-logo class="w-16 h-16 shadow-lg rounded-2xl" />
                </a>
                <h1 class="mt-3 text-xl font-extrabold tracking-tight text-white">
                    7-Eleven Ampayon, Butuan City
                </h1>
                <p class="text-xs font-medium text-emerald-200">
                    Multi-Branch Inventory &amp; Sales Management System
                </p>
            </div>

            <div class="w-full sm:max-w-md bg-white shadow-2xl overflow-hidden rounded-2xl border border-emerald-100">
                <div class="h-2 w-full flex">
                    <div class="flex-1 bg-[#F37021]"></div>
                    <div class="flex-1 bg-[#00703C]"></div>
                    <div class="flex-1 bg-[#EE2526]"></div>
                </div>
                <div class="px-6 py-6">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <script>
            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    window.location.reload();
                }
            });
        </script>
    </body>
</html>
