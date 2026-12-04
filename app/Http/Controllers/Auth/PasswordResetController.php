<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\Passport;

/**
 * Lupa kata sandi Akun Pabalu. pabalu.id adalah satu-satunya sumber akun (SSO), jadi reset
 * kata sandi untuk semua aplikasi Pabalu dilakukan di sini.
 */
class PasswordResetController extends Controller
{
    /** Pesan sama untuk email terdaftar maupun tidak, agar daftar akun tidak bisa ditebak. */
    public const SENT_MESSAGE = 'Jika email tersebut terdaftar, link untuk mengatur ulang kata sandi sudah kami kirim. Cek kotak masuk dan folder spam Anda.';

    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $request->validate(['email' => ['required', 'email', 'max:255']], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            throw ValidationException::withMessages(['email' => 'Tunggu sebentar sebelum meminta link baru.']);
        }

        return back()->with('status', self::SENT_MESSAGE);
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => is_string($request->query('email')) ? $request->query('email') : '',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'password.letters' => 'Kata sandi harus mengandung huruf.',
            'password.numbers' => 'Kata sandi harus mengandung angka.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                    // Link reset dikirim ke email ini → kepemilikan email sudah terbukti.
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                // Akhiri sesi SSO di aplikasi Pabalu lain: access & refresh token OAuth lama dicabut.
                $tokenIds = $user->tokens()->pluck('id');
                $user->tokens()->update(['revoked' => true]);
                Passport::refreshToken()->newQuery()->whereIn('access_token_id', $tokenIds)->update(['revoked' => true]);

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => 'Link atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Minta link baru.',
            ]);
        }

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.');
    }
}
