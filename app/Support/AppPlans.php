<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Paket langganan dikelola di aplikasi outletnya (mis. super admin fnb.pabalu.id), bukan di sini.
 * Kelas ini mengambil daftar paket & harganya untuk halaman publik, serta paket yang dipakai pengguna.
 * Hasilnya disimpan sementara agar halaman tetap cepat; bila aplikasi tidak bisa dihubungi dipakai
 * daftar terakhir yang berhasil diambil.
 */
class AppPlans
{
    private const FRESH_SECONDS = 600;

    private const RETRY_SECONDS = 60;

    private const CURRENT_SECONDS = 60;

    /**
     * @return list<array{name: string, tagline: string, price_monthly: ?int, price_yearly: ?int, custom: bool, max_outlets: ?int, max_users: ?int, featured: bool, includes: ?string, features: list<string>}> Kosong = belum pernah berhasil diambil
     */
    public static function all(string $appKey = 'fnb'): array
    {
        $key = 'app-plans:' . $appKey;
        $cached = Cache::get($key);

        if (is_array($cached)) {
            return $cached;
        }

        $plans = self::fetch($appKey);

        if ($plans !== null) {
            Cache::put($key, $plans, self::FRESH_SECONDS);
            Cache::forever($key . ':last', $plans);

            return $plans;
        }

        $plans = (array) Cache::get($key . ':last', []);
        Cache::put($key, $plans, self::RETRY_SECONDS);

        return $plans;
    }

    /**
     * Paket yang sedang dipakai pengguna di aplikasi tsb. null = tidak diketahui (aplikasi tidak bisa
     * dihubungi) atau akun ini tidak memiliki usaha sendiri (karyawan, super admin).
     *
     * @return array{name: string, upgrade_url: string}|null
     */
    public static function current(User $user, string $appKey = 'fnb'): ?array
    {
        if ($user->isSuperAdmin()) {
            return null;
        }

        $result = Cache::remember("app-plans:{$appKey}:user:{$user->id}", self::CURRENT_SECONDS,
            fn () => ['quota' => OutletQuota::check($user, $appKey)]);

        $quota = $result['quota'];

        if (blank($quota['plan_name'] ?? null)) {
            return null;
        }

        return [
            'name' => $quota['plan_name'],
            // Belum punya outlet di aplikasinya: tampilkan daftar harga dulu.
            'upgrade_url' => $quota['used'] > 0 && $quota['upgrade_url'] ? $quota['upgrade_url'] : url('/harga'),
        ];
    }

    /** @return list<array<string, mixed>>|null */
    private static function fetch(string $appKey): ?array
    {
        $app = config('pabalu-apps.apps.' . $appKey);

        if (! is_array($app) || blank($app['sync_secret'] ?? null) || blank($app['plans_path'] ?? null)) {
            return null;
        }

        try {
            $response = Http::acceptJson()->withToken($app['sync_secret'])->timeout(5)->get($app['url'] . $app['plans_path']);
        } catch (Throwable $e) {
            Log::warning("Ambil daftar paket {$appKey} gagal: " . $e->getMessage());

            return null;
        }

        $plans = $response->successful() ? $response->json('plans') : null;

        if (! is_array($plans) || $plans === []) {
            Log::warning("Ambil daftar paket {$appKey} gagal: HTTP " . $response->status());

            return null;
        }

        return self::normalize($plans);
    }

    /** Rapikan data & ringkas fitur: paket yang memuat semua fitur paket sebelumnya cukup menyebut tambahannya. */
    private static function normalize(array $plans): array
    {
        $result = [];
        $previous = null;

        foreach (array_values($plans) as $plan) {
            $all = array_values(array_filter((array) ($plan['features'] ?? []), 'is_string'));
            $extends = $previous !== null && array_diff($previous['all'], $all) === [];
            $int = fn (string $key) => isset($plan[$key]) ? (int) $plan[$key] : null;

            $result[] = [
                'name' => (string) ($plan['name'] ?? ''),
                'tagline' => (string) ($plan['tagline'] ?? ''),
                'price_monthly' => $int('price_monthly'),
                'price_yearly' => $int('price_yearly'),
                'custom' => (bool) ($plan['custom_pricing'] ?? false),
                'max_outlets' => $int('max_outlets'),
                'max_users' => $int('max_users'),
                'featured' => (bool) ($plan['is_featured'] ?? false),
                'includes' => $extends ? $previous['name'] : null,
                'features' => $extends ? array_values(array_diff($all, $previous['all'])) : $all,
            ];

            $previous = ['name' => (string) ($plan['name'] ?? ''), 'all' => $all];
        }

        return $result;
    }
}
