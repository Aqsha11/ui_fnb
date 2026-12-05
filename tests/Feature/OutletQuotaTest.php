<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Outlet F&B hanya dibuat di pabalu.id; kuota paket ditanyakan ke fnb.pabalu.id sebelum disimpan.
 */
class OutletQuotaTest extends TestCase
{
    use RefreshDatabase;

    private const QUOTA_URL = 'https://fnb.pabalu.test/api/pabalu/outlet-quota*';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'pabalu-apps.apps.fnb.url' => 'https://fnb.pabalu.test',
            'pabalu-apps.apps.fnb.sync_secret' => 'kunci-bersama',
        ]);
    }

    private function fakeQuota(array $body, int $status = 200): void
    {
        Http::fake([self::QUOTA_URL => Http::response($body + [
            'can_own_business' => true, 'plan_name' => 'Free', 'max_outlets' => 1, 'active_outlets' => 0,
            'linked_outlet_ids' => [], 'upgrade_url' => 'https://fnb.pabalu.test/settings/subscription',
        ], $status)]);
    }

    public function test_fnb_outlet_is_blocked_when_plan_is_full(): void
    {
        $this->fakeQuota(['active_outlets' => 1]);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard/outlet/tambah')
            ->assertOk()
            ->assertSee('Paket Free: 1 dari 1 outlet terpakai.')
            ->assertSee('Kuota paket penuh')
            ->assertSee('https://fnb.pabalu.test/auth/sso/redirect?next=%2Fsettings%2Fsubscription', false)
            // Jenis lain (tanpa aplikasi) tetap bisa dipilih.
            ->assertSee('jenis=retail-toko', false)
            ->assertDontSee('jenis=warung-makan', false);

        $this->actingAs($user)->get('/dashboard/outlet/tambah?jenis=warung-makan')
            ->assertRedirect('/dashboard/outlet/tambah')
            ->assertSessionHasErrors('type');

        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'warung-makan', 'name' => 'Warung Dua'])
            ->assertSessionHasErrors(['type' => 'Paket Free di Pabalu F&B maksimal 1 outlet, dan sudah terpakai 1. Upgrade paket untuk menambah outlet.']);
        $this->assertSame(0, $user->outlets()->count());

        // Outlet non-F&B tidak dicek ke fnb.
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'retail-toko', 'name' => 'Toko Satu'])->assertRedirect('/dashboard');

        Http::assertSent(fn (HttpRequest $request) => $request->hasHeader('Authorization', 'Bearer kunci-bersama')
            && $request['sso_id'] === (string) $user->id
            && $request['email'] === $user->email);
    }

    public function test_outlets_not_yet_opened_in_fnb_count_toward_the_quota(): void
    {
        $user = User::factory()->create();
        $linked = $user->outlets()->create(['name' => 'Warung Satu', 'type' => 'warung-makan']);
        $this->fakeQuota(['max_outlets' => 2, 'active_outlets' => 1, 'linked_outlet_ids' => [(string) $linked->id]]);

        // 1 aktif di fnb + 0 menunggu = 1 dari 2: masih boleh.
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'kafe-coffee-shop', 'name' => 'Kafe Dua'])->assertSessionHasNoErrors();

        // Kafe Dua belum dibuka di fnb → 1 aktif + 1 menunggu = 2 dari 2: penuh.
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'warung-makan', 'name' => 'Warung Tiga'])->assertSessionHasErrors('type');
        $this->assertSame(2, $user->outlets()->count());
    }

    public function test_staff_account_cannot_add_fnb_outlet(): void
    {
        $this->fakeQuota(['can_own_business' => false, 'message' => 'Akun ini terdaftar sebagai karyawan di Pabalu F&B.']);

        $this->actingAs(User::factory()->create())->post('/dashboard/outlet', ['type' => 'warung-makan', 'name' => 'Warung'])
            ->assertSessionHasErrors(['type' => 'Akun ini terdaftar sebagai karyawan di Pabalu F&B.']);
    }

    public function test_outlet_is_allowed_when_fnb_cannot_be_reached_or_secret_is_not_set(): void
    {
        $this->fakeQuota([], 500);
        $user = User::factory()->create();

        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'warung-makan', 'name' => 'Warung A'])->assertSessionHasNoErrors();

        config(['pabalu-apps.apps.fnb.sync_secret' => null]);
        Http::fake();
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'warung-makan', 'name' => 'Warung B'])->assertSessionHasNoErrors();
        $this->assertSame(2, $user->outlets()->count());
        Http::assertNothingSent();
    }

    public function test_add_outlet_from_fnb_shows_only_fnb_types_and_returns_to_fnb(): void
    {
        $this->fakeQuota(['max_outlets' => null]);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard/outlet/tambah?app=fnb')
            ->assertOk()
            ->assertSee('Kembali ke Pabalu F&amp;B', false)
            ->assertSee('jenis=warung-makan&amp;app=fnb', false)
            ->assertDontSee('jenis=retail-toko', false);

        $this->actingAs($user)->get('/dashboard/outlet/tambah?jenis=kafe-coffee-shop&app=fnb')
            ->assertOk()
            ->assertSee('name="app" value="fnb"', false);

        $response = $this->actingAs($user)->post('/dashboard/outlet', ['app' => 'fnb', 'type' => 'kafe-coffee-shop', 'name' => 'Kafe Senja']);
        $outlet = $user->outlets()->sole();
        $response->assertRedirect(route('outlets.open', $outlet->id));

        $this->actingAs($user)->get(route('outlets.open', $outlet->id))
            ->assertRedirect('https://fnb.pabalu.test/auth/sso/redirect?outlet=' . $outlet->id);

        // Jenis non-F&B tidak bisa dibuat lewat jalur aplikasi F&B.
        $this->actingAs($user)->post('/dashboard/outlet', ['app' => 'fnb', 'type' => 'retail-toko', 'name' => 'Toko'])->assertSessionHasErrors('type');
    }

    public function test_fnb_outlet_started_from_pabalu_dashboard_opens_in_fnb_after_saving(): void
    {
        $this->fakeQuota(['max_outlets' => null]);
        $user = User::factory()->create();

        // Dashboard menampilkan kelompok F&B (fnb.pabalu.id) dan tombol langsung ke sana.
        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Tambah outlet F&amp;B', false)
            ->assertSee('F&amp;B (Makanan &amp; Minuman)', false)
            ->assertSee('fnb.pabalu.test');

        $this->actingAs($user)->get('/dashboard/outlet/tambah')
            ->assertOk()
            ->assertSee('F&amp;B (Makanan &amp; Minuman)', false)
            ->assertSee('Jenis usaha lain');

        $this->actingAs($user)->get('/dashboard/outlet/tambah?kategori=fnb')
            ->assertOk()
            ->assertSee('Kembali ke dashboard')
            ->assertSee('jenis=warung-makan&amp;kategori=fnb', false)
            ->assertDontSee('jenis=retail-toko', false);

        $response = $this->actingAs($user)->post('/dashboard/outlet', ['kategori' => 'fnb', 'type' => 'warung-makan', 'name' => 'Warung Budi']);
        $response->assertRedirect(route('outlets.open', $user->outlets()->sole()->id));

        // Email belum terverifikasi: tetap di dashboard, fnb mewajibkan email terverifikasi.
        $unverified = User::factory()->unverified()->create();
        $this->actingAs($unverified)->post('/dashboard/outlet', ['type' => 'kafe-coffee-shop', 'name' => 'Kafe'])->assertRedirect('/dashboard');
    }
}
