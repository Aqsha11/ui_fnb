<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\OutletTypes;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Role & hak akses karyawan diatur di panel super admin setiap aplikasi (fnb.pabalu.id, nanti retail.pabalu.id, ...).
 * pabalu.id hanya mengarahkan super admin ke sana lewat SSO.
 */
class AppController extends Controller
{
    public function index(): View
    {
        $types = OutletTypes::all();
        $inactive = OutletTypes::inactiveKeys();

        $apps = collect(config('pabalu-apps.apps'))->map(fn (array $app, string $key) => $app + [
            'key' => $key,
            'host' => parse_url($app['url'], PHP_URL_HOST),
            'types' => collect($types)->filter(fn (array $type) => ($type['app'] ?? null) === $key)
                ->map(fn (array $type, string $typeKey) => $type + ['active' => ! in_array($typeKey, $inactive, true)]),
        ]);

        return view('admin.apps.index', [
            'apps' => $apps,
            'withoutApp' => collect($types)->filter(fn (array $type) => blank($type['app'] ?? null)),
        ]);
    }

    public function open(string $app): RedirectResponse
    {
        $config = config('pabalu-apps.apps.' . $app);

        abort_unless(is_array($config) && filled($config['admin_path'] ?? null), 404);

        return redirect()->away($config['url'] . $config['entry_path'] . '?' . http_build_query(['next' => $config['admin_path']]));
    }
}
