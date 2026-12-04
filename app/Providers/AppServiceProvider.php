<?php

namespace App\Providers;

use App\Models\Passport\Client;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // SSO Akun Pabalu: pabalu.id adalah server OAuth (Passport) untuk aplikasi Pabalu lain.
        Passport::useClientModel(Client::class);
        Passport::authorizationView('auth.oauth-authorize');
        Passport::tokensExpireIn(now()->addHours(12));
        Passport::refreshTokensExpireIn(now()->addDays(30));

        ResetPassword::toMailUsing(fn (object $notifiable, string $token) => (new MailMessage)
            ->subject('Atur ulang kata sandi Akun Pabalu')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi Akun Pabalu Anda.')
            ->action('Atur Ulang Kata Sandi', route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()]))
            ->line('Link ini berlaku ' . config('auth.passwords.' . config('auth.defaults.passwords') . '.expire') . ' menit. Kata sandi baru berlaku untuk semua aplikasi Pabalu.')
            ->line('Jika Anda tidak meminta ini, abaikan email ini; kata sandi Anda tidak berubah.')
            ->salutation('Salam, Tim Pabalu'));

        VerifyEmail::toMailUsing(fn (object $notifiable, string $url) => (new MailMessage)
            ->subject('Verifikasi email akun Pabalu Anda')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Terima kasih telah mendaftar di Pabalu. Klik tombol di bawah untuk memverifikasi alamat email Anda.')
            ->action('Verifikasi Email', $url)
            ->line('Email yang terverifikasi diperlukan untuk membuka aplikasi Pabalu lain, seperti dashboard F&B.')
            ->line('Jika Anda tidak merasa mendaftar, abaikan email ini.')
            ->salutation('Salam, Tim Pabalu'));
    }
}
