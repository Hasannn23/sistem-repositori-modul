<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ ! empty($title) ? $title . ' - ' : '' }}{{ config('app.name', 'PRISMA') }} UINSSC</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <!-- Fonts: Plus Jakarta Sans + Literata -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-900 bg-[#F4F1EA] antialiased">
        <a href="#konten-utama"
           class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:px-4 focus:py-2.5 focus:rounded-lg focus:bg-[#FDFCFA] focus:text-emerald-900 focus:font-bold focus:text-sm focus:ring-2 focus:ring-emerald-700">
            Lewati ke konten utama
        </a>

        <div class="min-h-screen bg-[#F4F1EA]">
            @include('layouts.navigation')

            <div class="md:pl-64 flex flex-col min-h-screen pb-20 md:pb-8">
                @isset($header)
                    <header class="bg-[#FDFCFA] border-b border-[#E6E2D8]">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main id="konten-utama" class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
