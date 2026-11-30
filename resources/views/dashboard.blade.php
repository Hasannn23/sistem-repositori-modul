<x-app-layout title="Dasbor">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                    Dasbor
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Sistem Repositori &amp; Penyusunan Modul Praktikum UINSSC.
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if (auth()->user()->role == 'kajur')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-900 border border-emerald-200">
                        Kepala Jurusan
                    </span>
                @elseif (auth()->user()->role == 'dosen')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-900 border border-emerald-200">
                        Dosen Pengampu
                    </span>
                @elseif (auth()->user()->role == 'super_admin')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-300">
                        Super Admin
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F4F1EA] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if (auth()->user()->role == 'super_admin')
                {{-- 1. Super Admin View (Palet UINSSC: Hijau #065A3C + Emas #BA8A30) --}}
                <div class="rounded-2xl bg-gradient-to-r from-[#03261A] via-[#05452F] to-[#065A3C] border-b-4 border-[#BA8A30] p-6 sm:p-8 text-white">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="px-2.5 py-0.5 text-xs font-semibold bg-[#BA8A30]/20 border border-[#BA8A30]/50 rounded-full text-[#F6E2A8]">
                                    Super Administrator
                                </span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                                Selamat Datang, {{ auth()->user()->name }}!
                            </h2>
                            <p class="text-emerald-100/90 text-sm sm:text-base mt-1.5 max-w-xl">
                                Kelola seluruh data utama kampus: fakultas, jurusan, serta pengaturan akun dan hak akses pengguna.
                            </p>
                        </div>

                        <div class="shrink-0 flex flex-wrap items-center gap-3">
                            <a href="{{ route('users.index') }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-[#BA8A30] hover:bg-[#CA9B3E] text-[#03261A] font-bold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                                Kelola Pengguna
                            </a>
                            <a href="{{ route('faculties.index') }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-[#FDFCFA] hover:bg-emerald-50 text-emerald-900 font-bold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#BA8A30]">
                                Fakultas &amp; Jurusan
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan Data Kampus Real-Time Super Admin (C-3 & R-17) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <a href="{{ route('faculties.index') }}" class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 transition-colors flex items-center gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-stone-600">Fakultas</p>
                            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['total_faculties'] ?? 0 }}</p>
                            <p class="text-xs text-emerald-800 font-medium mt-0.5">Unit fakultas aktif</p>
                        </div>
                    </a>

                    <a href="{{ route('departments.index') }}" class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 transition-colors flex items-center gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-stone-600">Jurusan / Prodi</p>
                            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['total_departments'] ?? 0 }}</p>
                            <p class="text-xs text-amber-800 font-medium mt-0.5">Program studi terdaftar</p>
                        </div>
                    </a>

                    <a href="{{ route('users.index') }}" class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 transition-colors flex items-center gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-stone-600">Pengguna</p>
                            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['total_users'] ?? 0 }}</p>
                            <p class="text-xs text-emerald-800 font-medium mt-0.5">Akun civitas terdaftar</p>
                        </div>
                    </a>

                    <a href="{{ route('modules.index') }}" class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 transition-colors flex items-center gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-stone-600">Modul Resmi</p>
                            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['approved_modules_count'] ?? 0 }}</p>
                            <p class="text-xs text-amber-800 font-medium mt-0.5">Disahkan Ketua Jurusan</p>
                        </div>
                    </a>
                </div>

                {{-- Akses Cepat Manajemen Data Utama --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 flex flex-col justify-between gap-5">
                        <div>
                            <h3 class="text-lg font-bold text-stone-900">Fakultas &amp; Jurusan</h3>
                            <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">
                                Kelola struktur fakultas, departemen, dan program studi yang aktif di lingkungan kampus.
                            </p>
                        </div>
                        <div class="pt-4 border-t border-[#E6E2D8] flex flex-wrap gap-2">
                            <a href="{{ route('faculties.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-semibold text-sm transition-colors">
                                Kelola Fakultas
                            </a>
                            <a href="{{ route('departments.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-[#F4F1EA] hover:bg-[#E6E2D8] text-stone-800 border border-[#E6E2D8] rounded-xl font-semibold text-sm transition-colors">
                                Kelola Jurusan
                            </a>
                        </div>
                    </div>

                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 flex flex-col justify-between gap-5">
                        <div>
                            <h3 class="text-lg font-bold text-stone-900">Pengguna &amp; Akses</h3>
                            <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">
                                Atur akun masuk, peran pengguna (Dosen, Kajur, Mahasiswa), serta penempatan jurusan.
                            </p>
                        </div>
                        <div class="pt-4 border-t border-[#E6E2D8]">
                            <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-semibold text-sm transition-colors">
                                Kelola Pengguna
                            </a>
                        </div>
                    </div>

                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 flex flex-col justify-between gap-5">
                        <div>
                            <h3 class="text-lg font-bold text-stone-900">Repositori Modul</h3>
                            <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">
                                Pantau daftar modul praktikum resmi yang sudah disahkan oleh Ketua Jurusan (Mode Hanya Lihat).
                            </p>
                        </div>
                        <div class="pt-4 border-t border-[#E6E2D8]">
                            <a href="{{ route('modules.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-semibold text-sm transition-colors">
                                Buka Katalog Modul
                            </a>
                        </div>
                    </div>
                </div>

            @elseif (auth()->user()->role == 'kajur')
                {{-- 2. Kajur View (Palet UINSSC 2 Warna Inti: Hijau #065A3C + Emas #BA8A30) --}}
                <div class="rounded-2xl bg-gradient-to-r from-[#03261A] via-[#05452F] to-[#065A3C] border-b-4 border-[#BA8A30] p-6 sm:p-8 text-white">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="px-2.5 py-0.5 text-xs font-semibold bg-[#BA8A30]/20 border border-[#BA8A30]/50 rounded-full text-[#F6E2A8]">
                                    Kepala Jurusan
                                </span>
                                <span class="px-2.5 py-0.5 text-xs font-semibold bg-white/10 border border-white/20 rounded-full text-emerald-50">
                                    {{ auth()->user()->department->name ?? 'Program Studi' }}
                                </span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                                Selamat Datang, {{ auth()->user()->name }}!
                            </h2>
                            <p class="text-emerald-100/90 text-sm sm:text-base mt-1.5 max-w-xl">
                                Kelola kurikulum prodi, periksa pengajuan modul praktikum melalui Halaman Baca Modul, dan tetapkan Master Modul resmi.
                            </p>
                        </div>

                        <div class="shrink-0 flex flex-wrap items-center gap-3">
                            <a href="{{ route('kajur.modules.index', ['tab' => 'waiting']) }}"
                               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-[#BA8A30] hover:bg-[#CA9B3E] text-[#03261A] font-bold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                <span>Periksa Pengajuan</span>
                            </a>
                            <a href="{{ route('kajur.courses.index') }}"
                               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-[#FDFCFA] hover:bg-emerald-50 text-emerald-900 font-bold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#BA8A30]">
                                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Mata Kuliah</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Grid 4 Metrik Statistik Kajur (Palet UINSSC Konsisten) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-stone-600">Menunggu Periksa</p>
                                <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['waiting_reviews_count'] ?? 0 }}</p>
                                <p class="text-xs text-amber-800 font-medium mt-0.5">Perlu persetujuan Kajur</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-stone-600">Master Modul</p>
                            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['approved_modules_count'] ?? 0 }}</p>
                            <p class="text-xs text-emerald-800 font-medium mt-0.5">Disetujui untuk prodi</p>
                        </div>
                    </div>

                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-stone-600">Mata Kuliah</p>
                            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['total_courses'] ?? 0 }}</p>
                            <p class="text-xs text-emerald-800 font-medium mt-0.5">Kurikulum aktif jurusan</p>
                        </div>
                    </div>

                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-stone-600">Sayembara</p>
                            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['active_sayembaras_count'] ?? 0 }}</p>
                            <p class="text-xs text-amber-800 font-medium mt-0.5">Penyusunan sedang buka</p>
                        </div>
                    </div>
                </div>

                {{-- Antrian Pengajuan Modul Perlu Ditinjau (Fokus Utama Kajur) --}}
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <h3 class="text-xl font-bold text-stone-900 tracking-tight">Antrian Pengajuan Modul Perlu Ditinjau</h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                {{ $stats['waiting_reviews_count'] ?? 0 }} Menunggu
                            </span>
                        </div>
                        <a href="{{ route('kajur.modules.index', ['tab' => 'waiting']) }}" class="inline-flex items-center min-h-[44px] px-3 text-sm font-semibold text-emerald-800 hover:text-emerald-900 transition-colors">
                            Lihat Semua Antrian
                        </a>
                    </div>

                    @if (isset($stats['recent_waiting_reviews']) && $stats['recent_waiting_reviews']->isNotEmpty())
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] overflow-hidden divide-y divide-[#E6E2D8]">
                            @foreach ($stats['recent_waiting_reviews'] as $module)
                                @php
                                    $authorName = $module->author?->name ?? 'Dosen Belum Ditentukan';
                                    $courseName = $module->course->name ?? $module->sayembara->course->name ?? 'Mata Kuliah';
                                    $courseCode = $module->course->code ?? $module->sayembara->course->code ?? '-';
                                @endphp
                                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#F4F1EA]/70 transition-colors">
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                Menunggu Persetujuan
                                            </span>
                                            <span class="text-xs font-semibold text-stone-700">
                                                {{ $courseName }} ({{ $courseCode }})
                                            </span>
                                        </div>
                                        <h4 class="text-base font-bold text-stone-900">
                                            {{ $module->title }}
                                        </h4>
                                        <p class="text-xs text-stone-600">
                                            Penyusun: <strong class="text-stone-800">{{ $authorName }}</strong> &bull; Diajukan {{ $module->created_at ? $module->created_at->diffForHumans() : '-' }}
                                        </p>
                                    </div>

                                    <div class="shrink-0">
                                        <a href="{{ route('kajur.modules.review', $module->id) }}"
                                           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                            Periksa Modul
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-8 text-center">
                            <h4 class="text-base font-bold text-stone-900">Semua Pengajuan Telah Ditinjau</h4>
                            <p class="text-sm text-stone-600 mt-1 max-w-md mx-auto">
                                Tidak ada antrian modul yang menunggu persetujuan dari Anda saat ini.
                            </p>
                            <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
                                <a href="{{ route('sayembaras.create') }}"
                                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition-colors">
                                    Buka Sayembara Baru
                                </a>
                                <a href="{{ route('kajur.modules.index', ['tab' => 'approved']) }}"
                                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-[#F4F1EA] hover:bg-[#E6E2D8] text-stone-800 border border-[#E6E2D8] text-sm font-semibold rounded-xl transition-colors">
                                    Lihat Arsip Modul Disetujui
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

            @elseif (auth()->user()->role == 'dosen')
                {{-- 3. Dosen View (Dedicated template) --}}
                @include('dosen.dashboard')

            @elseif (auth()->user()->role == 'mahasiswa')
                {{-- 4. Mahasiswa View Fallback --}}
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-8 text-center">
                    <p class="text-sm text-stone-700">Mengarahkan ke Dasbor Mahasiswa...</p>
                    <a href="{{ route('student.dashboard') }}" class="mt-3 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl">
                        Buka Dasbor Mahasiswa
                    </a>
                </div>
            @else
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 text-stone-900">
                    <h2 class="text-lg font-bold">Selamat Datang, {{ auth()->user()->name }}!</h2>
                    <p class="mt-1 text-sm text-stone-600">
                        Anda telah berhasil masuk ke dalam sistem repositori modul.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
