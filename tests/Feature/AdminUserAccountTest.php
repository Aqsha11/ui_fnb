<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;
use Tests\TestCase;

class AdminUserAccountTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_super_admin' => true])->save();

        return $admin;
    }

    public function test_edit_page_shows_account_sections(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($this->admin())->get('/admin/pengguna/' . $user->id)
            ->assertOk()
            ->assertSee('Status &amp; peran akun', false)
            ->assertSee('Belum terverifikasi')
            ->assertSee('Tandai terverifikasi')
            ->assertSee('Ganti kata sandi');
    }

    public function test_only_super_admin_can_manage_accounts(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($other)->put('/admin/pengguna/' . $user->id . '/kata-sandi', [
            'password' => 'Rahasia#123', 'password_confirmation' => 'Rahasia#123',
        ])->assertForbidden();
        $this->actingAs($other)->patch('/admin/pengguna/' . $user->id . '/verifikasi')->assertForbidden();
    }

    public function test_admin_changes_password_and_ends_user_sessions(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Pabalu F&B', ['http://127.0.0.1:8001/auth/sso/callback']);
        $token = Passport::token()->forceCreate([
            'id' => 'tok-1', 'user_id' => $user->id, 'client_id' => $client->getKey(), 'scopes' => '[]', 'revoked' => false, 'expires_at' => now()->addHour(),
        ]);

        $this->actingAs($admin)->from('/admin/pengguna/' . $user->id)
            ->put('/admin/pengguna/' . $user->id . '/kata-sandi', ['password' => 'SandiBaru#123', 'password_confirmation' => 'SandiBaru#123'])
            ->assertRedirect('/admin/pengguna/' . $user->id)
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('SandiBaru#123', $user->fresh()->password));
        $this->assertTrue((bool) $token->fresh()->revoked);
    }

    public function test_password_must_be_valid_and_confirmed(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        $this->actingAs($admin)->put('/admin/pengguna/' . $user->id . '/kata-sandi', ['password' => 'pendek', 'password_confirmation' => 'pendek'])
            ->assertSessionHasErrors('password');
        $this->actingAs($admin)->put('/admin/pengguna/' . $user->id . '/kata-sandi', ['password' => 'SandiBaru#123', 'password_confirmation' => 'lain12345'])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_admin_sends_password_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->actingAs($this->admin())->post('/admin/pengguna/' . $user->id . '/kata-sandi/kirim-link')->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_admin_marks_email_verified_so_user_can_log_in(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'budi@contoh.id']);

        $this->actingAs($this->admin())->patch('/admin/pengguna/' . $user->id . '/verifikasi')->assertSessionHas('status');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        auth()->logout();
        $this->post('/login', ['email' => 'budi@contoh.id', 'password' => 'password'])->assertRedirect('/dashboard');
    }

    public function test_admin_resends_verification_email(): void
    {
        Notification::fake();
        $admin = $this->admin();
        $unverified = User::factory()->unverified()->create();
        $verified = User::factory()->create();

        $this->actingAs($admin)->post('/admin/pengguna/' . $unverified->id . '/verifikasi/kirim-ulang')->assertSessionHas('status');
        $this->actingAs($admin)->post('/admin/pengguna/' . $verified->id . '/verifikasi/kirim-ulang')->assertSessionHas('status');

        Notification::assertSentTo($unverified, VerifyEmail::class);
        Notification::assertNotSentTo($verified, VerifyEmail::class);
    }

    public function test_admin_reactivates_user(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['deactivated_at' => now()])->save();

        $this->actingAs($this->admin())->put('/admin/pengguna/' . $user->id, ['active' => '1', 'is_super_admin' => '0']);

        $this->assertFalse($user->fresh()->isDeactivated());
    }
}
