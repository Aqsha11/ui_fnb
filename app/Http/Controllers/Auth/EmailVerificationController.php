<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Verifikasi email wajib sebelum bisa masuk. Semua langkahnya bisa dilakukan tanpa login:
 * link verifikasi sering dibuka dari perangkat lain (mis. aplikasi email di HP).
 */
class EmailVerificationController extends Controller
{
    /** Email yang menunggu verifikasi (setelah daftar / login ditolak), untuk ditampilkan & kirim ulang. */
    public const SESSION_EMAIL = 'verification_email';

    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()?->hasVerifiedEmail()) {
            return redirect()->intended(LoginController::home($request->user()));
        }

        return view('auth.verify-email', ['email' => $request->session()->get(self::SESSION_EMAIL)]);
    }

    public function verify(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::find($id);

        if ($user === null || ! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            return redirect()->route('login')->withErrors(['email' => 'Link verifikasi tidak valid. Minta link baru dari halaman verifikasi.']);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        $request->session()->forget(self::SESSION_EMAIL);

        if (Auth::check()) {
            return redirect()->to(LoginController::home($request->user()))->with('status', 'Email berhasil diverifikasi. Terima kasih!');
        }

        return redirect()->route('login')
            ->withInput(['email' => $user->email])
            ->with('status', 'Email berhasil diverifikasi. Silakan masuk dengan akun Anda.');
    }

    public function send(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        $data = $request->validate(['email' => ['required', 'email']], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $user = User::where('email', $data['email'])->first();

        if ($user !== null && ! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
        }

        $request->session()->put(self::SESSION_EMAIL, $data['email']);

        // Pesan sama untuk email terdaftar maupun tidak, agar daftar email pengguna tidak bisa ditebak.
        return redirect()->route('verification.notice')
            ->with('status', 'Bila ' . $data['email'] . ' terdaftar dan belum terverifikasi, link verifikasi baru sudah dikirim. Cek kotak masuk & folder spam.');
    }
}
