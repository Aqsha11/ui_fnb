<?php

namespace App\Http\Controllers\Sso;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * GET /sso/logout?redirect=... — dipanggil aplikasi klien (PABALU_SSO_LOGOUT_URL) agar sesi
 * pabalu.id ikut berakhir. Redirect hanya ke host aplikasi Pabalu yang terdaftar (anti open-redirect).
 */
class SsoLogoutController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $target = (string) $request->query('redirect', '');

        return $this->isAllowed($target) ? redirect()->away($target) : redirect()->route('home');
    }

    private function isAllowed(string $url): bool
    {
        $parts = parse_url($url);

        if (! isset($parts['scheme'], $parts['host']) || ! in_array($parts['scheme'], ['http', 'https'], true)) {
            return false;
        }

        $allowed = collect(config('pabalu-apps.apps'))
            ->map(fn (array $app) => parse_url($app['url']))
            ->push(parse_url((string) config('app.url')))
            ->map(fn ($p) => strtolower(($p['host'] ?? '') . (isset($p['port']) ? ':' . $p['port'] : '')))
            ->filter();

        $host = strtolower($parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : ''));

        return $allowed->contains($host);
    }
}
