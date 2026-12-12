<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_forbidden_page_explains_and_offers_account_switch(): void
    {
        $user = User::factory()->create(['name' => 'Budi Owner', 'email' => 'budi@pabalu.test']);

        $this->actingAs($user)->get('/admin')
            ->assertForbidden()
            ->assertSee('Akses ditolak')
            ->assertSee('Halaman ini khusus super admin.')
            ->assertSee('budi@pabalu.test')
            ->assertSee('Keluar &amp; masuk dengan akun lain', false)
            ->assertSee(route('dashboard'), false);
    }

    public function test_not_found_page_for_guest(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Ke beranda')
            ->assertDontSee('Keluar &amp; masuk', false);
    }

    public function test_server_error_never_shows_exception_message(): void
    {
        config(['app.debug' => false]);
        Route::middleware('web')->get('/_tes-error', fn () => throw new \RuntimeException('rahasia internal'));

        $this->get('/_tes-error')
            ->assertStatus(500)
            ->assertSee('Terjadi kesalahan')
            ->assertSee('Muat ulang')
            ->assertDontSee('rahasia internal');
    }

    public function test_expired_session_page(): void
    {
        Route::middleware('web')->get('/_tes-419', fn () => abort(419));

        $this->get('/_tes-419')->assertStatus(419)->assertSee('Sesi telah berakhir');
    }
}
