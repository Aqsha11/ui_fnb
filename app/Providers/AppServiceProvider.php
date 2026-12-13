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

        // Email transaksional memakai template Pabalu (resources/views/emails/action*.blade.php).
        ResetPassword::toMailUsing(fn (object $notifiable, string $token) => (new MailMessage)
            ->subject('Atur ulang kata sandi Akun Pabalu')
            ->view(['emails.action', 'emails.action-text'], [
                'preheader' => 'Link untuk membuat kata sandi baru Akun Pabalu Anda.',
                'badge' => 'Keamanan akun',
                'title' => 'Atur ulang kata sandi',
                'greeting' => 'Halo, ' . $notifiable->name . '!',
                'intro' => ['Kami menerima permintaan untuk mengatur ulang kata sandi Akun Pabalu Anda. Klik tombol di bawah untuk membuat kata sandi baru.'],
                'actionText' => 'Atur Ulang Kata Sandi',
                'actionUrl' => route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()]),
                'note' => 'Link ini berlaku ' . config('auth.passwords.' . config('auth.defaults.passwords') . '.expire') . ' menit. Kata sandi baru berlaku untuk semua aplikasi Pabalu.',
                'steps' => [],
                'outro' => ['Jika Anda tidak meminta ini, abaikan email ini. Kata sandi Anda tidak berubah.'],
                'recipient' => $notifiable->getEmailForPasswordReset(),
            ]));

        VerifyEmail::toMailUsing(fn (object $notifiable, string $url) => (new MailMessage)
            ->subject('Verifikasi email akun Pabalu Anda')
            ->view(['emails.action', 'emails.action-text'], [
                'preheader' => 'Satu langkah lagi: verifikasi email untuk mulai memakai Pabalu.',
                'badge' => 'Selamat datang',
                'title' => 'Verifikasi email Anda',
                'greeting' => 'Halo, ' . $notifiable->name . '!',
                'intro' => [
                    'Terima kasih telah mendaftar di Pabalu. Tinggal satu langkah lagi: klik tombol di bawah untuk memastikan email ini benar milik Anda.',
                ],
                'actionText' => 'Verifikasi Email',
                'actionUrl' => $url,
                'note' => 'Link ini berlaku ' . config('auth.verification.expire', 60) . ' menit. Sudah lewat? Minta link baru dari halaman masuk pabalu.id.',
                'steps' => [
                    ['Masuk ke pabalu.id', 'Gunakan email dan kata sandi yang Anda daftarkan.'],
                    ['Tambah outlet', 'Pilih jenis usaha, misalnya F&B (Makanan & Minuman).'],
                    ['Mulai berjualan', 'Buka dashboard outlet, atur menu, karyawan, dan kasir.'],
                ],
                'outro' => ['Jika Anda tidak merasa mendaftar di Pabalu, abaikan email ini. Akun tidak akan aktif tanpa verifikasi.'],
                'recipient' => $notifiable->getEmailForVerification(),
            ]));
    }
}
