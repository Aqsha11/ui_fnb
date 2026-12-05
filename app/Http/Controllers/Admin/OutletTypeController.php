<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Support\OutletTypes;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OutletTypeController extends Controller
{
    public function index(): View
    {
        $counts = Outlet::query()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
        $inactive = OutletTypes::inactiveKeys();

        return view('admin.outlet-types.index', [
            'types' => collect(OutletTypes::all())->map(fn (array $type, string $key) => $type + [
                'key' => $key,
                'active' => ! in_array($key, $inactive, true),
                'outlets' => (int) ($counts[$key] ?? 0),
                'app' => config('pabalu-apps.apps.' . ($type['app'] ?? '') . '.name'),
            ]),
        ]);
    }

    public function update(Request $request, string $type): RedirectResponse
    {
        abort_unless(array_key_exists($type, OutletTypes::all()), 404);

        $active = $request->boolean('active');
        $label = OutletTypes::all()[$type]['label'];

        if (! $active && count(OutletTypes::active()) <= 1 && OutletTypes::isActive($type)) {
            return back()->withErrors(['type' => 'Minimal satu jenis outlet harus tetap aktif agar pengguna bisa mendaftar.']);
        }

        OutletTypes::setActive($type, $active);

        return back()->with('status', $active
            ? 'Jenis outlet "' . $label . '" diaktifkan.'
            : 'Jenis outlet "' . $label . '" dinonaktifkan. Outlet yang sudah ada tetap berjalan, tetapi jenis ini tidak bisa dipilih lagi.');
    }
}
