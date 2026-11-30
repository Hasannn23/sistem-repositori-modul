<x-app-layout title="Dasbor Mahasiswa">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                    Dasbor Mahasiswa
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Ringkasan aktivitas belajar dan akses modul praktikum pada kelas yang Anda ikuti.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-900 border border-emerald-200">
                    Mahasiswa Aktif
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F4F1EA] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div role="status" class="p-4 bg-emerald-50 border border-emerald-300 rounded-2xl text-emerald-900 flex items-start gap-3">
                    <div class="p-1.5 bg-emerald-700 text-white rounded-lg shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-emerald-950">Berhasil</p>
                        <p class="text-sm mt-0.5 text-emerald-800">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="p-4 bg-rose-50 border border-rose-300 rounded-2xl text-rose-900 flex items-start gap-3">
                    <div class="p-1.5 bg-rose-700 text-white rounded-lg shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-rose-950">Peringatan</p>
                        <p class="text-sm mt-0.5 text-rose-800">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            {{-- Hero Sambutan Mahasiswa --}}
            <div class="rounded-2xl bg-gradient-to-r from-[#03261A] via-[#05452F] to-[#065A3C] border-b-4 border-[#BA8A30] p-6 sm:p-8 text-white">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="px-2.5 py-0.5 text-xs font-bold bg-[#BA8A30]/20 border border-[#BA8A30]/50 rounded-full text-[#F6E2A8]">
                                Mahasiswa
                            </span>
                            <span class="px-2.5 py-0.5 text-xs font-semibold bg-white/10 border border-white/20 rounded-full text-emerald-50">
                                NIM: {{ auth()->user()->nim ?? '-' }}
                            </span>
                            @if (auth()->user()->department)
                                <span class="px-2.5 py-0.5 text-xs font-medium bg-white/10 border border-white/20 rounded-full text-emerald-50">
                                    {{ auth()->user()->department->name }}
                                </span>
                            @endif
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                            Selamat Datang, {{ auth()->user()->name }}!
                        </h2>
                        <p class="text-emerald-50/90 text-sm sm:text-base mt-1.5 max-w-xl">
                            Gabung ke ruang kelas menggunakan kode dari dosen pengampu untuk membuka modul praktikum resmi dan materi mingguan Anda.
                        </p>
                    </div>

                    <div class="shrink-0 flex flex-wrap items-center gap-3">
                        <a href="{{ route('student.classes.index') }}"
                           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-[#FDFCFA] hover:bg-emerald-50 text-emerald-900 font-semibold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#BA8A30]">
                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>Kelas Saya</span>
                        </a>
                        <a href="{{ route('student.classes.index') }}#gabung-kelas-section"
                           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-[#BA8A30] hover:bg-[#CA9B3E] text-[#03261A] font-bold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Gabung Kelas</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Statistik Mahasiswa --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-stone-600">Kelas Diikuti</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $totalClasses }}</p>
                        <p class="text-xs text-emerald-800 font-medium mt-0.5">Kelas praktikum aktif</p>
                    </div>
                </div>

                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-stone-600">Modul Resmi</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $totalActiveModules }}</p>
                        <p class="text-xs text-amber-800 font-medium mt-0.5">Master Modul siap belajar</p>
                    </div>
                </div>

                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-stone-600">Total Pertemuan</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $totalMeetings }}</p>
                        <p class="text-xs text-emerald-800 font-medium mt-0.5">Pertemuan siap dipelajari</p>
                    </div>
                </div>

                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-stone-600">Beban SKS</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $totalCredits }} <span class="text-base font-semibold text-stone-600">SKS</span></p>
                        <p class="text-xs text-amber-800 font-medium mt-0.5">Total SKS kelas terdaftar</p>
                    </div>
                </div>
            </div>

            {{-- Kelas Diikuti / Panduan Memulai --}}
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-bold text-stone-900 tracking-tight">Lanjutkan Belajar</h2>
                    <a href="{{ route('student.classes.index') }}" class="inline-flex items-center min-h-[44px] px-3 text-sm font-semibold text-emerald-800 hover:text-emerald-900 transition-colors rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        Kelola Semua Kelas
                    </a>
                </div>

                @if ($recentClasses->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($recentClasses as $class)
                            @php
                                $masterModule = $class->course?->masterModule;
                                $dosenName = $class->dosen?->name ?? 'Dosen Pengampu';
                            @endphp
                            <article class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 transition-colors flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="font-mono text-xs font-semibold px-2.5 py-0.5 rounded-lg bg-[#F4F1EA] text-stone-800 border border-[#E6E2D8]">
                                            {{ $class->course->code ?? $class->referral_code }}
                                        </span>
                                        @if ($masterModule)
                                            <span class="inline-flex items-center text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                {{ $masterModule->meetings_count ?? 0 }} Pertemuan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center text-xs font-medium px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-900 border border-amber-200">
                                                Modul Disusun
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="text-base font-bold text-stone-900 line-clamp-2">
                                        {{ $class->course->name ?? $class->name }}
                                    </h3>
                                    <p class="text-xs text-stone-600 mt-1">
                                        {{ $class->name }} &bull; {{ $dosenName }}
                                    </p>
                                </div>

                                <div class="mt-5 pt-4 border-t border-[#E6E2D8]">
                                    @if ($masterModule)
                                        <a href="{{ route('modules.lms', $masterModule->id) }}"
                                           class="inline-flex items-center justify-center w-full min-h-[44px] gap-2 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                            <span>Buka Modul</span>
                                        </a>
                                    @else
                                        <a href="{{ route('student.class.show', $class) }}"
                                           class="inline-flex items-center justify-center w-full min-h-[44px] px-4 py-2 bg-[#F4F1EA] hover:bg-[#E6E2D8] text-stone-800 text-sm font-semibold rounded-xl border border-[#E6E2D8] transition-colors">
                                            Detail Kelas
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="max-w-xl">
                            <h3 class="text-lg font-bold text-stone-900">Belum Terdaftar di Ruang Kelas</h3>
                            <p class="text-sm text-stone-600 mt-1 leading-relaxed">
                                Modul praktikum hanya dapat dibuka setelah Anda terdaftar pada kelas mata kuliah. Minta kode gabung kelas (6 karakter) kepada dosen pengampu Anda, lalu masukkan pada menu <strong>Kelas Saya</strong>.
                            </p>
                        </div>
                        <a href="{{ route('student.classes.index') }}#gabung-kelas-section"
                           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition-colors shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Gabung Kelas Sekarang</span>
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
