<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutletTypeSetting extends Model
{
    protected $primaryKey = 'type';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['type', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
