<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;
use Tests\TestCase;

class SsoTest extends TestCase
{
    use RefreshDatabase;

    private const CALLBACK = 'http://127.0.0.1:8001/auth/sso/callback';

    protected function setUp(): void
    {
        parent::setUp();
        config(['pabalu-apps.apps.fnb.url' => 'http://127.0.0.1:8001']);
    }

    private function authorizeQuery(string $clientId): string
    {
        return http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => self::CALLBACK,
            'response_type' => 'code',
            'scope' => '',
            'state' => 'state-123',
        ]);
    }

    public function test_full_authorization_code_flow_for_first_party_app(): void
    {
        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Pabalu F&B', [self::CALLBACK]);
        $user = User::factory()->create(['business_name' => 'Kafe Senja', 'business_type' => 'fnb']);
        $user->outlets()->create(['name' => 'Kafe Senja Pusat', 'type' => 'fnb', 'capacity' => 10]);

        // Aplikasi pihak pertama: langsung diteruskan ke callback tanpa layar persetujuan.
        $response = $this->actingAs($user)->get('/oauth/authorize?' . $this->authorizeQuery($client->getKey()));
        $response->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertStringStartsWith(self::CALLBACK, $location);
        parse_str(parse_url($location, PHP_URL_QUERY), $query);
        $this->assertSame('state-123', $query['state']);

        $token = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $client->getKey(),
            'client_secret' => $client->plainSecret,
            'redirect_uri' => self::CALLBACK,
            'code' => $query['code'],
        ])->assertOk()->json();

        $this->app['auth']->forgetGuards();

        $this->withHeader('Authorization', 'Bearer ' . $token['access_token'])
            ->getJson('/api/user')
            ->assertOk()
            ->assertJson([
                'id' => (string) $user->id,
                'email' => $user->email,
                'email_verified' => true,
                'business_name' => 'Kafe Senja',
                'outlets' => [['name' => 'Kafe Senja Pusat', 'type' => 'fnb', 'app' => 'fnb', 'capacity' => 10]],
            ])
            ->assertJsonMissingPath('password');
    }

    public function test_authorize_sends_guest_to_login_and_back(): void
    {
        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Pabalu F&B', [self::CALLBACK]);
        $url = '/oauth/authorize?' . $this->authorizeQuery($client->getKey());

        $this->get($url)->assertRedirect('/login');

        User::factory()->create(['email' => 'budi@example.com', 'password' => 'Rahasia#123']);
        $response = $this->post('/login', ['email' => 'budi@example.com', 'password' => 'Rahasia#123']);
        $this->assertStringContainsString('/oauth/authorize', $response->headers->get('Location'));
    }

    public function test_third_party_client_shows_consent_screen(): void
    {
        $owner = User::factory()->create();
        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Aplikasi Mitra', [self::CALLBACK], true, $owner);

        $this->actingAs(User::factory()->create())
            ->get('/oauth/authorize?' . $this->authorizeQuery($client->getKey()))
            ->assertOk()
            ->assertSee('Izinkan Aplikasi Mitra?');
    }

    public function test_kasir_app_public_client_uses_pkce_with_custom_scheme(): void
    {
        $redirect = 'id.pabalu.kasir:/oauth/callback';
        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Pabalu Kasir', [$redirect], confidential: false);
        $this->assertNull($client->secret);

        $verifier = str_repeat('a1b2c3d4', 8);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
        $user = User::factory()->create();

        $query = http_build_query([
            'client_id' => $client->getKey(), 'redirect_uri' => $redirect, 'response_type' => 'code', 'scope' => '',
            'state' => 'kasir-1', 'code_challenge' => $challenge, 'code_challenge_method' => 'S256',
        ]);

        // Client publik tanpa PKCE ditolak.
        $this->actingAs($user)->get('/oauth/authorize?' . str_replace('&code_challenge=' . $challenge . '&code_challenge_method=S256', '', $query))
            ->assertStatus(400);

        $location = $this->actingAs($user)->get('/oauth/authorize?' . $query)->assertRedirect()->headers->get('Location');
        $this->assertStringStartsWith($redirect . '?', $location);
        parse_str(parse_url($location, PHP_URL_QUERY), $params);

        // Kode tidak bisa ditukar tanpa code_verifier yang benar.
        $this->post('/oauth/token', [
            'grant_type' => 'authorization_code', 'client_id' => $client->getKey(), 'redirect_uri' => $redirect,
            'code' => $params['code'], 'code_verifier' => str_repeat('salah', 10),
        ])->assertStatus(400);

        $location = $this->actingAs($user)->get('/oauth/authorize?' . $query)->headers->get('Location');
        parse_str(parse_url($location, PHP_URL_QUERY), $params);

        $token = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code', 'client_id' => $client->getKey(), 'redirect_uri' => $redirect,
            'code' => $params['code'], 'code_verifier' => $verifier,
        ])->assertOk()->json('access_token');

        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', 'Bearer ' . $token)->getJson('/api/user')->assertOk()->assertJsonPath('email', $user->email);
    }

    public function test_api_user_requires_token(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();

        Passport::actingAs(User::factory()->unverified()->create());
        $this->getJson('/api/user')->assertOk()->assertJson(['email_verified' => false, 'email_verified_at' => null]);
    }

    public function test_open_fnb_outlet_redirects_to_fnb_app(): void
    {
        $user = User::factory()->create();
        $fnb = $user->outlets()->create(['name' => 'Warung A', 'type' => 'fnb']);
        $salon = $user->outlets()->create(['name' => 'Salon B', 'type' => 'salon']);

        $this->actingAs($user)->get('/dashboard')->assertSee('Buka Dashboard F&amp;B', false)->assertSee('Dashboard Salon segera hadir');
        $this->actingAs($user)->get("/dashboard/outlet/{$fnb->id}/buka")->assertRedirect('http://127.0.0.1:8001/auth/sso/redirect?outlet=' . $fnb->id);
        $this->actingAs($user)->get("/dashboard/outlet/{$salon->id}/buka")->assertNotFound();
        $this->actingAs(User::factory()->create())->get("/dashboard/outlet/{$fnb->id}/buka")->assertNotFound();
    }

    public function test_unverified_user_cannot_log_in_or_keep_a_session(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'belum@pabalu.test', 'password' => 'rahasia12345']);
        $outlet = $user->outlets()->create(['name' => 'Warung A', 'type' => 'fnb']);

        // Login ditolak, diarahkan ke halaman verifikasi.
        $this->post('/login', ['email' => 'belum@pabalu.test', 'password' => 'rahasia12345'])
            ->assertRedirect('/email/verifikasi')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->get('/email/verifikasi')->assertOk()->assertSee('belum@pabalu.test');

        // Sesi lama (sebelum verifikasi diwajibkan) dikeluarkan.
        $this->actingAs($user)->get('/dashboard')->assertRedirect('/email/verifikasi');
        $this->assertGuest();
        $this->actingAs($user)->get("/dashboard/outlet/{$outlet->id}/buka")->assertRedirect('/email/verifikasi');
        $this->assertGuest();
    }

    public function test_resend_does_not_reveal_whether_email_exists(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create(['email' => 'belum@pabalu.test']);

        $this->post('/email/verifikasi/kirim-ulang', ['email' => 'Belum@Pabalu.test'])->assertRedirect('/email/verifikasi')->assertSessionHas('status');
        Notification::assertSentTo($user, VerifyEmail::class);

        $this->post('/email/verifikasi/kirim-ulang', ['email' => 'tidakada@pabalu.test'])->assertRedirect('/email/verifikasi')->assertSessionHas('status');
        $verified = User::factory()->create();
        $this->post('/email/verifikasi/kirim-ulang', ['email' => $verified->email]);
        Notification::assertSentTimes(VerifyEmail::class, 1);
    }

    public function test_registration_sends_verification_email_and_link_verifies(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Budi', 'phone' => '081234567890', 'business_name' => 'Warung Budi', 'business_type' => 'fnb',
            'email' => 'budi@example.com', 'password' => 'Rahasia#123', 'password_confirmation' => 'Rahasia#123', 'terms' => '1',
        ])->assertRedirect('/email/verifikasi');

        $user = User::firstWhere('email', 'budi@example.com');
        $this->assertFalse($user->hasVerifiedEmail());
        Notification::assertSentTo($user, VerifyEmail::class);

        // Link salah / tanpa tanda tangan ditolak.
        $this->get('/email/verifikasi/' . $user->id . '/' . sha1($user->email))->assertForbidden();
        $bad = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1('lain@example.com')]);
        $this->get($bad)->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertFalse($user->fresh()->hasVerifiedEmail());

        // Link dibuka tanpa login (mis. dari HP): terverifikasi, lalu ke halaman masuk.
        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);
        $this->get($url)->assertRedirect('/login')->assertSessionHas('status');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        $this->post('/login', ['email' => 'budi@example.com', 'password' => 'Rahasia#123'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_sso_logout_only_redirects_to_known_apps(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/sso/logout?redirect=' . urlencode('http://127.0.0.1:8001/'))->assertRedirect('http://127.0.0.1:8001/');
        $this->assertGuest();

        $this->actingAs($user)->get('/sso/logout?redirect=' . urlencode('https://evil.example.com/'))->assertRedirect('/');
        $this->get('/sso/logout?redirect=' . urlencode('javascript:alert(1)'))->assertRedirect('/');
    }
}
