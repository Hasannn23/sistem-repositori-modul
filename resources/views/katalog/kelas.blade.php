<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Daftar Modul Praktikum untuk kelas {{ $courseClass->name }} - PRISMA UINSSC.">

    <title>{{ $courseClass->name }} - Katalog Modul PRISMA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isMahasiswa = Auth::check() && Auth::user()->role === 'mahasiswa';
    $classDepartmentName = $courseClass->course?->department?->name ?? $courseClass->dosen?->department?->name ?? 'Terkait';
    $isSameDepartment = ! $isMahasiswa || Auth::user()->belongsToDepartment($courseClass->resolvedDepartmentId());
    $dosenName = $courseClass->dosen?->name ?? 'Dosen Belum Ditentukan';
    $nameParts = explode(' ', trim($dosenName));
    $initials = '';
    foreach (array_slice($nameParts, 0, 2) as $part) {
        $initials .= strtoupper(substr($part, 0, 1));
    }
@endphp
<body class="font-sans antialiased text-stone-900 bg-[#F4F1EA] min-h-screen flex flex-col selection:bg-emerald-700 selection:text-white">

    <header class="sticky top-0 z-50 bg-[#FDFCFA] border-b border-[#E6E2D8] shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ $isMahasiswa ? route('student.dashboard') : url('/') }}"
                   class="flex items-center gap-3 group rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                    <x-application-logo class="w-9 h-9 rounded-xl shrink-0" />
                    <div class="flex flex-col">
                        <span class="font-extrabold text-stone-900 text-base sm:text-lg leading-tight tracking-tight group-hover:text-emerald-800 transition-colors">
                            PRISMA
                        </span>
                        <span class="text-xs font-medium text-stone-600">
                            UINSSC Cirebon
                        </span>
                    </div>
                </a>

                <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-3">
                    @if (Route::has('login'))
                        @auth
                            @php
                                $dashboardUrl = match(Auth::user()->role ?? '') {
                                    'mahasiswa' => route('student.dashboard'),
                                    'dosen' => route('classes.index'),
                                    'kajur' => route('kajur.modules.index'),
                                    default => route('dashboard'),
                                };
                            @endphp
                            <a href="{{ $dashboardUrl }}"
                               class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>Ke Dasbor</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center min-h-[44px] gap-2 px-4 py-2 text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                                <span>Masuk</span>
                            </a>
                        @endauth
                    @endif
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (! $isMahasiswa)
                <div>
                    <a href="{{ url('/') }}#katalog"
                       class="inline-flex items-center min-h-[44px] gap-2 text-sm font-semibold text-stone-600 hover:text-emerald-800 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Katalog</span>
                    </a>
                </div>
            @endif

            <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-6 sm:p-8 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-700 text-white flex items-center justify-center font-bold text-lg shrink-0">
                            {{ $initials ?: 'DS' }}
                        </div>
                        <div>
                            <div class="flex items-center flex-wrap gap-2 mb-1.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    {{ $modules->total() }} Modul Disetujui
                                </span>
                            </div>
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                                {{ $courseClass->name }}
                            </h1>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-sm text-stone-600">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="font-semibold text-stone-800">Dosen Pengampu:</span> {{ $dosenName }}
                                </span>
                                @if ($courseClass->course?->department || $courseClass->dosen?->department)
                                    <span>&bull;</span>
                                    <span>Jurusan: {{ $classDepartmentName }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @guest
                        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 md:max-w-xs text-xs text-amber-900 flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-amber-800 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p>
                                Mahasiswa wajib <strong>masuk akun</strong> dan bergabung menggunakan kode kelas dosen untuk membuka isi modul praktikum.
                            </p>
                        </div>
                    @endguest
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-stone-900 tracking-tight">Daftar Modul Praktikum</h2>
                    <p class="text-sm text-stone-600">Materi modul pembelajaran yang telah disahkan oleh Ketua Jurusan.</p>
                </div>

                @if ($modules->isEmpty())
                    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] p-12 text-center max-w-lg mx-auto shadow-xs">
                        <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-800 flex items-center justify-center mx-auto mb-4 border border-amber-200">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-stone-900">Belum Ada Modul Disetujui</h3>
                        <p class="text-sm text-stone-600 mt-1 max-w-xs mx-auto">
                            Modul praktikum untuk kelas ini masih dalam proses peninjauan oleh Ketua Jurusan atau belum tersedia.
                        </p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($modules as $module)
                            @php
                                $isPdf = strtolower((string) $module->storage_type) === 'pdf' || Str::endsWith(strtolower((string) $module->file_path), '.pdf');
                                $isGdrive = strtolower((string) $module->storage_type) === 'gdrive' || Str::contains((string) $module->file_path, 'drive.google.com');
                                $canRead = Auth::check() && (! $isMahasiswa || Auth::user()->isEnrolledForModule($module));
                            @endphp

                            <div class="group relative bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] hover:border-emerald-700 p-6 shadow-xs transition-colors duration-200 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Disetujui
                                        </span>

                                        @if ($isPdf)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                                <svg class="w-3.5 h-3.5 text-rose-700" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M7 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-6-6H7zm7 1.5L17.5 7H14V3.5zM8 12h8v1.5H8V12zm0 3h8v1.5H8V15zm0 3h5v1.5H8V18z"/>
                                                </svg>
                                                PDF
                                            </span>
                                        @elseif ($isGdrive)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                                Google Drive
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-[#F4F1EA] text-stone-700 border border-[#E6E2D8]">
                                                LMS Modul
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="text-lg font-bold text-stone-900 group-hover:text-emerald-800 transition-colors line-clamp-2 mb-2 leading-snug">
                                        {{ $module->title }}
                                    </h3>

                                    <p class="text-xs text-stone-600">
                                        Diperbarui: {{ $module->updated_at ? $module->updated_at->isoFormat('D MMMM Y') : '-' }}
                                    </p>
                                </div>

                                <div class="mt-6 pt-4 border-t border-[#E6E2D8]">
                                    @if ($canRead)
                                        <a href="{{ route('modules.lms', $module) }}"
                                           class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 rounded-xl shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span>Buka Modul</span>
                                        </a>
                                    @elseif ($isMahasiswa && ! $isSameDepartment)
                                        <span class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-2.5 text-sm font-semibold text-stone-600 bg-[#F4F1EA] border border-[#D8D2C5] rounded-xl cursor-not-allowed">
                                            <span>Khusus Jurusan {{ $classDepartmentName }}</span>
                                        </span>
                                    @elseif ($isMahasiswa)
                                        <a href="{{ route('student.classes.index') }}#gabung-kelas-section"
                                           class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-2.5 text-sm font-semibold text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                            <span>Gabung Kelas (Kode Kelas)</span>
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}"
                                           class="inline-flex items-center justify-center min-h-[44px] w-full gap-2 px-4 py-2.5 text-sm font-semibold text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                                            <svg class="w-4 h-4 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                            <span>Masuk untuk Lihat Modul</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $modules->links() }}
                    </div>
                @endif
            </div>

        </div>
    </main>

    <footer class="mt-auto bg-[#FDFCFA] border-t border-[#E6E2D8] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <div class="flex items-center gap-2.5">
                    <x-application-logo class="w-7 h-7 rounded-lg" />
                    <span class="text-sm font-bold text-emerald-800">
                        PRISMA &bull; UINSSC Cirebon
                    </span>
                </div>
                <p class="text-xs text-stone-600">
                    &copy; {{ date('Y') }} PRISMA, Pusat Repositori dan Integrasi Sayembara Modul Akademik.
                </p>
                <div class="flex items-center gap-4 text-xs font-semibold text-stone-600">
                    @if (! $isMahasiswa)
                        <a href="{{ url('/') }}" class="hover:text-emerald-800 transition-colors">Beranda</a>
                    @endif
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-emerald-800 transition-colors">Dasbor</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-emerald-800 transition-colors">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
