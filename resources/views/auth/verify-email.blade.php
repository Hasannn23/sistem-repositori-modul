<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-stone-900">Verifikasi Email</h1>
        <p class="mt-1 text-sm text-stone-600">
            Silakan verifikasi alamat email Anda melalui tautan yang telah dikirim. Jika belum menerima email, kirim ulang tautan verifikasi.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-xl p-3">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                Kirim Ulang Verifikasi
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="inline-flex items-center min-h-[44px] px-3 underline text-sm text-stone-700 hover:text-stone-900 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
