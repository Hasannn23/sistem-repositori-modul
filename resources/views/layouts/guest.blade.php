<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - {{ config('app.name', 'PRISMA') }} UINSSC</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <!-- Fonts: Plus Jakarta Sans + Literata -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-900 bg-[#FDFCFA] antialiased selection:bg-emerald-700 selection:text-white">
        <div class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-12 bg-[#FDFCFA]">

            <!-- Left Column: Campus Visual Panel (Foto Gedung Kampus Asli, Full Split Layout) -->
            <div class="lg:col-span-6 p-3 sm:p-4 lg:p-5 flex">
                <div class="relative w-full min-h-[230px] sm:min-h-[280px] lg:min-h-full rounded-3xl overflow-hidden bg-[#03261A] flex flex-col justify-between">
                    <!-- Foto Gedung Kampus Asli (Tidak Diubah) -->
                    <img src="{{ asset('images/bg-campus.jpg') }}"
                         alt="Gedung Kampus UIN Siber Syekh Nurjati Cirebon"
                         width="2048"
                         height="1152"
                         fetchpriority="high"
                         class="absolute inset-0 w-full h-full object-cover object-center select-none" />

                    <!-- Subtle UINSSC Forest Green Scrim (Top & Bottom untuk Keterbacaan Teks) -->
                    <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-[#03261A]/75 via-[#03261A]/25 to-transparent pointer-events-none"></div>
                    <div class="absolute inset-x-0 bottom-0 h-44 bg-gradient-to-t from-[#03261A]/90 via-[#03261A]/45 to-transparent pointer-events-none"></div>

                    <!-- Top Bar Inside Image -->
                    <div class="relative z-10 flex items-center justify-between px-5 sm:px-7 pt-5 sm:pt-7">
                        <div class="inline-flex items-center text-white">
                            <span class="text-xs sm:text-sm font-bold tracking-wide">Portal Akademik</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ url('/') }}#katalog"
                               class="hidden sm:inline-flex items-center min-h-[44px] px-2 text-xs font-semibold text-white/95 hover:text-amber-200 transition-colors rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300">
                                Katalog Modul
                            </a>
                            <a href="{{ url('/') }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-4 py-1.5 rounded-full border border-white/50 text-xs font-semibold text-white hover:bg-white/15 backdrop-blur-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300">
                                Beranda
                            </a>
                        </div>
                    </div>

                    <!-- Bottom Identity Caption Inside Image -->
                    <div class="relative z-10 flex items-end justify-between gap-4 px-5 sm:px-7 pb-5 sm:pb-7">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-full bg-[#FDFCFA] p-1.5 shadow-sm flex items-center justify-center shrink-0 ring-2 ring-amber-400/60">
                                <x-application-logo class="w-full h-full object-contain" />
                            </div>
                            <div>
                                <p class="text-sm sm:text-base font-bold text-white leading-tight">
                                    UIN Siber Syekh Nurjati Cirebon
                                </p>
                                <p class="text-xs text-amber-200 font-medium mt-0.5">
                                    Pusat Repositori Modul Praktikum
                                </p>
                            </div>
                        </div>

                        <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#03261A]/60 text-amber-200 border border-amber-400/40 backdrop-blur-sm">
                            PRISMA LMS
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Clean Flat Form Area (Non-Popup Split Screen) -->
            <div class="lg:col-span-6 flex flex-col justify-between bg-[#FDFCFA] px-6 py-6 sm:px-10 sm:py-8 lg:px-16 lg:py-10">
                <!-- Top Brand & Institution Pill -->
                <div class="flex items-center justify-between">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 group rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        <x-application-logo class="w-8 h-8 object-contain" />
                        <span class="font-extrabold text-xl tracking-tight text-emerald-700 group-hover:text-emerald-800 transition-colors">
                            PRISMA
                        </span>
                    </a>

                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full border border-[#E6E2D8] bg-[#F4F1EA] text-xs font-semibold text-stone-700">
                        UINSSC Cirebon
                    </span>
                </div>

                <!-- Main Auth Slot -->
                <main class="w-full max-w-sm mx-auto my-auto py-8 lg:py-10">
                    {{ $slot }}
                </main>

                <!-- Minimal Footer -->
                <footer class="text-center text-xs text-stone-600 pt-2">
                    &copy; {{ date('Y') }} PRISMA &bull; UIN Siber Syekh Nurjati Cirebon
                </footer>
            </div>

        </div>
    </body>
</html>
