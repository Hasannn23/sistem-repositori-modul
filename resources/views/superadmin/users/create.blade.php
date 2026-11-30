<x-app-layout title="Tambah Pengguna">
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('users.index') }}"
                aria-label="Kembali ke Daftar Pengguna"
                class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-xl text-stone-600 hover:text-stone-900 hover:bg-[#F4F1EA] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                title="Kembali ke Daftar Pengguna"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="font-bold text-2xl text-stone-900 leading-tight">
                    Tambah Pengguna Baru
                </h1>
                <p class="mt-0.5 text-sm text-stone-600">
                    Daftarkan akun pengguna baru beserta pengaturan peran dan jurusan.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-8 shadow-xs">

                <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-3 text-amber-900">
                    <div class="p-1.5 bg-amber-100 text-amber-800 rounded-lg shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="text-xs space-y-1">
                        <p class="font-bold text-amber-950">Informasi Kata Sandi Bawaan</p>
                        <p class="text-amber-900 leading-relaxed">
                            Pengguna baru yang dibuat dari halaman ini otomatis memiliki kata sandi bawaan: <span class="font-mono font-bold bg-amber-100 px-1.5 py-0.5 rounded text-amber-950">password</span>. Kata sandi akun Portal Akademik tetap dikelola melalui SIAKAD.
                        </p>
                    </div>
                </div>

                <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold text-stone-800 mb-1.5">
                            Nama Lengkap <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Dr. Budi Santoso, M.Kom."
                            required
                            autofocus
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600 @error('name') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs text-rose-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-stone-800 mb-1.5">
                            Alamat Email <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            placeholder="Contoh: budi.santoso@kampus.ac.id"
                            required
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 placeholder:text-stone-600 @error('email') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-semibold text-stone-800 mb-1.5">
                            Peran / Hak Akses <span class="text-rose-700" aria-hidden="true">*</span>
                        </label>
                        <select
                            name="role"
                            id="role"
                            required
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 @error('role') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror"
                        >
                            <option value="">Pilih Peran Pengguna</option>
                            @foreach ($roles as $key => $label)
                                <option value="{{ $key }}" {{ old('role') == $key ? 'selected' : '' }}>
                                    {{ $label }} ({{ $key }})
                                </option>
                            @endforeach
                        </select>
                        @error('role')
                            <p class="mt-1.5 text-xs text-rose-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="department_id" class="block text-sm font-semibold text-stone-800 mb-1.5">
                            Jurusan / Program Studi <span class="text-stone-600 text-xs font-normal">(Opsional untuk Super Admin)</span>
                        </label>
                        <select
                            name="department_id"
                            id="department_id"
                            class="w-full min-h-[44px] rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 shadow-2xs focus:border-emerald-700 focus:ring-emerald-700 text-sm py-2.5 px-3.5 @error('department_id') border-rose-400 focus:border-rose-700 focus:ring-rose-700 @enderror"
                        >
                            <option value="">Tidak Terhubung ke Jurusan Manapun</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }} ({{ $department->faculty?->name ?? 'Fakultas -' }})
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <p class="mt-1.5 text-xs text-rose-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-[#E6E2D8] flex items-center justify-end gap-3">
                        <a
                            href="{{ route('users.index') }}"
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
                            <span>Simpan Pengguna</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
