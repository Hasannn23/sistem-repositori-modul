<x-app-layout title="Profil Pengguna">
    <x-slot name="header">
        <div>
            <h1 class="font-bold text-2xl text-stone-900 tracking-tight leading-tight">
                {{ __('Profil Pengguna') }}
            </h1>
            <p class="mt-1 text-sm text-stone-600">
                @if ($user->role === 'super_admin')
                    Kelola informasi akun dan kata sandi administrator sistem PRISMA.
                @else
                    Informasi identitas akun Anda yang tersinkronisasi dari Portal Akademik UINSSC.
                @endif
            </p>
        </div>
    </x-slot>

    @php
        $roleLabel = match ($user->role) {
            'super_admin' => 'Super Admin',
            'kajur'       => 'Kepala Jurusan',
            'dosen'       => 'Dosen Pengampu',
            default       => 'Mahasiswa',
        };
    @endphp

    <div class="py-8 bg-[#F4F1EA] min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if ($user->role === 'super_admin')
                <div class="p-6 sm:p-8 bg-[#FDFCFA] border border-[#E6E2D8] shadow-xs rounded-2xl">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-6 sm:p-8 bg-[#FDFCFA] border border-[#E6E2D8] shadow-xs rounded-2xl">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            @else
                {{-- Informasi Akun Hanya Lihat (Tersinkronisasi Portal Akademik) --}}
                <div class="bg-[#FDFCFA] border border-[#E6E2D8] shadow-xs rounded-2xl overflow-hidden">
                    <div class="px-6 py-5 border-b border-[#E6E2D8] flex flex-wrap items-center justify-between gap-3 bg-[#F4F1EA]/50">
                        <div>
                            <h2 class="text-lg font-bold text-stone-900">Identitas Civitas Akademik</h2>
                            <p class="text-xs text-stone-600 mt-0.5">Data berikut disinkronkan secara otomatis setiap kali Anda masuk menggunakan akun Portal Akademik.</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            {{ $roleLabel }}
                        </span>
                    </div>

                    <dl class="divide-y divide-[#E6E2D8] text-sm">
                        <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-stone-600">Nama Lengkap</dt>
                            <dd class="sm:col-span-2 font-bold text-stone-900">{{ $user->name }}</dd>
                        </div>

                        <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-stone-600">{{ $user->role === 'mahasiswa' ? 'NIM' : 'NIP / Identitas' }}</dt>
                            <dd class="sm:col-span-2 font-mono font-semibold text-stone-900">{{ $user->nim ?: '-' }}</dd>
                        </div>

                        @if (in_array($user->role, ['dosen', 'kajur'], true))
                            <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                                <dt class="font-semibold text-stone-600">NIDN</dt>
                                <dd class="sm:col-span-2 font-mono font-semibold text-stone-900">{{ $user->nidn ?: '-' }}</dd>
                            </div>
                        @endif

                        <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-stone-600">Jurusan / Program Studi</dt>
                            <dd class="sm:col-span-2 font-semibold text-stone-900">
                                {{ $user->department?->name ?? 'Belum ditentukan' }}
                                @if ($user->department?->faculty)
                                    <span class="block text-xs font-normal text-stone-600 mt-0.5">{{ $user->department->faculty->name }}</span>
                                @endif
                            </dd>
                        </div>

                        <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-stone-600">Email</dt>
                            <dd class="sm:col-span-2 font-mono text-stone-800">{{ $user->email }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Keterangan Pengelolaan Kata Sandi --}}
                <div class="p-5 bg-amber-50/70 border border-amber-200 rounded-2xl flex items-start gap-3.5 text-amber-950">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div class="text-sm space-y-1">
                        <p class="font-bold text-amber-950">Pengelolaan Kata Sandi &amp; Data Akun</p>
                        <p class="text-xs sm:text-sm text-amber-900 leading-relaxed">
                            Perubahan kata sandi, pemulihan akun, dan pembaruan identitas dilakukan langsung melalui Portal Akademik (SIAKAD) UINSSC agar seluruh layanan kampus tetap menggunakan satu kata sandi yang sama.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
