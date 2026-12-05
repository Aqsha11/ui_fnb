<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureUserIsActive;
use App\Models\User;
use App\Support\OutletTypes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_super_admin' => true])->save();

        return $admin;
    }

    public function test_only_super_admin_can_open_admin_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->get('/admin/pengguna')->assertForbidden();

        $admin = $this->admin();
        foreach (['/admin', '/admin/pengguna', '/admin/aplikasi', '/admin/jenis-outlet', '/admin/pengguna/' . $admin->id] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Panel Admin');
    }

    public function test_super_admin_lands_on_admin_panel_after_login(): void
    {
        $admin = User::factory()->create(['email' => 'admin@pabalu.id', 'password' => 'rahasia12345']);
        $admin->forceFill(['is_super_admin' => true])->save();

        $this->post('/login', ['email' => 'admin@pabalu.id', 'password' => 'rahasia12345'])->assertRedirect('/admin');
    }

    public function test_command_creates_super_admin(): void
    {
        $this->artisan('pabalu:super-admin', ['email' => 'Admin@Pabalu.id', '--password' => 'rahasia12345'])->assertSuccessful();

        $admin = User::firstWhere('email', 'admin@pabalu.id');
        $this->assertTrue($admin->isSuperAdmin());
        $this->assertTrue($admin->hasVerifiedEmail());

        $this->artisan('pabalu:super-admin', ['email' => 'x@pabalu.id', '--password' => 'pendek'])->assertFailed();
    }

    public function test_admin_deactivates_user(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Pabalu F&B', ['http://127.0.0.1:8001/auth/sso/callback']);
        $token = Passport::token()->forceCreate([
            'id' => 'tok-1', 'user_id' => $user->id, 'client_id' => $client->getKey(), 'scopes' => '[]', 'revoked' => false, 'expires_at' => now()->addHour(),
        ]);

        $this->actingAs($admin)->put('/admin/pengguna/' . $user->id, ['active' => '0', 'is_super_admin' => '0'])
            ->assertRedirect('/admin/pengguna/' . $user->id);

        $user->refresh();
        $this->assertTrue($user->isDeactivated());
        $this->assertTrue((bool) $token->fresh()->revoked);

        // Sesi yang masih berjalan dikeluarkan, login baru ditolak.
        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login')->assertSessionHasErrors(['email' => EnsureUserIsActive::MESSAGE]);
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors(['email' => EnsureUserIsActive::MESSAGE]);
        $this->assertGuest();
    }

    public function test_admin_cannot_lock_out_themselves(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put('/admin/pengguna/' . $admin->id, ['active' => '1', 'is_super_admin' => '0'])
            ->assertSessionHasErrors('active');
        $this->assertTrue($admin->fresh()->isSuperAdmin());
    }

    public function test_user_search_filters_by_name_and_status(): void
    {
        $admin = $this->admin();
        User::factory()->create(['name' => 'Budi Warung']);
        User::factory()->create(['name' => 'Sari Laundry'])->forceFill(['deactivated_at' => now()])->save();

        $this->actingAs($admin)->get('/admin/pengguna?q=budi')->assertSee('Budi Warung')->assertDontSee('Sari Laundry');
        $this->actingAs($admin)->get('/admin/pengguna?status=nonaktif')->assertSee('Sari Laundry')->assertDontSee('Budi Warung');
    }

    public function test_inactive_outlet_type_cannot_be_chosen(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->patch('/admin/jenis-outlet/salon', ['active' => '0'])->assertSessionHas('status');
        $this->assertFalse(OutletTypes::isActive('salon'));

        $owner = User::factory()->create();
        $this->actingAs($owner)->get('/dashboard/outlet/tambah')->assertOk()->assertSee('jenis=laundry', false)->assertDontSee('jenis=salon', false);
        $this->actingAs($owner)->get('/dashboard/outlet/tambah?jenis=salon')->assertOk()->assertSee('Pilih jenis usaha outlet ini');
        $this->actingAs($owner)->post('/dashboard/outlet', ['type' => 'salon', 'name' => 'Salon Ayu'])->assertSessionHasErrors('type');

        auth()->logout();
        $this->get('/register')->assertDontSee('value="salon"', false);

        $this->actingAs($admin)->patch('/admin/jenis-outlet/salon', ['active' => '1']);
        $this->assertTrue(OutletTypes::isActive('salon'));
    }

    public function test_last_active_outlet_type_cannot_be_disabled(): void
    {
        $admin = $this->admin();
        foreach (array_slice(array_keys(OutletTypes::all()), 1) as $type) {
            OutletTypes::setActive($type, false);
        }
        $last = array_key_first(OutletTypes::all());

        $this->actingAs($admin)->patch('/admin/jenis-outlet/' . $last, ['active' => '0'])->assertSessionHasErrors('type');
        $this->assertTrue(OutletTypes::isActive($last));
    }

    public function test_role_settings_open_the_app_admin_panel_via_sso(): void
    {
        config(['pabalu-apps.apps.fnb.url' => 'https://fnb.pabalu.test']);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/aplikasi')
            ->assertOk()
            ->assertSee('Atur role &amp; hak akses di Pabalu F&amp;B', false)
            ->assertSee('Retail / Toko');

        $this->actingAs($admin)->get('/admin/aplikasi/fnb/hak-akses')
            ->assertRedirect('https://fnb.pabalu.test/auth/sso/redirect?next=%2Fadmin%2Froles');
        $this->actingAs($admin)->get('/admin/aplikasi/retail/hak-akses')->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/admin/aplikasi/fnb/hak-akses')->assertForbidden();
    }

    public function test_sso_profile_contains_super_admin_flag_and_blocks_deactivated_user(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_super_admin' => true])->save();
        $user->outlets()->create(['name' => 'Warung Budi', 'type' => 'warung-makan']);
        OutletTypes::setActive('warung-makan', false);

        Passport::actingAs($user);
        $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('is_super_admin', true)
            ->assertJsonPath('outlets.0.type_active', false)
            ->assertJsonMissingPath('role');

        $user->forceFill(['deactivated_at' => now()])->save();
        Passport::actingAs($user->fresh());
        $this->getJson('/api/user')->assertForbidden();
    }
}
