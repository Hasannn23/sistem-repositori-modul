<x-app-layout>
    <x-slot name="header">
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
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight">
                    {{ __('Buka Sayembara Modul Baru') }}
                </h1>
                <p class="text-xs sm:text-sm text-stone-600 mt-0.5">
                    Publikasikan sayembara penyusunan modul program studi beserta panduan atau rancangan studinya.
                </p>
            </div>
        </div>
    </x-slot>

    @php
        $coursesMap = $courses->mapWithKeys(fn ($c) => [$c->id => $c->name])->all();
        $initialMode = old('guide_mode', 'text');
    @endphp

    <div class="py-8"
         x-data="{
             coursesMap: {{ Js::from($coursesMap) }},
             selectedCourseId: '{{ old('course_id', '') }}',
             title: {{ Js::from(old('title', '')) }},
             titleManuallyEdited: {{ old('title') ? 'true' : 'false' }},
             guideMode: '{{ $initialMode }}',
             currentYear: '{{ now()->year }}',
             onCourseChange() {
                 const courseName = this.coursesMap[this.selectedCourseId];
                 if (courseName && (!this.titleManuallyEdited || this.title.trim() === '')) {
                     this.title = 'Sayembara Modul ' + courseName + ' - ' + this.currentYear;
                 }
             }
         }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-8 shadow-xs">
                <form method="POST" action="{{ route('sayembaras.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="guide_mode" :value="guideMode">

                    {{-- Pilih Mata Kuliah --}}
                    <div>
                        <label for="course_id" class="block text-sm font-semibold text-stone-700 mb-1.5">
                            Mata Kuliah (Program Studi) <span class="text-rose-600">*</span>
                        </label>
                        <select name="course_id" id="course_id" required
                                x-model="selectedCourseId"
                                @change="onCourseChange()"
                                class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 @error('course_id') border-rose-300 @enderror">
                            <option value="" disabled>-- Pilih Mata Kuliah --</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">
                                    {{ $course->code }} - {{ $course->name }} ({{ $course->credit_hours }} SKS) &bull; {{ $course->department->name ?? '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <p class="text-xs text-rose-700 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Judul Sayembara (Terisi Otomatis dari Mata Kuliah, Opsional Diedit) --}}
                    <div>
                        <label for="title" class="block text-sm font-semibold text-stone-700 mb-1.5">
                            Judul Sayembara <span class="text-xs font-normal text-stone-600">(Terisi otomatis dari mata kuliah, boleh disesuaikan)</span>
                        </label>
                        <input type="text" name="title" id="title"
                               x-model="title"
                               @input="titleManuallyEdited = true"
                               placeholder="Otomatis mengikuti mata kuliah yang dipilih..."
                               class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600 @error('title') border-rose-400 @enderror" />
                        <p class="text-xs text-stone-600 mt-1">
                            Berguna untuk membedakan periode semester atau pembaruan kurikulum mata kuliah yang sama.
                        </p>
                        @error('title')
                            <p class="text-xs text-rose-700 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Panduan Pembuatan Modul: Pilih Ketik Langsung, Unggah Berkas, atau Keduanya --}}
                    <div class="rounded-2xl border border-[#E6E2D8] bg-[#F4F1EA]/55 p-5 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold text-stone-900">
                                    Panduan Pembuatan Modul (Rancangan Studi / Poin Materi) <span class="text-rose-600">*</span>
                                </p>
                                <p class="text-xs text-stone-600 mt-0.5">
                                    Pilih metode penyampaian panduan untuk dosen penyusun: ketik langsung, unggah dokumen RPS/panduan, atau keduanya.
                                </p>
                            </div>
                        </div>

                        <div class="inline-flex flex-wrap items-center gap-1.5 p-1 bg-[#FDFCFA] border border-[#D8D2C5] rounded-xl">
                            <button type="button"
                                    @click="guideMode = 'text'"
                                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-xs font-bold transition-colors"
                                    :class="guideMode === 'text' ? 'bg-emerald-700 text-white shadow-2xs' : 'text-stone-700 hover:bg-[#F4F1EA]'">
                                Ketik Panduan Langsung
                            </button>
                            <button type="button"
                                    @click="guideMode = 'file'"
                                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-xs font-bold transition-colors"
                                    :class="guideMode === 'file' ? 'bg-emerald-700 text-white shadow-2xs' : 'text-stone-700 hover:bg-[#F4F1EA]'">
                                Unggah Berkas Panduan
                            </button>
                            <button type="button"
                                    @click="guideMode = 'both'"
                                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-xs font-bold transition-colors"
                                    :class="guideMode === 'both' ? 'bg-emerald-700 text-white shadow-2xs' : 'text-stone-700 hover:bg-[#F4F1EA]'">
                                Ketik &amp; Unggah Berkas
                            </button>
                        </div>

                        {{-- Input Ketik Panduan --}}
                        <div x-show="guideMode === 'text' || guideMode === 'both'" x-transition>
                            <label for="description" class="block text-sm font-semibold text-stone-700 mb-1.5">
                                Poin-Poin Panduan &amp; Rancangan Studi Modul
                                <span x-show="guideMode === 'text'" class="text-rose-600">*</span>
                            </label>
                            <textarea name="description" id="description" rows="5"
                                      :required="guideMode === 'text'"
                                      placeholder="Tuliskan poin-poin cakupan materi praktikum, jumlah pertemuan yang diharapkan, capaian pembelajaran, serta kriteria penilaian modul..."
                                      class="w-full rounded-xl border-[#D8D2C5] bg-[#FDFCFA] shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600 @error('description') border-rose-400 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-xs text-rose-700 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Input Unggah Berkas Panduan --}}
                        <div x-show="guideMode === 'file' || guideMode === 'both'" x-transition>
                            <label for="brochure" class="block text-sm font-semibold text-stone-700 mb-1.5">
                                Unggah Berkas Panduan / Rancangan Studi (PDF, DOC, DOCX, atau Gambar, maks. 5 MB)
                                <span x-show="guideMode === 'file'" class="text-rose-600">*</span>
                            </label>
                            <input type="file" name="brochure" id="brochure"
                                   accept=".pdf,.doc,.docx,image/*"
                                   :required="guideMode === 'file'"
                                   class="w-full min-h-[44px] text-sm text-stone-600 bg-[#FDFCFA] file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 cursor-pointer border border-[#D8D2C5] rounded-xl" />
                            <p class="text-xs text-stone-600 mt-1.5">
                                Berkas panduan akan langsung tersedia untuk diunduh oleh dosen peserta sayembara di jurusan Anda.
                            </p>
                            @error('brochure')
                                <p class="text-xs text-rose-700 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Periode Waktu --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-semibold text-stone-700 mb-1.5">
                                Tanggal Mulai Pengajuan <span class="text-rose-600">*</span>
                            </label>
                            <input type="date" name="start_date" id="start_date" required
                                   value="{{ old('start_date', now()->toDateString()) }}"
                                   class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 @error('start_date') border-rose-300 @enderror" />
                            @error('start_date')
                                <p class="text-xs text-rose-700 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-semibold text-stone-700 mb-1.5">
                                Batas Waktu Pengajuan <span class="text-rose-600">*</span>
                            </label>
                            <input type="date" name="end_date" id="end_date" required
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('end_date', now()->addWeeks(2)->toDateString()) }}"
                                   class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 @error('end_date') border-rose-300 @enderror" />
                            <p class="text-xs text-stone-600 mt-1">
                                Sayembara akan otomatis berstatus ditutup setelah tanggal batas waktu terlewat.
                            </p>
                            @error('end_date')
                                <p class="text-xs text-rose-700 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol Submit --}}
                    <div class="pt-4 border-t border-[#E6E2D8] flex items-center justify-end gap-3">
                        <a href="{{ route('sayembaras.index') }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl border border-[#D8D2C5] text-sm font-semibold text-stone-700 hover:bg-[#F4F1EA] transition-colors">
                            Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                            Publikasikan Sayembara
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
