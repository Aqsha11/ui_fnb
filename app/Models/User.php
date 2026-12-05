<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Laravel\Passport\Passport;

class User extends Authenticatable implements MustVerifyEmail, OAuthenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'business_name',
        'business_type',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'google_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'deactivated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Akun baru adalah pemilik usaha, kecuali super admin menetapkan role lain.
        static::creating(function (User $user) {
            $user->role_id ??= Role::owner()?->id;
        });
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    public function isDeactivated(): bool
    {
        return $this->deactivated_at !== null;
    }

    /** Cabut semua token SSO (aplikasi Pabalu lain harus masuk ulang). */
    public function revokeOAuthTokens(): void
    {
        $tokenIds = $this->tokens()->pluck('id');
        $this->tokens()->update(['revoked' => true]);
        Passport::refreshToken()->newQuery()->whereIn('access_token_id', $tokenIds)->update(['revoked' => true]);
    }

    /** @return list<string> hak akses akun ini untuk jenis outlet tsb. (berdasarkan role) */
    public function permissionsFor(string $outletType): array
    {
        return $this->role?->permissionsFor($outletType) ?? [];
    }

    public function outlets(): HasMany
    {
        return $this->hasMany(Outlet::class);
    }
}
