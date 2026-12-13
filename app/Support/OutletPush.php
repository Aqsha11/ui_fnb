<?php

namespace App\Support;

use App\Models\Outlet;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Kirim outlet yang baru dibuat di pabalu.id ke aplikasinya (mis. fnb.pabalu.id), server ke server.
 *
 * Hasil:
 * - 'sent'    : outlet sudah tersedia di aplikasi tsb.
 * - 'rejected': aplikasi menolak (kuota penuh, akun karyawan/super admin); outlet sebaiknya dibatalkan.
 * - 'pending' : belum terkirim (kunci belum diatur, email belum terverifikasi, atau aplikasi tidak bisa
 *               dihubungi). Outlet tetap tersimpan dan dikirim lewat SSO saat pertama kali dibuka.
 */
class OutletPush
{
    /** @return array{status: 'sent'|'rejected'|'pending', message: ?string} */
    public static function send(Outlet $outlet): array
    {
        $appKey = $outlet->typeConfig()['app'] ?? null;
        $app = config('pabalu-apps.apps.' . $appKey);
        $user = $outlet->user;

        if (! is_array($app) || blank($app['sync_secret'] ?? null) || blank($app['push_path'] ?? null)) {
            return ['status' => 'pending', 'message' => null];
        }
        // Aplikasi hanya menerima akun dengan email terverifikasi (sama seperti login SSO).
        if (! $user->hasVerifiedEmail()) {
            return ['status' => 'pending', 'message' => null];
        }

        try {
            $response = Http::withToken($app['sync_secret'])->acceptJson()->timeout(10)
                ->post($app['url'] . $app['push_path'], [
                    'user' => [
                        'id' => (string) $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'email_verified' => true,
                        'is_super_admin' => $user->isSuperAdmin(),
                        'phone' => $user->phone,
                        'business_name' => $user->business_name,
                    ],
                    'outlet' => self::payload($outlet),
                ]);
        } catch (Throwable $e) {
            Log::warning("Kirim outlet {$outlet->id} ke {$appKey} gagal: " . $e->getMessage());

            return ['status' => 'pending', 'message' => null];
        }

        if ($response->successful()) {
            return ['status' => 'sent', 'message' => null];
        }

        if ($response->status() === 422) {
            $message = $response->json('message');

            return ['status' => 'rejected', 'message' => is_string($message) && $message !== ''
                ? $message
                : 'Outlet ditolak oleh ' . $app['name'] . '.'];
        }

        Log::warning("Kirim outlet {$outlet->id} ke {$appKey} gagal: HTTP {$response->status()}");

        return ['status' => 'pending', 'message' => null];
    }

    /**
     * Kirim status aktif/nonaktif outlet ke aplikasinya.
     *
     * - 'sent'     : status di aplikasi sudah sama.
     * - 'rejected' : aplikasi menolak (mis. kuota paket penuh saat mengaktifkan kembali).
     * - 'local'    : outlet belum ada di aplikasi / kunci belum diatur; cukup disimpan di pabalu.id.
     * - 'failed'   : aplikasi tidak bisa dihubungi; status tidak diubah agar tetap sama di kedua tempat.
     *
     * @return array{status: 'sent'|'rejected'|'local'|'failed', message: ?string}
     */
    public static function sendStatus(Outlet $outlet, bool $active): array
    {
        $appKey = $outlet->typeConfig()['app'] ?? null;
        $app = config('pabalu-apps.apps.' . $appKey);

        if (! is_array($app) || blank($app['sync_secret'] ?? null) || blank($app['push_path'] ?? null)) {
            return ['status' => 'local', 'message' => null];
        }

        try {
            $response = Http::withToken($app['sync_secret'])->acceptJson()->timeout(10)
                ->patch($app['url'] . $app['push_path'] . '/' . $outlet->id . '/status', [
                    'user' => ['id' => (string) $outlet->user->id, 'email' => $outlet->user->email],
                    'is_active' => $active,
                ]);
        } catch (Throwable $e) {
            Log::warning("Kirim status outlet {$outlet->id} ke {$appKey} gagal: " . $e->getMessage());

            return ['status' => 'failed', 'message' => 'Tidak dapat terhubung ke ' . $app['name'] . '. Coba lagi beberapa saat lagi.'];
        }

        return match (true) {
            $response->successful() => ['status' => 'sent', 'message' => null],
            $response->status() === 404 => ['status' => 'local', 'message' => null],
            $response->status() === 422 => ['status' => 'rejected', 'message' => (string) ($response->json('message') ?: 'Status outlet ditolak oleh ' . $app['name'] . '.')],
            default => ['status' => 'failed', 'message' => 'Tidak dapat terhubung ke ' . $app['name'] . '. Coba lagi beberapa saat lagi.'],
        };
    }

    /** Data outlet untuk aplikasi tujuan; dipakai juga oleh profil SSO (/api/user). */
    public static function payload(Outlet $outlet): array
    {
        return [
            'id' => (string) $outlet->id,
            'name' => $outlet->name,
            'type' => $outlet->type,
            'app' => $outlet->typeConfig()['app'] ?? null,
            'city' => $outlet->city,
            'address' => $outlet->address,
            'phone' => $outlet->phone,
            'capacity' => $outlet->capacity,
            'opens_at' => $outlet->opens_at ? substr($outlet->opens_at, 0, 5) : null,
            'closes_at' => $outlet->closes_at ? substr($outlet->closes_at, 0, 5) : null,
            'service_types' => $outlet->service_types,
            'tables_enabled' => $outlet->tables_enabled,
            'is_active' => $outlet->is_active,
        ];
    }
}
