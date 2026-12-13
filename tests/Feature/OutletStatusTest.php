<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Kartu outlet di dashboard: tanpa tombol hapus, outlet diaktifkan / dinonaktifkan (ikut ke fnb).
 */
class OutletStatusTest extends TestCase
{
    use RefreshDatabase;

    private const STATUS_URL = 'https://fnb.pabalu.test/api/pabalu/outlets/*/status';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'pabalu-apps.apps.fnb.url' => 'https://fnb.pabalu.test',
            'pabalu-apps.apps.fnb.sync_secret' => 'kunci-bersama',
        ]);
    }

    public function test_card_shows_status_switch_instead_of_delete(): void
    {
        $user = User::factory()->create();
        $outlet = $user->outlets()->create(['name' => 'Toko Satu', 'type' => 'retail-toko']);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('role="switch"', false)
            ->assertSee('Aktif')
            ->assertDontSee('Hapus outlet')
            ->assertDontSee('value="DELETE"', false);
    }

    public function test_deactivating_fnb_outlet_is_sent_to_fnb_and_blocks_opening(): void
    {
        Http::fake([self::STATUS_URL => Http::response(['is_active' => false])]);
        $user = User::factory()->create();
        $outlet = $user->outlets()->create(['name' => 'Warung A', 'type' => 'fnb']);

        $this->actingAs($user)->patch(route('outlets.status', $outlet->id), ['active' => '0'])
            ->assertRedirect('/dashboard')->assertSessionHas('status');
        $this->assertFalse($outlet->fresh()->is_active);

        Http::assertSent(fn (HttpRequest $request) => $request->method() === 'PATCH'
            && $request->url() === "https://fnb.pabalu.test/api/pabalu/outlets/{$outlet->id}/status"
            && $request->hasHeader('Authorization', 'Bearer kunci-bersama')
            && $request['is_active'] === false
            && $request['user']['id'] === (string) $user->id);

        $this->actingAs($user)->get('/dashboard')->assertSee('Nonaktif')->assertSee('Outlet nonaktif. Aktifkan untuk membuka dashboard.');
        $this->actingAs($user)->get(route('outlets.open', $outlet->id))->assertRedirect('/dashboard')->assertSessionHasErrors('active');
    }

    public function test_reactivation_rejected_by_fnb_keeps_outlet_inactive(): void
    {
        Http::fake([self::STATUS_URL => Http::response(['message' => 'Paket Free maksimal 1 outlet aktif.'], 422)]);
        $user = User::factory()->create();
        $outlet = $user->outlets()->create(['name' => 'Warung A', 'type' => 'fnb', 'is_active' => false]);

        $this->actingAs($user)->patch(route('outlets.status', $outlet->id), ['active' => '1'])
            ->assertSessionHasErrors(['active' => 'Paket Free maksimal 1 outlet aktif.']);
        $this->assertFalse($outlet->fresh()->is_active);
    }

    public function test_fnb_unreachable_keeps_status_but_unsent_outlet_changes_locally(): void
    {
        $user = User::factory()->create();
        $outlet = $user->outlets()->create(['name' => 'Warung A', 'type' => 'fnb']);

        Http::fake([self::STATUS_URL => Http::sequence()
            ->push([], 500)
            ->push(['message' => 'Outlet belum ada.'], 404)]);

        $this->actingAs($user)->patch(route('outlets.status', $outlet->id), ['active' => '0'])->assertSessionHasErrors('active');
        $this->assertTrue($outlet->fresh()->is_active);

        // Outlet belum ada di fnb (404): cukup disimpan di pabalu.id.
        $this->actingAs($user)->patch(route('outlets.status', $outlet->id), ['active' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse($outlet->fresh()->is_active);
    }

    public function test_non_app_outlet_and_other_users_outlet(): void
    {
        Http::fake();
        $user = User::factory()->create();
        $outlet = $user->outlets()->create(['name' => 'Toko Satu', 'type' => 'retail-toko']);

        $this->actingAs($user)->patch(route('outlets.status', $outlet->id), ['active' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse($outlet->fresh()->is_active);
        Http::assertNothingSent();

        $this->actingAs(User::factory()->create())->patch(route('outlets.status', $outlet->id), ['active' => '1'])->assertNotFound();
    }

    public function test_opening_hours_use_24_hour_choices(): void
    {
        Http::fake(['*' => Http::response(['can_own_business' => true, 'max_outlets' => null, 'active_outlets' => 0, 'linked_outlet_ids' => []])]);

        $this->actingAs(User::factory()->create())->get('/dashboard/outlet/tambah?jenis=fnb')
            ->assertOk()
            ->assertDontSee('type="time"', false)
            ->assertSee('<select id="opens_at"', false)
            ->assertSee('<option value="21:30"', false)
            ->assertSee('21:00 = jam 9 malam');
    }
}
