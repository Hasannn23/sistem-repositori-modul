<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                    {{ __('Kelola Pengguna') }}
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Manajemen akun pengguna, hak akses, dan pengaturan peran dalam sistem repositori modul.
                </p>
            </div>
            <div>
                <a
                    href="{{ route('users.create') }}"
                    class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Pengguna</span>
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
                <div class="p-6 border-b border-[#E6E2D8] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-stone-900">Daftar Pengguna</h2>
                        <p class="text-xs text-stone-600 mt-0.5">Total {{ $users->total() }} akun terdaftar</p>
                    </div>

                    <form method="GET" action="{{ route('users.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div>
                            <label for="user-role-filter" class="sr-only">Filter berdasarkan peran pengguna</label>
                            <select
                                id="user-role-filter"
                                name="role"
                                onchange="this.form.submit()"
                                class="w-full sm:w-auto min-h-[44px] text-sm rounded-xl border-[#D8D2C5] py-2 px-3 focus:border-emerald-700 focus:ring-emerald-700 text-stone-700 bg-[#FDFCFA]"
                            >
                                <option value="">Semua Peran</option>
                                <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                <option value="kajur" {{ request('role') === 'kajur' ? 'selected' : '' }}>Kepala Jurusan</option>
                                <option value="dosen" {{ request('role') === 'dosen' ? 'selected' : '' }}>Dosen</option>
                                <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            </select>
                        </div>

                        <div class="relative">
                            <label for="user-search" class="sr-only">Cari nama atau email pengguna</label>
                            <input
                                id="user-search"
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari nama atau email..."
                                class="w-full sm:w-64 min-h-[44px] text-sm rounded-xl border-[#D8D2C5] py-2 pl-9 pr-3 focus:border-emerald-700 focus:ring-emerald-700 placeholder:text-stone-600"
                            />
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors">
                            Cari
                        </button>

                        @if (request('search') || request('role'))
                            <a href="{{ route('users.index') }}"
                               aria-label="Reset filter dan pencarian pengguna"
                               class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 text-xs font-semibold text-stone-700 bg-[#F4F1EA] hover:bg-[#E6E2D8] border border-[#D8D2C5] rounded-xl transition-colors"
                               title="Reset filter">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                @if ($users->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 rounded-2xl bg-[#F4F1EA] text-stone-600 flex items-center justify-center mx-auto mb-4 border border-[#E6E2D8]">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-stone-900">
                            {{ request('search') || request('role') ? 'Pengguna Tidak Ditemukan' : 'Belum Ada Pengguna' }}
                        </h3>
                        <p class="text-sm text-stone-600 mt-1 max-w-sm mx-auto mb-6">
                            {{ request('search') || request('role') ? 'Tidak ada akun pengguna yang sesuai dengan filter atau kata kunci pencarian Anda.' : 'Tambahkan akun pengguna pertama untuk mulai mengelola akses sistem.' }}
                        </p>
                        @if (request('search') || request('role'))
                            <a href="{{ route('users.index') }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors">
                                Tampilkan Semua Pengguna
                            </a>
                        @else
                            <a href="{{ route('users.create') }}"
                               class="inline-flex items-center justify-center min-h-[44px] gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-xl transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Tambah Pengguna Pertama</span>
                            </a>
                        @endif
                    </div>
                @else
                    {{-- Mobile Card View --}}
                    <div class="block md:hidden divide-y divide-[#E6E2D8]">
                        @foreach ($users as $user)
                            <div class="p-4 hover:bg-[#F4F1EA]/60 transition-colors">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 border border-emerald-200">
                                            {{ $user->initials() ?: 'US' }}
                                        </div>
                                        <div class="min-w-0">
                                            <span class="font-bold text-stone-900 block leading-tight truncate">
                                                {{ $user->name }}
                                                @if (Auth::id() === $user->id)
                                                    <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200 ml-1">Anda</span>
                                                @endif
                                            </span>
                                            <span class="text-xs text-stone-600 font-mono truncate block">{{ $user->email }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <a href="{{ route('users.edit', $user) }}"
                                           aria-label="Edit pengguna {{ $user->name }}"
                                           class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl border border-[#D8D2C5] text-stone-700 hover:bg-[#F4F1EA] transition-colors"
                                           title="Edit Pengguna">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </a>
                                        @if (Auth::id() !== $user->id)
                                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $user->name }}?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        aria-label="Hapus pengguna {{ $user->name }}"
                                                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 transition-colors"
                                                        title="Hapus Pengguna">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                    @if ($user->role === 'super_admin')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">Super Admin</span>
                                    @elseif ($user->role === 'kajur')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-900 text-[#FDFCFA] border border-emerald-950">Kepala Jurusan</span>
                                    @elseif ($user->role === 'dosen')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">Dosen</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-200">Mahasiswa</span>
                                    @endif
                                    @if ($user->department)
                                        <span class="text-xs text-stone-600">{{ $user->department->name }}</span>
                                    @else
                                        <span class="text-xs text-stone-600 italic">Jurusan belum ditentukan</span>
                                    @endif
                                    <span class="text-xs text-stone-600">{{ $user->created_at?->format('d M Y') ?? '-' }}</span>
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
                                    <th class="py-3.5 px-6">Pengguna</th>
                                    <th class="py-3.5 px-6">Peran</th>
                                    <th class="py-3.5 px-6">Jurusan &amp; Fakultas</th>
                                    <th class="py-3.5 px-6">Terdaftar</th>
                                    <th class="py-3.5 px-6 text-right w-48">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E6E2D8] text-sm">
                                @foreach ($users as $index => $user)
                                    <tr class="hover:bg-[#F4F1EA]/60 transition-colors">
                                        <td class="py-4 px-6 text-stone-600 font-mono text-xs">
                                            {{ $users->firstItem() + $index }}
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 border border-emerald-200">
                                                    {{ $user->initials() ?: 'US' }}
                                                </div>
                                                <div>
                                                    <span class="font-bold text-stone-900 block leading-tight">
                                                        {{ $user->name }}
                                                        @if (Auth::id() === $user->id)
                                                            <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200 ml-1">Anda</span>
                                                        @endif
                                                    </span>
                                                    <span class="text-xs text-stone-600 font-mono">
                                                        {{ $user->email }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6">
                                            @if ($user->role === 'super_admin')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                                    Super Admin
                                                </span>
                                            @elseif ($user->role === 'kajur')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-900 text-[#FDFCFA] border border-emerald-950">
                                                    Kepala Jurusan
                                                </span>
                                            @elseif ($user->role === 'dosen')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    Dosen
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-200">
                                                    Mahasiswa
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6">
                                            @if ($user->department)
                                                <div>
                                                    <span class="font-medium text-stone-900 block">
                                                        {{ $user->department->name }}
                                                    </span>
                                                    <span class="text-xs text-stone-600">
                                                        {{ $user->department->faculty?->name ?? 'Fakultas Belum Terhubung' }}
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-xs text-stone-600 italic">
                                                    Belum ditentukan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-stone-600 text-xs">
                                            {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                        </td>
                                        <td class="py-4 px-6 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <a
                                                    href="{{ route('users.edit', $user) }}"
                                                    class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2.5 rounded-xl border border-[#D8D2C5] hover:border-emerald-300 text-xs font-semibold text-stone-700 hover:text-emerald-800 hover:bg-emerald-50 transition-colors"
                                                    title="Ubah Pengguna"
                                                >
                                                    <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    <span>Ubah</span>
                                                </a>

                                                @if (Auth::id() !== $user->id)
                                                    <form
                                                        action="{{ route('users.destroy', $user) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}?')"
                                                        class="inline"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-3.5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 text-rose-700 text-xs font-semibold transition-colors"
                                                            title="Hapus Pengguna"
                                                        >
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                            <span>Hapus</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-6 border-t border-[#E6E2D8]">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
