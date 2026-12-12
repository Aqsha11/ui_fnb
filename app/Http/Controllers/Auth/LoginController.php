<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsActive;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login', [
            'googleEnabled' => filled(config('services.google.client_id')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $throttleKey = Str::transliterate($credentials['email'] . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam ' . RateLimiter::availableIn($throttleKey) . ' detik.',
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey);

            $googleOnly = User::where('email', $credentials['email'])->whereNull('password')->whereNotNull('google_id')->exists();

            throw ValidationException::withMessages([
                'email' => $googleOnly
                    ? 'Akun ini terdaftar dengan Google. Gunakan tombol "Masuk dengan Google", atau buat kata sandi lewat "Lupa kata sandi?".'
                    : 'Email atau kata sandi salah.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        if ($request->user()->isDeactivated()) {
            Auth::logout();

            throw ValidationException::withMessages(['email' => EnsureUserIsActive::MESSAGE]);
        }

        // Email wajib diverifikasi sebelum bisa masuk.
        if (! $request->user()->hasVerifiedEmail()) {
            $email = $request->user()->email;
            Auth::logout();
            $request->session()->put(EmailVerificationController::SESSION_EMAIL, $email);

            return redirect()->route('verification.notice')
                ->withErrors(['email' => 'Email Anda belum diverifikasi. Klik link di email kami, atau kirim ulang link verifikasi di bawah.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(self::home($request->user()));
    }

    /** Halaman awal setelah masuk: super admin ke panel admin. */
    public static function home(User $user): string
    {
        return $user->isSuperAdmin() ? route('admin.dashboard') : route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
