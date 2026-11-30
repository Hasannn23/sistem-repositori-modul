<x-guest-layout>
    {{-- Heading & Subtitle --}}
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-stone-900 tracking-tight">
            Selamat Datang
        </h1>
        <p class="mt-2 text-sm text-stone-600">
            Masuk menggunakan NIM/NIP dan kata sandi Portal Akademik.
        </p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4"
          x-data="{
              showPassword: false,
              captchaSrc: '{{ route('captcha.image') }}?t={{ now()->timestamp }}',
              refreshing: false,
              refreshCaptcha() {
                  this.refreshing = true;
                  this.captchaSrc = '{{ route('captcha.image') }}?t=' + Date.now();
                  if (this.$refs.captchaInput) {
                      this.$refs.captchaInput.value = '';
                      this.$refs.captchaInput.focus();
                  }
              }
          }">
        @csrf

        {{-- Username / NIM / NIP / Email --}}
        <div>
            <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">
                {{ __('NIM / NIP / Email') }}
            </label>
            <input id="email"
                   class="block w-full min-h-[44px] rounded-xl border border-[#DDD7C9] bg-[#F4F1EA]/40 focus:bg-[#FDFCFA] focus:border-emerald-700 focus:ring-emerald-700 text-sm text-stone-900 py-3 px-4 placeholder:text-stone-600 transition-colors"
                   type="text"
                   name="email"
                   value="{{ old('email') ?? old('nim') ?? old('username') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="Masukkan NIM, NIP, atau Email" />
            <x-input-error :messages="$errors->get('email') ?: $errors->get('nim')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">
                {{ __('Kata Sandi') }}
            </label>
            <div class="relative">
                <input id="password"
                       class="block w-full min-h-[44px] rounded-xl border border-[#DDD7C9] bg-[#F4F1EA]/40 focus:bg-[#FDFCFA] focus:border-emerald-700 focus:ring-emerald-700 text-sm text-stone-900 py-3 pl-4 pr-12 placeholder:text-stone-600 transition-colors"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan kata sandi" />
                <button type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] px-3 flex items-center justify-center text-stone-600 hover:text-emerald-700 rounded-r-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                        :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Kode Keamanan (CAPTCHA SVG Lokal) --}}
        <div>
            <label for="captcha" class="block text-xs font-semibold text-stone-700 mb-1.5">
                {{ __('Kode Keamanan (CAPTCHA)') }}
            </label>
            <div class="flex items-center gap-2.5">
                <div class="flex-1 h-[52px] rounded-xl border border-[#DDD7C9] bg-[#F4F1EA] flex items-center justify-center overflow-hidden px-2">
                    <img :src="captchaSrc"
                         alt="Gambar kode keamanan CAPTCHA"
                         width="180"
                         height="52"
                         draggable="false"
                         x-on:load="refreshing = false"
                         x-on:error="refreshing = false"
                         class="h-[46px] w-full max-w-[180px] object-contain select-none transition-opacity duration-150"
                         :class="refreshing ? 'opacity-40' : 'opacity-100'" />
                </div>
                <button type="button"
                        @click="refreshCaptcha()"
                        :disabled="refreshing"
                        title="Muat ulang kode keamanan"
                        aria-label="Muat ulang kode keamanan"
                        class="min-w-[52px] min-h-[52px] inline-flex items-center justify-center rounded-xl border border-[#DDD7C9] bg-[#FDFCFA] hover:bg-[#F4F1EA] hover:border-emerald-700 text-stone-700 hover:text-emerald-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 disabled:opacity-60">
                    <svg class="w-5 h-5 transition-transform duration-300" :class="refreshing ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>
            <input id="captcha"
                   x-ref="captchaInput"
                   class="mt-2.5 block w-full min-h-[44px] rounded-xl border border-[#DDD7C9] bg-[#F4F1EA]/40 focus:bg-[#FDFCFA] focus:border-emerald-700 focus:ring-emerald-700 text-sm font-mono font-bold uppercase tracking-[0.2em] text-stone-900 py-3 px-4 placeholder:font-sans placeholder:font-normal placeholder:normal-case placeholder:tracking-normal placeholder:text-stone-600 transition-colors"
                   type="text"
                   name="captcha"
                   maxlength="5"
                   required
                   autocomplete="off"
                   autocapitalize="characters"
                   spellcheck="false"
                   placeholder="Masukkan 5 karakter kode di atas" />
            <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center min-h-[44px] cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-[#DDD7C9] text-emerald-700 focus:ring-emerald-700" name="remember">
                <span class="ms-2 text-xs font-medium text-stone-600">{{ __('Ingat sesi saya') }}</span>
            </label>
        </div>

        {{-- Primary Pill Submit Button --}}
        <div class="pt-1">
            <button type="submit"
                    class="w-full min-h-[46px] inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-[#FDFCFA] font-bold text-sm rounded-full shadow-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                <span>{{ __('Masuk') }}</span>
            </button>
        </div>

        {{-- Subtle Divider --}}
        <div class="relative flex items-center py-2">
            <div class="flex-grow border-t border-[#E6E2D8]"></div>
            <span class="shrink mx-3 text-xs text-stone-600">atau</span>
            <div class="flex-grow border-t border-[#E6E2D8]"></div>
        </div>

        {{-- Secondary Pill Back Button --}}
        <div>
            <a href="{{ url('/') }}"
               class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-3 text-xs font-semibold text-stone-700 hover:text-emerald-800 bg-[#FDFCFA] hover:bg-[#F4F1EA] border border-[#E6E2D8] rounded-full transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700">
                <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Katalog Publik</span>
            </a>
        </div>
    </form>
</x-guest-layout>
