<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\BridgeAuthService;
use App\Services\LoginCaptchaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(
        protected BridgeAuthService $bridgeAuth,
        protected LoginCaptchaService $captchaService
    ) {}

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * - Email logins check local database first (Super Admin & local accounts).
     * - NIM/NIP logins authenticate against Pustikom Bridge API v2 (SIAKAD) FIRST so SIAKAD remains
     *   the single source of truth for passwords (preventing stale local passwords after SIAKAD resets).
     */
    public function store(Request $request): RedirectResponse
    {
        $loginInput = trim((string) ($request->input('nim') ?? $request->input('username') ?? $request->input('email')));
        $password = (string) $request->input('password');
        $remember = $request->boolean('remember');

        $request->validate([
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string', 'max:10'],
        ], [
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Kode keamanan (CAPTCHA) wajib diisi.',
        ]);

        if ($loginInput === '') {
            throw ValidationException::withMessages([
                'email' => 'NIM, NIP, atau Email wajib diisi.',
                'nim'   => 'NIM, NIP, atau Email wajib diisi.',
            ]);
        }

        $throttleKey = Str::transliterate(Str::lower($loginInput) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
                'nim'   => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        // Verify local SVG CAPTCHA BEFORE querying local DB or hitting Bridge API
        if (! $this->captchaService->verifyAndConsume($request, (string) $request->input('captcha'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'captcha' => 'Kode keamanan (CAPTCHA) tidak sesuai atau sudah kedaluwarsa. Silakan masukkan kode baru.',
            ]);
        }

        $isEmailLogin = filter_var($loginInput, FILTER_VALIDATE_EMAIL) !== false;

        // Local email accounts (such as Super Admin) authenticate against the local database first
        if ($isEmailLogin) {
            if (Auth::attempt(['email' => $loginInput, 'password' => $password], $remember)) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();

                return redirect()->intended(route('dashboard', absolute: false));
            }
        }

        // Institutional NIM/NIP credentials must verify directly against Pustikom Bridge API v2
        try {
            $result = $this->bridgeAuth->authenticate($loginInput, $password);
        } catch (ValidationException $e) {
            RateLimiter::hit($throttleKey, 60);
            throw $e;
        }

        if ($result !== null) {
            RateLimiter::clear($throttleKey);

            if (! empty($result['token'])) {
                $request->session()->put('bridge_token', $result['token']);
            }

            Auth::login($result['user'], $remember);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard', absolute: false));
        }

        RateLimiter::hit($throttleKey, 60);

        $finalMessage = 'NIM/NIP atau Kata Sandi tidak cocok dengan data Portal Akademik.';
        $errorKey = $request->filled('nim') ? 'nim' : 'email';

        throw ValidationException::withMessages([
            $errorKey => $finalMessage,
            'nim'     => $finalMessage,
        ]);
    }

    /**
     * Destroy an authenticated session and revoke Bridge API token if present.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $token = $request->session()->pull('bridge_token');
        $this->bridgeAuth->logout(is_string($token) ? $token : null);

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
