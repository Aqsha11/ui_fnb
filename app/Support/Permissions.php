<?php

namespace App\Support;

/** Katalog hak akses (config/permissions.php). */
class Permissions
{
    /** @return array<string, array{label: string, group: string, types: string|list<string>}> */
    public static function all(): array
    {
        return config('permissions.permissions', []);
    }

    /** @return list<string> kunci hak akses yang berlaku untuk jenis outlet ini */
    public static function forType(string $type): array
    {
        return array_keys(array_filter(
            self::all(),
            fn (array $permission) => $permission['types'] === '*' || in_array($type, $permission['types'], true),
        ));
    }

    public static function appliesTo(string $permission, string $type): bool
    {
        return in_array($permission, self::forType($type), true);
    }

    /** @return array<string, string> */
    public static function groups(): array
    {
        return config('permissions.groups', []);
    }
}
