<?php

namespace Tests\Feature;

use App\Http\Controllers\Auth\PasswordResetController;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_forgot_password(): void
    {
        $this->get('/login')->assertOk()->assertSee('Lupa kata sandi?')->assertSee(route('password.request'));
        $this->get('/lupa-kata-sandi')->assertOk()->assertSee('Lupa kata sandi?')->assertSee('Kirim link atur ulang');
    }

    public function test_reset_link_is_sent_in_indonesian(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'budi@example.com', 'name' => 'Budi']);

        $this->from('/lupa-kata-sandi')->post('/lupa-kata-sandi', ['email' => ' Budi@Example.com '])
            ->assertRedirect('/lupa-kata-sandi')
            ->assertSessionHas('status', PasswordResetController::SENT_MESSAGE);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $mail = $notification->toMail($user);

            $url = $mail->viewData['actionUrl'];

            return $mail->subject === 'Atur ulang kata sandi Akun Pabalu'
                && str_starts_with($url, route('password.reset', ['token' => $notification->token]))
                && str_contains($url, 'email=budi%40example.com');
        });
    }

    public function test_unknown_email_gets_the_same_message(): void
    {
        Notification::fake();

        $this->from('/lupa-kata-sandi')->post('/lupa-kata-sandi', ['email' => 'tidak.ada@example.com'])
            ->assertSessionHas('status', PasswordResetController::SENT_MESSAGE)
            ->assertSessionHasNoErrors();

        Notification::assertNothingSent();
    }

    public function test_repeated_requests_are_throttled(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'budi@example.com']);

        $this->post('/lupa-kata-sandi', ['email' => 'budi@example.com']);
        $this->from('/lupa-kata-sandi')->post('/lupa-kata-sandi', ['email' => 'budi@example.com'])
            ->assertSessionHasErrors(['email' => 'Tunggu sebentar sebelum meminta link baru.']);
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'budi@example.com']);
        $token = Password::createToken($user);

        $this->get('/atur-ulang-kata-sandi/' . $token . '?email=budi%40example.com')
            ->assertOk()
            ->assertSee('value="budi@example.com"', false);

        $this->post('/atur-ulang-kata-sandi', [
            'token' => $token, 'email' => 'budi@example.com', 'password' => 'Baru#12345', 'password_confirmation' => 'Baru#12345',
        ])->assertRedirect('/login')->assertSessionHas('status');

        $user->refresh();
        $this->assertTrue(Hash::check('Baru#12345', $user->password));
        $this->assertTrue($user->hasVerifiedEmail());

        // Token sekali pakai.
        $this->from('/atur-ulang-kata-sandi/' . $token)->post('/atur-ulang-kata-sandi', [
            'token' => $token, 'email' => 'budi@example.com', 'password' => 'Lain#12345', 'password_confirmation' => 'Lain#12345',
        ])->assertSessionHasErrors('email');

        $this->post('/login', ['email' => 'budi@example.com', 'password' => 'Baru#12345'])->assertRedirect('/dashboard');
    }

    public function test_invalid_token_and_weak_password_are_rejected(): void
    {
        $user = User::factory()->create(['email' => 'budi@example.com', 'password' => 'lama12345']);
        $token = Password::createToken($user);

        $this->post('/atur-ulang-kata-sandi', [
            'token' => 'salah', 'email' => 'budi@example.com', 'password' => 'Baru#12345', 'password_confirmation' => 'Baru#12345',
        ])->assertSessionHasErrors(['email' => 'Link atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Minta link baru.']);

        $this->post('/atur-ulang-kata-sandi', [
            'token' => $token, 'email' => 'budi@example.com', 'password' => 'Abcdefg!', 'password_confirmation' => 'Abcdefg!',
        ])->assertSessionHasErrors(['password' => 'Kata sandi harus berisi angka.']);

        $this->assertTrue(Hash::check('lama12345', $user->fresh()->password));
    }

    public function test_google_only_account_can_create_a_password(): void
    {
        $user = User::factory()->create(['email' => 'sari@gmail.com', 'password' => null, 'google_id' => 'g-1']);
        $token = Password::createToken($user);

        $this->post('/atur-ulang-kata-sandi', [
            'token' => $token, 'email' => 'sari@gmail.com', 'password' => 'Sari#12345', 'password_confirmation' => 'Sari#12345',
        ])->assertRedirect('/login');

        $this->post('/login', ['email' => 'sari@gmail.com', 'password' => 'Sari#12345'])->assertRedirect('/dashboard');
    }

    public function test_reset_revokes_sso_tokens_of_other_apps(): void
    {
        $user = User::factory()->create(['email' => 'budi@example.com']);
        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Pabalu F&B', ['http://127.0.0.1:8001/auth/sso/callback']);
        $accessToken = Passport::token()->forceCreate([
            'id' => 'tok-1', 'user_id' => $user->id, 'client_id' => $client->getKey(), 'scopes' => '[]', 'revoked' => false, 'expires_at' => now()->addHour(),
        ]);
        $refresh = Passport::refreshToken()->forceCreate([
            'id' => 'ref-1', 'access_token_id' => $accessToken->id, 'revoked' => false, 'expires_at' => now()->addDays(30),
        ]);

        $token = Password::createToken($user);
        $this->post('/atur-ulang-kata-sandi', [
            'token' => $token, 'email' => 'budi@example.com', 'password' => 'Baru#12345', 'password_confirmation' => 'Baru#12345',
        ])->assertRedirect('/login');

        $this->assertTrue((bool) $accessToken->fresh()->revoked);
        $this->assertTrue((bool) $refresh->fresh()->revoked);
    }

    public function test_logged_in_user_cannot_open_forgot_password(): void
    {
        $this->actingAs(User::factory()->create())->get('/lupa-kata-sandi')->assertRedirect();
    }
}
