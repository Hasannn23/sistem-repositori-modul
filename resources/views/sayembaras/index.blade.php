<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight">
                    {{ __('Sayembara Penyusunan Modul') }}
                </h1>
                <p class="text-xs sm:text-sm text-stone-600 mt-1">
                    @if (auth()->user()->role === 'dosen')
                        Daftar sayembara terbuka di program studi Anda serta riwayat sayembara selesai yang pernah Anda ikuti.
                    @else
                        Pemilihan modul praktikum terbaik program studi untuk menetapkan Master Modul resmi.
                    @endif
                </p>
            </div>

            @if (auth()->user()->role === 'kajur')
                <div>
                    <a href="{{ route('sayembaras.create') }}"
                       class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Buka Sayembara Baru</span>
                    </a>
                </div>
            @endif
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

            {{-- Filter & Pencarian --}}
            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-4 sm:p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="inline-flex flex-wrap items-center gap-1.5 p-1 bg-[#F4F1EA] rounded-xl border border-[#E6E2D8]">
                    <a href="{{ route('sayembaras.index', array_filter(['search' => $search])) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ empty($status) ? 'bg-[#FDFCFA] text-stone-900 shadow-xs' : 'text-stone-600 hover:text-stone-900' }}">
                        Semua
                    </a>
                    <a href="{{ route('sayembaras.index', array_filter(['status' => 'open', 'search' => $search])) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $status === 'open' ? 'bg-[#FDFCFA] text-emerald-800 shadow-xs font-bold' : 'text-stone-600 hover:text-stone-900' }}">
                        Terbuka
                    </a>
                    <a href="{{ route('sayembaras.index', array_filter(['status' => 'closed', 'search' => $search])) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $status === 'closed' ? 'bg-[#FDFCFA] text-stone-900 shadow-xs font-bold' : 'text-stone-600 hover:text-stone-900' }}">
                        {{ auth()->user()->role === 'dosen' ? 'Riwayat Saya' : 'Riwayat Ditutup' }}
                    </a>
                </div>

                <form method="GET" action="{{ route('sayembaras.index') }}" class="flex items-center gap-2 w-full lg:w-auto">
                    @if ($status)
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <div class="relative flex-1 sm:w-72">
                        <label for="sayembara-search" class="sr-only">Cari sayembara atau mata kuliah</label>
                        <input id="sayembara-search" type="text" name="search" value="{{ $search }}"
                               placeholder="Cari sayembara atau mata kuliah..."
                               class="w-full min-h-[44px] text-sm pl-9 pr-3 py-2 rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 placeholder:text-stone-600 focus:border-emerald-700 focus:ring-emerald-700">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-semibold rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        Cari
                    </button>
                    @if ($search)
                        <a href="{{ route('sayembaras.index', array_filter(['status' => $status])) }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 text-xs font-semibold text-stone-700 bg-[#F4F1EA] hover:bg-[#E6E2D8] border border-[#E6E2D8] rounded-xl transition-colors">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- List Sayembara Cards --}}
            @if ($sayembaras->isEmpty())
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-12 text-center shadow-xs">
                    <div class="w-16 h-16 mx-auto bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center mb-4 border border-emerald-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-stone-900 mb-1">
                        @if ($search)
                            Sayembara Tidak Ditemukan
                        @elseif ($status === 'closed' && auth()->user()->role === 'dosen')
                            Belum Ada Riwayat Sayembara yang Diikuti
                        @elseif ($status === 'closed')
                            Belum Ada Riwayat Sayembara Ditutup
                        @else
                            Belum Ada Sayembara Terbuka
                        @endif
                    </h2>
                    <p class="text-sm text-stone-600 max-w-md mx-auto mb-6">
                        @if ($search)
                            Tidak ada sayembara yang cocok dengan kata kunci pencarian &ldquo;{{ $search }}&rdquo;.
                        @elseif ($status === 'closed' && auth()->user()->role === 'dosen')
                            Halaman riwayat ini hanya menampilkan sayembara selesai yang pernah Anda ikuti.
                        @elseif ($status === 'closed')
                            Belum ada sayembara yang telah ditutup pada program studi Anda.
                        @else
                            Saat ini belum ada sayembara penyusunan modul yang sedang terbuka untuk program studi Anda.
                        @endif
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        @if ($search || $status)
                            <a href="{{ route('sayembaras.index') }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#F4F1EA] hover:bg-[#E6E2D8] text-stone-800 border border-[#D8D2C5] font-semibold text-sm rounded-xl transition-colors">
                                Tampilkan Semua Sayembara
                            </a>
                        @endif
                        @if (auth()->user()->role === 'kajur')
                            <a href="{{ route('sayembaras.create') }}"
                               class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Buka Sayembara Pertama</span>
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($sayembaras as $item)
                        @php
                            $masterModule = $item->modules->firstWhere('is_master', true);
                            $myWon = auth()->user()->role === 'dosen' && $masterModule && $masterModule->author_id === auth()->id();
                        @endphp
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 shadow-xs hover:shadow-md hover:border-emerald-300 transition-all flex flex-col justify-between group">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->status === 'open' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]' }}">
                                            {{ $item->status === 'open' ? 'Terbuka' : 'Ditutup' }}
                                        </span>

                                        @if ($item->status === 'closed')
                                            @if ($myWon)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-[#BA8A30] text-[#03261A]">
                                                    Terpilih sebagai Master
                                                </span>
                                            @elseif (auth()->user()->role === 'dosen')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                    Anda Berpartisipasi
                                                </span>
                                            @elseif ($masterModule)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                    Master: {{ $masterModule->author?->name ?? 'Ditetapkan' }}
                                                </span>
                                            @elseif ($item->isExpired())
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-800 border border-rose-200">
                                                    Batas Waktu Berakhir
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                    <span class="text-xs text-stone-600 font-medium">
                                        {{ $item->modules_count }} Modul Diajukan
                                    </span>
                                </div>

                                <h2 class="text-lg font-bold text-stone-900 group-hover:text-emerald-700 transition-colors">
                                    <a href="{{ route('sayembaras.show', $item) }}" class="hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 rounded">
                                        {{ $item->title }}
                                    </a>
                                </h2>

                                <div class="mt-2.5 flex items-center gap-2 text-xs text-emerald-800 font-semibold bg-emerald-50/70 p-2.5 rounded-xl border border-emerald-200/70">
                                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    <span>{{ $item->course->name ?? 'Mata Kuliah' }} ({{ $item->course->code ?? '-' }}) &bull; {{ $item->course->credit_hours ?? 0 }} SKS</span>
                                </div>

                                @if (filled($item->description))
                                    <p class="text-xs sm:text-sm text-stone-600 mt-3 line-clamp-2 leading-relaxed">
                                        {{ $item->description }}
                                    </p>
                                @elseif ($item->brochure_path)
                                    <p class="text-xs sm:text-sm text-emerald-800 font-medium mt-3 leading-relaxed">
                                        Panduan pembuatan modul tersedia pada dokumen rancangan studi terlampir.
                                    </p>
                                @endif

                                <div class="mt-4 pt-3 border-t border-[#E6E2D8] flex items-center">
                                    <x-sayembara-participants :sayembara="$item" :variant="auth()->user()->role === 'kajur' ? 'kajur' : 'dosen'" />
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-[#E6E2D8] flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <span class="text-stone-600 block">Batas Waktu:</span>
                                    <span class="font-bold text-stone-900">{{ $item->end_date ? $item->end_date->format('d M Y') : '-' }}</span>
                                </div>
                                <a href="{{ route('sayembaras.show', $item) }}"
                                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold rounded-xl transition-colors shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-1">
                                    Detail Sayembara
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $sayembaras->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
