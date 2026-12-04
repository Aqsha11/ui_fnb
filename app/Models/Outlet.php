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
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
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
