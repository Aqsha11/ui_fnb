<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Models\User;
use App\Support\OutletTypes;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $outletCounts = Outlet::query()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
        $inactive = OutletTypes::inactiveKeys();

        return view('admin.index', [
            'stats' => [
                ['label' => 'Total pengguna', 'value' => User::count(), 'icon' => 'i-users'],
                ['label' => 'Akun nonaktif', 'value' => User::whereNotNull('deactivated_at')->count(), 'icon' => 'i-lock'],
                ['label' => 'Total outlet', 'value' => $outletCounts->sum(), 'icon' => 'i-store'],
                ['label' => 'Super admin', 'value' => User::where('is_super_admin', true)->count(), 'icon' => 'i-shield'],
            ],
            'types' => collect(OutletTypes::all())->map(fn (array $type, string $key) => $type + [
                'key' => $key,
                'active' => ! in_array($key, $inactive, true),
                'outlets' => (int) ($outletCounts[$key] ?? 0),
            ]),
            'latestUsers' => User::withCount('outlets')->latest()->limit(6)->get(),
        ]);
    }
}
