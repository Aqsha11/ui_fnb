<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Outlet F&B dibuat di pabalu.id: kuota paket ditanyakan ke fnb.pabalu.id sebelum disimpan,
 * lalu datanya langsung dikirim ke fnb.pabalu.id.
 */
class OutletQuotaTest extends TestCase
{
    use RefreshDatabase;

    private const QUOTA_URL = 'https://fnb.pabalu.test/api/pabalu/outlet-quota*';

    private const PUSH_URL = 'https://fnb.pabalu.test/api/pabalu/outlets';

    private const OUTLET = ['type' => 'fnb', 'service_types' => ['dine_in', 'takeaway']];

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'pabalu-apps.apps.fnb.url' => 'https://fnb.pabalu.test',
            'pabalu-apps.apps.fnb.sync_secret' => 'kunci-bersama',
        ]);
    }

    private function fakeFnb(array $quota = [], int $quotaStatus = 200, array $push = ['status' => 'created'], int $pushStatus = 201): void
    {
        Http::fake([
            self::QUOTA_URL => Http::response($quota + [
                'can_own_business' => true, 'plan_name' => 'Free', 'max_outlets' => 1, 'active_outlets' => 0,
                'linked_outlet_ids' => [], 'upgrade_url' => 'https://fnb.pabalu.test/settings/subscription',
            ], $quotaStatus),
            self::PUSH_URL => Http::response($push, $pushStatus),
        ]);
    }

    public function test_fnb_outlet_is_blocked_when_plan_is_full(): void
    {
        $this->fakeFnb(['active_outlets' => 1]);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard/outlet/tambah')
            ->assertOk()
            ->assertSee('Paket Free: 1 dari 1 outlet terpakai.')
            ->assertSee('Kuota paket penuh')
            ->assertSee('https://fnb.pabalu.test/auth/sso/redirect?next=%2Fsettings%2Fsubscription', false)
            // Jenis lain (tanpa aplikasi) tetap bisa dipilih.
            ->assertSee('jenis=retail-toko', false)
            ->assertDontSee('jenis=fnb', false);

        $this->actingAs($user)->get('/dashboard/outlet/tambah?jenis=fnb')
            ->assertRedirect('/dashboard/outlet/tambah')
            ->assertSessionHasErrors('type');
        // Tombol "Tambah outlet F&B" saat kuota penuh: halaman info paket, bukan form (tanpa redirect berulang).
        $this->actingAs($user)->get('/dashboard/outlet/tambah?kategori=fnb')->assertOk()->assertSee('Kuota paket penuh');

        $this->actingAs($user)->post('/dashboard/outlet', self::OUTLET + ['name' => 'Warung Dua'])
            ->assertSessionHasErrors(['type' => 'Paket Free di Pabalu F&B maksimal 1 outlet, dan sudah terpakai 1. Upgrade paket untuk menambah outlet.']);
        $this->assertSame(0, $user->outlets()->count());

        // Outlet non-F&B tidak dicek & tidak dikirim ke fnb.
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'retail-toko', 'name' => 'Toko Satu'])->assertRedirect('/dashboard');

        Http::assertSent(fn (HttpRequest $request) => $request->hasHeader('Authorization', 'Bearer kunci-bersama')
            && $request['sso_id'] === (string) $user->id
            && $request['email'] === $user->email);
        Http::assertNotSent(fn (HttpRequest $request) => $request->url() === self::PUSH_URL);
    }

    public function test_fnb_outlet_is_sent_to_fnb_after_saving(): void
    {
        $this->fakeFnb(['max_outlets' => null]);
        $user = User::factory()->create(['business_name' => 'Warung Budi', 'phone' => '081234567890']);

        $this->actingAs($user)->post('/dashboard/outlet', [
            'type' => 'fnb', 'name' => 'Warung Budi Pusat', 'city' => 'Kendari', 'address' => 'Jl. Mawar 1',
            'opens_at' => '08:00', 'closes_at' => '21:30', 'service_types' => ['dine_in', 'takeaway'], 'tables_enabled' => '1',
        ])->assertRedirect('/dashboard')
            ->assertSessionHas('status', 'Outlet "Warung Budi Pusat" berhasil dibuat dan sudah tersedia di Pabalu F&B. Klik "Buka Dashboard" pada kartunya untuk mulai berjualan.');

        $outlet = $user->outlets()->sole();
        $this->assertSame(['dine_in', 'takeaway'], $outlet->service_types);
        $this->assertTrue($outlet->tables_enabled);

        Http::assertSent(fn (HttpRequest $request) => $request->url() === self::PUSH_URL
            && $request->method() === 'POST'
            && $request->hasHeader('Authorization', 'Bearer kunci-bersama')
            && $request['user']['id'] === (string) $user->id
            && $request['user']['business_name'] === 'Warung Budi'
            && $request['outlet']['id'] === (string) $outlet->id
            && $request['outlet']['opens_at'] === '08:00'
            && $request['outlet']['closes_at'] === '21:30'
            && $request['outlet']['service_types'] === ['dine_in', 'takeaway']
            && $request['outlet']['tables_enabled'] === true);

        $this->actingAs($user)->get('/dashboard')->assertSee('08:00–21:30')->assertSee('Makan di tempat, Bawa pulang · pakai meja');
    }

    public function test_fnb_form_matches_fnb_outlet_settings(): void
    {
        $this->fakeFnb(['max_outlets' => null]);
        $user = User::factory()->create();

        // Tombol "Tambah outlet F&B" langsung ke form (hanya satu jenis F&B).
        $this->actingAs($user)->get('/dashboard')->assertSee('Tambah outlet F&amp;B', false)->assertSee('kategori=fnb', false);
        $this->actingAs($user)->get('/dashboard/outlet/tambah?kategori=fnb')
            ->assertOk()
            ->assertSee('Detail outlet F&amp;B (Makanan &amp; Minuman)', false)
            ->assertSee('name="opens_at"', false)
            ->assertSee('name="service_types[]"', false)
            ->assertSee('name="tables_enabled"', false)
            ->assertDontSee('name="capacity"', false);

        // Minimal satu layanan; jam valid; meja hanya untuk makan di tempat.
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'fnb', 'name' => 'Kafe', 'service_types' => []])->assertSessionHasErrors('service_types');
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'fnb', 'name' => 'Kafe', 'service_types' => ['takeaway'], 'opens_at' => '25:00'])->assertSessionHasErrors('opens_at');
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'fnb', 'name' => 'Kafe', 'service_types' => ['takeaway'], 'tables_enabled' => '1'])->assertSessionHasNoErrors();
        $this->assertFalse($user->outlets()->sole()->tables_enabled);
    }

    public function test_outlet_rejected_by_fnb_is_cancelled(): void
    {
        $this->fakeFnb(['max_outlets' => null], push: ['message' => 'Akun ini terdaftar sebagai karyawan di Pabalu F&B.'], pushStatus: 422);
        $user = User::factory()->create();

        $this->actingAs($user)->post('/dashboard/outlet', self::OUTLET + ['name' => 'Warung'])
            ->assertSessionHasErrors(['type' => 'Akun ini terdaftar sebagai karyawan di Pabalu F&B.']);
        $this->assertSame(0, $user->outlets()->count());
    }

    public function test_outlets_not_yet_in_fnb_count_toward_the_quota(): void
    {
        $user = User::factory()->create();
        $linked = $user->outlets()->create(['name' => 'Warung Satu', 'type' => 'fnb']);
        // fnb gagal menerima kiriman: outlet tetap tersimpan, dikirim saat dibuka.
        $this->fakeFnb(['max_outlets' => 2, 'active_outlets' => 1, 'linked_outlet_ids' => [(string) $linked->id]], pushStatus: 500);

        // 1 aktif di fnb + 0 menunggu = 1 dari 2: masih boleh.
        $this->actingAs($user)->post('/dashboard/outlet', self::OUTLET + ['name' => 'Kafe Dua'])
            ->assertSessionHas('status', 'Outlet "Kafe Dua" berhasil dibuat. Datanya dikirim ke Pabalu F&B saat Anda klik "Buka Dashboard" pada kartunya.');

        // Kafe Dua belum ada di fnb → 1 aktif + 1 menunggu = 2 dari 2: penuh.
        $this->actingAs($user)->post('/dashboard/outlet', self::OUTLET + ['name' => 'Warung Tiga'])->assertSessionHasErrors('type');
        $this->assertSame(2, $user->outlets()->count());
    }

    public function test_staff_account_cannot_add_fnb_outlet(): void
    {
        $this->fakeFnb(['can_own_business' => false, 'message' => 'Akun ini terdaftar sebagai karyawan di Pabalu F&B.']);

        $this->actingAs(User::factory()->create())->post('/dashboard/outlet', self::OUTLET + ['name' => 'Warung'])
            ->assertSessionHasErrors(['type' => 'Akun ini terdaftar sebagai karyawan di Pabalu F&B.']);
    }

    public function test_outlet_is_kept_when_secret_is_not_set_or_email_unverified(): void
    {
        config(['pabalu-apps.apps.fnb.sync_secret' => null]);
        Http::fake();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/dashboard/outlet', self::OUTLET + ['name' => 'Warung B'])->assertRedirect('/dashboard');
        Http::assertNothingSent();
        $this->assertSame(1, $user->outlets()->count());

        config(['pabalu-apps.apps.fnb.sync_secret' => 'kunci-bersama']);
        $this->fakeFnb(['max_outlets' => null]);
        $unverified = User::factory()->unverified()->create();
        $this->actingAs($unverified)->post('/dashboard/outlet', self::OUTLET + ['name' => 'Kafe'])
            ->assertRedirect('/dashboard')
            ->assertSessionHas('status', 'Outlet "Kafe" berhasil dibuat. Verifikasi email Anda, lalu klik "Buka Dashboard" pada kartunya untuk mengirimnya ke Pabalu F&B.');
        Http::assertNotSent(fn (HttpRequest $request) => $request->url() === self::PUSH_URL);
        $this->assertSame(1, $unverified->outlets()->count());
    }

    public function test_add_outlet_from_fnb_goes_straight_to_form_and_returns_to_fnb(): void
    {
        $this->fakeFnb(['max_outlets' => null]);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard/outlet/tambah?app=fnb')
            ->assertOk()
            ->assertSee('Kembali ke Pabalu F&amp;B', false)
            ->assertSee('name="app" value="fnb"', false)
            ->assertSee('name="service_types[]"', false);

        $response = $this->actingAs($user)->post('/dashboard/outlet', self::OUTLET + ['app' => 'fnb', 'name' => 'Kafe Senja']);
        $outlet = $user->outlets()->sole();
        $response->assertRedirect(route('outlets.open', $outlet->id));

        $this->actingAs($user)->get(route('outlets.open', $outlet->id))
            ->assertRedirect('https://fnb.pabalu.test/auth/sso/redirect?outlet=' . $outlet->id);

        // Jenis non-F&B tidak bisa dibuat lewat jalur aplikasi F&B.
        $this->actingAs($user)->post('/dashboard/outlet', ['app' => 'fnb', 'type' => 'retail-toko', 'name' => 'Toko'])->assertSessionHasErrors('type');
    }
}
