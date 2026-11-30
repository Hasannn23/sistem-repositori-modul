<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F4F1EA]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $module->title }} - PRISMA LMS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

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
@endphp
<body class="prisma-app h-full antialiased font-sans text-stone-900 bg-[#F4F1EA] flex flex-col overflow-hidden"
      x-data="lmsApp({{ Js::from($module->meetings) }}, {{ Js::from($module) }}, {{ Js::from($firstMeeting) }}, {{ Js::from($firstItem) }})"
      @keydown.escape.window="if (window.innerWidth < 768) sidebarOpen = false"
      x-cloak>

    <a href="#konten-materi"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:px-4 focus:py-2.5 focus:rounded-lg focus:bg-[#FDFCFA] focus:text-emerald-900 focus:font-bold focus:text-sm focus:ring-2 focus:ring-emerald-700">
        Lewati ke konten materi
    </a>

    {{-- Top Navigation Bar --}}
    <header class="h-16 bg-[#FDFCFA] border-b border-[#E6E2D8] shrink-0 px-4 sm:px-6 flex items-center justify-between z-20">
        <div class="flex items-center gap-3 min-w-0">
            <button type="button" @click="sidebarOpen = !sidebarOpen"
                    :aria-expanded="sidebarOpen ? 'true' : 'false'"
                    aria-label="Buka atau tutup daftar pertemuan"
                    class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#F4F1EA] rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                    title="Buka atau tutup daftar pertemuan">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                </svg>
            </button>

            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 font-mono">
                        {{ $module->course->code ?? ($module->courseClass->name ?? 'LMS Modul') }}
                    </span>
                    <span class="text-xs text-stone-600 hidden sm:inline">&bull;</span>
                    <span class="text-xs font-medium text-stone-600 truncate hidden sm:inline">
                        {{ $module->course->name ?? ($module->courseClass->name ?? '') }}
                    </span>
                </div>
                <h1 class="text-sm sm:text-base font-bold text-stone-900 truncate">
                    {{ $module->title }}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            @if (auth()->check() && auth()->user()->role !== 'super_admin' && (auth()->id() === $module->author_id || ($module->courseClass && $module->courseClass->dosen_id === auth()->id())))
                @if (in_array($module->status, ['draft', 'revision']) && !$module->is_master && (!$module->sayembara || $module->sayembara->status === 'open'))
                    <a href="{{ route('modules.builder', $module) }}"
                       class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition-colors">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span class="hidden sm:inline">Edit di Editor Modul</span>
                    </a>
                @elseif ($module->status === 'approved' || $module->is_master)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg" title="Modul resmi prodi bersifat permanen dan terkunci dari perubahan">
                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span class="hidden sm:inline">Modul Resmi Terkunci</span>
                    </span>
                @endif
            @elseif (auth()->check() && auth()->user()->role === 'super_admin')
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-stone-700 bg-[#F4F1EA] border border-[#E6E2D8] rounded-lg" title="Mode Hanya Lihat untuk Super Admin">
                    <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span class="hidden sm:inline">Mode Hanya Lihat</span>
                </span>
            @endif

            @php
                $userRole = auth()->user()->role ?? '';
                $prevUrl = url()->previous();
                $currUrl = url()->current();

                if ($userRole === 'mahasiswa') {
                    $prevPath = parse_url($prevUrl, PHP_URL_PATH) ?? '';
                    if ($prevUrl && $prevUrl !== $currUrl && str_starts_with($prevPath, '/student')) {
                        $backUrl = $prevUrl;
                    } else {
                        $joinedClassId = $module->course_class_id;
                        if (! $joinedClassId && $module->course_id) {
                            $joinedClassId = auth()->user()
                                ->joinedClasses()
                                ->where('course_id', $module->course_id)
                                ->value('course_classes.id');
                        }

                        $backUrl = $joinedClassId
                            ? route('student.class.show', $joinedClassId)
                            : route('student.classes.index');
                    }
                } else {
                    $hasValidPrev = $prevUrl && $prevUrl !== $currUrl && ! str_contains($prevUrl, '/lms');

                    if ($hasValidPrev) {
                        $backUrl = $prevUrl;
                    } elseif ($userRole === 'dosen') {
                        $backUrl = $module->sayembara_id
                            ? route('sayembaras.show', $module->sayembara_id)
                            : route('classes.index');
                    } elseif ($userRole === 'kajur') {
                        $backUrl = $module->sayembara_id
                            ? route('sayembaras.show', $module->sayembara_id)
                            : route('kajur.modules.index');
                    } elseif ($userRole === 'super_admin') {
                        $backUrl = route('modules.index');
                    } else {
                        $backUrl = route('dashboard');
                    }
                }
            @endphp
            <a href="{{ $backUrl }}"
               class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 text-xs font-semibold text-stone-700 hover:text-stone-900 hover:bg-[#F4F1EA] rounded-xl transition-colors border border-[#D8D2C5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </header>

    <div class="flex-1 flex overflow-hidden relative">
        {{-- Mobile Backdrop Overlay --}}
        <div x-show="sidebarOpen"
             x-transition.opacity
             @click="sidebarOpen = false"
             class="md:hidden fixed inset-0 top-16 bg-stone-900/45 z-20"></div>

        {{-- Sidebar Kiri: Daftar Pertemuan --}}
        <aside aria-label="Daftar pertemuan modul"
               class="bg-[#FDFCFA] flex flex-col shrink-0 transition-all duration-300 z-30 md:z-10 absolute md:static inset-y-0 left-0"
               :class="sidebarOpen ? 'w-72 sm:w-80 translate-x-0 border-r border-[#E6E2D8] shadow-sm md:shadow-none' : 'w-0 -translate-x-full md:translate-x-0 overflow-hidden border-r-0'">
            <div class="p-4 border-b border-[#E6E2D8] bg-[#F4F1EA]/50 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-xs font-bold text-stone-700">Struktur Pembelajaran</h2>
                    <span class="text-xs font-semibold text-emerald-700">{{ $module->meetings->count() }} Pertemuan Praktikum</span>
                </div>
                <button type="button" @click="expandAll = !expandAll; toggleAllMeetings()"
                        class="inline-flex items-center min-h-[44px] px-2 text-xs font-semibold text-stone-600 hover:text-emerald-800 transition-colors rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                        x-text="expandAll ? 'Ciutkan Semua' : 'Buka Semua'">
                </button>
            </div>

            <div class="flex-1 overflow-y-auto divide-y divide-[#E6E2D8]">
                @if ($module->meetings->isEmpty())
                    <div class="p-6 text-center text-xs text-stone-600">
                        <svg class="w-8 h-8 mx-auto text-stone-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Belum ada pertemuan LMS pada modul ini. Materi praktikum sedang disiapkan oleh Dosen pengampu.</span>
                    </div>
                @else
                    @foreach ($module->meetings as $meeting)
                        <div class="bg-[#FDFCFA]">
                            <button type="button"
                                    @click="toggleMeeting({{ $meeting->id }})"
                                    :aria-expanded="openMeetings.includes({{ $meeting->id }}) ? 'true' : 'false'"
                                    class="w-full min-h-[48px] text-left px-4 py-3 flex items-center justify-between gap-3 hover:bg-[#F4F1EA] transition-colors border-l-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-700"
                                    :class="openMeetings.includes({{ $meeting->id }}) ? 'border-emerald-700 bg-[#F4F1EA]/70' : 'border-transparent'">
                                <div class="min-w-0">
                                    <span class="text-xs font-bold text-emerald-700 block">
                                        Pertemuan {{ $meeting->meeting_number }}
                                    </span>
                                    <h3 class="text-xs sm:text-sm font-bold text-stone-900 truncate">{{ $meeting->title }}</h3>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                        {{ $meeting->items->count() }} item
                                    </span>
                                    <svg class="w-4 h-4 text-stone-600 transition-transform duration-200"
                                         :class="openMeetings.includes({{ $meeting->id }}) ? 'rotate-180 text-emerald-700' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </button>

                            <div x-show="openMeetings.includes({{ $meeting->id }})" x-transition>
                                <div class="bg-[#F4F1EA]/60 divide-y divide-[#E6E2D8]/80 py-1">
                                    @forelse ($meeting->items as $item)
                                        <button type="button"
                                                @click="selectItem({{ Js::from($item) }}, {{ Js::from($meeting) }})"
                                                class="w-full min-h-[44px] text-left px-5 py-2.5 flex items-center gap-3 transition-colors group text-xs border-l-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-700"
                                                :class="activeItem && activeItem.id === {{ $item->id }}
                                                        ? 'bg-emerald-50 text-emerald-900 border-emerald-700 font-bold'
                                                        : 'text-stone-700 hover:text-stone-900 hover:bg-[#EAE5DA] border-transparent'">

                                            <span class="shrink-0">
                                                @if ($item->type === 'text')
                                                    <svg class="w-4 h-4" :class="activeItem && activeItem.id === {{ $item->id }} ? 'text-emerald-700' : 'text-stone-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                @elseif ($item->type === 'video_link')
                                                    <svg class="w-4 h-4" :class="activeItem && activeItem.id === {{ $item->id }} ? 'text-emerald-700' : 'text-stone-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                @elseif ($item->type === 'file')
                                                    <svg class="w-4 h-4" :class="activeItem && activeItem.id === {{ $item->id }} ? 'text-emerald-700' : 'text-stone-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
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

        {{-- Kanvas Materi Kanan --}}
        <main id="konten-materi" class="flex-1 bg-[#F4F1EA] overflow-y-auto flex flex-col">
            <div class="px-4 sm:px-8 py-2.5 bg-[#FDFCFA] border-b border-[#E6E2D8] flex items-center justify-between text-xs text-stone-600">
                <div class="flex items-center gap-2 truncate">
                    <span class="font-semibold text-emerald-700" x-text="activeMeeting ? 'Pertemuan ' + activeMeeting.meeting_number : 'Halaman Baca Modul'"></span>
                    <span class="text-stone-600" aria-hidden="true">/</span>
                    <span class="font-medium text-stone-800 truncate" x-text="activeItem ? activeItem.title : 'Pilih Materi Pembelajaran'"></span>
                </div>

                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" @click="prevItem()" :disabled="!hasPrevItem()"
                            aria-label="Materi sebelumnya"
                            class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-lg hover:bg-[#F4F1EA] text-stone-700 disabled:opacity-30 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                            title="Materi Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" @click="nextItem()" :disabled="!hasNextItem()"
                            aria-label="Materi berikutnya"
                            class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-lg hover:bg-[#F4F1EA] text-stone-700 disabled:opacity-30 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                            title="Materi Berikutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex-1 p-4 sm:p-8 max-w-5xl mx-auto w-full">
                <x-author-profile-card :module="$module" />

                <template x-if="!activeItem">
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-12 text-center shadow-xs">
                        <div class="w-16 h-16 mx-auto bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center mb-4 border border-emerald-200">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-stone-900 mb-1">Selamat Datang di Halaman Baca Modul</h2>
                        <p class="text-sm text-stone-600 max-w-md mx-auto">
                            Pilih salah satu pertemuan di panel kiri untuk mulai membaca materi instruksi, menonton video pembelajaran, atau mengunduh berkas praktikum.
                        </p>
                    </div>
                </template>

                <template x-if="activeItem">
                    <div class="space-y-6">
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 shadow-xs">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold"
                                      :class="{
                                          'bg-emerald-50 text-emerald-800 border border-emerald-200': activeItem.type === 'text',
                                          'bg-amber-50 text-amber-900 border border-amber-200': activeItem.type === 'video_link',
                                          'bg-[#F4F1EA] text-stone-800 border border-[#D8D2C5]': activeItem.type === 'file',
                                      }">
                                    <span x-text="activeItem.type === 'text' ? 'Materi Bacaan' : (activeItem.type === 'video_link' ? 'Video Pembelajaran' : 'Berkas Lampiran')"></span>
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

                        <template x-if="activeItem.type === 'text'">
                            <article class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-10 shadow-xs font-reading">
                                <div class="prose prose-stone max-w-none prose-headings:font-bold prose-headings:text-stone-900 prose-p:text-stone-800 prose-p:leading-[1.85] prose-li:text-stone-800">
                                    <div class="whitespace-pre-line text-base sm:text-[17px] leading-[1.85] text-stone-800" x-text="activeItem.content_body"></div>
                                </div>
                            </article>
                        </template>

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
                                    <span>Tautan video pembelajaran:</span>
                                    <a :href="getVideoUrl(activeItem)" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center min-h-[44px] font-semibold text-emerald-700 hover:text-emerald-800 gap-1 hover:underline">
                                        <span x-text="getVideoUrl(activeItem).includes('drive.google.com') ? 'Buka di Google Drive' : 'Buka di YouTube / Tab Baru'"></span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </div>
                            </div>
                        </template>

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
                                            <p class="text-xs text-stone-600">Berkas pendukung materi praktikum (.pdf / dokumen)</p>
                                        </div>
                                    </div>

                                    <template x-if="activeItem.file_path">
                                        <a :href="'/modules/' + module.id + '/items/' + activeItem.id + '/download'" target="_blank" download
                                           class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2 shrink-0">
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

                        <div class="pt-6 border-t border-[#E6E2D8] flex items-center justify-between gap-3">
                            <button type="button" @click="prevItem()" :disabled="!hasPrevItem()"
                                    class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2.5 text-xs font-semibold rounded-xl border border-[#D8D2C5] bg-[#FDFCFA] text-stone-700 hover:bg-[#F4F1EA] disabled:opacity-30 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                <span>Materi Sebelumnya</span>
                            </button>

                            <button type="button" @click="nextItem()" :disabled="!hasNextItem()"
                                    class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2.5 text-xs font-semibold rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white disabled:opacity-30 transition-colors shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                <span>Materi Selanjutnya</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </main>
    </div>

    <script>
        function lmsApp(meetings, module, initialMeeting, initialItem) {
            return {
                meetings: meetings || [],
                module: module,
                sidebarOpen: true,
                expandAll: true,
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
                    if (window.innerWidth < 768) {
                        this.sidebarOpen = false;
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
