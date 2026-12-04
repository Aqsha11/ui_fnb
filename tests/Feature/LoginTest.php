<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        config(['services.google.client_id' => 'test-client']);

        $this->get('/login')->assertOk()->assertSee('Masuk ke Pabalu')->assertSee('Masuk dengan Google')->assertSee('from=login', false);
    }

    public function test_user_can_login_and_is_sent_to_dashboard(): void
    {
        User::factory()->create(['email' => 'budi@example.com', 'password' => 'rahasia123']);

        $this->post('/login', ['email' => 'Budi@Example.com', 'password' => 'rahasia123'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_wrong_password_shows_indonesian_error(): void
    {
        User::factory()->create(['email' => 'budi@example.com', 'password' => 'rahasia123']);

        $this->from('/login')->post('/login', ['email' => 'budi@example.com', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        $this->assertGuest();
    }

    public function test_google_only_account_gets_hint(): void
    {
        User::factory()->create(['email' => 'sari@gmail.com', 'password' => null, 'google_id' => 'g-1']);

        $this->from('/login')->post('/login', ['email' => 'sari@gmail.com', 'password' => 'apapun123'])
            ->assertSessionHasErrors(['email' => 'Akun ini terdaftar dengan Google. Gunakan tombol "Masuk dengan Google", atau buat kata sandi lewat "Lupa kata sandi?".']);
    }

    public function test_login_is_rate_limited(): void
    {
        User::factory()->create(['email' => 'budi@example.com', 'password' => 'rahasia123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'budi@example.com', 'password' => 'salah']);
        }

        $response = $this->post('/login', ['email' => 'budi@example.com', 'password' => 'rahasia123']);
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
