<x-app-layout title="Repositori Modul Terverifikasi">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        Repositori Resmi Kampus
                    </span>
                    @if ($selectedDepartment)
                        <span class="text-xs text-stone-600">/</span>
                        <span class="text-xs text-stone-600 font-semibold truncate max-w-xs">
                            {{ $selectedDepartment->name }}
                        </span>
                    @endif
                </div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                    Repositori Modul Praktikum Terverifikasi
                </h1>
                <p class="text-sm text-stone-600 mt-1">
                    Daftar modul praktikum resmi yang telah diperiksa dan disahkan oleh Ketua Jurusan. Super Admin memiliki akses pantau (<span class="font-semibold text-stone-800">Hanya Lihat</span>).
                </p>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-center">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Mode Hanya Lihat</span>
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F4F1EA] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Filter & Search Bar --}}
            <div class="bg-[#FDFCFA] border border-[#E6E2D8] rounded-xl shadow-xs p-4 sm:p-5">
                <form method="GET" action="{{ route('modules.index') }}" class="flex flex-col md:flex-row md:items-end gap-4">
                    <div class="w-full md:w-72">
                        <label for="department_id" class="block text-xs font-semibold text-stone-700 mb-1.5">
                            Filter Jurusan / Prodi
                        </label>
                        <select id="department_id"
                                name="department_id"
                                onchange="this.form.submit()"
                                class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] focus:border-emerald-700 focus:ring-emerald-700 text-sm text-stone-800 py-2 px-3">
                            <option value="">Semua Jurusan ({{ $departments->count() }})</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}" @selected(request('department_id') == $dept->id)>
                                    {{ $dept->name }} {{ $dept->faculty ? '- ' . $dept->faculty->name : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex-1">
                        <label for="search" class="block text-xs font-semibold text-stone-700 mb-1.5">
                            Pencarian Katalog Modul
                        </label>
                        <div class="relative">
                            <input id="search"
                                   type="text"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Cari judul modul, nama/kode mata kuliah, atau nama dosen penyusun..."
                                   class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] focus:border-emerald-700 focus:ring-emerald-700 text-sm text-stone-800 py-2 pl-9 pr-4 placeholder:text-stone-600" />
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition-colors">
                            <span>Terapkan</span>
                        </button>
                        @if (request('search') || request('department_id'))
                            <a href="{{ route('modules.index') }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 bg-[#F4F1EA] hover:bg-[#E6E2D8] text-stone-700 border border-[#D8D2C5] text-sm font-semibold rounded-xl transition-colors">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Daftar Modul Terverifikasi --}}
            @if ($modules->isEmpty())
                <div class="bg-[#FDFCFA] border border-[#E6E2D8] rounded-xl shadow-xs p-12 text-center">
                    <div class="w-14 h-14 mx-auto bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center mb-4 border border-emerald-200">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    @if (request('search') || request('department_id'))
                        <h2 class="text-lg font-bold text-stone-900 mb-1">Modul Tidak Ditemukan</h2>
                        <p class="text-sm text-stone-600 max-w-md mx-auto mb-6">
                            Tidak ada modul praktikum terverifikasi yang cocok dengan filter jurusan atau kata kunci pencarian saat ini.
                        </p>
                        <a href="{{ route('modules.index') }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors">
                            Reset Filter
                        </a>
                    @else
                        <h2 class="text-lg font-bold text-stone-900 mb-1">Belum Ada Modul Resmi Terverifikasi</h2>
                        <p class="text-sm text-stone-600 max-w-md mx-auto">
                            Modul hanya akan muncul di repositori ini setelah diajukan oleh Dosen dan mendapatkan persetujuan (ACC) dari Ketua Jurusan.
                        </p>
                    @endif
                </div>
            @else
                <div class="bg-[#FDFCFA] border border-[#E6E2D8] rounded-xl shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#E6E2D8] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="font-bold text-base text-stone-900">
                                Katalog Modul Disahkan ({{ $modules->total() }})
                            </h2>
                            <p class="text-xs text-stone-600">
                                Menampilkan modul resmi berstatus <span class="font-semibold text-emerald-800">Disetujui Kajur</span>
                            </p>
                        </div>
                    </div>

                    {{-- Mobile View (< lg) --}}
                    <div class="block lg:hidden divide-y divide-[#E6E2D8]">
                        @foreach ($modules as $module)
                            @php
                                $courseName = $module->course->name ?? ($module->courseClass->name ?? 'Mata Kuliah Umum');
                                $courseCode = $module->course->code ?? null;
                                $deptName = $module->course->department->name ?? ($module->author->department->name ?? '-');
                                $authorName = $module->author->name ?? ($module->courseClass->dosen->name ?? '-');
                            @endphp
                            <div class="p-4 space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                Disahkan Kajur
                                            </span>
                                            @if ($module->is_master)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                    Master Modul
                                                </span>
                                            @endif
                                        </div>
                                        <h3 class="font-bold text-stone-900 text-sm leading-snug">{{ $module->title }}</h3>
                                        <p class="text-xs text-stone-600 mt-0.5">
                                            {{ $courseCode ? "[$courseCode] " : '' }}{{ $courseName }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-xs text-stone-600 space-y-1 bg-[#F4F1EA] p-2.5 rounded-lg border border-[#E6E2D8]">
                                    <div><span class="font-semibold text-stone-800">Dosen Penyusun:</span> {{ $authorName }}</div>
                                    <div><span class="font-semibold text-stone-800">Program Studi:</span> {{ $deptName }}</div>
                                    <div><span class="font-semibold text-stone-800">Struktur Materi:</span> {{ $module->meetings_count }} Pertemuan</div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                    <span class="text-xs text-stone-600">
                                        Disahkan {{ $module->updated_at->format('d M Y') }}
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('modules.lms', $module->id) }}"
                                           class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition-colors">
                                            <span>Buka Modul</span>
                                        </a>
                                        @if ($module->file_path && $module->storage_type !== 'lms')
                                            <a href="{{ route('modules.show', $module->id) }}"
                                               target="_blank"
                                               class="inline-flex items-center justify-center min-h-[44px] gap-1 px-3 py-2 rounded-xl border border-[#D8D2C5] text-stone-700 hover:bg-[#F4F1EA] text-xs font-semibold transition-colors">
                                                <span>Berkas</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Desktop Table View (lg+) --}}
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F4F1EA] border-b border-[#E6E2D8] text-xs font-semibold text-stone-700">
                                    <th class="py-3.5 px-6">Judul Modul</th>
                                    <th class="py-3.5 px-6">Mata Kuliah &amp; Prodi</th>
                                    <th class="py-3.5 px-6">Dosen Penyusun</th>
                                    <th class="py-3.5 px-6">Struktur &amp; Status</th>
                                    <th class="py-3.5 px-6">Tanggal Disahkan</th>
                                    <th class="py-3.5 px-6 text-right">Lihat Tampilan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E6E2D8] text-sm">
                                @foreach ($modules as $module)
                                    @php
                                        $courseName = $module->course->name ?? ($module->courseClass->name ?? 'Mata Kuliah Umum');
                                        $courseCode = $module->course->code ?? null;
                                        $deptName = $module->course->department->name ?? ($module->author->department->name ?? '-');
                                        $facultyName = $module->course->department->faculty->name ?? null;
                                        $authorName = $module->author->name ?? ($module->courseClass->dosen->name ?? '-');
                                    @endphp
                                    <tr class="hover:bg-[#F4F1EA]/80 transition-colors">
                                        <td class="py-4 px-6">
                                            <div class="flex items-start gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <span class="font-bold text-stone-900 block leading-snug">
                                                        {{ $module->title }}
                                                    </span>
                                                    @if ($module->is_master)
                                                        <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                            Master Modul Utama
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-4 px-6">
                                            <div class="font-semibold text-stone-900">
                                                @if ($courseCode)
                                                    <span class="text-xs font-mono px-1.5 py-0.5 rounded bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8] mr-1">{{ $courseCode }}</span>
                                                @endif
                                                {{ $courseName }}
                                            </div>
                                            <div class="text-xs text-stone-600 mt-0.5">
                                                {{ $deptName }}{{ $facultyName ? ' • ' . $facultyName : '' }}
                                            </div>
                                        </td>

                                        <td class="py-4 px-6">
                                            <div class="font-medium text-stone-900">{{ $authorName }}</div>
                                            @if ($module->author?->email)
                                                <div class="text-xs text-stone-600">{{ $module->author->email }}</div>
                                            @endif
                                        </td>

                                        <td class="py-4 px-6">
                                            <div class="flex flex-col items-start gap-1">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                    Disetujui Kajur
                                                </span>
                                                <span class="text-xs text-stone-600 font-medium">
                                                    {{ $module->meetings_count }} Pertemuan
                                                </span>
                                            </div>
                                        </td>

                                        <td class="py-4 px-6 text-xs text-stone-600 whitespace-nowrap">
                                            {{ $module->updated_at->format('d M Y, H:i') }}
                                        </td>

                                        <td class="py-4 px-6 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <a href="{{ route('modules.lms', $module->id) }}"
                                                   class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition-colors"
                                                   title="Lihat Materi Modul (Hanya Lihat)">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>Lihat Modul</span>
                                                </a>

                                                @if ($module->file_path && $module->storage_type !== 'lms')
                                                    <a href="{{ route('modules.show', $module->id) }}"
                                                       target="_blank"
                                                       class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3 py-2 rounded-xl border border-[#D8D2C5] hover:bg-[#F4F1EA] text-xs font-semibold text-stone-700 transition-colors">
                                                        <span>Buka Berkas</span>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($modules->hasPages())
                        <div class="px-6 py-4 border-t border-[#E6E2D8] bg-[#F4F1EA]/50">
                            {{ $modules->links() }}
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
