<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordPolicyTest extends TestCase
{
    use RefreshDatabase;

    public static function weakPasswords(): array
    {
        return [
            'tanpa huruf kapital' => ['rahasia#123', 'Kata sandi harus berisi huruf kapital dan huruf kecil.'],
            'tanpa huruf kecil' => ['RAHASIA#123', 'Kata sandi harus berisi huruf kapital dan huruf kecil.'],
            'tanpa angka' => ['Rahasia#abc', 'Kata sandi harus berisi angka.'],
            'tanpa simbol' => ['Rahasia1234', 'Kata sandi harus berisi simbol, misalnya ! @ # atau *.'],
            'terlalu pendek' => ['Ra#1', 'Kata sandi minimal 8 karakter.'],
        ];
    }

    /** @dataProvider weakPasswords */
    public function test_register_rejects_weak_password(string $password, string $message): void
    {
        $this->post('/register', ['password' => $password, 'password_confirmation' => $password])
            ->assertSessionHasErrors(['password' => $message]);
    }

    /** @dataProvider weakPasswords */
    public function test_reset_and_admin_reject_weak_password(string $password, string $message): void
    {
        $user = User::factory()->create(['email' => 'budi@example.com']);
        $token = Password::createToken($user);

        $this->post('/atur-ulang-kata-sandi', ['token' => $token, 'email' => 'budi@example.com', 'password' => $password, 'password_confirmation' => $password])
            ->assertSessionHasErrors(['password' => $message]);

        $admin = User::factory()->create();
        $admin->forceFill(['is_super_admin' => true])->save();
        $this->actingAs($admin)->put('/admin/pengguna/' . $user->id . '/kata-sandi', ['password' => $password, 'password_confirmation' => $password])
            ->assertSessionHasErrors(['password' => $message]);
    }

    public function test_checklist_shown_on_every_password_form(): void
    {
        $this->get('/register')->assertOk()->assertSee('data-password-checklist="password"', false)->assertSee('Huruf kapital');

        $user = User::factory()->create();
        $this->get('/atur-ulang-kata-sandi/token-x?email=' . urlencode($user->email))->assertOk()->assertSee('data-password-checklist="password"', false);

        $admin = User::factory()->create();
        $admin->forceFill(['is_super_admin' => true])->save();
        $this->actingAs($admin)->get('/admin/pengguna/' . $user->id)->assertOk()
            ->assertSee('data-password-checklist="admin-password"', false)->assertSee('Simbol');
    }
}
