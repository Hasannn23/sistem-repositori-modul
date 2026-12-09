<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Daftar Materi &amp; Detail Modul {{ $module->title }} - PRISMA Repositori Modul Akademik.">

    <title>{{ $module->title }} - Katalog Modul PRISMA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Fonts: Plus Jakarta Sans + Literata --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $courseName = $module->course?->name ?? ($module->courseClass?->name ?? 'Mata Kuliah Praktikum');
    $courseCode = $module->course?->code ?? null;
    $departmentName = $module->course?->department?->name
        ?? ($module->author?->department?->name
        ?? ($module->courseClass?->dosen?->department?->name ?? 'Program Studi'));
    $facultyName = $module->course?->department?->faculty?->name ?? null;
    $authorName = $module->author?->name ?? ($module->courseClass?->dosen?->name ?? 'Tim Dosen Pengampu');
    $meetingsCount = $module->meetings->count();
    $firstMeetingId = $module->meetings->first()?->id;
    $allMeetingIds = $module->meetings->pluck('id')->values()->all();
    $isMahasiswa = Auth::check() && Auth::user()->role === 'mahasiswa';
    $isSameDepartment = ! $isMahasiswa || Auth::user()->belongsToDepartment($module->resolvedDepartmentId());
    $canOpenFullModule = Auth::check() && (! $isMahasiswa || Auth::user()->isEnrolledForModule($module));
@endphp
<body class="font-sans antialiased text-stone-900 bg-[#F4F1EA] min-h-screen flex flex-col selection:bg-emerald-700 selection:text-white">

    {{-- Top Navigation Header --}}
    <header class="sticky top-0 z-50 bg-[#FDFCFA] border-b border-[#E6E2D8] shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ $isMahasiswa ? route('student.dashboard') : url('/') }}" class="flex items-center gap-3 group rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                    <x-application-logo class="w-9 h-9 rounded-xl shrink-0" />
                    <div class="flex flex-col">
                        <span class="font-black text-lg tracking-tight text-stone-900 group-hover:text-emerald-800 transition-colors">
                            PRISMA
                        </span>
                        <span class="text-xs font-semibold text-stone-600 -mt-1">
                            UINSSC Cirebon
                        </span>
                    </div>
                </a>

                <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-3">
                    @if (! $isMahasiswa)
                        <a href="{{ url('/') }}#katalog" class="inline-flex items-center min-h-[44px] text-xs sm:text-sm font-semibold text-stone-700 hover:text-emerald-800 transition-colors px-3 py-2 rounded-lg hover:bg-[#F4F1EA]">
                            Katalog Modul
                        </a>
                    @endif
                    @if (Route::has('login'))
                        @auth
                            @php
                                $dashboardUrl = match(Auth::user()->role ?? '') {
                                    'mahasiswa' => route('student.dashboard'),
                                    'dosen' => route('dashboard'),
                                    'kajur' => route('kajur.modules.index'),
                                    default => route('dashboard'),
                                };
                            @endphp
                            <a href="{{ $dashboardUrl }}"
                               class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors shadow-xs">
                                <span>Ke Dasbor</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors shadow-xs">
                                <span>Masuk Akun</span>
                            </a>
                        @endauth
                    @endif
                </nav>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-grow py-8 sm:py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (! $isMahasiswa)
                <div>
                    <a href="{{ url('/') }}#katalog"
                       class="inline-flex items-center min-h-[44px] gap-2 text-sm font-semibold text-stone-700 hover:text-emerald-800 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Katalog Repositori</span>
                    </a>
                </div>
            @endif

            {{-- Module Hero Overview Card --}}
            <div class="bg-[#FDFCFA] border border-[#E6E2D8] rounded-2xl shadow-xs p-6 sm:p-8">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-3 max-w-2xl">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                Disahkan Ketua Jurusan
                            </span>
                            @if ($module->is_master)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-[#BA8A30] text-[#03261A]">
                                    Master Modul Resmi
                                </span>
                            @endif
                            @if ($courseCode)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-mono font-semibold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                    {{ $courseCode }}
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight leading-tight">
                            {{ $module->title }}
                        </h1>

                        <p class="text-sm sm:text-base text-stone-600">
                            Mata Kuliah: <strong class="text-stone-900">{{ $courseName }}</strong>
                            &bull; Program Studi <strong class="text-stone-800">{{ $departmentName }}</strong>
                            @if ($facultyName)
                                ({{ $facultyName }})
                            @endif
                        </p>

                        <div class="pt-2 flex flex-wrap items-center gap-3 text-xs text-stone-600">
                            <div class="flex items-center gap-2 bg-[#F4F1EA] px-3 py-2 rounded-xl border border-[#E6E2D8]">
                                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Dosen Penyusun: <strong class="text-stone-900">{{ $authorName }}</strong></span>
                            </div>

                            <div class="flex items-center gap-2 bg-[#F4F1EA] px-3 py-2 rounded-xl border border-[#E6E2D8]">
                                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <span>Struktur: <strong class="text-stone-900">{{ $meetingsCount }} Pertemuan</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="w-full lg:w-72 shrink-0 bg-[#F4F1EA] border border-[#E6E2D8] rounded-xl p-5 flex flex-col justify-between gap-4">
                        @if ($canOpenFullModule)
                            <div class="space-y-1">
                                <span class="text-xs font-semibold text-emerald-800">Akses Terbuka</span>
                                <p class="text-xs text-stone-600 leading-relaxed">
                                    Anda memiliki izin akses penuh. Buka Halaman Baca Modul untuk mempelajari seluruh materi pertemuan.
                                </p>
                            </div>
                            <a href="{{ route('modules.lms', $module) }}"
                               class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-3 text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors shadow-xs">
                                <span>Buka Modul</span>
                            </a>
                        @elseif ($isMahasiswa && ! $isSameDepartment)
                            <div class="space-y-1">
                                <span class="text-xs font-semibold text-rose-800">Khusus Jurusan {{ $departmentName }}</span>
                                <p class="text-xs text-stone-600 leading-relaxed">
                                    Modul ini hanya dapat diakses oleh mahasiswa program studi <strong class="text-stone-900">{{ $departmentName }}</strong>. Mahasiswa di luar jurusan tidak dapat bergabung ke kelas mata kuliah ini.
                                </p>
                            </div>
                            <span class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-3 text-sm font-semibold text-stone-600 bg-[#E6E2D8] border border-[#D8D2C5] rounded-xl cursor-not-allowed">
                                <span>Akses Terbatas per Jurusan</span>
                            </span>
                        @elseif ($isMahasiswa)
                            <div class="space-y-1">
                                <span class="text-xs font-semibold text-amber-800">Wajib Gabung Kelas</span>
                                <p class="text-xs text-stone-600 leading-relaxed">
                                    Anda belum terdaftar pada kelas untuk mata kuliah ini. Masukkan kode gabung kelas dari dosen pengampu di menu Kelas Saya.
                                </p>
                            </div>
                            <a href="{{ route('student.classes.index') }}#gabung-kelas-section"
                               class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-3 text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors shadow-xs">
                                <span>Gabung Kelas (Kode Kelas)</span>
                            </a>
                        @else
                            <div class="space-y-1">
                                <span class="text-xs font-semibold text-stone-700">Akses Materi Lengkap</span>
                                <p class="text-xs text-stone-600 leading-relaxed">
                                    Masuk menggunakan akun Portal Akademik (NIM / NIP) dan gabung ke ruang kelas dosen untuk membaca isi lengkap, menonton video, dan mengunduh berkas praktikum.
                                </p>
                            </div>
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-3 text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors shadow-xs">
                                <span>Masuk untuk Membuka Modul</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Daftar Materi Text-Only Akordion Hybrid --}}
            <div class="space-y-4"
                 x-data="{
                     openMeetings: {{ Js::from($firstMeetingId ? [$firstMeetingId] : []) }},
                     allIds: {{ Js::from($allMeetingIds) }},
                     isOpen(id) { return this.openMeetings.includes(id); },
                     toggle(id) {
                         if (this.openMeetings.includes(id)) {
                             this.openMeetings = this.openMeetings.filter(x => x !== id);
                         } else {
                             this.openMeetings = [...this.openMeetings, id];
                         }
                     },
                     toggleAll() {
                         this.openMeetings = this.openMeetings.length === this.allIds.length ? [] : [...this.allIds];
                     }
                 }">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-stone-900">Daftar Topik &amp; Judul Materi</h2>
                        <p class="text-xs sm:text-sm text-stone-600">Klik pertemuan untuk membuka daftar judul materi bacaan, video, dan berkas di dalamnya.</p>
                    </div>
                    @if ($module->meetings->isNotEmpty())
                        <button type="button"
                                @click="toggleAll()"
                                class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-xs font-bold text-emerald-800 bg-[#FDFCFA] hover:bg-emerald-50 border border-[#D8D2C5] rounded-xl transition-colors self-start sm:self-center"
                                x-text="openMeetings.length === allIds.length ? 'Tutup Semua Pertemuan' : 'Buka Semua Pertemuan'">
                        </button>
                    @endif
                </div>

                @if ($module->meetings->isEmpty())
                    <div class="bg-[#FDFCFA] border border-[#E6E2D8] rounded-2xl shadow-xs p-8 text-center">
                        <p class="text-sm text-stone-600">
                            Modul ini berupa dokumen praktikum terpadu. Masuk akun untuk membaca materi lengkapnya.
                        </p>
                        @if ($canOpenFullModule && $module->file_path && $module->storage_type !== 'lms')
                            <div class="mt-4">
                                <a href="{{ route('modules.show', $module) }}"
                                   target="_blank"
                                   class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 text-xs font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition-colors">
                                    <span>Buka Dokumen Modul</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="bg-[#FDFCFA] border border-[#E6E2D8] rounded-2xl shadow-xs divide-y divide-[#E6E2D8] overflow-hidden">
                        @foreach ($module->meetings as $meeting)
                            @php
                                $meetingTitle = $meeting->title ?: ('Pertemuan ' . $meeting->meeting_number);
                                $isDistinctTitle = strtolower(trim($meetingTitle)) !== ('pertemuan ' . $meeting->meeting_number);
                            @endphp
                            <div>
                                <button type="button"
                                        @click="toggle({{ $meeting->id }})"
                                        :aria-expanded="isOpen({{ $meeting->id }}) ? 'true' : 'false'"
                                        class="w-full min-h-[58px] px-5 py-4 flex items-center justify-between gap-4 text-left hover:bg-[#F4F1EA]/70 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-700"
                                        :class="isOpen({{ $meeting->id }}) ? 'bg-[#F4F1EA]/50' : ''">
                                    <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-xs font-extrabold font-mono shrink-0"
                                              :class="isOpen({{ $meeting->id }}) ? 'bg-emerald-700 text-white' : 'bg-emerald-50 text-emerald-800 border border-emerald-200'">
                                            P{{ $meeting->meeting_number }}
                                        </span>
                                        <div class="min-w-0">
                                            @if ($isDistinctTitle)
                                                <span class="block text-xs font-semibold text-emerald-800">Pertemuan {{ $meeting->meeting_number }}</span>
                                            @endif
                                            <h3 class="text-sm sm:text-base font-bold text-stone-900 leading-snug">
                                                {{ $meetingTitle }}
                                            </h3>
                                            @if ($meeting->description)
                                                <p class="text-xs text-stone-600 mt-0.5 line-clamp-2">
                                                    {{ $meeting->description }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                            {{ $meeting->items->count() }} Materi
                                        </span>
                                        <svg class="w-5 h-5 text-stone-600 transition-transform duration-200"
                                             :class="isOpen({{ $meeting->id }}) ? 'rotate-180 text-emerald-700' : ''"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </button>

                                <div x-show="isOpen({{ $meeting->id }})"
                                     x-transition
                                     class="bg-[#FDFCFA] border-t border-[#E6E2D8] px-5 py-3.5 pl-8 sm:pl-16">
                                    @if ($meeting->items->isEmpty())
                                        <p class="text-xs text-stone-600 italic py-1">
                                            Belum ada rincian sub-materi pada pertemuan ini.
                                        </p>
                                    @else
                                        <ul class="space-y-2">
                                            @foreach ($meeting->items as $item)
                                                <li class="flex items-center justify-between gap-3 py-2 px-3 rounded-xl bg-[#F4F1EA]/55 border border-[#E6E2D8]/80">
                                                    <div class="flex items-center gap-3 min-w-0">
                                                        @if ($item->type === 'text')
                                                            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center shrink-0">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                                </svg>
                                                            </span>
                                                        @elseif ($item->type === 'video_link')
                                                            <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 flex items-center justify-center shrink-0">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                            </span>
                                                        @else
                                                            <span class="w-8 h-8 rounded-lg bg-[#FDFCFA] text-stone-700 border border-[#D8D2C5] flex items-center justify-center shrink-0">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                                </svg>
                                                            </span>
                                                        @endif
                                                        <span class="text-sm font-semibold text-stone-900 leading-snug">{{ $item->title }}</span>
                                                    </div>

                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0 {{ $item->type === 'text' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($item->type === 'video_link' ? 'bg-amber-50 text-amber-900 border border-amber-200' : 'bg-[#FDFCFA] text-stone-700 border border-[#D8D2C5]') }}">
                                                        {{ $item->type === 'text' ? 'Bacaan' : ($item->type === 'video_link' ? 'Video' : 'Berkas') }}
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </main>

    {{-- Minimalist Footer --}}
    <footer class="mt-auto bg-[#FDFCFA] border-t border-[#E6E2D8] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <div class="flex items-center gap-2.5">
                    <x-application-logo class="w-7 h-7 rounded-lg" />
                    <span class="text-sm font-bold text-emerald-800">
                        PRISMA &bull; UINSSC Cirebon
                    </span>
                </div>
                <p class="text-xs text-stone-600">
                    &copy; {{ date('Y') }} PRISMA, Pusat Repositori dan Integrasi Sayembara Modul Akademik.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
