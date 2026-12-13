<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Models\User;
use App\Support\OutletPush;
use App\Support\OutletQuota;
use App\Support\OutletTypes;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OutletController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $app = $this->appFilter($request);
        $types = $this->typesFor($app);
        $quotas = $this->quotas($user, $types);
        $selected = $request->query('jenis');

        // Dari tombol "Tambah outlet F&B": hanya satu jenis, langsung ke form
        // (kecuali kuota penuh: tetap di halaman pilihan yang menampilkan info paket).
        if ($app !== null && count($types) === 1 && ! is_string($selected)
            && (($quotas[reset($types)['app'] ?? ''] ?? null)['can_add'] ?? true)) {
            $selected = array_key_first($types);
        }

        // Langkah 1: pilih jenis outlet. Langkah 2: isi detail sesuai jenis.
        if (! is_string($selected) || ! array_key_exists($selected, $types)) {
            return view('dashboard.outlets.choose-type', [
                'types' => $types,
                'groups' => OutletTypes::groupedByApp($types),
                'suggested' => $user->business_type,
                'quotas' => $quotas,
                'filter' => $this->filterParams($request),
                'appConfig' => $app ? config('pabalu-apps.apps.' . $app) : null,
                'returnTo' => $this->fromApp($request) ? config('pabalu-apps.apps.' . $app . '.url') : null,
            ]);
        }

        $quota = $quotas[$types[$selected]['app'] ?? ''] ?? null;
        if ($quota !== null && ! $quota['can_add']) {
            return redirect()->route('outlets.create', $this->filterParams($request))->withErrors(['type' => $quota['message']]);
        }

        $isFirst = ! $user->outlets()->exists();

        return view('dashboard.outlets.create', [
            'typeKey' => $selected,
            'type' => $types[$selected],
            'filter' => $this->filterParams($request),
            'returnTo' => $this->fromApp($request) ? config('pabalu-apps.apps.' . $app . '.url') : null,
            'singleType' => $app !== null && count($types) === 1,
            'quota' => $quota,
            'defaults' => [
                // Prefill dari data register untuk outlet pertama.
                'name' => $isFirst && $user->business_type === $selected ? $user->business_name : null,
                'phone' => $isFirst ? $user->phone : null,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $app = $this->appFilter($request);
        $types = $this->typesFor($app);

        $request->merge([
            'phone' => $request->filled('phone') ? preg_replace('/[\s\-().]/', '', (string) $request->input('phone')) : null,
        ]);

        $type = $types[$request->input('type')] ?? null;
        $capacity = $type['capacity'] ?? null;

        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys($types))],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'capacity' => $capacity ? ['nullable', 'integer', 'min:1', 'max:' . $capacity['max']] : ['prohibited'],
        ] + (($type['form'] ?? null) === 'fnb' ? [
            // Isian dasar yang sama dengan form outlet di fnb.pabalu.id.
            'opens_at' => ['nullable', 'date_format:H:i'],
            'closes_at' => ['nullable', 'date_format:H:i'],
            'service_types' => ['required', 'array', 'min:1'],
            'service_types.*' => [Rule::in(array_keys(Outlet::SERVICE_TYPES))],
            'tables_enabled' => ['boolean'],
        ] : []), [
            'required' => ':Attribute wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'in' => 'Pilih :attribute yang tersedia.',
            'phone.regex' => 'Masukkan nomor telepon yang valid, contoh 081234567890.',
            'capacity.integer' => ':Attribute harus berupa angka.',
            'capacity.min' => ':Attribute minimal :min.',
            'capacity.max' => ':Attribute maksimal :max.',
            'capacity.prohibited' => 'Jenis outlet ini tidak memiliki isian kapasitas.',
            'date_format' => 'Format :attribute harus jam:menit, contoh 08:00.',
            'service_types.required' => 'Pilih minimal satu jenis layanan.',
            'service_types.min' => 'Pilih minimal satu jenis layanan.',
            'service_types.*.in' => 'Jenis layanan tidak dikenal.',
        ], [
            'type' => 'jenis outlet',
            'name' => 'nama outlet',
            'phone' => 'nomor telepon',
            'city' => 'kota',
            'address' => 'alamat',
            'capacity' => strtolower($capacity['label'] ?? 'kapasitas'),
            'opens_at' => 'jam buka',
            'closes_at' => 'jam tutup',
            'service_types' => 'jenis layanan',
            'tables_enabled' => 'pakai meja',
        ]);

        if (array_key_exists('service_types', $data)) {
            $data['service_types'] = array_values(array_unique($data['service_types']));
            // Meja hanya berarti bila ada layanan makan di tempat (aturan yang sama di fnb).
            $data['tables_enabled'] = $request->boolean('tables_enabled') && in_array('dine_in', $data['service_types'], true);
        }

        // Batas paket dicek di aplikasinya sebelum outlet dibuat (lihat App\Support\OutletQuota).
        if (filled($type['app'] ?? null)) {
            $quota = OutletQuota::check($request->user(), $type['app']);

            if ($quota !== null && ! $quota['can_add']) {
                return back()->withInput()->withErrors(['type' => $quota['message']]);
            }
        }

        $user = $request->user();
        $outlet = $user->outlets()->create($data);
        $appConfig = config('pabalu-apps.apps.' . ($type['app'] ?? ''));

        if (! $appConfig) {
            return redirect()->route('dashboard')->with('status', 'Outlet "' . $outlet->name . '" berhasil ditambahkan.');
        }

        // Outlet milik aplikasi (mis. F&B): datanya langsung dikirim ke aplikasi tsb.
        $push = OutletPush::send($outlet);

        if ($push['status'] === 'rejected') {
            $outlet->delete();

            return back()->withInput()->withErrors(['type' => $push['message']]);
        }

        // Datang dari aplikasinya (tombol "Tambah outlet" di fnb.pabalu.id): kembali ke sana, outlet baru aktif.
        if ($this->fromApp($request) && $user->hasVerifiedEmail()) {
            return redirect()->route('outlets.open', $outlet->id);
        }

        $status = 'Outlet "' . $outlet->name . '" berhasil dibuat';
        $status .= match (true) {
            $push['status'] === 'sent' => ' dan sudah tersedia di ' . $appConfig['name'] . '. Klik "Buka Dashboard" pada kartunya untuk mulai berjualan.',
            ! $user->hasVerifiedEmail() => '. Verifikasi email Anda, lalu klik "Buka Dashboard" pada kartunya untuk mengirimnya ke ' . $appConfig['name'] . '.',
            default => '. Datanya dikirim ke ' . $appConfig['name'] . ' saat Anda klik "Buka Dashboard" pada kartunya.',
        };

        return redirect()->route('dashboard')->with('status', $status);
    }

    /**
     * Hanya jenis outlet satu aplikasi: ?app=fnb (datang dari tombol "Tambah outlet" di aplikasinya,
     * tombol kembali menuju ke sana) atau ?kategori=fnb (dari dashboard pabalu.id).
     */
    private function appFilter(Request $request): ?string
    {
        $app = $this->fromApp($request) ?? $request->input('kategori');

        return is_string($app) && is_array(config('pabalu-apps.apps.' . $app)) ? $app : null;
    }

    private function fromApp(Request $request): ?string
    {
        $app = $request->input('app');

        return is_string($app) && is_array(config('pabalu-apps.apps.' . $app)) ? $app : null;
    }

    /** @return array<string, string> parameter filter yang dibawa ke langkah berikutnya */
    private function filterParams(Request $request): array
    {
        $app = $this->appFilter($request);

        return $app === null ? [] : [$this->fromApp($request) ? 'app' : 'kategori' => $app];
    }

    /** @return array<string, array<string, mixed>> */
    private function typesFor(?string $app): array
    {
        $types = OutletTypes::active();

        return $app === null ? $types : array_filter($types, fn (array $type) => ($type['app'] ?? null) === $app);
    }

    /**
     * Kuota setiap aplikasi yang dipakai jenis-jenis ini (null = tidak diketahui, boleh lanjut).
     *
     * @param  array<string, array<string, mixed>>  $types
     * @return array<string, ?array<string, mixed>>
     */
    private function quotas(User $user, array $types): array
    {
        return collect($types)->pluck('app')->filter()->unique()
            ->mapWithKeys(fn (string $app) => [$app => OutletQuota::check($user, $app)])->all();
    }

    /**
     * Buka outlet di aplikasinya (mis. outlet F&B -> fnb.pabalu.id). Aplikasi tujuan memulai
     * login SSO ke pabalu.id; karena sesi di sini sudah aktif, pengguna langsung masuk.
     */
    public function open(Request $request, int $outlet): RedirectResponse
    {
        $outlet = $request->user()->outlets()->findOrFail($outlet);
        $app = config('pabalu-apps.apps.' . ($outlet->typeConfig()['app'] ?? ''));

        abort_unless(is_array($app), 404);

        if (! $outlet->is_active) {
            return redirect()->route('dashboard')->withErrors(['active' => 'Outlet "' . $outlet->name . '" sedang nonaktif. Aktifkan dulu untuk membuka dashboard-nya.']);
        }

        // ?outlet= dibawa aplikasi tujuan melewati SSO untuk menyiapkan & mengaktifkan outlet ini.
        return redirect()->away($app['url'] . $app['entry_path'] . '?' . http_build_query(['outlet' => $outlet->id]));
    }

    /** Aktifkan / nonaktifkan outlet; outlet milik aplikasi (mis. F&B) ikut diubah di aplikasi tsb. */
    public function status(Request $request, int $outlet): RedirectResponse
    {
        $outlet = $request->user()->outlets()->findOrFail($outlet);
        $active = $request->boolean('active');

        if ($outlet->is_active === $active) {
            return redirect()->route('dashboard');
        }

        $push = OutletPush::sendStatus($outlet, $active);

        if (in_array($push['status'], ['rejected', 'failed'], true)) {
            return redirect()->route('dashboard')->withErrors(['active' => $push['message']]);
        }

        $outlet->update(['is_active' => $active]);

        return redirect()->route('dashboard')->with('status', 'Outlet "' . $outlet->name . '" ' . ($active ? 'diaktifkan kembali.' : 'dinonaktifkan. Data outlet tetap tersimpan dan bisa diaktifkan kapan saja.'));
    }

    public function destroy(Request $request, int $outlet): RedirectResponse
    {
        $outlet = $request->user()->outlets()->findOrFail($outlet);
        $outlet->delete();

        return redirect()->route('dashboard')->with('status', 'Outlet "' . $outlet->name . '" telah dihapus.');
    }
}
