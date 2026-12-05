<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Penanda sesi SSO untuk aplikasi Pabalu di subdomain (mis. fnb.pabalu.id).
 *
 * Cookie "pabalu_sso" di domain bersama (PABALU_SSO_COOKIE_DOMAIN, mis. .pabalu.id) berisi id akun
 * yang sedang masuk di pabalu.id, dan dihapus saat keluar. Aplikasi lain mencocokkannya dengan akun
 * yang masuk di sana: berbeda atau hilang → sesi aplikasi tsb. diakhiri, sehingga di satu browser
 * hanya ada satu akun Pabalu yang aktif. Cookie ini hanya sinyal untuk KELUAR, tidak pernah dipakai
 * untuk masuk, jadi tidak berisi rahasia.
 */
class ShareSsoSession
{
    public const COOKIE = 'pabalu_sso';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $domain = config('pabalu-apps.session_cookie_domain');

        if (blank($domain)) {
            return $response;
        }

        $expected = $request->user() ? (string) $request->user()->getAuthIdentifier() : null;
        $current = $request->cookies->get(self::COOKIE);

        if ($expected !== null && $current !== $expected) {
            $response->headers->setCookie(Cookie::make(
                self::COOKIE, $expected, 60 * 24 * 30, '/', $domain, $request->isSecure() ?: null, true, false, 'lax',
            ));
        } elseif ($expected === null && $current !== null) {
            $response->headers->setCookie(Cookie::forget(self::COOKIE, '/', $domain));
        }

        return $response;
    }
}
