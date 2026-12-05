<?php

namespace App\Models;

use App\Support\Permissions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Role extends Model
{
    public const OWNER = 'owner';

    protected $fillable = ['slug', 'name', 'description'];

    protected function casts(): array
    {
        return ['is_system' => 'boolean'];
    }

    public static function owner(): ?self
    {
        return self::firstWhere('slug', self::OWNER);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function grants(): HasMany
    {
        return $this->hasMany(RolePermission::class);
    }

    /** Role sistem (owner) selalu memiliki semua hak akses yang berlaku untuk jenis outlet tsb. */
    public function hasAllPermissions(): bool
    {
        return (bool) $this->is_system;
    }

    /** @return list<string> */
    public function permissionsFor(string $type): array
    {
        if ($this->hasAllPermissions()) {
            return Permissions::forType($type);
        }

        $granted = $this->relationLoaded('grants')
            ? $this->grants->where('outlet_type', $type)->pluck('permission')->all()
            : $this->grants()->where('outlet_type', $type)->pluck('permission')->all();

        // Urut sesuai katalog; abaikan hak akses yang sudah tidak ada di katalog.
        return array_values(array_intersect(Permissions::forType($type), $granted));
    }

    /**
     * Ganti seluruh hak akses role. $matrix: [jenis outlet => [hak akses, ...]].
     *
     * @param  array<string, list<string>>  $matrix
     */
    public function syncPermissions(array $matrix): void
    {
        $rows = [];
        foreach ($matrix as $type => $permissions) {
            foreach (array_unique($permissions) as $permission) {
                if (Permissions::appliesTo($permission, $type)) {
                    $rows[] = ['role_id' => $this->id, 'outlet_type' => $type, 'permission' => $permission];
                }
            }
        }

        DB::transaction(function () use ($rows) {
            $this->grants()->delete();
            RolePermission::insert($rows);
        });

        $this->unsetRelation('grants');
    }
}
