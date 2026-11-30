<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                    {{ __('Kelola Jurusan') }}
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Manajemen data utama jurusan / program studi di lingkungan kampus.
                </p>
            </div>
            <div>
                <a
                    href="{{ route('departments.create') }}"
                    class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Jurusan</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Alerts --}}
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-900 flex items-start gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-emerald-700 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="font-semibold text-sm">Sukses</p>
                        <p class="text-sm mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-900 flex items-start gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-rose-700 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="font-semibold text-sm">Peringatan</p>
                        <p class="text-sm mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            {{-- Table Card --}}
            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-xs overflow-hidden">
                <div class="p-6 border-b border-[#E6E2D8] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-stone-900">Daftar Jurusan</h2>
                        <p class="text-xs text-stone-600 mt-0.5">Total {{ $departments->total() }} jurusan terdaftar</p>
                    </div>

                    <form method="GET" action="{{ route('departments.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-64">
                            <label for="dept-search" class="sr-only">Cari nama jurusan atau fakultas</label>
                            <input
                                id="dept-search"
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari jurusan atau fakultas..."
                                class="w-full min-h-[44px] text-sm rounded-xl border-[#D8D2C5] py-2 pl-9 pr-3 focus:border-emerald-700 focus:ring-emerald-700 placeholder:text-stone-600"
                            />
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors shrink-0">
                            Cari
                        </button>
                        @if (request('search'))
                            <a href="{{ route('departments.index') }}"
                               aria-label="Reset pencarian jurusan"
                               class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 text-xs font-semibold text-stone-700 bg-[#F4F1EA] hover:bg-[#E6E2D8] border border-[#D8D2C5] rounded-xl transition-colors"
                               title="Reset pencarian">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                @if ($departments->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 rounded-2xl bg-[#F4F1EA] text-stone-600 flex items-center justify-center mx-auto mb-4 border border-[#E6E2D8]">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-stone-900">
                            {{ request('search') ? 'Jurusan Tidak Ditemukan' : 'Belum Ada Jurusan' }}
                        </h3>
                        <p class="text-sm text-stone-600 mt-1 max-w-sm mx-auto mb-6">
                            {{ request('search') ? 'Tidak ada jurusan atau fakultas yang cocok dengan kata kunci pencarian Anda.' : 'Belum ada jurusan yang ditambahkan. Tambahkan jurusan pertama untuk memulai.' }}
                        </p>
                        @if (request('search'))
                            <a href="{{ route('departments.index') }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors">
                                Tampilkan Semua Jurusan
                            </a>
                        @else
                            <a href="{{ route('departments.create') }}"
                               class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Tambah Jurusan Pertama</span>
                            </a>
                        @endif
                    </div>
                @else
                    {{-- Mobile Card View --}}
                    <div class="block md:hidden divide-y divide-[#E6E2D8]">
                        @foreach ($departments as $department)
                            <div class="p-4 hover:bg-[#F4F1EA]/60 transition-colors">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <span class="font-bold text-stone-900 block">{{ $department->name }}</span>
                                        <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-lg text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                            {{ $department->faculty?->name ?? 'Tanpa Fakultas' }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <a href="{{ route('departments.edit', $department) }}"
                                           aria-label="Edit jurusan {{ $department->name }}"
                                           class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl border border-[#D8D2C5] text-stone-700 hover:bg-[#F4F1EA] transition-colors"
                                           title="Edit Jurusan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </a>
                                        <form action="{{ route('departments.destroy', $department) }}" method="POST" onsubmit="return confirm('Hapus jurusan {{ $department->name }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    aria-label="Hapus jurusan {{ $department->name }}"
                                                    class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 transition-colors"
                                                    title="Hapus Jurusan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="mt-2 flex flex-wrap items-center gap-3 text-xs text-stone-600">
                                    <span>{{ $department->users_count }} Pengguna</span>
                                    <span>{{ $department->created_at ? $department->created_at->format('d M Y') : '-' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Desktop Table View --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F4F1EA] border-b border-[#E6E2D8] text-xs font-semibold text-stone-700">
                                    <th class="py-3.5 px-6 w-16">No</th>
                                    <th class="py-3.5 px-6">Nama Jurusan</th>
                                    <th class="py-3.5 px-6">Fakultas</th>
                                    <th class="py-3.5 px-6">Jumlah Pengguna</th>
                                    <th class="py-3.5 px-6">Tanggal Dibuat</th>
                                    <th class="py-3.5 px-6 text-right w-48">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E6E2D8] text-sm">
                                @foreach ($departments as $index => $department)
                                    <tr class="hover:bg-[#F4F1EA]/60 transition-colors">
                                        <td class="py-4 px-6 text-stone-600 font-mono text-xs">
                                            {{ $departments->firstItem() + $index }}
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="font-bold text-stone-900 block">
                                                {{ $department->name }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                                                <svg class="w-3.5 h-3.5 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                                {{ $department->faculty?->name ?? 'Tanpa Fakultas' }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                                {{ $department->users_count }} Pengguna
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-stone-600 text-xs">
                                            {{ $department->created_at ? $department->created_at->format('d M Y, H:i') : '-' }}
                                        </td>
                                        <td class="py-4 px-6 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <a
                                                    href="{{ route('departments.edit', $department) }}"
                                                    class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2.5 rounded-xl border border-[#D8D2C5] hover:border-emerald-300 text-xs font-semibold text-stone-700 hover:text-emerald-800 hover:bg-emerald-50 transition-colors"
                                                    title="Ubah Jurusan"
                                                >
                                                    <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    <span>Ubah</span>
                                                </a>

                                                <form
                                                    action="{{ route('departments.destroy', $department) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus jurusan {{ $department->name }}?')"
                                                    class="inline"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 text-rose-700 text-xs font-semibold transition-colors"
                                                        title="Hapus Jurusan"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-6 border-t border-[#E6E2D8]">
                        {{ $departments->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
