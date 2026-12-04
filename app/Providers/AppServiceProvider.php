<?php

namespace App\Providers;

use App\Models\Passport\Client;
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
