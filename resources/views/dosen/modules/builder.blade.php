<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F4F1EA]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $module->title }} - Editor Modul | PRISMA UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="h-full antialiased text-stone-900 bg-[#F4F1EA]"
      x-data="lmsBuilder({
          autosaveUrl: '{{ route('modules.builder.autosave', $module) }}',
          initialTitle: @js($module->title),
          csrfToken: '{{ csrf_token() }}'
      })"
      @keydown.escape.window="activeModal = null">

    <a href="#kanvas-editor"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:px-4 focus:py-2.5 focus:rounded-lg focus:bg-[#FDFCFA] focus:text-emerald-900 focus:font-bold focus:text-sm focus:ring-2 focus:ring-emerald-700">
        Lewati ke kanvas editor modul
    </a>

    {{-- Sticky Topbar --}}
    <header class="sticky top-0 z-30 bg-[#FDFCFA] border-b border-[#E6E2D8] px-4 sm:px-6 py-3 shadow-2xs">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ $module->sayembara_id ? route('sayembaras.show', $module->sayembara_id) : route('modules.index') }}"
                   aria-label="Kembali dari Editor Modul"
                   title="Kembali dari Editor Modul"
                   class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#F4F1EA] rounded-xl transition-colors shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 font-mono">
                            {{ $module->course->code ?? 'LMS' }}
                        </span>
                        <span class="text-xs text-stone-600 font-medium truncate">
                            {{ $module->course->name ?? 'Kurikulum Pembelajaran' }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                            {{ ucfirst($module->status ?? 'Draft') }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 mt-0.5">
                        @if ($module->sayembara_id)
                            <p class="text-base sm:text-lg font-bold text-stone-900 truncate" title="{{ $module->title }}">
                                {{ $module->title }}
                            </p>
                        @else
                            <label for="builder-module-title" class="sr-only">Judul Modul Pembelajaran</label>
                            <input id="builder-module-title"
                                   type="text"
                                   x-model="moduleTitle"
                                   @input.debounce.1000ms="silentSave()"
                                   class="text-base sm:text-lg font-bold text-stone-900 bg-transparent border-0 border-b border-transparent hover:border-[#D8D2C5] focus:border-emerald-700 focus:ring-0 p-0 w-full truncate cursor-pointer focus:cursor-text placeholder:text-stone-600"
                                   placeholder="Ketikkan judul modul pembelajaran...">
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between md:justify-end gap-2 shrink-0">
                <div role="status" class="flex items-center gap-1.5 text-xs text-stone-600 bg-[#F4F1EA] px-3 py-2 rounded-xl border border-[#E6E2D8]">
                    <template x-if="isSaving">
                        <span class="flex items-center gap-1.5 text-amber-800 font-semibold">
                            <svg class="w-3.5 h-3.5 animate-spin text-amber-800" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span>Menyimpan...</span>
                        </span>
                    </template>
                    <template x-if="!isSaving">
                        <span class="flex items-center gap-1.5 text-emerald-800 font-semibold" x-text="saveStatus">
                            Draft Tersimpan
                        </span>
                    </template>
                </div>

                @if (! $module->sayembara_id)
                    <button type="button"
                            @click="silentSave(true)"
                            class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 text-xs sm:text-sm font-semibold text-stone-700 bg-[#FDFCFA] hover:bg-[#F4F1EA] border border-[#D8D2C5] rounded-xl transition-colors shadow-2xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        <span>Simpan Progres</span>
                    </button>
                @endif

                <a href="{{ route('modules.lms', $module) }}" target="_blank"
                   class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 text-xs sm:text-sm font-semibold text-stone-700 bg-[#FDFCFA] border border-[#D8D2C5] hover:bg-[#F4F1EA] rounded-xl transition-colors shadow-2xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                    <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span class="hidden sm:inline">Lihat Tampilan</span>
                </a>

                <button type="button"
                        @click="openModal('submit-kajur')"
                        class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 sm:px-5 py-2 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 rounded-xl transition-colors duration-200 shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                    <span>Ajukan ke Kajur</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-4">
        @if (session('success'))
            <div role="status" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl text-sm flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="$el.closest('[role=status]').remove()" aria-label="Tutup notifikasi sukses" class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-emerald-800 hover:bg-emerald-100 rounded-lg font-bold text-lg">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-xl text-sm flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" @click="$el.closest('[role=alert]').remove()" aria-label="Tutup notifikasi peringatan" class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-rose-800 hover:bg-rose-100 rounded-lg font-bold text-lg">&times;</button>
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mt-2 p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-xl text-sm flex items-start justify-between gap-3 shadow-2xs">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-rose-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" @click="$el.closest('[role=alert]').remove()" aria-label="Tutup notifikasi validasi" class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-rose-800 hover:bg-rose-100 rounded-lg font-bold text-lg">&times;</button>
            </div>
        @endif
    </div>

    @php
        $nextMeetingNumber = ($module->meetings->max('meeting_number') ?? 0) + 1;
        $canAddMeeting = $nextMeetingNumber <= 16;
    @endphp

    {{-- Main Workspace Canvas --}}
    <main id="kanvas-editor" class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">
                        Kanvas Penyusunan Modul LMS
                    </h1>
                    <p class="text-xs sm:text-sm text-stone-600 mt-1">
                        Susun pertemuan (1 s.d. 16) lengkap dengan judul topik agar mudah dikenali di katalog, lalu sisipkan materi teks, video, atau berkas.
                    </p>
                </div>

                <button type="button"
                        @click="openCreateMeetingModal()"
                        @disabled(! $canAddMeeting)
                        class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 disabled:bg-stone-300 disabled:text-stone-600 disabled:cursor-not-allowed text-white font-semibold text-xs sm:text-sm rounded-xl transition-colors duration-200 shadow-xs shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>{{ $canAddMeeting ? 'Tambah Pertemuan' : 'Batas 16 Pertemuan' }}</span>
                </button>
            </div>
        </div>

        @if ($module->meetings->isEmpty())
            <div class="bg-[#FDFCFA] rounded-2xl border-2 border-dashed border-[#D8D2C5] p-12 text-center shadow-xs">
                <div class="w-16 h-16 mx-auto bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center mb-4 border border-emerald-200">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h2 class="text-base font-bold text-stone-900">Belum Ada Pertemuan yang Dibuat</h2>
                <p class="text-xs sm:text-sm text-stone-600 max-w-md mx-auto mt-1 mb-6">
                    Mulailah dengan menambahkan Pertemuan 1 beserta judul topiknya agar struktur praktikum terbaca jelas di katalog.
                </p>
                <button type="button"
                        @click="openCreateMeetingModal()"
                        class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs sm:text-sm rounded-xl transition-colors duration-200 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Buat Pertemuan Pertama</span>
                </button>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($module->meetings as $meeting)
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-2xs overflow-hidden transition"
                         x-data="{ isOpen: true }">

                        <div class="px-5 py-4 bg-[#F4F1EA]/80 border-b border-[#E6E2D8] flex flex-wrap items-center justify-between gap-3">
                            @php
                                $isDistinctMeetingTitle = strtolower(trim((string) $meeting->title)) !== ('pertemuan ' . $meeting->meeting_number);
                            @endphp
                            <button type="button"
                                    @click="isOpen = !isOpen"
                                    :aria-expanded="isOpen ? 'true' : 'false'"
                                    class="flex items-center gap-3 min-h-[44px] min-w-0 flex-1 text-left rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                                <span class="inline-flex items-center justify-center px-2.5 h-8 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold shrink-0 font-mono">
                                    P{{ $meeting->meeting_number }}
                                </span>
                                <div class="min-w-0">
                                    @if ($isDistinctMeetingTitle)
                                        <span class="block text-xs font-semibold text-emerald-800">
                                            Pertemuan {{ $meeting->meeting_number }}
                                        </span>
                                    @endif
                                    <h2 class="text-base font-bold text-stone-900 truncate">
                                        {{ $meeting->title }}
                                    </h2>
                                    @if ($meeting->description)
                                        <p class="text-xs text-stone-600 truncate max-w-xl">
                                            {{ $meeting->description }}
                                        </p>
                                    @endif
                                </div>
                            </button>

                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-xs text-stone-700 font-semibold px-2.5 py-1 bg-[#FDFCFA] rounded-lg border border-[#E6E2D8]">
                                    {{ $meeting->items->count() }} Materi
                                </span>

                                <button type="button"
                                        @click="openEditMeetingModal({{ $meeting->id }}, {{ $meeting->meeting_number }}, {{ Js::from($meeting->title) }})"
                                        aria-label="Ubah judul Pertemuan {{ $meeting->meeting_number }}"
                                        title="Ubah Judul Pertemuan"
                                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] gap-1.5 px-2.5 py-2 text-stone-700 bg-[#FDFCFA] hover:bg-emerald-50 hover:text-emerald-800 border border-[#D8D2C5] rounded-xl text-xs font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span class="hidden sm:inline">Ubah Judul</span>
                                </button>

                                <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
                                    <button type="button"
                                            @click="open = !open"
                                            :aria-expanded="open ? 'true' : 'false'"
                                            class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold rounded-xl border border-emerald-200 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>Tambah Materi</span>
                                        <svg class="w-3 h-3 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <div x-show="open"
                                         @click.outside="open = false"
                                         x-cloak
                                         x-transition
                                         class="absolute right-0 mt-1.5 w-56 bg-[#FDFCFA] rounded-xl border border-[#E6E2D8] shadow-md py-1.5 z-20">

                                        <button type="button"
                                                @click="openAddItemModal({{ $meeting->id }}, {{ Js::from('Pertemuan ' . $meeting->meeting_number . ': ' . $meeting->title) }}, 'text'); open = false;"
                                                class="w-full min-h-[44px] text-left px-3.5 py-2 text-xs font-semibold text-stone-800 hover:bg-emerald-50 hover:text-emerald-900 flex items-center gap-2.5 transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </span>
                                            <span>Tambah Teks / Instruksi</span>
                                        </button>

                                        <button type="button"
                                                @click="openAddItemModal({{ $meeting->id }}, {{ Js::from('Pertemuan ' . $meeting->meeting_number . ': ' . $meeting->title) }}, 'video_link'); open = false;"
                                                class="w-full min-h-[44px] text-left px-3.5 py-2 text-xs font-semibold text-stone-800 hover:bg-amber-50 hover:text-amber-900 flex items-center gap-2.5 transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </span>
                                            <span>Tambah Video YouTube</span>
                                        </button>

                                        <button type="button"
                                                @click="openAddItemModal({{ $meeting->id }}, {{ Js::from('Pertemuan ' . $meeting->meeting_number . ': ' . $meeting->title) }}, 'file'); open = false;"
                                                class="w-full min-h-[44px] text-left px-3.5 py-2 text-xs font-semibold text-stone-800 hover:bg-[#F4F1EA] flex items-center gap-2.5 transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-[#F4F1EA] text-stone-700 border border-[#D8D2C5] flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                            </span>
                                            <span>Unggah Berkas (PDF/PPT)</span>
                                        </button>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('modules.builder.meetings.destroy', $meeting) }}"
                                      onsubmit="return confirm('Hapus {{ $meeting->title }} beserta seluruh materi di dalamnya?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            aria-label="Hapus {{ $meeting->title }}"
                                            title="Hapus Pertemuan"
                                            class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>

                                <button type="button"
                                        @click="isOpen = !isOpen"
                                        :aria-expanded="isOpen ? 'true' : 'false'"
                                        aria-label="Buka atau tutup daftar materi {{ $meeting->title }}"
                                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#E6E2D8]/50 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                                    <svg class="w-4 h-4 transform transition-transform duration-200" :class="{ 'rotate-180': isOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div x-show="isOpen" x-transition class="p-5 space-y-3">
                            @if ($meeting->items->isEmpty())
                                <div class="py-6 text-center bg-[#F4F1EA]/50 rounded-xl border border-dashed border-[#D8D2C5]">
                                    <p class="text-xs text-stone-600">
                                        Belum ada materi pembelajaran pada pertemuan ini.
                                    </p>
                                    <button type="button"
                                            @click="openAddItemModal({{ $meeting->id }}, {{ Js::from('Pertemuan ' . $meeting->meeting_number . ': ' . $meeting->title) }}, 'text')"
                                            class="mt-2 inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-800 hover:text-emerald-900 hover:bg-emerald-50 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>Sisipkan Materi Pertama</span>
                                    </button>
                                </div>
                            @else
                                <div class="space-y-2.5">
                                    @foreach ($meeting->items as $item)
                                        <div class="flex items-center justify-between gap-3 p-3.5 bg-[#F4F1EA] hover:bg-[#EAE5DA] rounded-xl border border-[#E6E2D8] transition-colors">
                                            <div class="flex items-center gap-3 min-w-0">
                                                @if ($item->type === 'text')
                                                    <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                    </div>
                                                @elseif ($item->type === 'video_link')
                                                    <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </div>
                                                @else
                                                    <div class="w-9 h-9 rounded-lg bg-[#FDFCFA] text-stone-700 border border-[#D8D2C5] flex items-center justify-center shrink-0">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                        </svg>
                                                    </div>
                                                @endif

                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $item->type === 'text' ? 'bg-emerald-100 text-emerald-900' : ($item->type === 'video_link' ? 'bg-amber-100 text-amber-900' : 'bg-[#FDFCFA] text-stone-700 border border-[#D8D2C5]') }}">
                                                            {{ $item->type === 'text' ? 'Teks Instruksi' : ($item->type === 'video_link' ? 'Video YouTube' : 'Berkas Lampiran') }}
                                                        </span>
                                                        <h3 class="text-sm font-semibold text-stone-900 truncate">
                                                            {{ $item->title }}
                                                        </h3>
                                                    </div>
                                                    @if ($item->content_body)
                                                        <p class="text-xs text-stone-600 truncate max-w-lg mt-0.5">
                                                            {{ Str::limit(strip_tags($item->content_body), 80) }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2 shrink-0">
                                                <form method="POST" action="{{ route('modules.builder.items.destroy', $item) }}"
                                                      onsubmit="return confirm('Hapus materi pembelajaran ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            aria-label="Hapus materi {{ $item->title }}"
                                                            title="Hapus Materi"
                                                            class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    {{-- Modal: Tambah Pertemuan Baru --}}
    <div x-show="activeModal === 'create-meeting'"
         x-cloak
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-create-meeting-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60">

        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-md max-w-lg w-full p-6"
             @click.outside="activeModal = null">

            <div class="flex items-center justify-between pb-4 border-b border-[#E6E2D8]">
                <div>
                    <h2 id="modal-create-meeting-title" class="text-lg font-bold text-stone-900">
                        Tambah Pertemuan {{ $nextMeetingNumber }}
                    </h2>
                    <p class="text-xs text-stone-600 mt-0.5">
                        Judul topik pertemuan akan tampil pada halaman katalog modul dan daftar isi LMS.
                    </p>
                </div>
                <button type="button" @click="activeModal = null" aria-label="Tutup jendela tambah pertemuan"
                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#F4F1EA] rounded-xl text-xl font-bold">
                    &times;
                </button>
            </div>

            <form method="POST" action="{{ route('modules.builder.meetings.store', $module) }}" class="pt-5 space-y-4">
                @csrf
                <input type="hidden" name="_meeting_form" value="create">

                <div>
                    <label for="create-meeting-title" class="block text-xs font-semibold text-stone-700 mb-1.5">
                        Judul Pertemuan {{ $nextMeetingNumber }} <span class="text-rose-700">*</span>
                    </label>
                    <input id="create-meeting-title"
                           type="text"
                           name="title"
                           value="{{ old('_meeting_form') === 'create' ? old('title') : '' }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Pengenalan HTML, CSS, dan Struktur Web"
                           class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="activeModal = null"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-xs sm:text-sm font-semibold text-stone-700 hover:bg-[#F4F1EA] rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors">
                        Simpan Pertemuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Ubah Judul Pertemuan --}}
    <div x-show="activeModal === 'edit-meeting'"
         x-cloak
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-edit-meeting-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60">

        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-md max-w-lg w-full p-6"
             @click.outside="activeModal = null">

            <div class="flex items-center justify-between pb-4 border-b border-[#E6E2D8]">
                <div>
                    <h2 id="modal-edit-meeting-title" class="text-lg font-bold text-stone-900" x-text="'Ubah Judul Pertemuan ' + editMeetingNumber"></h2>
                    <p class="text-xs text-stone-600 mt-0.5">
                        Perbarui judul topik pertemuan ini.
                    </p>
                </div>
                <button type="button" @click="activeModal = null" aria-label="Tutup jendela ubah judul pertemuan"
                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#F4F1EA] rounded-xl text-xl font-bold">
                    &times;
                </button>
            </div>

            <form method="POST" :action="editMeetingFormUrl" class="pt-5 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_meeting_form" value="edit">

                <div>
                    <label for="edit-meeting-title" class="block text-xs font-semibold text-stone-700 mb-1.5">
                        Judul Pertemuan <span class="text-rose-700">*</span>
                    </label>
                    <input id="edit-meeting-title"
                           type="text"
                           name="title"
                           x-model="editMeetingTitle"
                           required
                           maxlength="255"
                           placeholder="Contoh: Pengenalan HTML, CSS, dan Struktur Web"
                           class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="activeModal = null"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-xs sm:text-sm font-semibold text-stone-700 hover:bg-[#F4F1EA] rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Tambah Materi Pembelajaran --}}
    <div x-show="activeModal === 'add-item'"
         x-cloak
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-add-item-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60">

        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-md max-w-xl w-full p-6 overflow-hidden max-h-[90vh] overflow-y-auto"
             @click.outside="activeModal = null">

            <div class="flex items-center justify-between pb-4 border-b border-[#E6E2D8]">
                <div>
                    <h2 id="modal-add-item-title" class="text-lg font-bold text-stone-900">Sisipkan Materi Baru</h2>
                    <p class="text-xs text-stone-600 mt-0.5" x-text="targetMeetingTitle"></p>
                </div>
                <button type="button" @click="activeModal = null" aria-label="Tutup jendela tambah materi"
                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#F4F1EA] rounded-xl text-xl font-bold">
                    &times;
                </button>
            </div>

            <div>
                <div class="flex p-1 mt-4 bg-[#F4F1EA] border border-[#E6E2D8] rounded-xl gap-1">
                    <button type="button"
                            @click="activeTab = 'text'"
                            :class="activeTab === 'text' ? 'bg-[#FDFCFA] text-emerald-800 shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                            class="flex-1 min-h-[44px] px-2 py-2 text-xs font-semibold rounded-lg transition-colors text-center">
                        Teks / Instruksi
                    </button>
                    <button type="button"
                            @click="activeTab = 'video_link'"
                            :class="activeTab === 'video_link' ? 'bg-[#FDFCFA] text-amber-900 shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                            class="flex-1 min-h-[44px] px-2 py-2 text-xs font-semibold rounded-lg transition-colors text-center">
                        Video (YouTube / Drive)
                    </button>
                    <button type="button"
                            @click="activeTab = 'file'"
                            :class="activeTab === 'file' ? 'bg-[#FDFCFA] text-stone-900 shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                            class="flex-1 min-h-[44px] px-2 py-2 text-xs font-semibold rounded-lg transition-colors text-center">
                        Lampiran Berkas
                    </button>
                </div>

                {{-- Tab 1: Form Teks --}}
                <div x-show="activeTab === 'text'" class="pt-5">
                    <form method="POST" :action="addItemFormUrl">
                        @csrf
                        <input type="hidden" name="type" value="text">

                        <div class="space-y-4">
                            <div>
                                <label for="item-text-title" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                    Judul Materi Teks <span class="text-rose-700">*</span>
                                </label>
                                <input id="item-text-title" type="text" name="title" required placeholder="Contoh: Pengantar Konsep Relasi Database"
                                       class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600">
                            </div>

                            <div>
                                <label for="item-text-body" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                    Konten / Instruksi Perkuliahan <span class="text-rose-700">*</span>
                                </label>
                                <textarea id="item-text-body" name="content_body" rows="6" required placeholder="Tuliskan catatan, penjelasan konsep, atau instruksi langkah praktikum di sini..."
                                          class="w-full text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600"></textarea>
                            </div>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" @click="activeModal = null" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-xs font-semibold text-stone-700 hover:bg-[#F4F1EA] rounded-xl transition-colors">
                                    Batal
                                </button>
                                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors">
                                    Simpan Materi Teks
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Tab 2: Form Video Link --}}
                <div x-show="activeTab === 'video_link'" class="pt-5">
                    <form method="POST" :action="addItemFormUrl">
                        @csrf
                        <input type="hidden" name="type" value="video_link">

                        <div class="space-y-4">
                            <div>
                                <label for="item-video-title" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                    Judul Video Pembelajaran <span class="text-rose-700">*</span>
                                </label>
                                <input id="item-video-title" type="text" name="title" required placeholder="Contoh: Video Penjelasan Normalisasi Data"
                                       class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600">
                            </div>

                            <div>
                                <label for="item-video-url" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                    Tautan Video (YouTube atau Google Drive) <span class="text-rose-700">*</span>
                                </label>
                                <input id="item-video-url" type="url" name="video_url" required placeholder="https://www.youtube.com/watch?v=... atau https://drive.google.com/file/d/..."
                                       class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600">
                                <p class="mt-1.5 text-xs text-stone-600 leading-relaxed">
                                    Mendukung tautan YouTube maupun video Google Drive (pastikan akses file Drive diatur ke <span class="font-semibold text-stone-800">Siapa saja yang memiliki link</span>).
                                </p>
                            </div>

                            <div>
                                <label for="item-video-note" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                    Catatan / Ringkasan Video (Opsional)
                                </label>
                                <textarea id="item-video-note" name="content_body" rows="3" placeholder="Poin penting yang perlu diperhatikan saat menonton..."
                                          class="w-full text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600"></textarea>
                            </div>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" @click="activeModal = null" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-xs font-semibold text-stone-700 hover:bg-[#F4F1EA] rounded-xl transition-colors">
                                    Batal
                                </button>
                                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors">
                                    Simpan Video
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Tab 3: Form File Attachment --}}
                <div x-show="activeTab === 'file'" class="pt-5">
                    <form method="POST" :action="addItemFormUrl" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="type" value="file">

                        <div class="space-y-4">
                            <div>
                                <label for="item-file-title" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                    Judul Berkas / Bahan Kuliah <span class="text-rose-700">*</span>
                                </label>
                                <input id="item-file-title" type="text" name="title" required placeholder="Contoh: Slide Kuliah PPT Pertemuan 1"
                                       class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600">
                            </div>

                            <div>
                                <label for="item-file-upload" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                    Pilih Berkas (PDF, PPT, PPTX, DOCX, Gambar - maks. 10 MB) <span class="text-rose-700">*</span>
                                </label>
                                <input id="item-file-upload" type="file" name="file" required accept=".pdf,.ppt,.pptx,.docx,.png,.jpg,.jpeg,.webp"
                                       class="w-full min-h-[44px] text-xs text-stone-700 bg-[#FDFCFA] border border-[#D8D2C5] rounded-xl file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100">
                            </div>

                            <div>
                                <label for="item-file-note" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                    Keterangan Berkas (Opsional)
                                </label>
                                <textarea id="item-file-note" name="content_body" rows="2" placeholder="Petunjuk pengerjaan berkas pendukung..."
                                          class="w-full text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600"></textarea>
                            </div>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" @click="activeModal = null" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-xs font-semibold text-stone-700 hover:bg-[#F4F1EA] rounded-xl transition-colors">
                                    Batal
                                </button>
                                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors">
                                    Unggah Berkas
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Ajukan ke Kajur --}}
    <div x-show="activeModal === 'submit-kajur'"
         x-cloak
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-submit-kajur-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60">

        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-md max-w-md w-full p-6"
             @click.outside="activeModal = null">

            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4 border border-emerald-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h2 id="modal-submit-kajur-title" class="text-lg font-bold text-stone-900">Ajukan Modul ke Kajur?</h2>
            <p class="text-xs sm:text-sm text-stone-600 mt-2 leading-relaxed">
                Setelah diajukan, modul akan <strong>dikunci sementara (hanya bisa dilihat)</strong> agar Kepala Jurusan dapat meninjau materi yang telah Anda susun secara utuh.
            </p>

            <form method="POST" action="{{ route('modules.builder.submit', $module) }}" class="mt-6 flex items-center justify-end gap-2">
                @csrf
                <button type="button" @click="activeModal = null"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-xs sm:text-sm font-semibold text-stone-700 hover:bg-[#F4F1EA] rounded-xl transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors">
                    Ya, Ajukan Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        function lmsBuilder(config) {
            return {
                moduleTitle: config.initialTitle,
                saveStatus: 'Draft Tersimpan',
                isSaving: false,
                activeModal: @js($errors->any() && old('_meeting_form') === 'create' ? 'create-meeting' : null),
                targetMeetingId: null,
                targetMeetingTitle: '',
                activeTab: 'text',
                addItemFormUrl: '',
                editMeetingNumber: 1,
                editMeetingTitle: '',
                editMeetingFormUrl: '',

                openModal(name) {
                    this.activeModal = name;
                },

                openCreateMeetingModal() {
                    this.activeModal = 'create-meeting';
                    this.$nextTick(() => {
                        const el = document.getElementById('create-meeting-title');
                        if (el) el.focus();
                    });
                },

                openEditMeetingModal(meetingId, meetingNumber, title) {
                    this.editMeetingNumber = meetingNumber;
                    this.editMeetingTitle = title;
                    this.editMeetingFormUrl = '/builder/meetings/' + meetingId;
                    this.activeModal = 'edit-meeting';
                    this.$nextTick(() => {
                        const el = document.getElementById('edit-meeting-title');
                        if (el) el.focus();
                    });
                },

                openAddItemModal(meetingId, title, initialTab = 'text') {
                    this.targetMeetingId = meetingId;
                    this.targetMeetingTitle = title;
                    this.activeTab = initialTab;
                    this.addItemFormUrl = '/builder/meetings/' + meetingId + '/items';
                    this.activeModal = 'add-item';
                },

                async silentSave(explicit = false) {
                    this.isSaving = true;
                    try {
                        const response = await fetch(config.autosaveUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                title: this.moduleTitle,
                            }),
                        });

                        const data = await response.json();
                        if (response.ok && data.status === 'success') {
                            this.saveStatus = 'Tersimpan ' + (data.saved_at || '');
                        } else {
                            this.saveStatus = 'Gagal menyimpan';
                        }
                    } catch (e) {
                        this.saveStatus = 'Sambungan terputus';
                    } finally {
                        this.isSaving = false;
                    }
                }
            };
        }
    </script>
</body>
</html>
