@php
    $user = Auth::user();
    $role = $user->role ?? '';
    $homeRoute = match($role) {
        'mahasiswa' => route('student.dashboard'),
        'dosen' => route('dashboard'),
        'kajur' => route('dashboard'),
        'super_admin' => route('dashboard'),
        default => url('/'),
    };
    $roleLabel = match($role) {
        'mahasiswa' => 'Mahasiswa',
        'dosen' => 'Dosen Pengampu',
        'kajur' => 'Kepala Jurusan',
        'super_admin' => 'Super Admin',
        default => 'Pengguna',
    };
    $userInitials = method_exists($user, 'initials') ? $user->initials() : strtoupper(substr($user->name ?? 'U', 0, 2));

    $activeClass = 'bg-emerald-50 text-emerald-800 font-semibold rounded-lg border border-emerald-200/80 border-l-4 border-l-[#BA8A30]';
    $inactiveClass = 'text-stone-600 hover:bg-[#EFECE6] hover:text-stone-900 rounded-lg border border-transparent font-medium';
@endphp

<div x-data="{ mobileUserMenu: false }" @keydown.escape.window="mobileUserMenu = false">
    {{-- Desktop Left Sidebar --}}
    <aside aria-label="Navigasi utama" class="hidden md:flex md:flex-col md:w-64 md:fixed md:inset-y-0 bg-[#FDFCFA] border-r border-[#E6E2D8] z-40 select-none">
        <div class="h-16 px-6 flex items-center border-b border-[#E6E2D8] shrink-0">
            <a href="{{ $homeRoute }}" class="flex items-center min-h-[44px] gap-3 group rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                <x-application-logo class="block h-9 w-auto" />
                <div class="flex flex-col">
                    <span class="font-extrabold text-lg tracking-tight text-emerald-700 group-hover:text-emerald-800 transition-colors">
                        PRISMA
                    </span>
                    <span class="text-xs font-semibold text-amber-800 -mt-0.5">
                        UINSSC Cirebon
                    </span>
                </div>
            </a>
        </div>

        <nav aria-label="Menu utama" class="flex-1 overflow-y-auto py-5 px-3.5 space-y-1">
            <div class="px-3 pb-1.5">
                <p class="text-xs font-semibold text-stone-600">Menu Utama</p>
            </div>

            @if ($role === 'mahasiswa')
                <a href="{{ route('student.dashboard') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('student.dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('student.dashboard') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dasbor</span>
                </a>

                <a href="{{ route('student.classes.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('student.classes.*') || request()->routeIs('student.class.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('student.classes.*') || request()->routeIs('student.class.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span>Kelas Saya</span>
                </a>

            @elseif ($role === 'dosen')
                <a href="{{ route('dashboard') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dasbor</span>
                </a>

                <a href="{{ route('classes.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('classes.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('classes.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Kelola Kelas</span>
                </a>

                <a href="{{ route('sayembaras.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('sayembaras.*') || request()->routeIs('dosen.sayembara.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('sayembaras.*') || request()->routeIs('dosen.sayembara.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    <span>Sayembara Modul</span>
                </a>

            @elseif ($role === 'kajur')
                <a href="{{ route('dashboard') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dasbor</span>
                </a>

                <a href="{{ route('kajur.courses.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('kajur.courses.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('kajur.courses.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span>Mata Kuliah</span>
                </a>

                <a href="{{ route('kajur.modules.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('kajur.modules.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('kajur.modules.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>Review Modul</span>
                </a>

                <a href="{{ route('sayembaras.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('sayembaras.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('sayembaras.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    <span>Sayembara Modul</span>
                </a>

            @elseif ($role === 'super_admin')
                <a href="{{ route('dashboard') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dasbor</span>
                </a>

                <a href="{{ route('faculties.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('faculties.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('faculties.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Kelola Fakultas</span>
                </a>

                <a href="{{ route('departments.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('departments.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('departments.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                    </svg>
                    <span>Kelola Jurusan</span>
                </a>

                <a href="{{ route('users.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('users.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('users.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Kelola Pengguna</span>
                </a>

                <a href="{{ route('modules.index') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('modules.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('modules.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Modul Praktikum</span>
                </a>
            @endif

            <div class="pt-4 mt-4 border-t border-[#E6E2D8]">
                <div class="px-3 pb-1.5">
                    <p class="text-xs font-semibold text-stone-600">Akun</p>
                </div>
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center min-h-[44px] gap-3 px-3.5 py-2.5 text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 {{ request()->routeIs('profile.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('profile.*') ? 'text-emerald-700' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Profil</span>
                </a>
            </div>
        </nav>

        <div class="p-4 border-t border-[#E6E2D8] shrink-0">
            <div class="bg-[#F4F1EA] border border-[#E6E2D8] rounded-xl p-3 space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-900 font-semibold text-xs flex items-center justify-center shrink-0 border border-emerald-200">
                        {{ $userInitials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-semibold text-sm text-stone-900 truncate">{{ $user->name }}</div>
                        <div class="text-xs text-stone-600 truncate">{{ $roleLabel }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-rose-800 bg-[#FDFCFA] hover:bg-rose-50 border border-[#E6E2D8] hover:border-rose-300 rounded-lg transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Mobile Top Header Bar --}}
    <div class="md:hidden sticky top-0 z-30 bg-[#FDFCFA] border-b border-[#E6E2D8] px-4 min-h-[56px] flex items-center justify-between">
        <a href="{{ $homeRoute }}" class="flex items-center min-h-[44px] gap-2.5 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
            <x-application-logo class="block h-8 w-auto" />
            <span class="font-bold text-base tracking-tight text-stone-900">PRISMA</span>
        </a>

        <div class="relative">
            <button @click="mobileUserMenu = !mobileUserMenu"
                    type="button"
                    :aria-expanded="mobileUserMenu ? 'true' : 'false'"
                    aria-haspopup="menu"
                    aria-label="Menu akun pengguna"
                    class="flex items-center min-h-[44px] gap-2 px-3 py-1.5 rounded-lg bg-[#F4F1EA] border border-[#E6E2D8] text-xs font-semibold text-stone-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                <span class="w-6 h-6 rounded-md bg-emerald-50 text-emerald-900 font-semibold text-xs flex items-center justify-center border border-emerald-200">
                    {{ $userInitials }}
                </span>
                <span class="max-w-[110px] truncate">{{ $user->name }}</span>
                <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="mobileUserMenu"
                 @click.outside="mobileUserMenu = false"
                 x-transition
                 x-cloak
                 class="absolute right-0 mt-2 w-56 bg-[#FDFCFA] rounded-xl border border-[#E6E2D8] py-2 shadow-sm z-50">
                <div class="px-4 py-2 border-b border-[#E6E2D8]">
                    <p class="text-xs font-semibold text-stone-900 truncate">{{ $user->name }}</p>
                    <p class="text-xs text-stone-600 truncate">{{ $roleLabel }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="flex items-center min-h-[44px] px-4 py-2 text-sm font-medium text-stone-800 hover:bg-[#EFECE6]">
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center min-h-[44px] text-left px-4 py-2 text-sm font-medium text-rose-800 hover:bg-rose-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Mobile Bottom Navigation Bar --}}
    <nav aria-label="Navigasi seluler" class="fixed bottom-0 inset-x-0 bg-[#FDFCFA] border-t border-[#E6E2D8] md:hidden z-40 select-none">
        <div class="flex items-center justify-around min-h-[56px] px-1.5 py-1">
            @if ($role === 'mahasiswa')
                <a href="{{ route('student.dashboard') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('student.dashboard') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="text-xs leading-none">Dasbor</span>
                </a>

                <a href="{{ route('student.classes.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('student.classes.*') || request()->routeIs('student.class.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="text-xs leading-none">Kelas Saya</span>
                </a>

            @elseif ($role === 'dosen')
                <a href="{{ route('dashboard') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('dashboard') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="text-xs leading-none">Dasbor</span>
                </a>

                <a href="{{ route('classes.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('classes.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span class="text-xs leading-none">Kelas</span>
                </a>

                <a href="{{ route('sayembaras.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('sayembaras.*') || request()->routeIs('dosen.sayembara.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    <span class="text-xs leading-none">Sayembara</span>
                </a>

            @elseif ($role === 'kajur')
                <a href="{{ route('dashboard') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('dashboard') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="text-xs leading-none">Dasbor</span>
                </a>

                <a href="{{ route('kajur.courses.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('kajur.courses.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="text-xs leading-none">Matkul</span>
                </a>

                <a href="{{ route('kajur.modules.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('kajur.modules.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span class="text-xs leading-none">Review</span>
                </a>

                <a href="{{ route('sayembaras.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('sayembaras.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    <span class="text-xs leading-none">Sayembara</span>
                </a>

            @elseif ($role === 'super_admin')
                <a href="{{ route('dashboard') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('dashboard') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="text-xs leading-none">Dasbor</span>
                </a>

                <a href="{{ route('faculties.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('faculties.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span class="text-xs leading-none">Fakultas</span>
                </a>

                <a href="{{ route('departments.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('departments.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                    </svg>
                    <span class="text-xs leading-none">Jurusan</span>
                </a>

                <a href="{{ route('users.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('users.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="text-xs leading-none">Pengguna</span>
                </a>

                <a href="{{ route('modules.index') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('modules.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="text-xs leading-none">Modul</span>
                </a>
            @endif

            @if ($role !== 'super_admin')
                <a href="{{ route('profile.edit') }}"
                   class="flex flex-col items-center justify-center flex-1 min-h-[44px] py-1 gap-1 {{ request()->routeIs('profile.*') ? 'text-emerald-800 font-semibold' : 'text-stone-600 hover:text-stone-900 font-medium' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="text-xs leading-none">Profil</span>
                </a>
            @endif
        </div>
    </nav>
</div>
