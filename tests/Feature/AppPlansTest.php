<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Harga paket & paket aktif pengguna diambil dari fnb.pabalu.id. */
class AppPlansTest extends TestCase
{
    use RefreshDatabase;

    private const PLANS_URL = 'https://fnb.pabalu.test/api/pabalu/plans';

    private const QUOTA_URL = 'https://fnb.pabalu.test/api/pabalu/outlet-quota*';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'pabalu-apps.apps.fnb.url' => 'https://fnb.pabalu.test',
            'pabalu-apps.apps.fnb.sync_secret' => 'kunci-bersama',
        ]);
    }

    private function plans(int $starterPrice = 49000): array
    {
        $base = ['tagline' => '', 'custom_pricing' => false, 'is_featured' => false, 'price_yearly' => null];

        return ['plans' => [
            ['code' => 'free', 'name' => 'Free', 'price_monthly' => 0, 'max_outlets' => 1, 'max_users' => 1, 'features' => ['Kasir']] + $base,
            ['code' => 'starter', 'name' => 'Starter', 'price_monthly' => $starterPrice, 'price_yearly' => 490000, 'max_outlets' => 1, 'max_users' => 2, 'features' => ['Kasir', 'Stok bahan']] + $base,
            ['code' => 'enterprise', 'name' => 'Enterprise', 'price_monthly' => null, 'custom_pricing' => true, 'max_outlets' => null, 'max_users' => null, 'features' => ['Kasir', 'Stok bahan']] + $base,
        ]];
    }

    private function quota(array $data = []): array
    {
        return $data + [
            'can_own_business' => true, 'plan_name' => 'Business', 'max_outlets' => 2, 'active_outlets' => 1,
            'linked_outlet_ids' => [], 'upgrade_url' => 'https://fnb.pabalu.test/settings/subscription',
        ];
    }

    public function test_public_pages_show_prices_from_fnb(): void
    {
        Http::fake([self::PLANS_URL => Http::response($this->plans())]);

        foreach (['/harga', '/'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('Rp49.000')
                ->assertSee('Rp490.000/tahun')
                ->assertSee('hemat Rp98.000')
                ->assertSee('Semua fitur paket Free')
                ->assertSee('Harga khusus')
                ->assertSee('Outlet tak terbatas')
                ->assertDontSee('Paket Pro');
        }

        // Halaman berikutnya memakai data yang disimpan.
        Http::assertSentCount(1);
        Http::assertSent(fn (HttpRequest $request) => $request->hasHeader('Authorization', 'Bearer kunci-bersama'));
    }

    public function test_price_changes_follow_and_last_prices_survive_an_outage(): void
    {
        Http::fake([self::PLANS_URL => Http::sequence()
            ->push($this->plans())->push($this->plans(59000))->push('', 500)]);

        $this->get('/harga')->assertSee('Rp49.000');
        $this->travel(11)->minutes();
        $this->get('/harga')->assertSee('Rp59.000')->assertDontSee('Rp49.000');
        $this->travel(11)->minutes();
        $this->get('/harga')->assertOk()->assertSee('Rp59.000');
        Http::assertSentCount(3);
    }

    public function test_pricing_page_still_opens_without_any_price_data(): void
    {
        Http::fake([self::PLANS_URL => Http::response('', 500)]);

        $this->get('/harga')->assertOk()->assertSee('Daftar harga sedang tidak bisa dimuat');
        $this->get('/harga')->assertOk();
        Http::assertSentCount(1);
    }

    public function test_dashboard_shows_the_users_real_plan(): void
    {
        Http::fake([self::QUOTA_URL => Http::response($this->quota())]);

        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()
            ->assertSee('Paket F&amp;B: Business', false)
            ->assertSee('https://fnb.pabalu.test/auth/sso/redirect?next=%2Fsettings%2Fsubscription', false);
        Http::assertSentCount(1);
    }

    public function test_dashboard_does_not_guess_the_plan_when_fnb_is_unreachable(): void
    {
        Http::fake([self::QUOTA_URL => Http::response('', 500)]);

        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()
            ->assertSee('Paket &amp; harga', false)->assertDontSee('Paket F&amp;B: ', false);
    }

    public function test_super_admin_pages_do_not_ask_for_a_plan(): void
    {
        Http::fake();
        $admin = User::factory()->create();
        $admin->forceFill(['is_super_admin' => true])->save();

        $this->actingAs($admin)->get('/admin')->assertOk();
        Http::assertNothingSent();
    }
}
