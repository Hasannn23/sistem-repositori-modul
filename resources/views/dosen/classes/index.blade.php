<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                        Ruang Dosen
                    </span>
                    <span class="text-xs text-stone-600 font-medium">
                        Manajemen Kelas Praktikum
                    </span>
                </div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                    {{ __('Daftar Ruang Kelas') }}
                </h1>
                <p class="text-sm text-stone-600 mt-1">
                    Kelola ruang perkuliahan dan akses materi resmi Master Modul program studi.
                </p>
            </div>

            <div>
                <button
                    type="button"
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'create-class')"
                    class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Kelas Baru</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F4F1EA] min-h-screen" x-data="{ 
        copiedCode: null,
        copyToClipboard(code) {
            navigator.clipboard.writeText(code);
            this.copiedCode = code;
            setTimeout(() => { this.copiedCode = null; }, 2000);
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Notification --}}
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

            @if (session('info'))
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 flex items-start gap-3 shadow-xs">
                    <div class="p-1 bg-amber-100 text-amber-800 rounded-lg shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-amber-900">{{ session('info') }}</p>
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

            {{-- Ringkasan Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-[#FDFCFA] rounded-2xl p-5 border border-[#E6E2D8] shadow-xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-stone-600">Total Kelas Saya</span>
                        <p class="text-2xl font-extrabold text-stone-900 leading-none mt-1">{{ $classes->total() }}</p>
                    </div>
                </div>

                <div class="bg-[#FDFCFA] rounded-2xl p-5 border border-[#E6E2D8] shadow-xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-stone-600">Total Mahasiswa Terdaftar</span>
                        <p class="text-2xl font-extrabold text-stone-900 leading-none mt-1">{{ $totalStudents ?? 0 }}</p>
                    </div>
                </div>

                <div class="bg-[#FDFCFA] rounded-2xl p-5 border border-[#E6E2D8] shadow-xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#F4F1EA] text-stone-700 flex items-center justify-center shrink-0 border border-[#E6E2D8]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-stone-600">Status Dosen</span>
                        <p class="text-sm font-bold text-emerald-700 leading-none mt-1.5">Aktif &amp; Terverifikasi</p>
                    </div>
                </div>
            </div>

            {{-- Daftar Ruang Kelas (Grid) --}}
            @if ($classes->isEmpty())
                <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-12 text-center shadow-xs">
                    <div class="w-16 h-16 mx-auto bg-[#F4F1EA] text-stone-600 rounded-2xl flex items-center justify-center mb-4 border border-[#E6E2D8]">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-stone-900 mb-1">Belum Ada Ruang Kelas</h2>
                    <p class="text-sm text-stone-600 max-w-md mx-auto mb-6">
                        Anda belum membuka ruang kelas. Pilih mata kuliah jurusan dan buat ruang kelas untuk membagikan kode gabung kelas ke mahasiswa.
                    </p>
                    <button
                        type="button"
                        x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'create-class')"
                        class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Buat Kelas Pertama Sekarang</span>
                    </button>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($classes as $class)
                        <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-xs hover:shadow-md hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between overflow-hidden group">
                            <div class="p-6">
                                <div class="flex items-start justify-between gap-3 mb-4">
                                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                        <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span>{{ $class->students_count ?? $class->students->count() }} Mahasiswa</span>
                                    </span>
                                </div>

                                <h2 class="text-lg font-bold text-stone-900 group-hover:text-emerald-700 transition-colors line-clamp-2">
                                    {{ $class->course->name ?? 'Mata Kuliah Belum Terhubung' }}
                                </h2>

                                <div class="flex items-center gap-2 mt-1 mb-4 flex-wrap">
                                    <span class="text-sm font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-lg border border-emerald-200">
                                        {{ $class->name }}
                                    </span>
                                    @if ($class->course?->code)
                                        <span class="text-xs font-mono font-medium text-stone-600">
                                            ({{ $class->course->code }})
                                        </span>
                                    @endif
                                </div>

                                {{-- Box Kode Gabung Kelas --}}
                                <div class="bg-[#F4F1EA] rounded-xl p-3.5 border border-[#E6E2D8] mb-2">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="text-xs font-semibold text-stone-600">
                                            Kode Gabung Kelas
                                        </span>
                                        <span x-show="copiedCode === '{{ $class->referral_code }}'" 
                                              x-transition 
                                              class="text-xs font-bold text-emerald-700 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Tersalin!
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-xl font-extrabold tracking-widest text-emerald-800 select-all">
                                            {{ $class->referral_code }}
                                        </span>
                                        <button
                                            type="button"
                                            @click="copyToClipboard('{{ $class->referral_code }}')"
                                            class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2 bg-[#FDFCFA] hover:bg-emerald-50 text-stone-700 hover:text-emerald-800 border border-[#E6E2D8] hover:border-emerald-300 rounded-lg text-xs font-semibold shadow-2xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                                            title="Salin Kode Gabung Kelas {{ $class->referral_code }}">
                                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>Salin</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="px-6 py-4 bg-[#F4F1EA]/80 border-t border-[#E6E2D8] flex items-center justify-between gap-3">
                                @if ($class->course?->masterModule)
                                    <a href="{{ route('modules.lms', $class->course->masterModule->id) }}"
                                       class="flex-1 inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span>Buka Modul</span>
                                    </a>
                                @else
                                    <button type="button" disabled
                                            class="flex-1 inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2.5 bg-[#E6E2D8]/70 text-stone-600 border border-[#D8D2C5] font-semibold text-xs sm:text-sm rounded-xl cursor-not-allowed"
                                            title="Modul resmi mata kuliah ini belum ditetapkan oleh Program Studi">
                                        <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        <span>Menunggu Modul Resmi Prodi</span>
                                    </button>
                                @endif

                                <form method="POST" action="{{ route('classes.destroy', $class->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruang kelas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        aria-label="Hapus ruang kelas {{ $class->name }}"
                                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                                        title="Hapus Ruang Kelas">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $classes->links() }}
                </div>
            @endif

        </div>

        {{-- Modal Tambah Kelas Baru --}}
        <x-modal name="create-class" :show="$errors->any()" focusable maxWidth="lg">
            <form method="POST" action="{{ route('classes.store') }}">
                @csrf

                <div class="bg-[#F4F1EA] px-6 py-4 border-b border-[#E6E2D8] flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-stone-900">
                                Tambah Ruang Kelas Baru
                            </h2>
                            <p class="text-xs text-stone-600">
                                Buka ruang kelas untuk mata kuliah di jurusan Anda.
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        x-on:click="$dispatch('close')"
                        aria-label="Tutup modal tambah ruang kelas"
                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] text-stone-600 hover:text-stone-900 hover:bg-[#E6E2D8] rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <label for="course_id" class="block text-sm font-semibold text-stone-700 mb-1">
                            Mata Kuliah <span class="text-rose-600">*</span>
                        </label>
                        <select
                            name="course_id"
                            id="course_id"
                            required
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 @error('course_id') border-rose-300 focus:border-rose-500 focus:ring-rose-500 @enderror">
                            <option value="" disabled selected>-- Pilih Mata Kuliah Jurusan --</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c->id }}" {{ old('course_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->code }} - {{ $c->name }} ({{ $c->credit_hours }} SKS)
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <p class="text-xs text-rose-700 mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-semibold text-stone-700 mb-1">
                            Nama Ruang Kelas <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            required
                            value="{{ old('name') }}"
                            placeholder="Contoh: Kelas A, Praktikum 01, dll."
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600 @error('name') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror" />
                        @error('name')
                            <p class="text-xs text-rose-700 mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 flex items-start gap-3 text-amber-950">
                        <div class="p-1 bg-amber-100 text-amber-800 rounded-lg shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="text-xs space-y-1">
                            <p class="font-bold text-amber-950">Kode Gabung Kelas Otomatis</p>
                            <p class="text-amber-900 leading-relaxed">
                                Sistem otomatis membuat 6 karakter huruf kapital unik (misal: <span class="font-mono font-bold">A7KZ9X</span>) yang dapat dibagikan kepada mahasiswa untuk bergabung ke kelas ini.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-[#F4F1EA] px-6 py-4 border-t border-[#E6E2D8] flex items-center justify-end gap-3">
                    <button
                        type="button"
                        x-on:click="$dispatch('close')"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl border border-[#D8D2C5] text-sm font-semibold text-stone-700 hover:bg-[#FDFCFA] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm font-semibold shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Simpan Ruang Kelas</span>
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</x-app-layout>
