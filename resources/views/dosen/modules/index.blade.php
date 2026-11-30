<x-app-layout :title="$selectedClass ? 'Modul ' . $selectedClass->name : 'Daftar Modul Praktikum'">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('classes.index') }}" class="inline-flex items-center gap-1 min-h-[44px] py-1 text-xs font-semibold text-emerald-700 hover:text-emerald-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 rounded-lg">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        <span>Daftar Kelas</span>
                    </a>
                    <span class="text-xs text-stone-600" aria-hidden="true">/</span>
                    <span class="text-xs text-stone-600 font-medium truncate max-w-xs">
                        {{ $selectedClass ? $selectedClass->name : 'Semua Modul' }}
                    </span>
                </div>
                <h1 class="font-bold text-2xl text-stone-900 leading-tight">
                    {{ $selectedClass ? 'Modul: ' . $selectedClass->name : 'Daftar Seluruh Modul Praktikum' }}
                </h1>
                <p class="text-sm text-stone-600 mt-1">
                    Unggah dokumen modul praktikum PDF atau tautan. Modul baru berstatus <span class="font-semibold text-amber-800 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">Draf</span> dan terkunci hingga disetujui Kepala Jurusan.
                </p>
            </div>

            <div>
                <button
                    type="button"
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'upload-module')"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                    <span>Unggah Modul Praktikum</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-10" x-data="{
        revisionModuleId: null,
        revisionModuleTitle: '',
        revisionKajurNotes: '',
        revisionFileType: 'pdf',
        revisionLinkUrl: '',
        openRevisionModal(id, title, notes, type, url) {
            this.revisionModuleId = id;
            this.revisionModuleTitle = title;
            this.revisionKajurNotes = notes;
            this.revisionFileType = type || 'pdf';
            this.revisionLinkUrl = url || '';
            $dispatch('open-modal', 'revise-module');
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3 shadow-xs">
                    <div class="p-1 bg-emerald-100 text-emerald-800 rounded-lg shrink-0 mt-0.5">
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
                    <div class="p-1 bg-rose-100 text-rose-800 rounded-lg shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-rose-900">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if ($selectedClass)
                <div class="bg-[#FDFCFA] rounded-2xl p-6 border border-[#E6E2D8] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-stone-600">Ruang Kelas Aktif</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    {{ $modules->count() }} Modul
                                </span>
                            </div>
                            <h2 class="text-xl font-bold text-stone-900 mt-0.5">{{ $selectedClass->name }}</h2>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 bg-[#F4F1EA] p-3 rounded-xl border border-[#E6E2D8]">
                        <div class="text-right">
                            <span class="block text-xs font-semibold text-stone-600">Kode Gabung Kelas</span>
                            <span class="font-mono text-base font-extrabold text-emerald-800 tracking-wider">{{ $selectedClass->referral_code }}</span>
                        </div>
                        <a href="{{ route('classes.index') }}"
                           aria-label="Pindah ruang kelas"
                           class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] text-stone-700 hover:text-stone-900 hover:bg-[#E6E2D8] rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                           title="Pindah Kelas">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @endif

            @if ($modules->isEmpty())
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-12 text-center shadow-xs">
                    <div class="w-16 h-16 mx-auto bg-[#F4F1EA] text-stone-700 rounded-2xl border border-[#E6E2D8] flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-stone-900 mb-1">Belum Ada Modul Praktikum</h2>
                    <p class="text-sm text-stone-600 max-w-md mx-auto mb-6">
                        Belum ada berkas modul PDF yang diunggah untuk {{ $selectedClass ? 'kelas ini' : 'seluruh kelas Anda' }}. Unggah modul praktikum pertama Anda sekarang.
                    </p>
                    <button
                        type="button"
                        x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'upload-module')"
                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                        <span>Unggah Modul PDF Pertama</span>
                    </button>
                </div>
            @else
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#E6E2D8] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-base text-stone-900">
                                Daftar Modul ({{ $modules->total() }})
                            </h2>
                            <span class="text-xs text-stone-600">
                                Berkas PDF atau Tautan Dokumen (Google Drive/URL)
                            </span>
                        </div>

                        <form method="GET" action="{{ route('modules.index') }}" class="flex items-center gap-2">
                            @if ($selectedClass)
                                <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                            @endif
                            <div class="relative">
                                <label for="search-dosen-modules" class="sr-only">Cari judul modul</label>
                                <input
                                    id="search-dosen-modules"
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari judul modul..."
                                    class="min-h-[44px] text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 py-2 pl-9 pr-3 focus:border-emerald-700 focus:ring-emerald-700 placeholder:text-stone-600"
                                />
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            @if(request('search'))
                                <a href="{{ route('modules.index', $selectedClass ? ['class_id' => $selectedClass->id] : []) }}"
                                   aria-label="Reset pencarian"
                                   class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] text-sm font-semibold text-stone-700 hover:text-stone-900 hover:bg-[#F4F1EA] rounded-xl transition-colors"
                                   title="Reset pencarian">
                                    &times;
                                </a>
                            @endif
                        </form>
                    </div>

                    <div class="overflow-hidden">
                        {{-- Mobile Card View --}}
                        <div class="block lg:hidden divide-y divide-[#E6E2D8]">
                            @foreach ($modules as $module)
                                @php
                                    $isLink = $module->storage_type === 'gdrive' || str_starts_with($module->file_path, 'http');
                                @endphp
                                <div class="p-4 hover:bg-[#F4F1EA]/60 transition-colors">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-start gap-2.5 min-w-0">
                                            <div class="w-8 h-8 rounded-lg {{ $isLink ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }} flex items-center justify-center shrink-0 mt-0.5">
                                                @if ($isLink)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <span class="font-bold text-stone-900 block leading-tight text-sm">{{ $module->title }}</span>
                                                @if (!$selectedClass)
                                                    <span class="text-xs text-stone-600 block mt-0.5">{{ $module->courseClass->name ?? '-' }}</span>
                                                @endif
                                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $isLink ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">{{ $isLink ? 'Tautan' : 'PDF' }}</span>
                                                    @if ($module->status === 'approved')
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">Disetujui</span>
                                                    @elseif ($module->status === 'waiting_review')
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">Menunggu Review</span>
                                                    @elseif ($module->status === 'revision')
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-800 border border-rose-200">Perlu Revisi</span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-[#F4F1EA] text-stone-700 border border-[#D8D2C5]">Draf</span>
                                                    @endif
                                                    @if ($module->is_locked)
                                                        <span class="text-xs text-stone-600">Terkunci</span>
                                                    @else
                                                        <span class="text-xs font-medium text-emerald-700">Terbuka</span>
                                                    @endif
                                                </div>
                                                @if ($module->status == 'revision' && ($module->revision_note || $module->kajur_notes))
                                                    <div class="mt-2 p-2.5 bg-rose-50 border border-rose-200 rounded-lg text-xs text-rose-900">
                                                        <strong>Catatan Kajur:</strong> {{ Str::limit($module->revision_note ?? $module->kajur_notes, 80) }}
                                                    </div>
                                                @endif
                                                <span class="text-xs text-stone-600 mt-1 block">{{ $module->created_at->format('d M Y, H:i') }}</span>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-end gap-2 shrink-0">
                                            @if ($module->status === 'draft')
                                                <form method="POST" action="{{ route('modules.submit', $module->id) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition-colors">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        <span>Ajukan</span>
                                                    </button>
                                                </form>
                                            @elseif ($module->status === 'revision')
                                                @if ($module->storage_type === 'lms' || $module->sayembara_id)
                                                    <a href="{{ route('dosen.modules.builder', $module->id) }}"
                                                       class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold shadow-xs transition-colors"
                                                       title="Lanjut Ubah Modul">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                        <span>Lanjut Ubah</span>
                                                    </a>
                                                @else
                                                    <button
                                                        type="button"
                                                        x-data=""
                                                        x-on:click.prevent="$dispatch('open-modal', 'revise-module-{{ $module->id }}')"
                                                        class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold shadow-xs transition-colors"
                                                        title="Unggah Perbaikan">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                        <span>Perbaiki</span>
                                                    </button>
                                                @endif
                                            @endif
                                            <div class="flex items-center gap-1.5">
                                                <a href="{{ route('modules.show', $module->id) }}"
                                                   target="_blank"
                                                   aria-label="{{ $isLink ? 'Buka tautan modul ' . $module->title : 'Lihat PDF modul ' . $module->title }}"
                                                   class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-xl border border-[#D8D2C5] text-stone-700 hover:bg-[#F4F1EA] transition-colors"
                                                   title="{{ $isLink ? 'Buka Tautan' : 'Lihat PDF' }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                                </a>
                                                <form method="POST" action="{{ route('modules.destroy', $module->id) }}" onsubmit="return confirm('Hapus modul ini?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            aria-label="Hapus modul {{ $module->title }}"
                                                            class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] text-stone-700 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition-colors"
                                                            title="Hapus Modul">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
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
                                        @if (!$selectedClass)
                                            <th class="py-3.5 px-6">Ruang Kelas</th>
                                        @endif
                                        <th class="py-3.5 px-6">Tipe &amp; Status</th>
                                        <th class="py-3.5 px-6">Akses</th>
                                        <th class="py-3.5 px-6">Tanggal Unggah</th>
                                        <th class="py-3.5 px-6 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E6E2D8] text-sm">
                                    @foreach ($modules as $module)
                                        @php
                                            $isLink = $module->storage_type === 'gdrive' || str_starts_with($module->file_path, 'http');
                                        @endphp
                                        <tr class="hover:bg-[#F4F1EA]/60 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-start gap-3">
                                                    @if ($isLink)
                                                        <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 flex items-center justify-center shrink-0 mt-0.5">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                                            </svg>
                                                        </div>
                                                    @else
                                                        <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 flex items-center justify-center shrink-0 mt-0.5">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0 flex-1">
                                                        <span class="font-bold text-stone-900 block leading-tight">
                                                            {{ $module->title }}
                                                        </span>
                                                        <span class="text-xs text-stone-600 font-mono mt-0.5 block truncate max-w-xs" title="{{ $module->file_path }}">
                                                            {{ $isLink ? $module->file_path : basename($module->file_path) }}
                                                        </span>

                                                        @if ($module->status == 'revision')
                                                            @if ($module->revision_note || $module->kajur_notes)
                                                                <div class="mt-2 p-2.5 bg-rose-50 border border-rose-200 rounded-lg text-xs text-rose-900 flex items-start gap-2 max-w-md">
                                                                    <svg class="w-4 h-4 text-rose-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                                    </svg>
                                                                    <div class="min-w-0">
                                                                        <strong class="font-semibold block text-rose-950">Catatan Revisi Kajur:</strong>
                                                                        <p class="whitespace-pre-line mt-0.5 text-rose-800">{{ $module->revision_note ?? $module->kajur_notes }}</p>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            @if (!$selectedClass)
                                                <td class="py-4 px-6 text-stone-700 font-medium">
                                                    {{ $module->courseClass->name ?? '-' }}
                                                </td>
                                            @endif

                                            <td class="py-4 px-6">
                                                <div class="flex flex-col gap-1.5 items-start">
                                                    @if ($isLink)
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                                            </svg>
                                                            Tautan
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                            PDF
                                                        </span>
                                                    @endif

                                                    @if ($module->status === 'approved')
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                            Disetujui
                                                        </span>
                                                    @elseif ($module->status === 'waiting_review')
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                            Menunggu Review
                                                        </span>
                                                    @elseif ($module->status === 'revision')
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-800 border border-rose-200">
                                                            Perlu Revisi
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F4F1EA] text-stone-700 border border-[#D8D2C5]">
                                                            Draf
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td class="py-4 px-6">
                                                @if ($module->is_locked)
                                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-700 bg-[#F4F1EA] border border-[#E6E2D8] px-2.5 py-1 rounded-lg">
                                                        <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                                        </svg>
                                                        <span>Terkunci</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg">
                                                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <span>Terbuka</span>
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="py-4 px-6 text-xs text-stone-600 whitespace-nowrap">
                                                {{ $module->created_at->format('d M Y, H:i') }}
                                            </td>

                                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                                <div class="inline-flex items-center gap-2">
                                                    @if ($module->status === 'draft')
                                                        <form method="POST" action="{{ route('modules.submit', $module->id) }}" class="inline">
                                                            @csrf
                                                            <button
                                                                type="submit"
                                                                class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-xs font-semibold shadow-xs transition-colors"
                                                                title="Ajukan ke Kajur">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                </svg>
                                                                <span>Ajukan ke Kajur</span>
                                                            </button>
                                                        </form>
                                                    @elseif ($module->status === 'revision')
                                                        @if ($module->storage_type === 'lms' || $module->sayembara_id)
                                                            <a href="{{ route('dosen.modules.builder', $module->id) }}"
                                                               class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-xs font-semibold shadow-xs transition-colors"
                                                               title="Lanjut Ubah Modul">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                                </svg>
                                                                <span>Lanjut Ubah Modul</span>
                                                            </a>
                                                        @else
                                                            <button
                                                                type="button"
                                                                x-data=""
                                                                x-on:click.prevent="$dispatch('open-modal', 'revise-module-{{ $module->id }}')"
                                                                class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3.5 py-2 rounded-xl bg-amber-700 hover:bg-amber-800 active:bg-amber-900 text-white text-xs font-semibold shadow-xs transition-colors"
                                                                title="Unggah Perbaikan">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                                </svg>
                                                                <span>Unggah Perbaikan</span>
                                                            </button>
                                                        @endif
                                                    @endif

                                                    <a href="{{ route('modules.lms', $module->id) }}"
                                                       class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3.5 py-2 rounded-xl border border-emerald-700 bg-emerald-50 text-xs font-bold text-emerald-800 hover:bg-emerald-100 transition-colors"
                                                       title="Buka Halaman Baca Modul">
                                                        <svg class="w-3.5 h-3.5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                        </svg>
                                                        <span>Buka Modul</span>
                                                    </a>

                                                    @if (!$module->is_locked || in_array($module->status, ['draft', 'revision']))
                                                        <a href="{{ route('modules.builder', $module->id) }}"
                                                           class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3.5 py-2 rounded-xl border border-amber-300 bg-amber-50 text-xs font-semibold text-amber-900 hover:bg-amber-100 transition-colors"
                                                           title="Susun Materi di Editor Modul">
                                                            <svg class="w-3.5 h-3.5 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                            </svg>
                                                            <span>Editor</span>
                                                        </a>
                                                    @endif

                                                    <a href="{{ route('modules.show', $module->id) }}" target="_blank"
                                                       class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3.5 py-2 rounded-xl border border-[#D8D2C5] hover:border-emerald-700 text-xs font-semibold text-stone-800 hover:text-emerald-800 hover:bg-emerald-50/50 transition-colors">
                                                        @if ($isLink)
                                                            <svg class="w-3.5 h-3.5 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                            </svg>
                                                            <span>Buka Tautan</span>
                                                        @else
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                            </svg>
                                                            <span>Lihat PDF</span>
                                                        @endif
                                                    </a>

                                                    <form method="POST" action="{{ route('modules.destroy', $module->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus modul praktikum ini?');" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            type="submit"
                                                            aria-label="Hapus modul {{ $module->title }}"
                                                            class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] text-stone-700 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition-colors"
                                                            title="Hapus Modul">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if ($modules->hasPages())
                        <div class="px-6 py-4 border-t border-[#E6E2D8] bg-[#F4F1EA]/50">
                            {{ $modules->links() }}
                        </div>
                    @endif
                </div>
            @endif

        </div>

        <!-- Modal Unggah Modul Praktikum -->
        <x-modal name="upload-module" :show="$errors->any()" focusable maxWidth="lg">
            <form method="POST" action="{{ route('modules.store') }}" enctype="multipart/form-data" x-data="{
                uploadType: 'pdf',
                fileName: '',
                fileSize: '',
                handleFileSelect(e) {
                    const file = e.target.files[0];
                    if (file) {
                        this.fileName = file.name;
                        this.fileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
                    } else {
                        this.fileName = '';
                        this.fileSize = '';
                    }
                }
            }">
                @csrf

                <div class="bg-[#F4F1EA] px-6 py-4 border-b border-[#E6E2D8] flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-stone-900">
                                Unggah Modul Praktikum
                            </h3>
                            <p class="text-xs text-stone-600">
                                Pilih metode unggah berkas PDF atau tautan modul.
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        aria-label="Tutup modal unggah modul"
                        x-on:click="$dispatch('close')"
                        class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#E6E2D8] rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <label for="course_class_id" class="block text-sm font-semibold text-stone-800 mb-1">
                            Ruang Kelas <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        @if ($selectedClass)
                            <input type="hidden" name="course_class_id" value="{{ $selectedClass->id }}">
                            <div class="p-3 bg-[#F4F1EA] rounded-xl border border-[#E6E2D8] text-sm font-semibold text-stone-900 flex items-center justify-between">
                                <span>{{ $selectedClass->name }}</span>
                                <span class="font-mono text-xs text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                    {{ $selectedClass->referral_code }}
                                </span>
                            </div>
                        @else
                            <select
                                name="course_class_id"
                                id="course_class_id"
                                required
                                class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 @error('course_class_id') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror">
                                <option value="" disabled selected>Pilih Ruang Kelas</option>
                                @foreach ($myClasses as $classItem)
                                    <option value="{{ $classItem->id }}" {{ old('course_class_id') == $classItem->id ? 'selected' : '' }}>
                                        {{ $classItem->name }} ({{ $classItem->referral_code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('course_class_id')
                                <p class="text-xs text-rose-700 mt-1.5">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-semibold text-stone-800 mb-1">
                            Judul Modul Praktikum <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            id="title"
                            required
                            value="{{ old('title') }}"
                            placeholder="Contoh: Modul 1: Dasar HTML, CSS, dan Git"
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600 @error('title') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror" />
                        @error('title')
                            <p class="text-xs text-rose-700 mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-stone-800 mb-1.5">
                            Tipe File <span class="text-rose-700" aria-hidden="true">*</span>
                        </span>
                        <div class="grid grid-cols-2 gap-3">
                            <label
                                @click="uploadType = 'pdf'"
                                :class="uploadType === 'pdf' ? 'border-emerald-700 bg-emerald-50/70 text-emerald-950 ring-2 ring-emerald-700/20' : 'border-[#D8D2C5] hover:border-stone-400 text-stone-800 bg-[#FDFCFA]'"
                                class="flex items-center gap-2.5 min-h-[44px] p-3 rounded-xl border cursor-pointer transition-colors">
                                <input type="radio" name="file_type" value="pdf" x-model="uploadType" class="text-emerald-700 focus:ring-emerald-700">
                                <input type="hidden" name="upload_type" :value="uploadType">
                                <div>
                                    <span class="block text-xs sm:text-sm font-bold">PDF</span>
                                    <span class="block text-xs text-stone-600">Unggah file .pdf</span>
                                </div>
                            </label>

                            <label
                                @click="uploadType = 'link'"
                                :class="uploadType === 'link' ? 'border-emerald-700 bg-emerald-50/70 text-emerald-950 ring-2 ring-emerald-700/20' : 'border-[#D8D2C5] hover:border-stone-400 text-stone-800 bg-[#FDFCFA]'"
                                class="flex items-center gap-2.5 min-h-[44px] p-3 rounded-xl border cursor-pointer transition-colors">
                                <input type="radio" name="file_type" value="link" x-model="uploadType" class="text-emerald-700 focus:ring-emerald-700">
                                <div>
                                    <span class="block text-xs sm:text-sm font-bold">Tautan</span>
                                    <span class="block text-xs text-stone-600">Google Drive / URL</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div x-show="uploadType === 'pdf'">
                        <label for="file" class="block text-sm font-semibold text-stone-800 mb-1">
                            Berkas File Modul (PDF, Maks. 5MB) <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-xl transition-colors border-[#D8D2C5] hover:border-emerald-700 bg-[#F4F1EA]/50 @error('file') border-rose-400 @enderror">
                            <div class="space-y-2 text-center">
                                <div class="w-10 h-10 mx-auto text-emerald-700">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                </div>
                                <div class="flex text-sm text-stone-700 justify-center">
                                    <label for="file" class="relative cursor-pointer rounded-md font-semibold text-emerald-700 hover:text-emerald-900 focus-within:ring-2 focus-within:ring-emerald-700 focus-within:ring-offset-2">
                                        <span>Pilih file PDF</span>
                                        <input
                                            id="file"
                                            name="file"
                                            type="file"
                                            accept=".pdf"
                                            :required="uploadType === 'pdf'"
                                            @change="handleFileSelect"
                                            class="sr-only">
                                    </label>
                                    <p class="pl-1">atau seret ke sini</p>
                                </div>
                                <p class="text-xs text-stone-600">
                                    Hanya dokumen berkas .PDF (maksimal 5 MB)
                                </p>
                                <template x-if="fileName">
                                    <div class="mt-2 inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 text-emerald-900 rounded-lg text-xs font-semibold border border-emerald-200">
                                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span x-text="fileName"></span>
                                        <span class="text-emerald-800" x-text="'(' + fileSize + ')'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                        @error('file')
                            <p class="text-xs text-rose-700 mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div x-show="uploadType === 'link'" x-cloak>
                        <label for="link_url" class="block text-sm font-semibold text-stone-800 mb-1">
                            Tautan Modul (Google Drive / Web) <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </div>
                            <input
                                type="url"
                                name="link_url"
                                id="link_url"
                                :required="uploadType === 'link'"
                                value="{{ old('link_url') }}"
                                placeholder="Contoh: https://drive.google.com/file/d/... atau https://..."
                                class="w-full min-h-[44px] pl-10 rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 pr-3.5 placeholder:text-stone-600 @error('link_url') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror"
                            />
                        </div>
                        <p class="text-xs text-stone-600 mt-1.5">
                            Jika menggunakan tautan Google Drive, pastikan izin akses tautan telah diatur ke "Siapa saja yang memiliki link".
                        </p>
                        @error('link_url')
                            <p class="text-xs text-rose-700 mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-3 text-amber-950">
                        <div class="p-1 bg-amber-100 text-amber-800 rounded-lg shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="text-xs space-y-0.5">
                            <p class="font-bold text-amber-950">Ketentuan Alur Modul</p>
                            <p class="text-amber-900 leading-relaxed">
                                Modul otomatis disimpan dengan status <span class="font-bold">Draf</span> dan <span class="font-bold">Terkunci</span> hingga diajukan dan disetujui oleh Kepala Jurusan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-[#F4F1EA] px-6 py-4 border-t border-[#E6E2D8] flex items-center justify-end gap-3">
                    <button
                        type="button"
                        x-on:click="$dispatch('close')"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl border border-[#D8D2C5] bg-[#FDFCFA] text-sm font-semibold text-stone-800 hover:bg-[#E6E2D8] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm font-semibold shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                        <span>Unggah Modul</span>
                    </button>
                </div>
            </form>
        </x-modal>

        <!-- Modal Perbaikan Revisi Modul -->
        @foreach ($modules as $module)
            @if ($module->status === 'revision')
                <x-modal name="revise-module-{{ $module->id }}" focusable maxWidth="lg">
                    <form method="POST" action="{{ route('modules.updateRevision', $module->id) }}" enctype="multipart/form-data" class="p-0" x-data="{
                        revisionType: '{{ in_array($module->storage_type, ['link', 'gdrive']) ? 'link' : 'pdf' }}'
                    }">
                        @csrf

                        <div class="bg-[#F4F1EA] px-6 py-4 border-b border-[#E6E2D8] flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-stone-900">
                                        Perbaiki Revisi Modul
                                    </h3>
                                    <p class="text-xs text-stone-600">
                                        Unggah berkas perbaikan PDF atau tautan modul praktikum.
                                    </p>
                                </div>
                            </div>
                            <button
                                type="button"
                                aria-label="Tutup modal perbaikan revisi"
                                x-on:click="$dispatch('close')"
                                class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#E6E2D8] rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="p-6 space-y-4">
                            <div>
                                <span class="text-xs font-semibold text-stone-600 block">Judul Modul:</span>
                                <p class="text-sm font-bold text-stone-900 mt-0.5">{{ $module->title }}</p>
                            </div>

                            @if ($module->kajur_notes)
                                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-900">
                                    <strong class="font-semibold block text-rose-950">Catatan Revisi dari Kajur:</strong>
                                    <p class="whitespace-pre-line mt-1 text-rose-800">{{ $module->kajur_notes }}</p>
                                </div>
                            @endif

                            <div>
                                <span class="block text-sm font-semibold text-stone-800 mb-1.5">
                                    Tipe File <span class="text-rose-700" aria-hidden="true">*</span>
                                </span>
                                <div class="grid grid-cols-2 gap-3">
                                    <label
                                        @click="revisionType = 'pdf'"
                                        :class="revisionType === 'pdf' ? 'border-amber-700 bg-amber-50/70 text-amber-950 ring-2 ring-amber-700/20' : 'border-[#D8D2C5] hover:border-stone-400 text-stone-800 bg-[#FDFCFA]'"
                                        class="flex items-center gap-2.5 min-h-[44px] p-3 rounded-xl border cursor-pointer transition-colors">
                                        <input type="radio" name="file_type" value="pdf" x-model="revisionType" class="text-amber-700 focus:ring-amber-700">
                                        <input type="hidden" name="upload_type" :value="revisionType">
                                        <div>
                                            <span class="block text-xs sm:text-sm font-bold">PDF</span>
                                            <span class="block text-xs text-stone-600">Unggah file .pdf</span>
                                        </div>
                                    </label>

                                    <label
                                        @click="revisionType = 'link'"
                                        :class="revisionType === 'link' ? 'border-amber-700 bg-amber-50/70 text-amber-950 ring-2 ring-amber-700/20' : 'border-[#D8D2C5] hover:border-stone-400 text-stone-800 bg-[#FDFCFA]'"
                                        class="flex items-center gap-2.5 min-h-[44px] p-3 rounded-xl border cursor-pointer transition-colors">
                                        <input type="radio" name="file_type" value="link" x-model="revisionType" class="text-amber-700 focus:ring-amber-700">
                                        <div>
                                            <span class="block text-xs sm:text-sm font-bold">Tautan</span>
                                            <span class="block text-xs text-stone-600">Google Drive / URL</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div x-show="revisionType === 'pdf'">
                                <label for="rev_file_{{ $module->id }}" class="block text-sm font-semibold text-stone-800 mb-1">
                                    Berkas File Perbaikan (PDF, Maks. 5MB) <span class="text-rose-700" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="rev_file_{{ $module->id }}"
                                    type="file"
                                    name="file"
                                    accept=".pdf"
                                    :required="revisionType === 'pdf'"
                                    class="block w-full min-h-[44px] text-xs text-stone-700 border border-[#D8D2C5] rounded-xl cursor-pointer bg-[#F4F1EA] p-2.5 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200"
                                />
                            </div>

                            <div x-show="revisionType === 'link'" x-cloak>
                                <label for="rev_link_url_{{ $module->id }}" class="block text-sm font-semibold text-stone-800 mb-1">
                                    Tautan Modul (URL) <span class="text-rose-700" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="url"
                                    name="link_url"
                                    id="rev_link_url_{{ $module->id }}"
                                    value="{{ in_array($module->storage_type, ['link', 'gdrive']) ? $module->file_path : '' }}"
                                    :required="revisionType === 'link'"
                                    placeholder="https://..."
                                    class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-amber-700 focus:ring-amber-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600"
                                />
                            </div>
                        </div>

                        <div class="bg-[#F4F1EA] px-6 py-4 border-t border-[#E6E2D8] flex items-center justify-end gap-3">
                            <button
                                type="button"
                                x-on:click="$dispatch('close')"
                                class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl border border-[#D8D2C5] bg-[#FDFCFA] text-sm font-semibold text-stone-800 hover:bg-[#E6E2D8] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                                Batal
                            </button>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-xl bg-amber-700 hover:bg-amber-800 active:bg-amber-900 text-white text-sm font-semibold shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 focus-visible:ring-offset-2">
                                <span>Unggah Perbaikan</span>
                            </button>
                        </div>
                    </form>
                </x-modal>
            @endif
        @endforeach
    </div>
</x-app-layout>
