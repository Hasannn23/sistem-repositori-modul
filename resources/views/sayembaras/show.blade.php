<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('sayembaras.index') }}"
                   aria-label="Kembali ke Daftar Sayembara"
                   title="Kembali ke Daftar Sayembara"
                   class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-stone-900 rounded-xl hover:bg-[#F4F1EA] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $sayembara->status === 'open' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]' }}">
                            {{ $sayembara->status === 'open' ? 'Sayembara Terbuka' : 'Sayembara Ditutup' }}
                        </span>
                        <span class="text-xs font-medium text-stone-600">
                            Jurusan: {{ $sayembara->department->name ?? '-' }}
                        </span>
                    </div>
                    <h1 class="font-bold text-2xl text-stone-900 tracking-tight mt-1">
                        {{ $sayembara->title }}
                    </h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($sayembara->brochure_path)
                    <a href="{{ route('sayembaras.brochure', $sayembara) }}" target="_blank"
                       class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 bg-[#FDFCFA] border border-[#D8D2C5] hover:bg-[#F4F1EA] text-stone-700 font-semibold text-xs sm:text-sm rounded-xl shadow-2xs transition-colors">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Unduh Panduan Modul</span>
                    </a>
                @endif

                @if (auth()->user()->role === 'kajur' && $sayembara->status === 'open')
                    <form method="POST" action="{{ route('sayembaras.close', $sayembara) }}" onsubmit="return confirm('Tutup sayembara ini? Dosen tidak dapat lagi mengajukan modul.');">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-[#F4F1EA] hover:bg-rose-50 text-stone-700 hover:text-rose-700 font-semibold text-xs sm:text-sm rounded-xl transition-colors border border-[#D8D2C5] hover:border-rose-300">
                            Tutup Sayembara
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Ringkasan Mata Kuliah & Periode --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 shadow-xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs text-stone-600 font-semibold block">Mata Kuliah</span>
                        <h2 class="font-bold text-stone-900 text-base">{{ $sayembara->course->name ?? '-' }}</h2>
                        <span class="text-xs text-emerald-700 font-semibold">{{ $sayembara->course->code ?? '-' }} &bull; {{ $sayembara->course->credit_hours ?? 0 }} SKS</span>
                    </div>
                </div>

                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 shadow-xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs text-stone-600 font-semibold block">Jadwal Pengajuan</span>
                        <h2 class="font-bold text-stone-900 text-sm">
                            {{ $sayembara->start_date ? $sayembara->start_date->format('d M Y') : '-' }} s/d {{ $sayembara->end_date ? $sayembara->end_date->format('d M Y') : '-' }}
                        </h2>
                        <span class="text-xs {{ $sayembara->status === 'open' ? 'text-emerald-700 font-semibold' : ($sayembara->isExpired() && ! $sayembara->hasMasterModule() ? 'text-rose-700 font-semibold' : 'text-stone-600') }}">
                            @if ($sayembara->status === 'open')
                                Sedang Berlangsung
                            @elseif ($sayembara->isExpired() && ! $sayembara->hasMasterModule())
                                Batas Waktu Berakhir (Ditutup Otomatis)
                            @else
                                Selesai
                            @endif
                        </span>
                    </div>
                </div>

                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 shadow-xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="text-xs text-stone-600 font-semibold block">Partisipasi Dosen</span>
                        <div class="mt-1">
                            <x-sayembara-participants :sayembara="$sayembara" :variant="auth()->user()->role === 'kajur' ? 'kajur' : 'dosen'" />
                        </div>
                        <span class="text-xs text-stone-600 block mt-1">
                            Total: <strong>{{ $totalSubmittedModulesCount }} modul</strong> diajukan
                        </span>
                    </div>
                </div>
            </div>

            {{-- Panduan Pembuatan Modul (Teks dan/atau Dokumen RPS) --}}
            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 shadow-xs space-y-4">
                <h2 class="font-bold text-base text-stone-900">Panduan Pembuatan Modul (Rancangan Studi &amp; Poin Materi)</h2>

                @if (filled($sayembara->description))
                    <p class="text-sm text-stone-700 whitespace-pre-line leading-relaxed">
                        {{ $sayembara->description }}
                    </p>
                @endif

                @if ($sayembara->brochure_path)
                    <div class="p-4 rounded-xl bg-[#F4F1EA] border border-[#E6E2D8] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-stone-900">Dokumen Panduan Pembuatan Modul Terlampir</p>
                                <p class="text-xs text-stone-600">Gunakan berkas rancangan studi ini sebagai acuan penyusunan pertemuan dan materi praktikum.</p>
                            </div>
                        </div>
                        <a href="{{ route('sayembaras.brochure', $sayembara) }}" target="_blank"
                           class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl transition-colors shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Unduh / Lihat Panduan</span>
                        </a>
                    </div>
                @elseif (! filled($sayembara->description))
                    <p class="text-sm text-stone-600 italic">
                        Belum ada rincian panduan tertulis. Susun materi sesuai standar mata kuliah program studi.
                    </p>
                @endif
            </div>

            {{-- Form Ikuti Sayembara khusus Dosen (Judul Modul Otomatis dari Mata Kuliah) --}}
            @if (auth()->user()->role === 'dosen' && $sayembara->status === 'open')
                <div x-data="{ openForm: false }" class="bg-[#FDFCFA] rounded-2xl border border-emerald-200 shadow-xs overflow-hidden">
                    <div class="p-6 bg-emerald-50/50 border-b border-emerald-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="font-bold text-lg text-emerald-950">Ikuti Sayembara: Mulai Susun Modul</h2>
                            <p class="text-xs text-emerald-800 mt-0.5">
                                Judul modul otomatis mengikuti mata kuliah <strong>{{ $sayembara->course->name ?? $sayembara->title }}</strong>. Anda langsung masuk ke Ruang Kerja Editor Modul.
                            </p>
                        </div>
                        <button type="button" @click="openForm = ! openForm"
                                class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors shrink-0">
                            <span x-text="openForm ? 'Tutup Formulir' : '+ Ikuti Sayembara'"></span>
                        </button>
                    </div>

                    <div x-show="openForm" x-transition class="p-6 space-y-4">
                        <form method="POST" action="{{ route('sayembaras.participate', $sayembara) }}" class="space-y-4">
                            @csrf

                            <div class="p-4 rounded-xl bg-[#F4F1EA] border border-[#E6E2D8]">
                                <span class="block text-xs font-semibold text-stone-600">Mata Kuliah &amp; Nama Modul Otomatis</span>
                                <p class="text-sm font-bold text-stone-900 mt-1">
                                    Modul Praktikum {{ $sayembara->course->name ?? $sayembara->title }}
                                </p>
                                <p class="text-xs text-stone-600 mt-0.5">
                                    Nama modul disamakan otomatis dengan mata kuliah sayembara agar katalog resmi tetap seragam.
                                </p>
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-semibold text-stone-800 mb-1.5">
                                    Catatan Singkat Pendekatan Materi (Opsional)
                                </label>
                                <textarea name="description" id="description" rows="3"
                                          placeholder="Ringkasan singkat pendekatan praktikum atau studi kasus yang akan Anda susun..."
                                          class="w-full text-sm rounded-xl border-[#D8D2C5] py-2.5 px-3.5 focus:border-emerald-700 focus:ring-emerald-700 placeholder:text-stone-600"></textarea>
                            </div>

                            @if ($myClasses->isNotEmpty())
                                <div>
                                    <label for="course_class_id" class="block text-sm font-semibold text-stone-800 mb-1.5">
                                        Pautkan ke Ruang Kelas Anda (Opsional)
                                    </label>
                                    <select name="course_class_id" id="course_class_id"
                                            class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] py-2.5 px-3.5 focus:border-emerald-700 focus:ring-emerald-700 text-stone-800">
                                        <option value="">Tidak Dipautkan ke Kelas Tertentu</option>
                                        @foreach ($myClasses as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }} ({{ $class->referral_code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div>
                                <button type="submit"
                                        class="inline-flex items-center justify-center min-h-[44px] gap-2 px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-sm transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    <span>Mulai Susun Modul</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Daftar Usulan Modul (Tersaring Sesuai Hak Akses Peran) --}}
            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E6E2D8] flex items-center justify-between">
                    <div>
                        @if (auth()->user()->role === 'dosen')
                            <h2 class="font-bold text-base text-stone-900">Modul Anda pada Sayembara Ini ({{ $visibleModules->count() }})</h2>
                            <p class="text-xs text-stone-600">Hanya draf atau pengajuan milik Anda serta Master Modul resmi pemenang (jika telah ditetapkan) yang ditampilkan di sini.</p>
                        @elseif (auth()->user()->role === 'super_admin')
                            <h2 class="font-bold text-base text-stone-900">Modul Resmi Terpilih ({{ $visibleModules->count() }})</h2>
                            <p class="text-xs text-stone-600">Menampilkan modul resmi yang telah disahkan Kepala Jurusan (Mode Hanya Lihat).</p>
                        @else
                            <h2 class="font-bold text-base text-stone-900">Daftar Usulan Modul Diajukan ({{ $visibleModules->count() }})</h2>
                            <p class="text-xs text-stone-600">Usulan modul yang telah diajukan oleh para dosen untuk dievaluasi oleh Kepala Jurusan.</p>
                        @endif
                    </div>
                </div>

                @if ($visibleModules->isEmpty())
                    <div class="p-8 text-center text-sm text-stone-600">
                        @if (auth()->user()->role === 'dosen')
                            Anda belum menyusun atau mengajukan modul pada sayembara ini.
                        @elseif (auth()->user()->role === 'super_admin')
                            Belum ada modul resmi yang disahkan pada sayembara ini.
                        @else
                            Belum ada modul yang diajukan oleh dosen untuk sayembara ini.
                        @endif
                    </div>
                @else
                    <div class="divide-y divide-[#E6E2D8]">
                        @foreach ($visibleModules as $mod)
                            @php
                                $isModOwner = auth()->user()->role === 'dosen'
                                    && (auth()->id() === $mod->author_id || ($mod->courseClass && $mod->courseClass->dosen_id === auth()->id()));
                                $canSeeRevisionNote = $isModOwner || auth()->user()->role === 'kajur';
                                $canOpenMod = $mod->status === 'approved'
                                    || $isModOwner
                                    || (auth()->user()->role === 'kajur' && $mod->status !== 'draft');
                            @endphp
                            <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4 {{ $mod->is_master ? 'bg-amber-50/40 border-l-4 border-[#BA8A30]' : '' }}">
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($mod->is_master)
                                            <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full text-xs font-extrabold bg-[#BA8A30] text-[#03261A] shadow-2xs">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                                MASTER MODUL RESMI
                                            </span>
                                        @elseif ($mod->status === 'revision')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                Revisi
                                            </span>
                                        @elseif ($mod->status === 'approved')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                Disetujui
                                            </span>
                                        @elseif ($mod->status === 'waiting_review')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                Menunggu Review
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                                {{ ucfirst($mod->status) }}
                                            </span>
                                        @endif
                                        <span class="text-xs text-stone-600 font-semibold bg-[#F4F1EA] px-2.5 py-0.5 rounded-full border border-[#E6E2D8]">
                                            {{ $mod->meetings->count() }} Pertemuan
                                        </span>
                                    </div>

                                    <h3 class="font-bold text-stone-900 text-base">
                                        {{ $mod->authorUser?->name ?? 'Dosen Penyusun' }}
                                        @if ($mod->authorUser?->nidn)
                                            <span class="text-xs font-mono font-medium text-stone-600">(NIDN: {{ $mod->authorUser->nidn }})</span>
                                        @endif
                                    </h3>

                                    <p class="text-xs sm:text-sm text-stone-700 font-medium">
                                        {{ $mod->title }}
                                    </p>

                                    @if ($canSeeRevisionNote && $mod->status === 'revision' && ($mod->revision_note || $mod->kajur_notes))
                                        <div class="bg-rose-50 border-l-4 border-rose-500 p-4 text-rose-800 rounded-r-xl my-2 text-sm shadow-2xs">
                                            <div class="flex items-center gap-1.5 font-bold mb-1 text-rose-900">
                                                <svg class="w-4 h-4 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                                <span>Catatan Revisi dari Kajur:</span>
                                            </div>
                                            <p class="text-xs sm:text-sm text-rose-800 leading-relaxed pl-5 whitespace-pre-line">
                                                {{ $mod->revision_note ?? $mod->kajur_notes }}
                                            </p>
                                        </div>
                                    @endif

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-stone-600">
                                        <span>Diunggah: {{ $mod->created_at->format('d M Y, H:i') }}</span>
                                        @if (filled($mod->description))
                                            <span>&bull; {{ Str::limit($mod->description, 90) }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    @if ($canOpenMod)
                                        <a href="{{ route('modules.lms', $mod) }}"
                                           class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold text-xs rounded-xl border border-emerald-200 transition-colors">
                                            Buka Modul
                                        </a>
                                    @endif

                                    {{-- Editor Modul khusus Dosen penyusun sesuai route role:dosen --}}
                                    @if ($isModOwner)
                                        @if (in_array($mod->status, ['draft', 'revision']) && !$mod->is_master && $sayembara->status === 'open')
                                            <a href="{{ route('dosen.modules.builder', $mod) }}"
                                               class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                <span>{{ $mod->status === 'revision' ? 'Lanjut Edit Modul' : 'Editor Modul' }}</span>
                                            </a>
                                        @endif
                                    @endif

                                    @if (auth()->user()->role === 'kajur' && $mod->status !== 'draft')
                                        <a href="{{ route('kajur.modules.review', $mod->id) }}"
                                           class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 border border-emerald-700 text-emerald-800 hover:bg-emerald-50 active:bg-emerald-100 font-semibold text-xs rounded-xl transition-colors shadow-2xs">
                                            <span>Periksa Modul</span>
                                        </a>
                                    @endif

                                    @if ($canOpenMod && $mod->storage_type === 'link')
                                        <a href="{{ $mod->file_path }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 bg-[#F4F1EA] hover:bg-[#E6E2D8] text-stone-700 font-medium text-xs rounded-xl border border-[#D8D2C5] transition-colors">
                                            Link Asli
                                        </a>
                                    @elseif ($canOpenMod && $mod->file_path)
                                        <a href="{{ route('modules.show', $mod->id) }}" target="_blank"
                                           class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 bg-[#F4F1EA] hover:bg-[#E6E2D8] text-stone-700 font-medium text-xs rounded-xl border border-[#D8D2C5] transition-colors">
                                            PDF
                                        </a>
                                    @endif

                                    @if (auth()->user()->role === 'kajur')
                                        @if ($mod->is_master)
                                            <span class="inline-flex items-center min-h-[44px] text-xs font-bold text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200 gap-1">
                                                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Telah Menjadi Master
                                            </span>
                                        @elseif ($sayembara->canApproveMaster() && $mod->status === 'waiting_review')
                                            <form method="POST" action="{{ route('sayembaras.approve-master', [$sayembara, $mod]) }}"
                                                  onsubmit="return confirm('Tetapkan modul ini sebagai MASTER MODUL? Modul ini akan otomatis terpasang di semua kelas mata kuliah ini.');">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-bold text-xs rounded-xl shadow-xs transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <span>ACC Sebagai Master Modul</span>
                                                </button>
                                            </form>
                                        @elseif ($sayembara->status === 'open')
                                            <span class="inline-flex items-center min-h-[44px] text-xs font-semibold text-stone-600 bg-[#F4F1EA] px-3 py-1.5 rounded-xl border border-[#E6E2D8]">
                                                Belum Diajukan Dosen
                                            </span>
                                        @else
                                            <span class="inline-flex items-center min-h-[44px] text-xs font-semibold text-stone-600 bg-[#F4F1EA] px-3 py-1.5 rounded-xl border border-[#E6E2D8] gap-1">
                                                <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                                Sayembara Ditutup
                                            </span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
