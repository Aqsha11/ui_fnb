<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_renders_with_google_button(): void
    {
        config(['services.google.client_id' => 'test-client']);

        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat akun Pabalu')
            ->assertSee('Daftar dengan Google');
    }

    public function test_invitation_link_prefills_email(): void
    {
        $this->get('/register?email=' . urlencode('wati.kasir@gmail.com'))
            ->assertOk()
            ->assertSee('value="wati.kasir@gmail.com"', false);

        $this->get('/register?email[]=x')->assertOk();
    }

    public function test_google_button_hidden_without_client_id(): void
    {
        config(['services.google.client_id' => null]);

        $this->get('/register')->assertOk()->assertDontSee('Daftar dengan Google');
        $this->get('/auth/google/redirect')->assertNotFound();
    }

    public function test_user_can_register_with_email(): void
    {
        $this->post('/register', [
            'name' => 'Budi Santoso',
            'phone' => '0812 3456 7890',
            'business_name' => 'Warung Bu Sari',
            'business_type' => 'fnb',
            'email' => 'Budi@Example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'terms' => '1',
        ])->assertRedirect('/email/verifikasi')->assertSessionHas('status');

        // Belum masuk: email harus diverifikasi dulu.
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'phone' => '081234567890', 'business_type' => 'fnb']);
        $this->get('/email/verifikasi')->assertOk()->assertSee('budi@example.com');
    }

    public function test_validation_messages_are_in_indonesian(): void
    {
        $this->from('/register')->post('/register', [
            'password' => 'abcdefgh',
            'password_confirmation' => 'abcdefgh',
            'phone' => '123',
        ])->assertRedirect('/register')->assertSessionHasErrors([
            'name' => 'Nama lengkap wajib diisi.',
            'phone' => 'Masukkan nomor WhatsApp yang valid, contoh 081234567890.',
            'terms' => 'Anda perlu menyetujui syarat & ketentuan.',
            'password' => 'Kata sandi harus mengandung angka.',
        ]);
        $this->assertGuest();
    }

    public function test_google_callback_creates_and_logs_in_user(): void
    {
        config(['services.google.client_id' => 'test-client']);

        $googleUser = (new SocialiteUser)->map([
            'id' => 'g-123', 'name' => 'Sari Dewi', 'email' => 'Sari@gmail.com', 'avatar' => 'https://lh3.googleusercontent.com/a-/' . str_repeat('x', 1500) . '=s96-c',
        ]);
        $provider = Mockery::mock();
        $provider->shouldReceive('user')->andReturn($googleUser);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get('/auth/google/callback?code=x&state=y')->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $user = User::firstWhere('google_id', 'g-123');
        $this->assertSame('sari@gmail.com', $user->email);
        $this->assertNull($user->password);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_google_callback_links_existing_email_account(): void
    {
        config(['services.google.client_id' => 'test-client']);
        $existing = User::factory()->create(['email' => 'sari@gmail.com', 'name' => 'Sari']);

        $googleUser = (new SocialiteUser)->map(['id' => 'g-9', 'name' => 'Sari G', 'email' => 'sari@gmail.com', 'avatar' => null]);
        $provider = Mockery::mock();
        $provider->shouldReceive('user')->andReturn($googleUser);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get('/auth/google/callback?code=x')->assertRedirect('/dashboard');

        $this->assertSame(1, User::count());
        $this->assertSame('g-9', $existing->fresh()->google_id);
        $this->assertSame('Sari', $existing->fresh()->name);
    }

    public function test_authenticated_user_sees_name_and_can_logout(): void
    {
        $user = User::factory()->create(['name' => 'Andi']);

        $this->actingAs($user)->get('/')->assertOk()->assertSee('Dashboard')->assertSee('Keluar');
        $this->actingAs($user)->get('/register')->assertRedirect();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }
}
