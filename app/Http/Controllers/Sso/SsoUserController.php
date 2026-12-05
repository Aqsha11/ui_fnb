<?php

namespace App\Http\Controllers\Sso;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Support\OutletTypes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * GET /api/user — profil akun Pabalu untuk aplikasi klien SSO (mis. fnb.pabalu.id).
 * Klien wajib menolak akun dengan email_verified = false. outlets[].permissions = hak akses role
 * akun ini untuk jenis outlet tsb. (diatur super admin).
 */
class SsoUserController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user()->load('role.grants');

        if ($user->isDeactivated()) {
            return response()->json(['message' => 'Akun Pabalu ini dinonaktifkan.'], 403);
        }

        $inactiveTypes = OutletTypes::inactiveKeys();

        return response()->json([
            'id' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified' => $user->hasVerifiedEmail(),
            'email_verified_at' => $user->email_verified_at?->toIso8601String(),
            'avatar' => $user->avatar,
            'phone' => $user->phone,
            'business_name' => $user->business_name,
            'business_type' => $user->business_type,
            'is_super_admin' => $user->isSuperAdmin(),
            'role' => $user->role ? ['slug' => $user->role->slug, 'name' => $user->role->name] : null,
            'outlets' => $user->outlets()->oldest()->get()->map(fn (Outlet $outlet) => [
                'id' => (string) $outlet->id,
                'name' => $outlet->name,
                'type' => $outlet->type,
                'app' => $outlet->typeConfig()['app'] ?? null,
                'city' => $outlet->city,
                'address' => $outlet->address,
                'phone' => $outlet->phone,
                'capacity' => $outlet->capacity,
                'type_active' => ! in_array($outlet->type, $inactiveTypes, true),
                'permissions' => $user->permissionsFor($outlet->type),
            ])->values(),
        ]);
    }
}
