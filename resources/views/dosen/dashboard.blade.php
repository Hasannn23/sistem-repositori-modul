{{-- 1. Hero / Profil Dosen Header Card (Palet UINSSC: Hijau #065A3C + Emas #BA8A30) --}}
<div class="rounded-2xl bg-gradient-to-r from-[#03261A] via-[#05452F] to-[#065A3C] border-b-4 border-[#BA8A30] p-6 sm:p-8 text-white">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-[#BA8A30]/20 border border-[#BA8A30]/50 rounded-full text-[#F6E2A8]">
                    Dosen Pengampu
                </span>
                @if (auth()->user()->nidn)
                    <span class="px-2.5 py-0.5 text-xs font-semibold bg-white/10 border border-white/20 rounded-full text-emerald-50">
                        NIDN: {{ auth()->user()->nidn }}
                    </span>
                @endif
                <span class="px-2.5 py-0.5 text-xs font-medium bg-white/10 border border-white/20 rounded-full text-emerald-100/90">
                    Jurusan: {{ auth()->user()->department->name ?? 'Belum Ditentukan' }}
                </span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Selamat Datang, {{ auth()->user()->name }}!
            </h2>
            <p class="text-emerald-100/90 text-sm sm:text-base mt-1.5 max-w-xl">
                Kelola ruang kelas praktikum, bagikan kode gabung kelas ke mahasiswa, serta susun modul online melalui Sayembara Prodi.
            </p>
        </div>

        <div class="shrink-0 flex flex-wrap items-center gap-3">
            <a href="{{ route('classes.index') }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-[#FDFCFA] hover:bg-emerald-50 text-emerald-900 font-bold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#BA8A30]">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Kelola Kelas</span>
            </a>
            <a href="{{ route('sayembaras.index') }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-[#BA8A30] hover:bg-[#CA9B3E] text-[#03261A] font-bold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Sayembara Modul</span>
            </a>
        </div>
    </div>
</div>

{{-- 2. Grid 4 Metrik Statistik Dosen (Palet UINSSC Konsisten) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-stone-600">Kelas Diampu</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['total_classes'] ?? 0 }}</p>
            <p class="text-xs text-emerald-800 font-medium mt-0.5">Ruang kelas aktif</p>
        </div>
    </div>

    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-stone-600">Mahasiswa</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['total_students'] ?? 0 }}</p>
            <p class="text-xs text-emerald-800 font-medium mt-0.5">Total praktikan terdaftar</p>
        </div>
    </div>

    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 sm:p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-stone-600">Modul Disusun</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['total_modules'] ?? 0 }}</p>
            <p class="text-xs text-amber-800 font-medium mt-0.5">{{ $stats['draft_modules_count'] ?? 0 }} draf &bull; {{ $stats['approved_modules_count'] ?? 0 }} disetujui</p>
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
            <p class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-0.5">{{ $stats['open_sayembaras_count'] ?? 0 }}</p>
            <p class="text-xs text-amber-800 font-medium mt-0.5">Terbuka di prodi</p>
        </div>
    </div>
</div>

{{-- 3. Sayembara Penyusunan Modul Terbuka --}}
@if (isset($openSayembaras) && $openSayembaras->isNotEmpty())
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h3 class="text-xl font-bold text-stone-900 tracking-tight">Sayembara Penyusunan Modul Terbuka</h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">
                    {{ $openSayembaras->count() }} Terbuka
                </span>
            </div>
            <a href="{{ route('sayembaras.index') }}" class="inline-flex items-center min-h-[44px] px-3 text-sm font-semibold text-emerald-800 hover:text-emerald-900 transition-colors">
                Lihat Semua Sayembara
            </a>
        </div>

        <div class="space-y-4">
            @foreach ($openSayembaras as $sayembara)
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 transition-colors">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                    Sayembara Terbuka
                                </span>
                                <span class="text-xs font-medium text-stone-600">
                                    Batas waktu: <strong class="text-stone-900">{{ $sayembara->end_date ? $sayembara->end_date->format('d M Y') : 'Selesai' }}</strong>
                                </span>
                            </div>

                            <h4 class="text-lg sm:text-xl font-bold text-stone-900 leading-snug">
                                {{ $sayembara->title }}
                            </h4>

                            <p class="text-sm font-semibold text-emerald-800">
                                {{ $sayembara->course->name ?? 'Mata Kuliah' }} ({{ $sayembara->course->code ?? '-' }}) &bull; {{ $sayembara->course->credit_hours ?? 0 }} SKS
                            </p>

                            <p class="text-sm text-stone-600 line-clamp-2 max-w-2xl leading-relaxed">
                                {{ $sayembara->description }}
                            </p>

                            <div class="pt-1">
                                <x-sayembara-participants :sayembara="$sayembara" variant="dosen" />
                            </div>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('sayembaras.show', $sayembara) }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                Ikuti &amp; Susun Modul
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- 4. Modul yang Sedang Disusun (Draf / Revisi) --}}
@if (isset($stats['draft_modules']) && $stats['draft_modules']->isNotEmpty())
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-xl font-bold text-stone-900 tracking-tight">Modul yang Sedang Disusun</h3>
        </div>

        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] overflow-hidden divide-y divide-[#E6E2D8]">
            @foreach ($stats['draft_modules'] as $module)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#F4F1EA]/70 transition-colors">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($module->status === 'revision')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-800 border border-rose-200">
                                    Perlu Revisi
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                    Belum Diajukan
                                </span>
                            @endif
                            <span class="text-xs font-medium text-stone-600">
                                {{ $module->course->name ?? $module->sayembara->course->name ?? 'Mata Kuliah' }}
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-stone-900">
                            {{ $module->title }}
                        </h4>
                        @if ($module->status === 'revision' && $module->revision_note)
                            <p class="text-xs text-rose-800 bg-rose-50/70 border border-rose-200 rounded-lg px-3 py-1.5 mt-1">
                                <strong>Catatan Kajur:</strong> {{ $module->revision_note }}
                            </p>
                        @endif
                    </div>

                    <div class="shrink-0">
                        <a href="{{ route('dosen.modules.builder', $module->id) }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                            Lanjut Ubah Modul
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- 5. Kelas Praktikum Terbaru Dosen --}}
@if (isset($stats['recent_classes']) && $stats['recent_classes']->isNotEmpty())
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-xl font-bold text-stone-900 tracking-tight">Ruang Kelas Praktikum Terbaru</h3>
            <a href="{{ route('classes.index') }}" class="inline-flex items-center min-h-[44px] px-3 text-sm font-semibold text-emerald-800 hover:text-emerald-900 transition-colors">
                Kelola Semua Kelas
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($stats['recent_classes'] as $class)
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 flex flex-col justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded-md bg-[#F4F1EA] text-stone-800 border border-[#E6E2D8]">
                                {{ $class->referral_code }}
                            </span>
                            <span class="text-xs font-semibold text-stone-600">
                                {{ $class->students_count ?? 0 }} Mahasiswa
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-stone-900 line-clamp-2">
                            {{ $class->course->name ?? $class->name }}
                        </h4>
                        <p class="text-xs text-stone-600">{{ $class->name }}</p>
                    </div>

                    <div class="pt-3 border-t border-[#E6E2D8] flex items-center justify-between gap-2">
                        @if ($class->course?->masterModule)
                            <a href="{{ route('modules.lms', $class->course->masterModule->id) }}"
                               class="inline-flex items-center justify-center w-full min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition-colors">
                                Buka Modul
                            </a>
                        @else
                            <a href="{{ route('classes.index') }}"
                               class="inline-flex items-center justify-center w-full min-h-[44px] px-4 py-2 bg-[#F4F1EA] hover:bg-[#E6E2D8] text-stone-800 border border-[#E6E2D8] text-sm font-semibold rounded-xl transition-colors">
                                Lihat Ruang Kelas
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
