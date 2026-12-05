<?php

namespace Tests\Feature;

use App\Http\Middleware\ShareSsoSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Cookie penanda sesi di domain bersama: aplikasi di subdomain ikut keluar / berganti akun.
 */
class SsoSessionCookieTest extends TestCase
{
    use RefreshDatabase;

    public function test_marker_follows_login_and_logout(): void
    {
        config(['pabalu-apps.session_cookie_domain' => '.pabalu.test']);
        $user = User::factory()->create(['email' => 'owner@pabalu.test', 'password' => 'rahasia12345']);

        $login = $this->post('/login', ['email' => 'owner@pabalu.test', 'password' => 'rahasia12345']);
        $cookie = collect($login->headers->getCookies())->firstWhere(fn ($c) => $c->getName() === ShareSsoSession::COOKIE);
        $this->assertSame((string) $user->id, $cookie->getValue());
        $this->assertSame('.pabalu.test', $cookie->getDomain());
        $this->assertTrue($cookie->isHttpOnly());

        // Sudah sesuai: tidak dikirim ulang. Akun berbeda: diganti.
        $this->actingAs($user)->withUnencryptedCookie(ShareSsoSession::COOKIE, (string) $user->id)->get('/dashboard')
            ->assertOk()->assertCookieMissing(ShareSsoSession::COOKIE);
        $this->actingAs($user)->withUnencryptedCookie(ShareSsoSession::COOKIE, '999')->get('/dashboard')
            ->assertPlainCookie(ShareSsoSession::COOKIE, (string) $user->id);

        // Keluar: penanda dihapus.
        $logout = $this->actingAs($user)->withUnencryptedCookie(ShareSsoSession::COOKIE, (string) $user->id)->post('/logout');
        $this->assertTrue(collect($logout->headers->getCookies())->firstWhere(fn ($c) => $c->getName() === ShareSsoSession::COOKIE)->isCleared());
    }

    public function test_disabled_without_cookie_domain(): void
    {
        config(['pabalu-apps.session_cookie_domain' => null]);

        $this->actingAs(User::factory()->create())->get('/dashboard')->assertCookieMissing(ShareSsoSession::COOKIE);
    }
}
