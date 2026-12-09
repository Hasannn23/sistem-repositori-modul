<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PRISMA UINSSC - Pusat Repositori dan Integrasi Sayembara Modul Praktikum Universitas Islam Negeri Siber Syekh Nurjati Cirebon.">

    <title>PRISMA UINSSC - Katalog Resmi Modul Praktikum</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Fonts: Plus Jakarta Sans + Literata -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-stone-900 bg-[#03261A] selection:bg-emerald-700 selection:text-white"
      x-data="{ scrolled: false }"
      @scroll.window="scrolled = (window.pageYOffset > 50)">

    <!-- Skip Link for Keyboard Users (R-32) -->
    <a href="#katalog"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:px-4 focus:py-2.5 focus:rounded-lg focus:bg-[#FDFCFA] focus:text-emerald-900 focus:font-bold focus:text-sm focus:ring-2 focus:ring-amber-500">
        Lewati ke katalog modul
    </a>

    @php
        $dashboardUrl = null;
        if (Auth::check()) {
            $dashboardUrl = match(Auth::user()->role ?? '') {
                'mahasiswa' => route('student.dashboard'),
                'dosen' => route('dashboard'),
                'kajur' => route('dashboard'),
                default => route('dashboard'),
            };
        }
        $targetLogin = $dashboardUrl ?? route('login');
    @endphp

    <!-- Navigation Header (Transparent to Glassmorphic UINSSC Deep Green on Scroll) -->
    <header :class="scrolled
                ? 'bg-[#03261A]/90 backdrop-blur-md border-b border-white/15 shadow-sm py-3'
                : 'bg-transparent border-b border-transparent py-4 sm:py-5'"
            class="fixed top-0 inset-x-0 z-50 transition-all duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4">
                <!-- Brand / Logo PRISMA -->
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-3 min-h-[44px] rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#03261A] group">
                    <x-application-logo class="w-10 h-10 rounded-xl shrink-0" />
                    <div class="flex flex-col">
                        <span class="font-extrabold text-xl sm:text-2xl tracking-tight text-white group-hover:text-amber-200 transition-colors">
                            PRISMA
                        </span>
                        <span class="text-xs font-medium text-amber-100 hidden sm:block leading-none">
                            UINSSC Cirebon
                        </span>
                    </div>
                </a>

                <!-- Nav Actions -->
                <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-3">
                    <a href="#katalog"
                       class="inline-flex items-center min-h-[44px] px-3 sm:px-4 text-sm font-semibold text-white/95 hover:text-amber-200 rounded-lg hover:bg-white/10 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                        Katalog Modul
                    </a>

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ $dashboardUrl }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-4 sm:px-5 text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 border border-amber-400/40 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#03261A]">
                                Buka Dasbor
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-4 sm:px-5 text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 border border-amber-400/40 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#03261A]">
                                Masuk
                            </a>
                        @endauth
                    @endif
                </nav>
            </div>
        </div>
    </header>

    <main id="konten-utama">
        <!-- HERO SECTION (Depth Layering: 3D Text Behind Campus Building, UINSSC Identity Motif) -->
        <section class="relative min-h-[600px] h-[92svh] sm:h-[100dvh] w-full overflow-hidden bg-[#03261A]">
            <!-- Lapis 1 (z-0): Foto Gedung Kampus UINSSC -->
            <img src="{{ asset('images/bg-campus.jpg') }}"
                 alt="Gedung Kampus Universitas Islam Negeri Siber Syekh Nurjati Cirebon"
                 width="2048"
                 height="1152"
                 fetchpriority="high"
                 class="absolute inset-0 w-full h-full object-cover object-top z-0 select-none" />

            <!-- Lapis 2 (z-10): Scrim Hijau Tua UINSSC untuk Kontras Teks -->
            <div class="absolute inset-0 w-full h-full bg-[#03261A]/45 mix-blend-multiply z-10 pointer-events-none"></div>
            <div class="absolute inset-x-0 bottom-0 h-[58%] bg-gradient-to-t from-[#03261A] via-[#03261A]/85 to-transparent z-10 pointer-events-none"></div>

            <!-- Lapis 3 (z-20): Teks Raksasa PRISMA di Belakang Atap Gedung -->
            <div class="absolute inset-x-0 z-20 text-center pointer-events-none select-none
                        top-[calc(17vh-3.2vw)]
                        md:[@media(max-aspect-ratio:16/9)]:top-[calc(12vh-2.55vw)]
                        [@media(min-aspect-ratio:16/9)]:top-[calc(max(4.5vw,5.75rem)-2.55vw)]">
                <h1 class="text-[19vw] md:text-[15vw] font-black text-white/90 tracking-tighter leading-none uppercase">
                    PRISMA
                </h1>
            </div>

            <!-- Lapis 4 (z-30): Potongan Gedung Transparan -->
            <img src="{{ asset('images/bg-campus-cutout.png') }}"
                 alt=""
                 aria-hidden="true"
                 width="2048"
                 height="1152"
                 fetchpriority="high"
                 class="absolute inset-0 w-full h-full object-cover object-top z-30 pointer-events-none brightness-50 contrast-125 select-none" />

            <!-- Lapis 4.5 (z-35): Alas Gelap Solid untuk Keterbacaan Konten Hero -->
            <div class="h-1/2 bottom-0 absolute w-full inset-x-0 bg-gradient-to-t from-[#021C13] via-[#03261A]/85 to-transparent z-35 pointer-events-none"></div>

            <!-- Konten Utama (z-40): Sub-headline, Deskripsi, & Tombol Aksi -->
            <div class="relative z-40 h-full flex flex-col justify-end max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-28 sm:pb-32 lg:pb-32">
                <div class="max-w-3xl space-y-4">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-snug">
                        Katalog Resmi Modul Praktikum UINSSC.
                    </h2>

                    <p class="text-sm sm:text-base lg:text-lg text-amber-50/90 leading-relaxed max-w-2xl">
                        Pusat Repositori dan Integrasi Sayembara Modul Akademik. Akses modul praktikum resmi yang sudah diperiksa dan disahkan oleh Ketua Jurusan.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-2">
                        <a href="{{ $targetLogin }}"
                           class="inline-flex items-center justify-center min-h-[46px] px-6 py-3 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-bold text-sm sm:text-base rounded-lg border border-amber-400/50 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#03261A]">
                            {{ auth()->check() ? 'Buka Dasbor PRISMA' : 'Masuk ke PRISMA' }}
                        </a>

                        <a href="#katalog"
                           class="inline-flex items-center justify-center gap-2 min-h-[46px] px-6 py-3 bg-[#03261A]/80 hover:bg-[#05452F] border border-white/45 text-white font-semibold text-sm sm:text-base rounded-lg transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#03261A]">
                            <span>Lihat Daftar Modul</span>
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bar Statistik Real-Time (z-40, Data Langsung dari Database tanpa Angka Buatan) -->
            <div class="absolute inset-x-0 bottom-0 z-40 backdrop-blur-md bg-[#03261A]/75 border-t border-amber-400/30 text-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 sm:py-4">
                    <div class="grid grid-cols-3 divide-x divide-white/20">
                        <div class="px-2 sm:px-6 text-center sm:text-left">
                            <p class="text-xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white">{{ $heroStats['approved_modules'] ?? 0 }}</p>
                            <p class="text-xs text-amber-100 font-medium mt-0.5">Modul Resmi Disahkan</p>
                        </div>
                        <div class="px-2 sm:px-6 text-center sm:text-left">
                            <p class="text-xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white">{{ $heroStats['active_lecturers'] ?? 0 }}</p>
                            <p class="text-xs text-amber-100 font-medium mt-0.5">Dosen Penyusun</p>
                        </div>
                        <div class="px-2 sm:px-6 text-center sm:text-left">
                            <p class="text-xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white">{{ $heroStats['total_students'] ?? 0 }}</p>
                            <p class="text-xs text-amber-100 font-medium mt-0.5">Mahasiswa Terdaftar</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KATALOG BERTINGKAT (Fakultas -> Jurusan -> Mata Kuliah -> Daftar Materi Text-Only Akordion) -->
        <section id="katalog"
                 class="bg-[#F4F1EA] text-stone-900 py-14 sm:py-20 lg:py-24 border-t border-[#E6E2D8]"
                 x-data="prismaCatalogExplorer({{ Js::from($catalogTree) }}, {{ Js::from($search ?? '') }}, {{ Js::from($departmentId ? (int) $departmentId : null) }})">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">

                <!-- Section Header -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-[#E6E2D8] pb-6">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 mb-2">
                            Jelajah Kurikulum Praktikum
                        </span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-stone-900 tracking-tight leading-tight">
                            Katalog Modul Berdasarkan Fakultas
                        </h2>
                        <p class="mt-2 text-sm sm:text-base text-stone-600 leading-relaxed">
                            Pilih fakultas, jurusan, dan mata kuliah untuk meninjau daftar topik serta materi praktikum resmi di lingkungan UINSSC.
                        </p>
                    </div>
                    <p class="text-sm font-semibold text-emerald-800 shrink-0" x-text="summaryText()">
                        {{ count($catalogTree) }} Fakultas Terdaftar
                    </p>
                </div>

                <!-- Error State -->
                @if (session('error') || $errors->any())
                    <div role="alert" class="bg-rose-50 border border-rose-300 text-rose-900 rounded-xl p-4 text-sm">
                        <p class="font-bold">Terjadi kendala saat memuat katalog:</p>
                        <p class="mt-1">{{ session('error') ?: $errors->first() }}</p>
                    </div>
                @endif

                <!-- Quick Search Bar (Jalan Pintas Cari Mata Kuliah / Jurusan / Fakultas) -->
                <div class="bg-[#FDFCFA] p-4 sm:p-5 rounded-2xl border border-[#E6E2D8] shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-end gap-3">
                        <div class="flex-1">
                            <label for="katalog-search" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                Pencarian Cepat Mata Kuliah, Kode MK, atau Jurusan
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input
                                    id="katalog-search"
                                    type="text"
                                    x-model="search"
                                    placeholder="Ketik nama mata kuliah, kode MK, atau jurusan..."
                                    class="w-full min-h-[44px] py-2.5 pl-10 pr-11 text-sm text-stone-900 placeholder:text-stone-600 bg-[#F4F1EA]/50 focus:bg-[#FDFCFA] rounded-xl border border-[#D8D2C5] focus:border-emerald-700 focus:ring-emerald-700 transition-colors"
                                />
                                <button
                                    type="button"
                                    x-show="search.trim().length > 0"
                                    x-cloak
                                    @click="search = ''"
                                    aria-label="Bersihkan kata kunci pencarian"
                                    class="absolute inset-y-0 right-0 w-11 h-11 flex items-center justify-center text-stone-600 hover:text-stone-900 rounded-r-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <template x-if="selectedFaculty || search.trim().length > 0">
                            <button type="button"
                                    @click="resetAll()"
                                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 text-sm font-semibold text-stone-800 bg-[#F4F1EA] hover:bg-[#E6E2D8] border border-[#D8D2C5] rounded-xl transition-colors shrink-0">
                                Kembali ke Semua Fakultas
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Interactive Breadcrumb Trail (Muncul saat masuk Fakultas / Jurusan / Mata Kuliah) -->
                <nav x-show="!isSearching() && selectedFaculty"
                     x-cloak
                     aria-label="Jejak navigasi katalog"
                     class="flex flex-wrap items-center gap-1.5 text-xs sm:text-sm bg-[#FDFCFA] px-4 py-2.5 rounded-xl border border-[#E6E2D8]">
                    <button type="button"
                            @click="goToFaculties()"
                            class="inline-flex items-center min-h-[44px] px-2.5 py-1 rounded-lg font-semibold text-emerald-800 hover:bg-emerald-50 transition-colors">
                        Semua Fakultas
                    </button>

                    <template x-if="selectedFaculty">
                        <span class="flex items-center gap-1.5">
                            <span class="text-stone-600" aria-hidden="true">/</span>
                            <button type="button"
                                    @click="selectFaculty(selectedFaculty)"
                                    class="inline-flex items-center min-h-[44px] px-2.5 py-1 rounded-lg transition-colors"
                                    :class="selectedDepartment ? 'font-semibold text-emerald-800 hover:bg-emerald-50' : 'font-bold text-stone-900 bg-[#F4F1EA]'">
                                <span x-text="selectedFaculty.name"></span>
                            </button>
                        </span>
                    </template>

                    <template x-if="selectedDepartment">
                        <span class="flex items-center gap-1.5">
                            <span class="text-stone-600" aria-hidden="true">/</span>
                            <button type="button"
                                    @click="selectDepartment(selectedDepartment)"
                                    class="inline-flex items-center min-h-[44px] px-2.5 py-1 rounded-lg transition-colors"
                                    :class="selectedCourse ? 'font-semibold text-emerald-800 hover:bg-emerald-50' : 'font-bold text-stone-900 bg-[#F4F1EA]'">
                                <span x-text="selectedDepartment.name"></span>
                            </button>
                        </span>
                    </template>

                    <template x-if="selectedCourse">
                        <span class="flex items-center gap-1.5">
                            <span class="text-stone-600" aria-hidden="true">/</span>
                            <span class="inline-flex items-center min-h-[44px] px-2.5 py-1 rounded-lg font-bold text-stone-900 bg-[#F4F1EA]"
                                  x-text="selectedCourse.name"></span>
                        </span>
                    </template>
                </nav>

                <!-- MODE PENCARIAN CEPAT -->
                <div x-show="isSearching()" x-cloak class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-stone-700">
                            Hasil pencarian untuk &ldquo;<span class="text-stone-900 font-bold" x-text="search.trim()"></span>&rdquo;:
                            <span class="text-emerald-800 font-bold" x-text="searchResults().length + ' mata kuliah'"></span>
                        </p>
                    </div>

                    <template x-if="searchResults().length === 0">
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-10 text-center max-w-xl mx-auto">
                            <h3 class="text-lg font-bold text-stone-900">Mata Kuliah Tidak Ditemukan</h3>
                            <p class="text-sm text-stone-600 mt-1.5">
                                Tidak ada mata kuliah atau jurusan yang cocok dengan kata kunci tersebut.
                            </p>
                            <button type="button"
                                    @click="search = ''"
                                    class="mt-5 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold rounded-xl transition-colors">
                                Kembali ke Daftar Fakultas
                            </button>
                        </div>
                    </template>

                    <template x-if="searchResults().length > 0">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <template x-for="course in searchResults()" :key="course.id">
                                <button type="button"
                                        @click="jumpToCourse(course)"
                                        class="text-left bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 transition-colors flex flex-col justify-between gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 group">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-mono font-bold bg-[#F4F1EA] text-stone-800 border border-[#E6E2D8]"
                                                  x-text="course.code || 'MK'"></span>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                                  :class="course.has_module ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-900 border border-amber-200'"
                                                  x-text="course.has_module ? (course.module.meetings_count + ' Pertemuan') : 'Sedang Disusun'"></span>
                                        </div>
                                        <h3 class="text-lg font-bold text-stone-900 group-hover:text-emerald-800 transition-colors leading-snug"
                                            x-text="course.name"></h3>
                                        <p class="text-xs text-stone-600 mt-1.5"
                                           x-text="course.department_name + ' • ' + course.faculty_name"></p>
                                    </div>
                                    <div class="pt-3 border-t border-[#E6E2D8] flex items-center justify-between text-xs font-bold text-emerald-800">
                                        <span x-text="course.credit_hours + ' SKS'"></span>
                                        <span>Lihat Daftar Materi</span>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- TINGKAT 1: DAFTAR FAKULTAS -->
                <div x-show="!isSearching() && !selectedFaculty" class="space-y-4">
                    @if (empty($catalogTree))
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-12 text-center max-w-xl mx-auto">
                            <h3 class="text-lg font-bold text-stone-900">Belum Ada Data Fakultas</h3>
                            <p class="text-sm text-stone-600 mt-2">
                                Data fakultas dan program studi sedang disiapkan oleh administrator kampus.
                            </p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <template x-for="faculty in tree" :key="faculty.id">
                                <button type="button"
                                        @click="selectFaculty(faculty)"
                                        class="text-left bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] border-t-4 border-t-emerald-700 hover:border-emerald-700 p-6 transition-colors flex flex-col justify-between gap-5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 group">
                                    <div>
                                        <div class="flex items-start justify-between gap-3 mb-4">
                                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                            </div>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200"
                                                  x-text="faculty.departments_count + ' Jurusan'"></span>
                                        </div>

                                        <h3 class="text-lg font-extrabold text-stone-900 group-hover:text-emerald-800 transition-colors leading-snug"
                                            x-text="faculty.name"></h3>

                                        <p class="text-xs text-stone-600 mt-2">
                                            <span x-text="faculty.courses_count + ' Mata Kuliah'"></span>
                                            <span aria-hidden="true">&bull;</span>
                                            <span class="font-semibold text-emerald-800" x-text="faculty.approved_modules_count + ' Modul Resmi'"></span>
                                        </p>
                                    </div>

                                    <div class="pt-4 border-t border-[#E6E2D8] flex items-center justify-between text-sm font-bold text-emerald-800">
                                        <span>Pilih Fakultas</span>
                                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </button>
                            </template>
                        </div>
                    @endif
                </div>

                <!-- TINGKAT 2: DAFTAR JURUSAN DALAM FAKULTAS TERPILIH -->
                <div x-show="!isSearching() && selectedFaculty && !selectedDepartment" x-cloak class="space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-emerald-800">Daftar Jurusan / Program Studi</p>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-0.5" x-text="selectedFaculty?.name"></h3>
                        </div>
                        <button type="button"
                                @click="goToFaculties()"
                                class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 text-xs sm:text-sm font-semibold text-stone-700 bg-[#FDFCFA] hover:bg-[#E6E2D8] border border-[#D8D2C5] rounded-xl transition-colors self-start">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span>Kembali ke Fakultas</span>
                        </button>
                    </div>

                    <template x-if="selectedFaculty && selectedFaculty.departments.length === 0">
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-10 text-center max-w-xl mx-auto">
                            <h4 class="text-base font-bold text-stone-900">Belum Ada Jurusan Terdaftar</h4>
                            <p class="text-sm text-stone-600 mt-1">Fakultas ini belum memiliki program studi yang tercatat di sistem.</p>
                        </div>
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" x-show="selectedFaculty && selectedFaculty.departments.length > 0">
                        <template x-for="dept in (selectedFaculty?.departments || [])" :key="dept.id">
                            <button type="button"
                                    @click="selectDepartment(dept)"
                                    class="text-left bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 transition-colors flex flex-col justify-between gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 group">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Program Studi
                                        </span>
                                        <span class="text-xs font-semibold text-stone-600" x-text="dept.courses_count + ' Mata Kuliah'"></span>
                                    </div>
                                    <h4 class="text-lg font-bold text-stone-900 group-hover:text-emerald-800 transition-colors leading-snug"
                                        x-text="dept.name"></h4>
                                    <p class="text-xs text-stone-600 mt-1.5">
                                        <span class="font-semibold text-emerald-800" x-text="dept.approved_modules_count + ' modul resmi'"></span> telah disahkan Ketua Jurusan.
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-[#E6E2D8] flex items-center justify-between text-sm font-bold text-emerald-800">
                                    <span>Lihat Mata Kuliah</span>
                                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- TINGKAT 3: DAFTAR MATA KULIAH DALAM JURUSAN TERPILIH -->
                <div x-show="!isSearching() && selectedDepartment && !selectedCourse" x-cloak class="space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-emerald-800" x-text="selectedFaculty?.name"></p>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-0.5"
                                x-text="'Mata Kuliah Program Studi ' + (selectedDepartment?.name || '')"></h3>
                        </div>
                        <button type="button"
                                @click="selectFaculty(selectedFaculty)"
                                class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 text-xs sm:text-sm font-semibold text-stone-700 bg-[#FDFCFA] hover:bg-[#E6E2D8] border border-[#D8D2C5] rounded-xl transition-colors self-start">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span>Kembali ke Daftar Jurusan</span>
                        </button>
                    </div>

                    <template x-if="selectedDepartment && selectedDepartment.courses.length === 0">
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-10 text-center max-w-xl mx-auto">
                            <h4 class="text-base font-bold text-stone-900">Belum Ada Mata Kuliah Terdaftar</h4>
                            <p class="text-sm text-stone-600 mt-1">Program studi ini belum menambahkan daftar mata kuliah praktikum.</p>
                        </div>
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" x-show="selectedDepartment && selectedDepartment.courses.length > 0">
                        <template x-for="course in (selectedDepartment?.courses || [])" :key="course.id">
                            <button type="button"
                                    @click="selectCourse(course)"
                                    class="text-left bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 transition-colors flex flex-col justify-between gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 group">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-mono font-bold bg-[#F4F1EA] text-stone-800 border border-[#E6E2D8]"
                                              x-text="(course.code || 'MK') + ' • ' + course.credit_hours + ' SKS'"></span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                              :class="course.has_module ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-900 border border-amber-200'"
                                              x-text="course.has_module ? 'Modul Resmi' : 'Disusun'"></span>
                                    </div>

                                    <h4 class="text-lg font-bold text-stone-900 group-hover:text-emerald-800 transition-colors leading-snug"
                                        x-text="course.name"></h4>

                                    <p class="text-xs text-stone-600 mt-2 line-clamp-2 leading-relaxed"
                                       x-text="course.description || 'Daftar topik dan materi praktikum terstruktur sesuai kurikulum program studi.'"></p>
                                </div>

                                <div class="pt-4 border-t border-[#E6E2D8] flex items-center justify-between text-xs font-bold">
                                    <span class="text-stone-600"
                                          x-text="course.has_module ? (course.module.meetings_count + ' Pertemuan • ' + course.module.items_count + ' Materi') : 'Menunggu Pengesahan'"></span>
                                    <span class="text-emerald-800">Lihat Materi</span>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- TINGKAT 4: DAFTAR MATERI MATA KULIAH (TEXT-ONLY HYBRID AKORDION DI TEMPAT + IKON TIPE) -->
                <div x-show="!isSearching() && selectedCourse" x-cloak class="space-y-5">
                    <!-- Header Mata Kuliah Terpilih -->
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-7 shadow-xs">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                            <div class="space-y-2 max-w-3xl">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-mono font-bold bg-[#F4F1EA] text-stone-800 border border-[#E6E2D8]"
                                          x-text="(selectedCourse?.code || 'MK') + ' • ' + (selectedCourse?.credit_hours || 0) + ' SKS'"></span>
                                    <template x-if="selectedCourse?.has_module && selectedCourse?.module?.is_master">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#BA8A30] text-[#03261A]">
                                            Master Modul Resmi
                                        </span>
                                    </template>
                                    <template x-if="selectedCourse?.has_module && !selectedCourse?.module?.is_master">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Disahkan Ketua Jurusan
                                        </span>
                                    </template>
                                </div>

                                <h3 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight leading-tight"
                                    x-text="selectedCourse?.name"></h3>

                                <p class="text-sm text-stone-600">
                                    Program Studi <strong class="text-stone-900" x-text="selectedDepartment?.name"></strong>
                                    (<span x-text="selectedFaculty?.name"></span>)
                                    <template x-if="selectedCourse?.has_module">
                                        <span>
                                            &bull; Penyusun: <strong class="text-stone-900" x-text="selectedCourse.module.author_name"></strong>
                                        </span>
                                    </template>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                                <button type="button"
                                        @click="selectDepartment(selectedDepartment)"
                                        class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 text-xs sm:text-sm font-semibold text-stone-700 bg-[#F4F1EA] hover:bg-[#E6E2D8] border border-[#D8D2C5] rounded-xl transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                    <span>Kembali ke Mata Kuliah</span>
                                </button>

                                @auth
                                    @if (auth()->user()->role === 'mahasiswa')
                                        @php
                                            $studentDepartmentId = (int) (auth()->user()->department_id ?? 0);
                                            $enrolledCourseIds = $studentDepartmentId > 0
                                                ? auth()->user()->joinedClasses()
                                                    ->whereHas('course', fn ($cq) => $cq->where('department_id', $studentDepartmentId))
                                                    ->pluck('course_id')
                                                    ->filter()
                                                    ->map(fn ($id) => (int) $id)
                                                    ->values()
                                                    ->all()
                                                : [];
                                        @endphp
                                        <template x-if="selectedCourse?.has_module && Number(selectedCourse.department_id) === {{ $studentDepartmentId }} && {{ Js::from($enrolledCourseIds) }}.includes(Number(selectedCourse.id))">
                                            <a :href="selectedCourse.module.lms_url"
                                               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors">
                                                Buka Isi Modul Lengkap
                                            </a>
                                        </template>
                                        <template x-if="selectedCourse?.has_module && Number(selectedCourse.department_id) === {{ $studentDepartmentId }} && !{{ Js::from($enrolledCourseIds) }}.includes(Number(selectedCourse.id))">
                                            <a href="{{ route('student.classes.index') }}#gabung-kelas-section"
                                               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors">
                                                Gabung Kelas untuk Akses Modul
                                            </a>
                                        </template>
                                        <template x-if="selectedCourse?.has_module && Number(selectedCourse.department_id) !== {{ $studentDepartmentId }}">
                                            <span class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-xs sm:text-sm font-semibold text-stone-700 bg-[#F4F1EA] border border-[#D8D2C5] rounded-xl cursor-not-allowed"
                                                  x-text="'Khusus Jurusan ' + (selectedDepartment?.name || 'Lain')">
                                            </span>
                                        </template>
                                    @else
                                        <template x-if="selectedCourse?.has_module">
                                            <a :href="selectedCourse.module.lms_url"
                                               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors">
                                                Buka Isi Modul Lengkap
                                            </a>
                                        </template>
                                    @endif
                                @else
                                    <template x-if="selectedCourse?.has_module">
                                        <a href="{{ route('login') }}"
                                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors">
                                            Masuk untuk Membaca Modul
                                        </a>
                                    </template>
                                @endauth
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Materi Akordion Hybrid (Teks-Only Informatif + Ikon Tipe Materi) -->
                    <template x-if="selectedCourse && !selectedCourse.has_module">
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-10 text-center max-w-xl mx-auto">
                            <h4 class="text-lg font-bold text-stone-900">Modul Praktikum Sedang Disusun</h4>
                            <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                                Mata kuliah ini telah terdaftar pada kurikulum program studi, namun modul praktikum resminya sedang dalam penyusunan atau peninjauan oleh Ketua Jurusan.
                            </p>
                            <button type="button"
                                    @click="selectDepartment(selectedDepartment)"
                                    class="mt-5 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold rounded-xl transition-colors">
                                Lihat Mata Kuliah Lainnya
                            </button>
                        </div>
                    </template>

                    <template x-if="selectedCourse && selectedCourse.has_module">
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-xs overflow-hidden">
                            <div class="px-5 sm:px-6 py-4 border-b border-[#E6E2D8] bg-[#F4F1EA]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h4 class="text-base sm:text-lg font-bold text-stone-900">
                                        Daftar Topik &amp; Judul Materi Pembelajaran
                                    </h4>
                                    <p class="text-xs text-stone-600 mt-0.5">
                                        Klik setiap pertemuan untuk melihat daftar judul materi bacaan, video, dan berkas pendukung di dalamnya.
                                    </p>
                                </div>

                                <template x-if="selectedCourse.module.meetings.length > 0">
                                    <button type="button"
                                            @click="toggleAllMeetings()"
                                            class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 text-xs font-bold text-emerald-800 bg-[#FDFCFA] hover:bg-emerald-50 border border-[#D8D2C5] rounded-xl transition-colors shrink-0 self-start sm:self-center"
                                            x-text="allMeetingsOpen() ? 'Tutup Semua Pertemuan' : 'Buka Semua Pertemuan'">
                                    </button>
                                </template>
                            </div>

                            <template x-if="selectedCourse.module.meetings.length === 0">
                                <div class="p-8 text-center text-sm text-stone-600">
                                    Modul praktikum ini berbentuk dokumen terpadu. Masuk ke akun PRISMA untuk membuka isi lengkapnya.
                                </div>
                            </template>

                            <div class="divide-y divide-[#E6E2D8]" x-show="selectedCourse.module.meetings.length > 0">
                                <template x-for="meeting in selectedCourse.module.meetings" :key="meeting.id">
                                    <div>
                                        <!-- Baris Header Akordion Pertemuan -->
                                        <button type="button"
                                                @click="toggleMeeting(meeting.id)"
                                                :aria-expanded="isMeetingOpen(meeting.id) ? 'true' : 'false'"
                                                class="w-full min-h-[58px] px-5 sm:px-6 py-4 flex items-center justify-between gap-4 text-left hover:bg-[#F4F1EA]/70 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-700"
                                                :class="isMeetingOpen(meeting.id) ? 'bg-[#F4F1EA]/50' : ''">
                                            <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-xs font-extrabold font-mono shrink-0"
                                                      :class="isMeetingOpen(meeting.id) ? 'bg-emerald-700 text-white' : 'bg-emerald-50 text-emerald-800 border border-emerald-200'"
                                                      x-text="'P' + meeting.meeting_number"></span>
                                                <div class="min-w-0">
                                                    <span class="block text-xs font-semibold text-emerald-800"
                                                          x-show="isDistinctMeetingTitle(meeting)"
                                                          x-text="'Pertemuan ' + meeting.meeting_number"></span>
                                                    <span class="block text-sm sm:text-base font-bold text-stone-900 leading-snug"
                                                          x-text="meeting.title"></span>
                                                    <span class="block text-xs text-stone-600 mt-0.5 line-clamp-2"
                                                          x-show="meeting.description"
                                                          x-text="meeting.description"></span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-3 shrink-0">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]"
                                                      x-text="meeting.items.length + ' Materi'"></span>
                                                <svg class="w-5 h-5 text-stone-600 transition-transform duration-200"
                                                     :class="isMeetingOpen(meeting.id) ? 'rotate-180 text-emerald-700' : ''"
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                        </button>

                                        <!-- Daftar Judul Materi Di Dalam Pertemuan (Text-Only + Ikon Tipe) -->
                                        <div x-show="isMeetingOpen(meeting.id)"
                                             x-transition
                                             class="bg-[#FDFCFA] border-t border-[#E6E2D8] px-5 sm:px-6 py-3.5 pl-8 sm:pl-16">
                                            <template x-if="meeting.items.length === 0">
                                                <p class="text-xs text-stone-600 italic py-1">
                                                    Belum ada rincian sub-materi pada pertemuan ini.
                                                </p>
                                            </template>

                                            <ul class="space-y-2" x-show="meeting.items.length > 0">
                                                <template x-for="item in meeting.items" :key="item.id">
                                                    <li class="flex items-center justify-between gap-3 py-2 px-3 rounded-xl bg-[#F4F1EA]/55 border border-[#E6E2D8]/80">
                                                        <div class="flex items-center gap-3 min-w-0">
                                                            <!-- Ikon Teks / Bacaan -->
                                                            <template x-if="item.type === 'text'">
                                                                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center shrink-0">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                                    </svg>
                                                                </span>
                                                            </template>
                                                            <!-- Ikon Video -->
                                                            <template x-if="item.type === 'video_link'">
                                                                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 flex items-center justify-center shrink-0">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                    </svg>
                                                                </span>
                                                            </template>
                                                            <!-- Ikon Berkas / PDF -->
                                                            <template x-if="item.type === 'file'">
                                                                <span class="w-8 h-8 rounded-lg bg-[#FDFCFA] text-stone-700 border border-[#D8D2C5] flex items-center justify-center shrink-0">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                                    </svg>
                                                                </span>
                                                            </template>

                                                            <span class="text-sm font-semibold text-stone-900 leading-snug" x-text="item.title"></span>
                                                        </div>

                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0"
                                                              :class="{
                                                                  'bg-emerald-50 text-emerald-800 border border-emerald-200': item.type === 'text',
                                                                  'bg-amber-50 text-amber-900 border border-amber-200': item.type === 'video_link',
                                                                  'bg-[#FDFCFA] text-stone-700 border border-[#D8D2C5]': item.type === 'file',
                                                              }"
                                                              x-text="item.type === 'text' ? 'Bacaan' : (item.type === 'video_link' ? 'Video' : 'Berkas')"></span>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

            </div>
        </section>
    </main>

    <!-- Minimalist Footer (Bone-White Ivory + UINSSC Identity) -->
    <footer class="bg-[#FDFCFA] border-t border-[#E6E2D8] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <div class="flex items-center gap-2.5">
                    <x-application-logo class="w-7 h-7 rounded-md" />
                    <span class="text-sm font-bold text-emerald-800">
                        PRISMA &bull; UINSSC Cirebon
                    </span>
                </div>
                <p class="text-xs text-stone-600">
                    &copy; {{ date('Y') }} PRISMA, Pusat Repositori Modul Akademik UIN Siber Syekh Nurjati Cirebon.
                </p>
                <div class="flex items-center gap-2 text-sm font-semibold text-stone-700">
                    <a href="#katalog"
                       class="inline-flex items-center min-h-[44px] px-3 hover:text-emerald-800 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        Katalog
                    </a>
                    @auth
                        <a href="{{ $dashboardUrl }}"
                           class="inline-flex items-center min-h-[44px] px-3 hover:text-emerald-800 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                            Dasbor
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center min-h-[44px] px-3 hover:text-emerald-800 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    <script>
        function prismaCatalogExplorer(tree, initialSearch, initialDeptId) {
            return {
                tree: tree || [],
                search: initialSearch || '',
                selectedFaculty: null,
                selectedDepartment: null,
                selectedCourse: null,
                openMeetings: [],

                init() {
                    if (initialDeptId) {
                        for (const fac of this.tree) {
                            const foundDept = fac.departments.find(d => d.id === initialDeptId);
                            if (foundDept) {
                                this.selectedFaculty = fac;
                                this.selectedDepartment = foundDept;
                                break;
                            }
                        }
                    }
                },

                isSearching() {
                    return this.search.trim().length > 0;
                },

                allCourses() {
                    const list = [];
                    for (const fac of this.tree) {
                        for (const dept of fac.departments) {
                            for (const course of dept.courses) {
                                list.push(course);
                            }
                        }
                    }
                    return list;
                },

                searchResults() {
                    const q = this.search.trim().toLowerCase();
                    if (!q) return [];
                    return this.allCourses().filter(c =>
                        (c.name || '').toLowerCase().includes(q) ||
                        (c.code || '').toLowerCase().includes(q) ||
                        (c.department_name || '').toLowerCase().includes(q) ||
                        (c.faculty_name || '').toLowerCase().includes(q) ||
                        (c.module && (c.module.title || '').toLowerCase().includes(q)) ||
                        (c.module && (c.module.meetings || []).some(m => (m.title || '').toLowerCase().includes(q)))
                    );
                },

                summaryText() {
                    if (this.isSearching()) {
                        return this.searchResults().length + ' Mata Kuliah Cocok';
                    }
                    if (this.selectedCourse) {
                        return this.selectedCourse.has_module
                            ? (this.selectedCourse.module.meetings_count + ' Pertemuan • ' + this.selectedCourse.module.items_count + ' Materi')
                            : 'Modul Sedang Disusun';
                    }
                    if (this.selectedDepartment) {
                        return this.selectedDepartment.courses_count + ' Mata Kuliah';
                    }
                    if (this.selectedFaculty) {
                        return this.selectedFaculty.departments_count + ' Jurusan / Prodi';
                    }
                    return this.tree.length + ' Fakultas Terdaftar';
                },

                goToFaculties() {
                    this.selectedFaculty = null;
                    this.selectedDepartment = null;
                    this.selectedCourse = null;
                    this.openMeetings = [];
                },

                resetAll() {
                    this.search = '';
                    this.goToFaculties();
                },

                selectFaculty(faculty) {
                    this.selectedFaculty = faculty;
                    this.selectedDepartment = null;
                    this.selectedCourse = null;
                    this.openMeetings = [];
                },

                selectDepartment(dept) {
                    this.selectedDepartment = dept;
                    this.selectedCourse = null;
                    this.openMeetings = [];
                },

                selectCourse(course) {
                    this.selectedCourse = course;
                    if (course.has_module && course.module.meetings.length > 0) {
                        this.openMeetings = [course.module.meetings[0].id];
                    } else {
                        this.openMeetings = [];
                    }
                },

                jumpToCourse(course) {
                    const fac = this.tree.find(f => f.id === course.faculty_id) || null;
                    const dept = fac ? (fac.departments.find(d => d.id === course.department_id) || null) : null;
                    this.search = '';
                    this.selectedFaculty = fac;
                    this.selectedDepartment = dept;
                    this.selectCourse(course);
                },

                isMeetingOpen(meetingId) {
                    return this.openMeetings.includes(meetingId);
                },

                toggleMeeting(meetingId) {
                    if (this.openMeetings.includes(meetingId)) {
                        this.openMeetings = this.openMeetings.filter(id => id !== meetingId);
                    } else {
                        this.openMeetings = [...this.openMeetings, meetingId];
                    }
                },

                allMeetingsOpen() {
                    const meetings = this.selectedCourse?.module?.meetings || [];
                    return meetings.length > 0 && this.openMeetings.length === meetings.length;
                },

                toggleAllMeetings() {
                    const meetings = this.selectedCourse?.module?.meetings || [];
                    if (this.allMeetingsOpen()) {
                        this.openMeetings = [];
                    } else {
                        this.openMeetings = meetings.map(m => m.id);
                    }
                },

                isDistinctMeetingTitle(meeting) {
                    const normalized = (meeting.title || '').trim().toLowerCase();
                    return normalized !== ('pertemuan ' + meeting.meeting_number);
                },
            };
        }
    </script>

</body>
</html>
