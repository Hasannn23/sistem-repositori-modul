<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F4F1EA]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Review Modul: {{ $module->title }} - Evaluasi Kajur</title>

    {{-- Fonts: Plus Jakarta Sans + Literata --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
@php
    $firstMeeting = $module->meetings->first();
    $firstItem = $firstMeeting?->items->first();
    $author = $module->author ?? $module->courseClass?->dosen;
    $authorName = $author?->name ?? 'Dosen Penyusun';
    $authorInitials = $author?->initials() ?? 'DS';
    $courseName = $module->course?->name ?? $module->sayembara?->course?->name ?? $module->courseClass?->course?->name ?? $module->courseClass?->name ?? 'Mata Kuliah';
    $courseCode = $module->course?->code ?? $module->sayembara?->course?->code ?? null;
@endphp
<body class="h-full antialiased font-sans text-stone-800 bg-[#F4F1EA] flex flex-col overflow-hidden"
      x-data="kajurReviewApp({{ Js::from($module->meetings) }}, {{ Js::from($module) }}, {{ Js::from($firstMeeting) }}, {{ Js::from($firstItem) }})"
      @keydown.escape.window="showRejectModal = false"
      x-cloak>

    {{-- Top Sticky Header & Author Profile Card --}}
    <header class="bg-[#FDFCFA] border-b border-[#E6E2D8] shrink-0 z-30 shadow-xs">

        {{-- Top Sub-Bar: Navigation & Context --}}
        <div class="px-4 sm:px-6 py-1.5 bg-[#F4F1EA] border-b border-[#E6E2D8] flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ route('kajur.modules.index') }}"
                   class="inline-flex items-center min-h-[44px] gap-1.5 font-semibold text-emerald-700 hover:text-emerald-800 hover:underline transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Antrean Pengajuan</span>
                </a>
                <span class="text-stone-600">/</span>
                <span class="text-stone-600 font-medium truncate max-w-xs sm:max-w-md">
                    Review Draf Modul &amp; Evaluasi Akademis
                </span>
            </div>

            <div class="flex items-center gap-2">
                @if ($module->status === 'waiting_review')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">
                        Menunggu Review Kajur
                    </span>
                @elseif ($module->status === 'approved')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Telah Disetujui (Master Modul)
                    </span>
                @elseif ($module->status === 'revision')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200">
                        Perlu Revisi Dosen
                    </span>
                @endif
            </div>
        </div>

        {{-- Main Header Bar: Module Title, Author Profile & Action Bar --}}
        <div class="px-4 sm:px-6 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-4">

            <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                <div class="w-12 h-12 rounded-xl bg-emerald-700 text-white font-bold text-lg flex items-center justify-center shrink-0 shadow-xs border border-emerald-800">
                    {{ $authorInitials }}
                </div>

                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-extrabold text-stone-900 truncate leading-tight">
                        {{ $module->title }}
                    </h1>
                    <div class="flex items-center gap-2 mt-1 flex-wrap text-xs">
                        <span class="font-bold text-stone-800">{{ $authorName }}</span>
                        @if ($author?->nidn)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8] font-mono">
                                NIDN: {{ $author->nidn }}
                            </span>
                        @endif
                        @if ($author?->department)
                            <span class="text-emerald-700 font-semibold hidden sm:inline">
                                &bull; {{ $author->department->name }}
                            </span>
                        @endif
                        <span class="text-stone-600">&bull;</span>
                        @if ($courseCode)
                            <span class="font-mono font-semibold text-stone-700">{{ $courseCode }} -</span>
                        @endif
                        <span class="text-stone-600 truncate">{{ $courseName }}</span>
                        <span class="text-stone-600">&bull;</span>
                        <span class="text-stone-600">Diajukan: {{ $module->created_at->format('d M Y, H:i') }} WIB</span>
                        @if ($module->sayembara)
                            <span class="text-stone-600">&bull;</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-amber-900 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200 text-xs">
                                Sayembara: {{ Str::limit($module->sayembara->title, 24) }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0 self-end md:self-center">
                @if ($module->sayembara && ! $module->sayembara->canApproveMaster() && !$module->is_master && $module->status !== 'approved')
                    <span class="inline-flex items-center min-h-[44px] gap-1.5 px-4 py-2 bg-[#F4F1EA] text-stone-700 font-semibold text-xs sm:text-sm rounded-xl border border-[#E6E2D8]">
                        <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>{{ $module->sayembara->hasMasterModule() ? 'Sayembara Ditutup (Pemenang Sudah Ditetapkan)' : 'Sayembara Ditutup' }}</span>
                    </span>
                @elseif ($module->status === 'waiting_review')
                    <button type="button"
                            @click="showRejectModal = true"
                            class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 bg-rose-50 hover:bg-rose-100 active:bg-rose-200 border border-rose-300 text-rose-800 text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors">
                        <svg class="w-4 h-4 text-rose-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                        </svg>
                        <span>Kembalikan/Revisi</span>
                    </button>

                    <form method="POST" action="{{ route('kajur.modules.approve', $module->id) }}"
                          onsubmit="return confirm('Apakah Anda yakin ingin menyetujui (ACC) modul ini dan menetapkannya sebagai MASTER MODUL resmi? Sayembara terkait akan ditutup dan materi otomatis dibagikan ke seluruh kelas terkait.');"
                          class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>ACC &amp; Tetapkan Master</span>
                        </button>
                    </form>
                @elseif ($module->status === 'approved')
                    <span class="inline-flex items-center min-h-[44px] gap-1.5 px-4 py-2 bg-emerald-100 text-emerald-800 font-semibold text-xs sm:text-sm rounded-xl border border-emerald-300">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Status: Master Modul Disetujui</span>
                    </span>
                @elseif ($module->status === 'revision')
                    <button type="button" @click="showRejectModal = true"
                            class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 bg-amber-50 hover:bg-amber-100 text-amber-900 font-semibold text-xs sm:text-sm rounded-xl border border-amber-300 transition-colors">
                        <svg class="w-4 h-4 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Lihat / Perbarui Catatan Revisi</span>
                    </button>
                @endif
            </div>

        </div>

        @if ($module->status === 'revision' && ($module->revision_note || $module->kajur_notes))
            <div class="px-4 sm:px-6 py-2.5 bg-amber-50 border-t border-amber-200/80 text-xs text-amber-950 flex items-start gap-2">
                <span class="font-bold text-amber-900 shrink-0">Catatan Evaluasi Kajur:</span>
                <span class="leading-relaxed">{{ $module->revision_note ?? $module->kajur_notes }}</span>
            </div>
        @endif
    </header>

    {{-- Two-Column Workspace --}}
    <div class="flex-1 flex overflow-hidden relative">

        {{-- SIDEBAR KIRI: Struktur Pembelajaran & Pertemuan --}}
        <aside class="w-80 bg-[#FDFCFA] border-r border-[#E6E2D8] flex flex-col shrink-0 transition-all duration-300 z-10"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0 md:w-0 md:overflow-hidden md:border-r-0'">

            <div class="p-4 border-b border-[#E6E2D8] bg-[#F4F1EA]/50 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-xs font-bold text-stone-700">Struktur Modul</h2>
                    <span class="text-xs font-semibold text-emerald-700">{{ $module->meetings->count() }} Pertemuan Praktikum</span>
                </div>
                <button type="button" @click="expandAll = !expandAll; toggleAllMeetings()"
                        aria-label="Buka atau ciutkan semua pertemuan"
                        class="inline-flex items-center justify-center min-h-[44px] px-2.5 text-xs font-semibold text-stone-600 hover:text-emerald-700 transition-colors rounded-lg"
                        x-text="expandAll ? 'Ciutkan Semua' : 'Buka Semua'">
                </button>
            </div>

            <div class="flex-1 overflow-y-auto divide-y divide-[#E6E2D8]">
                @if ($module->meetings->isEmpty())
                    <div class="p-6 text-center text-xs text-stone-600">
                        <svg class="w-8 h-8 mx-auto text-stone-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Dosen belum menambahkan pertemuan pada modul ini.</span>
                    </div>
                @else
                    @foreach ($module->meetings as $meeting)
                        <div class="bg-[#FDFCFA]">
                            <button type="button"
                                    @click="toggleMeeting({{ $meeting->id }})"
                                    class="w-full min-h-[48px] text-left px-4 py-3 flex items-center justify-between gap-3 hover:bg-[#F4F1EA] transition-colors border-l-4"
                                    :class="openMeetings.includes({{ $meeting->id }}) ? 'border-emerald-700 bg-[#F4F1EA]/70' : 'border-transparent'">
                                <div class="min-w-0">
                                    <span class="text-xs font-bold text-emerald-700 block">
                                        Pertemuan {{ $meeting->meeting_number }}
                                    </span>
                                    <h3 class="text-xs sm:text-sm font-bold text-stone-800 truncate">{{ $meeting->title }}</h3>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                        {{ $meeting->items->count() }} item
                                    </span>
                                    <svg aria-hidden="true" class="w-4 h-4 text-stone-600 transition-transform duration-200"
                                         :class="openMeetings.includes({{ $meeting->id }}) ? 'rotate-180 text-emerald-700' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </button>

                            <div x-show="openMeetings.includes({{ $meeting->id }})"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0">
                                <div class="bg-[#F4F1EA]/60 divide-y divide-[#E6E2D8]/80 py-1">
                                    @forelse ($meeting->items as $item)
                                        <button type="button"
                                                @click="selectItem({{ Js::from($item) }}, {{ Js::from($meeting) }})"
                                                class="w-full min-h-[44px] text-left px-5 py-2.5 flex items-center gap-3 transition-colors group text-xs border-l-2"
                                                :class="activeItem && activeItem.id === {{ $item->id }}
                                                        ? 'bg-emerald-50 text-emerald-900 border-emerald-700 font-bold'
                                                        : 'text-stone-700 hover:text-stone-900 hover:bg-[#E6E2D8]/50 border-transparent'">

                                            <span class="shrink-0">
                                                @if ($item->type === 'text')
                                                    <svg aria-hidden="true" class="w-4 h-4" :class="activeItem && activeItem.id === {{ $item->id }} ? 'text-emerald-700' : 'text-stone-600 group-hover:text-stone-800'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                @elseif ($item->type === 'video_link')
                                                    <svg aria-hidden="true" class="w-4 h-4" :class="activeItem && activeItem.id === {{ $item->id }} ? 'text-emerald-700' : 'text-stone-600 group-hover:text-stone-800'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                @elseif ($item->type === 'file')
                                                    <svg aria-hidden="true" class="w-4 h-4" :class="activeItem && activeItem.id === {{ $item->id }} ? 'text-emerald-700' : 'text-stone-600 group-hover:text-stone-800'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                    </svg>
                                                @endif
                                            </span>

                                            <span class="truncate flex-1">{{ $item->title }}</span>
                                        </button>
                                    @empty
                                        <div class="px-6 py-2 text-xs text-stone-600 italic">
                                            Belum ada materi di pertemuan ini.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </aside>

        {{-- CANVAS MATERI KANAN --}}
        <main class="flex-1 bg-[#F4F1EA] overflow-y-auto flex flex-col">

            <div class="px-4 sm:px-8 py-2 bg-[#FDFCFA] border-b border-[#E6E2D8] flex items-center justify-between text-xs text-stone-600">
                <div class="flex items-center gap-2 truncate">
                    <button type="button" @click="sidebarOpen = !sidebarOpen"
                            aria-label="Buka atau tutup daftar pertemuan"
                            class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] -ml-2 text-stone-600 hover:text-stone-900 hover:bg-[#F4F1EA] rounded-xl md:hidden transition-colors"
                            title="Buka / Tutup Daftar Pertemuan">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    </button>
                    <span class="font-semibold text-emerald-700" x-text="activeMeeting ? 'Pertemuan ' + activeMeeting.meeting_number : 'Halaman Periksa Modul'"></span>
                    <span class="text-stone-600">/</span>
                    <span class="font-medium text-stone-800 truncate" x-text="activeItem ? activeItem.title : 'Pilih Materi untuk Ditinjau'"></span>
                </div>

                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" @click="prevItem()" :disabled="!hasPrevItem()"
                            aria-label="Materi sebelumnya"
                            class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl text-stone-700 hover:bg-[#F4F1EA] disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                            title="Materi Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" @click="nextItem()" :disabled="!hasNextItem()"
                            aria-label="Materi berikutnya"
                            class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl text-stone-700 hover:bg-[#F4F1EA] disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                            title="Materi Berikutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex-1 p-4 sm:p-8 max-w-5xl mx-auto w-full">

                <template x-if="!activeItem">
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-12 text-center shadow-xs">
                        <div class="w-16 h-16 mx-auto bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center mb-4 border border-emerald-200">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-stone-900 mb-1">Ruang Review Draf Modul Pembelajaran</h2>
                        <p class="text-sm text-stone-600 max-w-lg mx-auto">
                            Gunakan daftar pertemuan di sebelah kiri untuk memeriksa setiap pertemuan, memutar video rekaman dosen, dan memeriksa materi serta berkas lampiran sebelum memberikan persetujuan Master.
                        </p>
                    </div>
                </template>

                <template x-if="activeItem">
                    <div class="space-y-6">

                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 shadow-xs">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold"
                                      :class="{
                                          'bg-[#F4F1EA] text-stone-800 border border-[#D8D2C5]': activeItem.type === 'text',
                                          'bg-amber-50 text-amber-900 border border-amber-200': activeItem.type === 'video_link',
                                          'bg-emerald-50 text-emerald-800 border border-emerald-200': activeItem.type === 'file',
                                      }">
                                    <span x-text="activeItem.type === 'text' ? 'Materi Bacaan / Instruksi' : (activeItem.type === 'video_link' ? 'Video Pembelajaran' : 'Berkas Lampiran')"></span>
                                </span>
                                <span class="text-xs text-stone-600">&bull;</span>
                                <span class="text-xs font-semibold text-stone-600"
                                      x-text="activeMeeting ? 'Pertemuan ' + activeMeeting.meeting_number + ': ' + activeMeeting.title : ''"></span>
                            </div>

                            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight" :class="activeItem.type === 'text' ? 'font-reading' : ''" x-text="activeItem.title"></h2>

                            <template x-if="activeMeeting && activeMeeting.description">
                                <p class="text-xs text-stone-600 mt-2 italic" x-text="activeMeeting.description"></p>
                            </template>
                        </div>

                        {{-- 1. TEXT (Kanvas Baca Modul: Literata) --}}
                        <template x-if="activeItem.type === 'text'">
                            <article class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-10 shadow-xs font-reading">
                                <div class="prose prose-stone max-w-none prose-headings:font-bold prose-headings:text-stone-900 prose-p:text-stone-800 prose-p:leading-[1.85] prose-li:text-stone-800">
                                    <div class="whitespace-pre-line text-base sm:text-[17px] leading-[1.85] text-stone-800 text-justify" x-text="activeItem.content_body"></div>
                                </div>
                            </article>
                        </template>

                        {{-- 2. VIDEO_LINK --}}
                        <template x-if="activeItem.type === 'video_link'">
                            <div class="space-y-4">
                                <div class="bg-stone-900 rounded-xl overflow-hidden shadow-sm aspect-video border border-[#E6E2D8] relative w-full">
                                    <template x-if="getYoutubeEmbedUrl(activeItem)">
                                        <iframe
                                            :key="activeItem.id"
                                            :src="getYoutubeEmbedUrl(activeItem)"
                                            :title="activeItem.title || 'Video Pembelajaran'"
                                            width="1280"
                                            height="720"
                                            class="absolute inset-0 w-full h-full border-0"
                                            referrerpolicy="strict-origin-when-cross-origin"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            allowfullscreen>
                                        </iframe>
                                    </template>
                                </div>

                                <template x-if="activeItem.content_body && !activeItem.content_body.startsWith('http')">
                                    <div class="bg-[#FDFCFA] rounded-xl border border-[#E6E2D8] p-5 shadow-xs">
                                        <h3 class="text-xs font-semibold text-stone-700 mb-2">Catatan / Ringkasan Video</h3>
                                        <div class="font-reading prose prose-stone max-w-none text-stone-700 text-sm sm:text-[15px] leading-[1.8] whitespace-pre-line" x-text="activeItem.content_body"></div>
                                    </div>
                                </template>

                                <div class="bg-[#FDFCFA] rounded-xl border border-[#E6E2D8] p-4 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-600 shadow-xs">
                                    <span>Tautan video eksternal dosen:</span>
                                    <a :href="getVideoUrl(activeItem)" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center min-h-[44px] font-semibold text-emerald-700 hover:text-emerald-800 gap-1 hover:underline">
                                        <span x-text="getVideoUrl(activeItem).includes('drive.google.com') ? 'Buka di Google Drive' : 'Buka di YouTube / Tab Baru'"></span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </div>
                            </div>
                        </template>

                        {{-- 3. FILE --}}
                        <template x-if="activeItem.type === 'file'">
                            <div class="space-y-4">
                                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-stone-900 text-sm sm:text-base" x-text="activeItem.title"></h3>
                                            <p class="text-xs text-stone-600">Berkas materi pengajaran praktikum</p>
                                        </div>
                                    </div>

                                    <template x-if="activeItem.file_path">
                                        <a :href="'/modules/' + module.id + '/items/' + activeItem.id + '/download'" target="_blank" download
                                           class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            <span>Unduh Berkas</span>
                                        </a>
                                    </template>
                                </div>

                                <template x-if="activeItem.file_path && activeItem.file_path.toLowerCase().endsWith('.pdf')">
                                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] overflow-hidden shadow-xs">
                                        <div class="px-4 py-2 bg-[#F4F1EA] border-b border-[#E6E2D8] flex items-center justify-between text-xs text-stone-700">
                                            <span class="font-medium">Tampilan Dokumen PDF</span>
                                            <a :href="'/modules/' + module.id + '/items/' + activeItem.id + '/download'" target="_blank"
                                               class="inline-flex items-center min-h-[44px] font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                                                Buka di tab penuh
                                            </a>
                                        </div>
                                        <div class="w-full aspect-[4/3] min-h-[600px] bg-stone-800">
                                            <iframe
                                                :src="'/modules/' + module.id + '/items/' + activeItem.id + '/download'"
                                                :title="activeItem.title ? 'Pratinjau PDF ' + activeItem.title : 'Pratinjau Dokumen PDF'"
                                                width="100%"
                                                height="600"
                                                class="w-full h-full border-0"
                                                type="application/pdf">
                                            </iframe>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        {{-- Bottom Navigation --}}
                        <div class="pt-6 border-t border-[#E6E2D8] flex items-center justify-between gap-3">
                            <button type="button" @click="prevItem()" :disabled="!hasPrevItem()"
                                    class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2.5 text-xs font-semibold rounded-xl border border-[#D8D2C5] bg-[#FDFCFA] text-stone-700 hover:bg-[#F4F1EA] disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                <span>Materi Sebelumnya</span>
                            </button>

                            <button type="button" @click="nextItem()" :disabled="!hasNextItem()"
                                    class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2.5 text-xs font-semibold rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white disabled:opacity-30 disabled:cursor-not-allowed transition-colors shadow-xs">
                                <span>Materi Selanjutnya</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>

                    </div>
                </template>

            </div>
        </main>
    </div>

    {{-- Modal Catatan Revisi Kajur --}}
    <div x-show="showRejectModal"
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="fixed inset-0 bg-stone-900/60 transition-opacity" @click="showRejectModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-[#FDFCFA] text-left shadow-md transition-all sm:my-8 sm:w-full sm:max-w-lg border border-[#E6E2D8]"
                 @click.stop>

                <form method="POST" action="{{ route('kajur.modules.reject', $module->id) }}">
                    @csrf

                    <div class="p-6 pb-4 border-b border-[#E6E2D8] flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0 border border-rose-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-stone-900" id="modal-title">
                                Kembalikan Modul untuk Direvisi
                            </h2>
                            <p class="text-xs text-stone-600 mt-1">
                                Tuliskan catatan perbaikan secara spesifik agar dosen penyusun dapat menyempurnakan struktur dan materi modul.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <label for="revision_note" class="block text-sm font-semibold text-stone-800 mb-1.5">
                                Catatan Perbaikan / Evaluasi <span class="text-rose-700">*</span>
                            </label>
                            <textarea
                                name="revision_note"
                                id="revision_note"
                                rows="4"
                                required
                                placeholder="Contoh: Pertemuan 3 dan 4 mohon ditambahkan video demonstrasi praktikum dan lampiran soal studi kasus."
                                class="w-full text-sm rounded-xl border-[#D8D2C5] py-2.5 px-3.5 focus:border-rose-700 focus:ring-rose-700 placeholder:text-stone-600"
                            >{{ old('revision_note', $module->revision_note ?? $module->kajur_notes) }}</textarea>
                            <p class="text-xs text-stone-600 mt-1">
                                Maksimal 2000 karakter. Catatan ini akan langsung terlihat oleh dosen di halaman draf modulnya.
                            </p>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-[#F4F1EA] border-t border-[#E6E2D8] flex items-center justify-end gap-3 rounded-b-2xl">
                        <button type="button"
                                @click="showRejectModal = false"
                                class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl border border-[#D8D2C5] text-xs sm:text-sm font-semibold text-stone-700 hover:bg-[#FDFCFA] transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white font-semibold text-xs sm:text-sm rounded-xl transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                            </svg>
                            <span>Kirim Catatan &amp; Kembalikan</span>
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script>
        function kajurReviewApp(meetings, module, initialMeeting, initialItem) {
            return {
                meetings: meetings || [],
                module: module,
                sidebarOpen: true,
                expandAll: true,
                showRejectModal: false,
                openMeetings: (meetings || []).map(m => m.id),
                activeMeeting: initialMeeting || null,
                activeItem: initialItem || null,

                init() {
                    if (!this.activeItem && this.meetings.length > 0) {
                        for (let m of this.meetings) {
                            if (m.items && m.items.length > 0) {
                                this.activeMeeting = m;
                                this.activeItem = m.items[0];
                                break;
                            }
                        }
                    }
                },

                toggleMeeting(id) {
                    if (this.openMeetings.includes(id)) {
                        this.openMeetings = this.openMeetings.filter(mId => mId !== id);
                    } else {
                        this.openMeetings.push(id);
                    }
                },

                toggleAllMeetings() {
                    if (this.expandAll) {
                        this.openMeetings = this.meetings.map(m => m.id);
                    } else {
                        this.openMeetings = [];
                    }
                },

                selectItem(item, meeting) {
                    this.activeItem = item;
                    this.activeMeeting = meeting;
                    if (!this.openMeetings.includes(meeting.id)) {
                        this.openMeetings.push(meeting.id);
                    }
                },

                getAllFlatItems() {
                    let items = [];
                    for (let m of this.meetings) {
                        if (m.items) {
                            for (let it of m.items) {
                                items.push({ item: it, meeting: m });
                            }
                        }
                    }
                    return items;
                },

                hasPrevItem() {
                    if (!this.activeItem) return false;
                    const all = this.getAllFlatItems();
                    const idx = all.findIndex(x => x.item.id === this.activeItem.id);
                    return idx > 0;
                },

                hasNextItem() {
                    if (!this.activeItem) return false;
                    const all = this.getAllFlatItems();
                    const idx = all.findIndex(x => x.item.id === this.activeItem.id);
                    return idx >= 0 && idx < all.length - 1;
                },

                prevItem() {
                    const all = this.getAllFlatItems();
                    const idx = all.findIndex(x => x.item.id === this.activeItem.id);
                    if (idx > 0) {
                        this.selectItem(all[idx - 1].item, all[idx - 1].meeting);
                    }
                },

                nextItem() {
                    const all = this.getAllFlatItems();
                    const idx = all.findIndex(x => x.item.id === this.activeItem.id);
                    if (idx >= 0 && idx < all.length - 1) {
                        this.selectItem(all[idx + 1].item, all[idx + 1].meeting);
                    }
                },

                getVideoUrl(item) {
                    if (!item) return '';
                    if (typeof item === 'string') return item.trim();
                    const fp = (item.file_path || '').trim();
                    const cb = (item.content_body || '').trim();
                    if (fp && (fp.startsWith('http://') || fp.startsWith('https://'))) {
                        return fp;
                    }
                    if (cb && (cb.startsWith('http://') || cb.startsWith('https://'))) {
                        return cb;
                    }
                    return fp || cb || '';
                },

                getYoutubeEmbedUrl(urlOrItem) {
                    const rawUrl = this.getVideoUrl(urlOrItem);
                    if (!rawUrl) return '';

                    if (rawUrl.includes('drive.google.com')) {
                        if (rawUrl.includes('/preview')) return rawUrl;
                        const driveMatch = rawUrl.match(/\/file\/d\/([a-zA-Z0-9_-]+)/) || rawUrl.match(/[?&]id=([a-zA-Z0-9_-]+)/);
                        if (driveMatch && driveMatch[1]) {
                            return 'https://drive.google.com/file/d/' + driveMatch[1] + '/preview';
                        }
                    }

                    let videoId = null;
                    try {
                        const parsed = new URL(rawUrl);
                        const host = parsed.hostname.replace(/^www\./, '').toLowerCase();
                        if (host === 'youtu.be') {
                            videoId = parsed.pathname.split('/').filter(Boolean)[0] || null;
                        } else if (host.endsWith('youtube.com') || host.endsWith('youtube-nocookie.com')) {
                            if (parsed.searchParams.get('v')) {
                                videoId = parsed.searchParams.get('v');
                            } else {
                                const pathMatch = parsed.pathname.match(/^\/(?:embed|shorts|live|v)\/([a-zA-Z0-9_-]{11})/);
                                if (pathMatch) {
                                    videoId = pathMatch[1];
                                }
                            }
                        }
                    } catch (e) {
                        // Fallback regex handled below
                    }

                    if (!videoId) {
                        const fallback = rawUrl.match(/(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:embed\/|shorts\/|live\/|v\/|watch\?(?:.*&)?v=))([a-zA-Z0-9_-]{11})/);
                        if (fallback) {
                            videoId = fallback[1];
                        }
                    }

                    if (videoId && /^[a-zA-Z0-9_-]{11}$/.test(videoId)) {
                        return 'https://www.youtube.com/embed/' + videoId + '?rel=0&modestbranding=1';
                    }

                    return rawUrl;
                }
            };
        }
    </script>
</body>
</html>
