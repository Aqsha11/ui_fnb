<?php

namespace App\Support;

use App\Models\OutletTypeSetting;

/**
 * Jenis outlet: definisinya di config/outlets.php, status aktif/nonaktif diatur super admin.
 * Jenis nonaktif tidak bisa dipilih saat register atau tambah outlet; outlet lama tetap berjalan.
 */
class OutletTypes
{
    /** @return array<string, array<string, mixed>> semua jenis, aktif maupun tidak */
    public static function all(): array
    {
        return config('outlets.types', []);
    }

    /** @return list<string> */
    public static function inactiveKeys(): array
    {
        return OutletTypeSetting::where('is_active', false)->pluck('type')->all();
    }

    /** @return array<string, array<string, mixed>> */
    public static function active(): array
    {
        return array_diff_key(self::all(), array_flip(self::inactiveKeys()));
    }

    public static function isActive(string $type): bool
    {
        return array_key_exists($type, self::all()) && ! in_array($type, self::inactiveKeys(), true);
    }

    public static function setActive(string $type, bool $active): void
    {
        OutletTypeSetting::updateOrCreate(['type' => $type], ['is_active' => $active]);
    }

    /**
     * Kelompokkan jenis per aplikasi (mis. F&B -> fnb.pabalu.id), aplikasi dulu, lalu jenis tanpa aplikasi.
     *
     * @param  array<string, array<string, mixed>>  $types
     * @return list<array{app: ?string, config: ?array<string, mixed>, types: array<string, array<string, mixed>>}>
     */
    public static function groupedByApp(array $types): array
    {
        $apps = config('pabalu-apps.apps', []);
        $byApp = [];
        foreach ($types as $key => $type) {
            $byApp[isset($apps[$type['app'] ?? '']) ? $type['app'] : ''][$key] = $type;
        }

        $groups = [];
        foreach ($apps as $appKey => $app) {
            if (isset($byApp[$appKey])) {
                $groups[] = ['app' => $appKey, 'config' => $app, 'types' => $byApp[$appKey]];
            }
        }
        if (isset($byApp[''])) {
            $groups[] = ['app' => null, 'config' => null, 'types' => $byApp['']];
        }

        return $groups;
    }
}
