<x-app-layout title="Review Modul Praktikum">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 min-h-[44px] py-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        <span>Dasbor</span>
                    </a>
                    <span class="text-xs text-stone-600">/</span>
                    <span class="text-xs text-stone-600 font-medium">Review Pengajuan Modul</span>
                </div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                    Review &amp; Persetujuan Modul Praktikum
                </h1>
                <p class="text-sm text-stone-600 mt-1">
                    Kelola dan periksa modul praktikum yang diajukan oleh dosen di lingkungan <span class="font-semibold text-stone-800">{{ auth()->user()->department->name ?? 'Jurusan Anda' }}</span>.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-4 py-2 bg-amber-50 border border-amber-200 text-amber-900 font-semibold text-sm rounded-xl">
                    <span>{{ $waitingCount }} Modul Menunggu Persetujuan</span>
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{
        selectedModuleTitle: '',
        rejectActionUrl: '',
        openRejectModal(title, actionUrl) {
            this.selectedModuleTitle = title;
            this.rejectActionUrl = actionUrl;
            $dispatch('open-modal', 'reject-module-modal');
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Notifications --}}
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3 shadow-xs">
                    <div class="p-1 bg-emerald-100 text-emerald-700 rounded-lg shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-emerald-900">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 flex items-start gap-3 shadow-xs">
                    <div class="p-1 bg-rose-100 text-rose-700 rounded-lg shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-rose-900">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs">
                    <p class="text-sm font-semibold mb-1">Terdapat kesalahan pada input Anda:</p>
                    <ul class="list-disc list-inside text-xs text-rose-800 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tab Switcher & Search Bar --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="inline-flex flex-wrap items-center gap-1.5 p-1 bg-[#FDFCFA] border border-[#E6E2D8] rounded-xl max-w-fit">
                    <a href="{{ route('kajur.modules.index', ['tab' => 'waiting']) }}"
                       class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ $tab !== 'approved' ? 'bg-[#F4F1EA] text-stone-900 shadow-2xs' : 'text-stone-600 hover:text-stone-900' }}">
                        <span>Menunggu Review</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $tab !== 'approved' ? 'bg-amber-100 text-amber-900' : 'bg-[#F4F1EA] text-stone-700' }}">
                            {{ $waitingCount }}
                        </span>
                    </a>

                    <a href="{{ route('kajur.modules.index', ['tab' => 'approved']) }}"
                       class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ $tab === 'approved' ? 'bg-emerald-50 text-emerald-800 shadow-2xs' : 'text-stone-600 hover:text-stone-900' }}">
                        <span>Daftar Modul Disetujui</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $tab === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F4F1EA] text-stone-700' }}">
                            {{ $approvedCount }}
                        </span>
                    </a>
                </div>

                <form method="GET" action="{{ route('kajur.modules.index') }}" class="flex items-center gap-2 w-full lg:w-auto">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <div class="relative flex-1 sm:w-64">
                        <label for="kajur-module-search" class="sr-only">Cari judul modul, kelas, atau dosen</label>
                        <input
                            id="kajur-module-search"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari judul, kelas, dosen..."
                            class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] py-2 pl-9 pr-3 focus:border-emerald-700 focus:ring-emerald-700 placeholder:text-stone-600"
                        />
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-semibold rounded-xl transition-colors shrink-0">
                        Cari
                    </button>
                    @if (request('search'))
                        <a href="{{ route('kajur.modules.index', ['tab' => $tab]) }}"
                           aria-label="Reset pencarian modul"
                           class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 text-xs font-semibold text-stone-700 bg-[#FDFCFA] hover:bg-[#E6E2D8] border border-[#D8D2C5] rounded-xl transition-colors">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- Konten Utama Berdasarkan Tab --}}
            @if ($modules->isEmpty())
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-12 text-center shadow-xs">
                    <div class="w-16 h-16 mx-auto bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center mb-4 border border-emerald-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    @if (request('search'))
                        <h2 class="text-lg font-bold text-stone-900 mb-1">Modul Tidak Ditemukan</h2>
                        <p class="text-sm text-stone-600 max-w-md mx-auto mb-5">
                            Tidak ada modul yang cocok dengan kata kunci &ldquo;{{ request('search') }}&rdquo;.
                        </p>
                        <a href="{{ route('kajur.modules.index', ['tab' => $tab]) }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors">
                            Tampilkan Semua Modul
                        </a>
                    @elseif ($tab === 'approved')
                        <h2 class="text-lg font-bold text-stone-900 mb-1">Belum Ada Modul yang Disetujui</h2>
                        <p class="text-sm text-stone-600 max-w-md mx-auto">
                            Saat ini belum ada modul praktikum yang telah disetujui (ACC) di lingkungan jurusan Anda.
                        </p>
                    @else
                        <h2 class="text-lg font-bold text-stone-900 mb-1">Semua Modul Telah Ditinjau</h2>
                        <p class="text-sm text-stone-600 max-w-md mx-auto">
                            Saat ini tidak ada draf modul praktikum yang sedang menunggu persetujuan (ACC) dari dosen di jurusan Anda.
                        </p>
                    @endif
                </div>
            @else
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#E6E2D8] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="font-bold text-base text-stone-900">
                                @if ($tab === 'approved')
                                    Arsip Modul Praktikum Disetujui ({{ $modules->total() }})
                                @else
                                    Antrean Pengajuan Modul ({{ $modules->total() }})
                                @endif
                            </h2>
                            <p class="text-xs text-stone-600 mt-0.5">
                                @if ($tab === 'approved')
                                    Daftar modul yang telah divalidasi dan dapat diakses mahasiswa secara publik.
                                @else
                                    Periksa berkas atau tautan modul, lalu berikan persetujuan atau catatan evaluasi revisi.
                                @endif
                            </p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $tab === 'approved' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-900 border border-amber-200' }}">
                            {{ $tab === 'approved' ? 'Disetujui (ACC)' : 'Menunggu Review' }}
                        </span>
                    </div>

                    <div class="overflow-hidden">
                        {{-- Mobile Card View --}}
                        <div class="block lg:hidden divide-y divide-[#E6E2D8]">
                            @foreach ($modules as $module)
                                @php
                                    $author = $module->author ?? $module->courseClass?->dosen;
                                    $authorName = $author?->name ?? 'Dosen Penyusun';
                                    $courseName = $module->course?->name ?? $module->sayembara?->course?->name ?? $module->courseClass?->course?->name ?? $module->courseClass?->name ?? '-';
                                    $courseCode = $module->course?->code ?? $module->sayembara?->course?->code ?? null;
                                @endphp
                                <div class="p-4 hover:bg-[#F4F1EA]/60 transition-colors space-y-3">
                                    <div class="flex items-start gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <span class="font-bold text-stone-900 block leading-tight text-sm">{{ $module->title }}</span>
                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                <span class="text-xs font-medium text-stone-700">{{ $authorName }}</span>
                                                @if ($author?->nidn)
                                                    <span class="text-xs text-stone-600 font-mono">({{ $author->nidn }})</span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-stone-600 mt-1 flex flex-wrap items-center gap-1.5">
                                                @if ($courseCode)
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-bold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8] font-mono">
                                                        {{ $courseCode }}
                                                    </span>
                                                @endif
                                                <span class="font-medium text-stone-800">{{ $courseName }}</span>
                                                <span>&bull;</span>
                                                <span class="text-stone-600">{{ $module->updated_at->format('d M Y') }}</span>
                                            </div>
                                            @if ($module->sayembara)
                                                <div class="mt-1.5">
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                        <svg class="w-3 h-3 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                                        <span>Sayembara: {{ $module->sayembara->title }}</span>
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        @if ($module->sayembara_id)
                                            <a href="{{ route('sayembaras.show', $module->sayembara_id) }}"
                                               class="inline-flex items-center justify-center min-h-[44px] flex-1 gap-1.5 px-3 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition-colors shadow-2xs whitespace-nowrap">
                                                <span>Buka Sayembara</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('kajur.modules.review', $module->id) }}"
                                           class="inline-flex items-center justify-center min-h-[44px] flex-1 gap-1.5 px-3 py-2 rounded-xl border border-emerald-700 text-emerald-800 hover:bg-emerald-50 text-xs font-semibold transition-colors shadow-2xs whitespace-nowrap">
                                            <span>Periksa Modul</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Desktop Table View --}}
                        <div class="hidden lg:block overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#F4F1EA] border-b border-[#E6E2D8] text-xs font-semibold text-stone-700">
                                        <th class="py-3.5 px-6">Judul Modul</th>
                                        <th class="py-3.5 px-6">Dosen Penyusun</th>
                                        <th class="py-3.5 px-6">Mata Kuliah &amp; Sayembara</th>
                                        <th class="py-3.5 px-6">
                                            {{ $tab === 'approved' ? 'Tanggal Disetujui' : 'Tanggal Diajukan' }}
                                        </th>
                                        <th class="py-3.5 px-6 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E6E2D8] text-sm">
                                    @foreach ($modules as $module)
                                        @php
                                            $author = $module->author ?? $module->courseClass?->dosen;
                                            $authorName = $author?->name ?? 'Dosen Tidak Diketahui';
                                            $authorInitials = $author?->initials() ?? 'DS';
                                            $courseName = $module->course?->name ?? $module->sayembara?->course?->name ?? $module->courseClass?->course?->name ?? $module->courseClass?->name ?? '-';
                                            $courseCode = $module->course?->code ?? $module->sayembara?->course?->code ?? null;
                                        @endphp
                                        <tr class="hover:bg-[#F4F1EA]/60 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-start gap-3">
                                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-200">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                                        </svg>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <span class="font-bold text-stone-900 block leading-tight">
                                                            {{ $module->title }}
                                                        </span>
                                                        <div class="flex items-center gap-2 mt-0.5">
                                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-bold {{ $module->storage_type === 'lms' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]' }}">
                                                                {{ strtoupper($module->storage_type ?? 'LMS') }}
                                                            </span>
                                                            <span class="text-xs text-stone-600">
                                                                {{ $module->meetings->count() }} Pertemuan
                                                            </span>
                                                        </div>
                                                        @if ($module->kajur_notes && $tab !== 'approved')
                                                            <div class="mt-1.5 text-xs text-amber-900 bg-amber-50 p-1.5 rounded border border-amber-200">
                                                                <strong class="font-semibold">Catatan Sebelumnya:</strong> {{ Str::limit($module->kajur_notes, 80) }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="py-4 px-6">
                                                <div class="flex items-center gap-2.5">
                                                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center shrink-0">
                                                        {{ $authorInitials }}
                                                    </div>
                                                    <div>
                                                        <span class="font-semibold text-stone-900 block leading-tight">
                                                            {{ $authorName }}
                                                        </span>
                                                        @if ($author?->nidn)
                                                            <span class="text-xs text-stone-600 font-mono block">
                                                                NIDN: {{ $author->nidn }}
                                                            </span>
                                                        @else
                                                            <span class="text-xs text-stone-600 block">
                                                                {{ $author?->email ?? '-' }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="py-4 px-6">
                                                <div class="min-w-0">
                                                    <div class="flex items-center gap-1.5">
                                                        @if ($courseCode)
                                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-bold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8] font-mono">
                                                                {{ $courseCode }}
                                                            </span>
                                                        @endif
                                                        <span class="font-medium text-stone-800 block truncate">
                                                            {{ $courseName }}
                                                        </span>
                                                    </div>
                                                    @if ($module->sayembara)
                                                        <div class="mt-1 flex items-center gap-1">
                                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                                <svg class="w-3 h-3 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                                                <span class="truncate max-w-xs">{{ Str::limit($module->sayembara->title, 32) }}</span>
                                                            </span>
                                                        </div>
                                                    @else
                                                        <span class="text-xs text-stone-600 block mt-0.5">Non-Sayembara</span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td class="py-4 px-6 text-xs text-stone-600 whitespace-nowrap">
                                                {{ $module->updated_at->format('d M Y, H:i') }}
                                            </td>

                                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                                <div class="inline-flex items-center justify-end gap-2">
                                                    @if ($module->sayembara_id)
                                                        <a href="{{ route('sayembaras.show', $module->sayembara_id) }}"
                                                           class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition-colors shadow-sm"
                                                           title="Lihat perbandingan kontestan di Detail Sayembara">
                                                            <span>Buka Sayembara</span>
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('kajur.modules.review', $module->id) }}"
                                                       class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 rounded-xl border border-emerald-700 text-emerald-800 hover:bg-emerald-50 text-xs font-semibold transition-colors shadow-2xs">
                                                        <span>Periksa Modul</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-[#E6E2D8] bg-[#F4F1EA]/50">
                        {{ $modules->links() }}
                    </div>
                </div>
            @endif

        </div>

        {{-- Modal Alasan Revisi Kajur --}}
        <x-modal name="reject-module-modal" focusable maxWidth="md">
            <form method="POST" :action="rejectActionUrl" class="p-6">
                @csrf

                <div class="flex items-center gap-3 pb-3 border-b border-[#E6E2D8]">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-stone-900">
                            Kembalikan Modul (Revisi)
                        </h3>
                        <p class="text-xs text-stone-600">
                            Berikan catatan evaluasi agar dosen pengampu dapat memperbaiki modul praktikum.
                        </p>
                    </div>
                </div>

                <div class="mt-4 space-y-3">
                    <div>
                        <span class="text-xs font-semibold text-stone-600 block">Modul yang ditolak:</span>
                        <p class="text-sm font-bold text-stone-900 mt-0.5" x-text="selectedModuleTitle"></p>
                    </div>

                    <div>
                        <label for="kajur_notes" class="block text-sm font-semibold text-stone-700 mb-1">
                            Catatan Revisi / Alasan Perbaikan <span class="text-rose-700">*</span>
                        </label>
                        <textarea
                            name="kajur_notes"
                            id="kajur_notes"
                            rows="4"
                            required
                            placeholder="Tuliskan bagian mana yang perlu diperbaiki atau dilengkapi oleh dosen pengampu..."
                            class="w-full rounded-xl border-[#D8D2C5] shadow-2xs focus:border-rose-700 focus:ring-rose-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600"></textarea>
                        @error('kajur_notes')
                            <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 pt-3 border-t border-[#E6E2D8] flex items-center justify-end gap-3">
                    <button
                        type="button"
                        x-on:click="$dispatch('close')"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-[#D8D2C5] text-sm font-semibold text-stone-700 hover:bg-[#F4F1EA] transition-colors">
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white text-sm font-semibold shadow-xs transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        <span>Kirim Catatan Revisi</span>
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</x-app-layout>
