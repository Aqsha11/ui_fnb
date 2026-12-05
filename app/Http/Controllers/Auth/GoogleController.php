<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsActive;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirect;
use Throwable;

class GoogleController extends Controller
{
    public function redirect(Request $request): SymfonyRedirect
    {
        abort_unless(filled(config('services.google.client_id')), 404);

        // Halaman asal (login/register) untuk menampilkan error bila gagal.
        $request->session()->put('google_origin', $request->query('from') === 'login' ? 'login' : 'register');

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless(filled(config('services.google.client_id')), 404);

        $origin = $request->session()->pull('google_origin', 'register');

        if ($request->filled('error')) {
            return redirect()->route($origin)->withErrors(['google' => 'Masuk dengan Google dibatalkan.']);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::warning('Google OAuth gagal: ' . $e->getMessage());

            return redirect()->route($origin)->withErrors(['google' => 'Gagal masuk dengan Google. Silakan coba lagi.']);
        }

        if (blank($googleUser->getEmail())) {
            return redirect()->route($origin)->withErrors(['google' => 'Akun Google Anda tidak memiliki email yang bisa digunakan.']);
        }

        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', strtolower($googleUser->getEmail()))->first();

        if ($user?->isDeactivated()) {
            return redirect()->route('login')->withErrors(['google' => EnsureUserIsActive::MESSAGE]);
        }

        $isNew = ! $user;

        if ($isNew) {
            $user = new User(['email' => strtolower($googleUser->getEmail())]);
        }

        $user->fill([
            'name' => $user->name ?: ($googleUser->getName() ?: $googleUser->getNickname() ?: 'Pengguna Pabalu'),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
        ]);
        $user->email_verified_at ??= now();
        $user->save();

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(LoginController::home($user))->with('status', $isNew
            ? 'Akun berhasil dibuat dengan Google. Selamat datang di Pabalu, ' . $user->name . '!'
            : 'Selamat datang kembali, ' . $user->name . '!');
    }
}
