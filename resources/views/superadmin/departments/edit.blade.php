<x-app-layout title="Ubah Jurusan">
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('departments.index') }}"
                aria-label="Kembali ke Daftar Jurusan"
                class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-xl text-stone-600 hover:text-stone-900 hover:bg-[#F4F1EA] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                title="Kembali ke Daftar Jurusan"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="font-bold text-2xl text-stone-900 leading-tight">
                    Ubah Jurusan
                </h1>
                <p class="mt-0.5 text-sm text-stone-600">
                    Perbarui data jurusan dan fakultas naungan.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-8 shadow-xs">
                <form action="{{ route('departments.update', $department) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="faculty_id" class="block text-sm font-semibold text-stone-800 mb-1.5">
                            Fakultas <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        <select
                            name="faculty_id"
                            id="faculty_id"
                            required
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 @error('faculty_id') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror"
                        >
                            <option value="">Pilih Fakultas</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty->id }}" {{ old('faculty_id', $department->faculty_id) == $faculty->id ? 'selected' : '' }}>
                                    {{ $faculty->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('faculty_id')
                            <p class="mt-1.5 text-xs text-rose-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-semibold text-stone-800 mb-1.5">
                            Nama Jurusan / Program Studi <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $department->name) }}"
                            placeholder="Contoh: Teknik Informatika"
                            required
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600 @error('name') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs text-rose-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-[#E6E2D8] flex items-center justify-end gap-3">
                        <a
                            href="{{ route('departments.index') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl border border-[#D8D2C5] bg-[#FDFCFA] text-sm font-semibold text-stone-800 hover:bg-[#F4F1EA] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                        >
                            Batal
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Perbarui Jurusan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
