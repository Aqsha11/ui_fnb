<?php

namespace Tests\Feature;

use App\Models\Outlet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutletTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_empty_state_with_suggested_type(): void
    {
        $user = User::factory()->create(['business_name' => 'Warung Bu Sari', 'business_type' => 'warung-makan']);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Belum ada outlet')
            ->assertSee('Tambah Warung Bu Sari')
            ->assertSee('Tambah outlet berdasarkan jenis');
    }

    public function test_create_without_type_shows_type_picker(): void
    {
        $user = User::factory()->create(['business_type' => 'salon']);

        $this->actingAs($user)->get('/dashboard/outlet/tambah')
            ->assertOk()
            ->assertSee('Pilih jenis ini')
            ->assertSee('Sesuai akun Anda')
            ->assertSee('Laundry');

        $this->actingAs($user)->get('/dashboard/outlet/tambah?jenis=tidak-ada')->assertSee('Pilih jenis ini');
    }

    public function test_create_form_adapts_to_type_and_prefills_first_outlet(): void
    {
        $user = User::factory()->create(['business_name' => 'Laundry Kilat', 'business_type' => 'laundry', 'phone' => '081234567890']);

        $this->actingAs($user)->get('/dashboard/outlet/tambah?jenis=laundry')
            ->assertOk()
            ->assertSee('Kapasitas per hari')
            ->assertSee('value="Laundry Kilat"', false)
            ->assertSee('Status Cucian');

        $this->actingAs($user)->get('/dashboard/outlet/tambah?jenis=lainnya')
            ->assertOk()
            ->assertDontSee('name="capacity"', false);
    }

    public function test_user_can_add_outlet_by_type(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/dashboard/outlet', [
            'type' => 'sewa-rental',
            'name' => 'Rental Motor Kendari',
            'capacity' => '8',
            'phone' => '0812-3456-7890',
            'city' => 'Kendari',
            'address' => 'Jl. Contoh No. 1',
        ])->assertRedirect('/dashboard')->assertSessionHas('status');

        $this->assertDatabaseHas('outlets', [
            'user_id' => $user->id, 'type' => 'sewa-rental', 'name' => 'Rental Motor Kendari', 'capacity' => 8, 'phone' => '081234567890',
        ]);

        $this->actingAs($user)->get('/dashboard')->assertSee('Rental Motor Kendari')->assertSee('Jumlah unit disewakan')->assertSee('Booking &amp; Deposit', false);
    }

    public function test_outlet_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from('/dashboard/outlet/tambah?jenis=salon')->post('/dashboard/outlet', [
            'type' => 'salon', 'name' => '', 'capacity' => '999',
        ])->assertSessionHasErrors([
            'name' => 'Nama outlet wajib diisi.',
            'capacity' => 'Jumlah kursi layanan maksimal 200.',
        ]);

        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'pabrik', 'name' => 'X'])->assertSessionHasErrors('type');
        $this->actingAs($user)->post('/dashboard/outlet', ['type' => 'lainnya', 'name' => 'X', 'capacity' => 5])->assertSessionHasErrors('capacity');
        $this->assertSame(0, Outlet::count());
    }

    public function test_user_can_delete_own_outlet_but_not_others(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $outlet = $owner->outlets()->create(['name' => 'Kafe A', 'type' => 'kafe-coffee-shop']);

        $this->actingAs($other)->delete('/dashboard/outlet/' . $outlet->id)->assertNotFound();
        $this->assertDatabaseHas('outlets', ['id' => $outlet->id]);

        $this->actingAs($owner)->delete('/dashboard/outlet/' . $outlet->id)->assertRedirect('/dashboard');
        $this->assertDatabaseMissing('outlets', ['id' => $outlet->id]);
    }

    public function test_dashboard_does_not_show_other_users_outlets(): void
    {
        $other = User::factory()->create();
        $other->outlets()->create(['name' => 'Outlet Rahasia', 'type' => 'retail-toko']);

        $this->actingAs(User::factory()->create())->get('/dashboard')->assertDontSee('Outlet Rahasia');
    }
}
