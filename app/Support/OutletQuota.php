<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Batas paket ada di aplikasi outletnya (mis. fnb.pabalu.id). Sebelum outlet dibuat di sini, kuota ditanyakan
 * ke aplikasi tsb. (panggilan server, kunci bersama sync_secret). Bila aplikasi tidak bisa dihubungi atau
 * belum diatur, hasilnya null: outlet tetap boleh dibuat, aplikasi yang menolak saat sinkron.
 */
class OutletQuota
{
    /**
     * @return array{can_add: bool, message: ?string, plan_name: ?string, max: ?int, used: int, upgrade_url: ?string}|null
     */
    public static function check(User $user, string $appKey): ?array
    {
        $app = config('pabalu-apps.apps.' . $appKey);

        if (! is_array($app) || blank($app['sync_secret'] ?? null) || blank($app['quota_path'] ?? null)) {
            return null;
        }

        try {
            $response = Http::acceptJson()->withToken($app['sync_secret'])->timeout(5)
                ->get($app['url'] . $app['quota_path'], ['sso_id' => (string) $user->id, 'email' => $user->email]);
        } catch (Throwable $e) {
            Log::warning("Cek kuota outlet {$appKey} gagal: " . $e->getMessage());

            return null;
        }

        if (! $response->successful()) {
            Log::warning("Cek kuota outlet {$appKey} gagal: HTTP " . $response->status());

            return null;
        }

        $data = (array) $response->json();

        if (($data['can_own_business'] ?? true) === false) {
            return [
                'can_add' => false,
                'message' => (string) ($data['message'] ?? 'Akun ini tidak bisa menambah outlet di ' . $app['name'] . '.'),
                'plan_name' => null,
                'max' => null,
                'used' => 0,
                'upgrade_url' => null,
            ];
        }

        $max = isset($data['max_outlets']) ? (int) $data['max_outlets'] : null;
        $planName = (string) ($data['plan_name'] ?? 'Free');

        // Outlet yang sudah dibuat di sini tetapi belum masuk ke aplikasinya (pemilik belum membukanya) ikut dihitung.
        $linked = array_map('strval', (array) ($data['linked_outlet_ids'] ?? []));
        $types = array_keys(array_filter(OutletTypes::all(), fn (array $type) => ($type['app'] ?? null) === $appKey));
        $pending = $user->outlets()->whereIn('type', $types)->where('is_active', true)->pluck('id')
            ->reject(fn ($id) => in_array((string) $id, $linked, true))->count();

        $used = (int) ($data['active_outlets'] ?? 0) + $pending;
        $canAdd = $max === null || $used < $max;

        return [
            'can_add' => $canAdd,
            'message' => $canAdd ? null : "Paket {$planName} di {$app['name']} maksimal {$max} outlet, dan sudah terpakai {$used}. Upgrade paket untuk menambah outlet.",
            'plan_name' => $planName,
            'max' => $max,
            'used' => $used,
            // Halaman paket di aplikasinya, dibuka lewat SSO agar tidak perlu login ulang.
            'upgrade_url' => filled($data['upgrade_url'] ?? null)
                ? $app['url'] . $app['entry_path'] . '?' . http_build_query(['next' => parse_url((string) $data['upgrade_url'], PHP_URL_PATH) ?: '/'])
                : null,
        ];
    }
}
