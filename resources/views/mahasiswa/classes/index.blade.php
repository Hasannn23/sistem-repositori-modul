<x-app-layout title="Kelas Saya">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                        Ruang Mahasiswa
                    </span>
                    <span class="text-xs text-stone-600 font-medium">
                        Daftar Kelas &amp; Akses Modul Praktikum
                    </span>
                </div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                    Kelas Saya
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Gabung ke ruang kelas baru menggunakan kode gabung kelas dosen dan buka modul praktikum Anda.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300 shadow-xs">
                    {{ $joinedClasses->count() }} Kelas Terdaftar
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F4F1EA] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Flash Notification Alerts --}}
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-300 rounded-2xl text-emerald-900 flex items-start gap-3 shadow-xs">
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
                <div class="p-4 bg-rose-50 border border-rose-300 rounded-2xl text-rose-900 flex items-start gap-3 shadow-xs">
                    <div class="p-1.5 bg-rose-600 text-white rounded-lg shrink-0 mt-0.5">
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

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-300 rounded-2xl text-rose-900 flex items-start gap-3 shadow-xs">
                    <div class="p-1.5 bg-rose-600 text-white rounded-lg shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-rose-950">Periksa Kembali Masukan Anda</p>
                        <ul class="list-disc list-inside text-sm mt-1 text-rose-800 space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- 1. Form Gabung Kelas Baru --}}
            <div id="gabung-kelas-section" class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-8 shadow-xs">
                <div class="max-w-3xl">
                    <div class="flex items-center gap-3.5 mb-2">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center font-bold shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-stone-900">Gabung ke Ruang Kelas Praktikum</h2>
                            <p class="text-sm text-stone-600">Masukkan kode gabung kelas unik yang diberikan oleh Dosen Pengampu Anda.</p>
                        </div>
                    </div>

                    <form action="{{ route('student.join') }}" method="POST" class="mt-6">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="flex-1 relative">
                                <label for="referral_code" class="sr-only">Kode Gabung Kelas</label>
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-600">
                                    <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                                <input
                                    type="text"
                                    name="referral_code"
                                    id="referral_code"
                                    value="{{ old('referral_code') }}"
                                    placeholder="Masukkan Kode Gabung Kelas (Contoh: AB12CD)"
                                    required
                                    class="w-full min-h-[44px] pl-11 pr-4 py-3 bg-[#FDFCFA] border border-[#D8D2C5] rounded-xl uppercase font-mono tracking-wide text-stone-900 placeholder:text-stone-600 focus-visible:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 text-sm shadow-xs transition"
                                >
                            </div>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] gap-2 px-6 py-3 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-bold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2 shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Gabung Kelas Sekarang</span>
                            </button>
                        </div>
                        <p class="mt-2.5 text-xs text-stone-600">
                            Kode gabung kelas terdiri dari 6 karakter acak dan hanya berlaku untuk ruang kelas pada jurusan / program studi Anda.
                        </p>
                    </form>
                </div>
            </div>

            {{-- 2. Daftar Kelas yang Diikuti + Pencarian --}}
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-xl font-bold text-stone-900 tracking-tight">Kelas Praktikum Saya</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            {{ $joinedClasses->count() }} Kelas
                        </span>
                    </div>

                    <form method="GET" action="{{ route('student.classes.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-72">
                            <label for="student-classes-search" class="sr-only">Cari kelas, mata kuliah, atau dosen</label>
                            <input
                                id="student-classes-search"
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Cari kelas, mata kuliah, dosen..."
                                class="w-full min-h-[44px] pl-9 pr-3 py-2 bg-[#FDFCFA] border border-[#D8D2C5] rounded-xl text-sm text-stone-900 placeholder:text-stone-600 focus-visible:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700"
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                            Cari
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('student.classes.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 bg-[#FDFCFA] hover:bg-[#E6E2D8] text-stone-700 border border-[#E6E2D8] text-xs font-semibold rounded-xl transition-colors">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                @if ($joinedClasses->isEmpty())
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-10 text-center max-w-lg mx-auto">
                        <h3 class="text-lg font-bold text-stone-900">
                            {{ $search !== '' ? 'Kelas Tidak Ditemukan' : 'Belum Ada Kelas yang Diikuti' }}
                        </h3>
                        <p class="text-sm text-stone-600 mt-1 max-w-xs mx-auto">
                            @if ($search !== '')
                                Tidak ada kelas yang cocok dengan kata kunci "{{ $search }}".
                            @else
                                Anda belum terdaftar di kelas praktikum manapun. Minta kode gabung kelas kepada dosen pengampu Anda dan masukkan di formulir atas.
                            @endif
                        </p>
                        @if ($search !== '')
                            <div class="mt-4">
                                <a href="{{ route('student.classes.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition-colors">
                                    Tampilkan Semua Kelas
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($joinedClasses as $class)
                            @php
                                $dosenName = $class->dosen?->name ?? 'Dosen Belum Ditentukan';
                                $hasMaster = $class->course && $class->course->masterModule;
                            @endphp
                            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-400 p-6 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="inline-flex items-center gap-1 font-mono text-xs font-semibold px-2.5 py-1 rounded-lg bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                            <svg class="w-3 h-3 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                            {{ $class->referral_code }}
                                        </span>

                                        @if ($hasMaster)
                                            <span class="inline-flex items-center text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                Materi Tersedia
                                            </span>
                                        @else
                                            <span class="inline-flex items-center text-xs font-medium px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-900 border border-amber-200">
                                                Modul Disusun
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="text-lg font-bold text-stone-900 group-hover:text-emerald-700 transition-colors line-clamp-2 leading-snug">
                                        {{ $class->course->name ?? $class->name }}
                                    </h3>
                                    <div class="flex items-center gap-2 mt-1 mb-4 text-xs text-stone-600">
                                        <span class="font-medium text-stone-700">{{ $class->name }}</span>
                                        @if ($class->course)
                                            <span>&bull;</span>
                                            <span>{{ $class->course->code }}</span>
                                            <span>&bull;</span>
                                            <span class="font-semibold text-emerald-800">{{ $class->course->credit_hours ?? 0 }} SKS</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-3 py-3 border-t border-[#E6E2D8]">
                                        <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 border border-emerald-200">
                                            @php
                                                $parts = explode(' ', trim($dosenName));
                                                $initials = '';
                                                foreach (array_slice($parts, 0, 2) as $p) {
                                                    $initials .= strtoupper(substr($p, 0, 1));
                                                }
                                            @endphp
                                            {{ $initials ?: 'DS' }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-semibold text-stone-600">Dosen Pengampu</p>
                                            <p class="text-sm font-semibold text-stone-800 truncate" title="{{ $dosenName }}">
                                                {{ $dosenName }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-4 border-t border-[#E6E2D8]">
                                    <a
                                        href="{{ route('student.class.show', $class) }}"
                                        title="Lihat Modul"
                                        aria-label="Lihat Modul"
                                        class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-2.5 text-sm font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-700 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2"
                                    >
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span>{{ $hasMaster ? 'Buka Modul / Detail Kelas' : 'Masuk Kelas' }}</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
