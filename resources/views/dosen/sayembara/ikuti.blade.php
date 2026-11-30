<x-app-layout title="Ikuti Sayembara Modul">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 min-h-[44px] py-1 text-xs font-semibold text-stone-600 hover:text-emerald-700 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        <span>Dasbor</span>
                    </a>
                    <span class="text-xs text-stone-600" aria-hidden="true">/</span>
                    <a href="{{ route('sayembaras.index') }}" class="text-xs font-semibold text-stone-600 hover:text-emerald-700 transition-colors">
                        Sayembara
                    </a>
                    <span class="text-xs text-stone-600" aria-hidden="true">/</span>
                    <a href="{{ route('sayembaras.show', $sayembara) }}" class="text-xs font-semibold text-stone-600 hover:text-emerald-700 transition-colors truncate max-w-[160px]">
                        {{ $sayembara->title }}
                    </a>
                    <span class="text-xs text-stone-600" aria-hidden="true">/</span>
                    <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                        Mulai Susun Modul
                    </span>
                </div>
                <h1 class="font-extrabold text-2xl text-stone-900 tracking-tight leading-tight">
                    Ikuti Sayembara Modul
                </h1>
                <p class="text-xs sm:text-sm text-stone-600 mt-1">
                    Mulai menyusun modul pembelajaran untuk mata kuliah <span class="font-semibold text-stone-900">{{ $sayembara->course->name }}</span> ({{ $sayembara->course->code }}).
                </p>
            </div>

            <div>
                <a href="{{ route('sayembaras.show', $sayembara) }}"
                   class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 rounded-xl border border-[#D8D2C5] text-xs sm:text-sm font-semibold text-stone-700 hover:bg-[#F4F1EA] bg-[#FDFCFA] transition-colors shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Kembali ke Detail Sayembara</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F4F1EA] min-h-screen">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Banner Info Sayembara --}}
            <div class="bg-[#FDFCFA] border border-[#E6E2D8] rounded-2xl p-5 shadow-xs flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 font-mono">
                            {{ $sayembara->course->code }}
                        </span>
                        <span class="text-xs text-stone-600 font-medium">
                            Batas Waktu: {{ $sayembara->end_date ? $sayembara->end_date->format('d M Y') : 'Selesai' }}
                        </span>
                    </div>
                    <h2 class="text-base font-bold text-stone-900">
                        {{ $sayembara->title }}
                    </h2>
                    @if (filled($sayembara->description))
                        <p class="text-xs text-stone-600 mt-1 line-clamp-2">
                            {{ $sayembara->description }}
                        </p>
                    @endif
                    @if ($sayembara->brochure_path)
                        <div class="mt-2.5">
                            <a href="{{ route('sayembaras.brochure', $sayembara) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 hover:underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>Unduh Panduan Pembuatan Modul</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs">
                    <div class="flex items-start gap-3">
                        <div class="p-1 bg-rose-100 text-rose-700 rounded-lg shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-rose-900">Periksa kembali data Anda:</p>
                            <ul class="list-disc list-inside text-xs text-rose-800 mt-1 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Form Inisiasi Sayembara (Judul Modul Otomatis dari Mata Kuliah) --}}
            <div class="bg-[#FDFCFA] border border-[#E6E2D8] rounded-2xl shadow-xs overflow-hidden">
                <div class="bg-[#F4F1EA]/80 border-b border-[#E6E2D8] px-6 py-4">
                    <h2 class="text-sm font-bold text-stone-900">Konfirmasi Mulai Susun Modul</h2>
                    <p class="text-xs text-stone-600 mt-0.5">
                        Nama modul otomatis mengikuti mata kuliah sayembara. Setelah konfirmasi, Anda langsung masuk ke Ruang Kerja Editor Modul.
                    </p>
                </div>

                <form method="POST" action="{{ route('sayembaras.participate', $sayembara) }}" class="p-6 sm:p-8 space-y-6">
                    @csrf

                    <div class="p-4 rounded-xl bg-[#F4F1EA] border border-[#E6E2D8]">
                        <span class="block text-xs font-semibold text-stone-600">Nama Modul Otomatis</span>
                        <p class="text-base font-bold text-stone-900 mt-1">
                            Modul Praktikum {{ $sayembara->course->name }}
                        </p>
                        <p class="text-xs text-stone-600 mt-0.5">
                            Kode Mata Kuliah: <span class="font-mono font-semibold text-stone-800">{{ $sayembara->course->code }}</span> &bull; {{ $sayembara->course->credit_hours }} SKS
                        </p>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-stone-800 mb-1.5">
                            Catatan Singkat Pendekatan Materi (Opsional)
                        </label>
                        <textarea
                            name="description"
                            id="description"
                            rows="3"
                            placeholder="Ringkasan singkat pokok bahasan atau pendekatan praktikum yang akan Anda susun..."
                            class="w-full text-sm rounded-xl border-[#D8D2C5] py-2.5 px-3.5 focus:border-emerald-700 focus:ring-emerald-700 placeholder:text-stone-600 @error('description') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror"
                        >{{ old('description') }}</textarea>
                        <p class="text-xs text-stone-600 mt-1">
                            Maksimal 2000 karakter. Memberikan gambaran singkat draf modul kepada Kepala Jurusan.
                        </p>
                        @error('description')
                            <p class="text-xs text-rose-700 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    @if (isset($myClasses) && $myClasses->isNotEmpty())
                        <div>
                            <label for="course_class_id" class="block text-sm font-semibold text-stone-800 mb-1.5">
                                Pautkan ke Ruang Kelas Anda (Opsional)
                            </label>
                            <select
                                name="course_class_id"
                                id="course_class_id"
                                class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] py-2.5 px-3.5 focus:border-emerald-700 focus:ring-emerald-700 text-stone-800"
                            >
                                <option value="">Tidak Dipautkan ke Kelas Tertentu</option>
                                @foreach ($myClasses as $class)
                                    <option value="{{ $class->id }}" {{ old('course_class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }} ({{ $class->referral_code }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-stone-600 mt-1">
                                Jika modul ini juga akan Anda gunakan langsung pada kelas Anda semester ini.
                            </p>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-[#E6E2D8] flex items-center justify-end gap-3">
                        <a href="{{ route('sayembaras.show', $sayembara) }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl border border-[#D8D2C5] text-xs sm:text-sm font-semibold text-stone-700 hover:bg-[#F4F1EA] transition-colors">
                            Batal
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] gap-2 px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-xs sm:text-sm rounded-xl transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <span>Mulai Susun Modul</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
