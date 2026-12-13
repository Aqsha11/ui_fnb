<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Outlet extends Model
{
    protected $fillable = [
        'name',
        'type',
        'phone',
        'city',
        'address',
        'capacity',
        'opens_at',
        'closes_at',
        'service_types',
        'tables_enabled',
        'is_active',
    ];

    /** Jenis layanan outlet F&B (sama dengan App\Enums\ServiceType di fnb.pabalu.id). */
    public const SERVICE_TYPES = [
        'dine_in' => ['label' => 'Makan di tempat', 'desc' => 'Pelanggan makan di outlet'],
        'takeaway' => ['label' => 'Bawa pulang', 'desc' => 'Pesanan dibungkus'],
        'delivery' => ['label' => 'Delivery', 'desc' => 'Diantar kurir / ojek online'],
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'service_types' => 'array',
            'tables_enabled' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Definisi jenis outlet dari config/outlets.php. */
    public function typeConfig(): array
    {
        return config('outlets.types.' . $this->type) ?? config('outlets.types.lainnya');
    }
}
