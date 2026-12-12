<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Auth\EmailVerificationController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Akun yang emailnya belum terverifikasi tidak boleh punya sesi (mis. sesi lama / "ingat saya"
 * sebelum verifikasi diwajibkan): dikeluarkan dan diarahkan ke halaman verifikasi.
 */
class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || $user->hasVerifiedEmail() || $request->routeIs('verification.*', 'logout')) {
            return $next($request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put(EmailVerificationController::SESSION_EMAIL, $user->email);

        return redirect()->route('verification.notice')
            ->withErrors(['email' => 'Email Anda belum diverifikasi. Klik link di email kami, atau kirim ulang link verifikasi.']);
    }
}
