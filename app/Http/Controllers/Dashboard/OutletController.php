<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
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
        ], [
            'required' => ':Attribute wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'in' => 'Pilih :attribute yang tersedia.',
            'phone.regex' => 'Masukkan nomor telepon yang valid, contoh 081234567890.',
            'capacity.integer' => ':Attribute harus berupa angka.',
            'capacity.min' => ':Attribute minimal :min.',
            'capacity.max' => ':Attribute maksimal :max.',
            'capacity.prohibited' => 'Jenis outlet ini tidak memiliki isian kapasitas.',
        ], [
            'type' => 'jenis outlet',
            'name' => 'nama outlet',
            'phone' => 'nomor telepon',
            'city' => 'kota',
            'address' => 'alamat',
            'capacity' => strtolower($capacity['label'] ?? 'kapasitas'),
        ]);

        // Batas paket dicek di aplikasinya sebelum outlet dibuat (lihat App\Support\OutletQuota).
        if (filled($type['app'] ?? null)) {
            $quota = OutletQuota::check($request->user(), $type['app']);

            if ($quota !== null && ! $quota['can_add']) {
                return back()->withInput()->withErrors(['type' => $quota['message']]);
            }
        }

        $outlet = $request->user()->outlets()->create($data);

        $appConfig = config('pabalu-apps.apps.' . ($type['app'] ?? ''));

        // Outlet milik aplikasi (mis. F&B -> fnb.pabalu.id) langsung dibuka di sana: aplikasi tsb. menyiapkan
        // outletnya lewat SSO, jadi outlet langsung aktif tanpa langkah tambahan.
        if ($appConfig && $request->user()->hasVerifiedEmail()) {
            return redirect()->route('outlets.open', $outlet->id);
        }

        return redirect()->route('dashboard')->with('status', 'Outlet "' . $outlet->name . '" berhasil ditambahkan.'
            . ($appConfig ? ' Verifikasi email Anda, lalu klik "Buka Dashboard" pada kartunya untuk masuk ke ' . $appConfig['name'] . '.' : ''));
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

        // ?outlet= dibawa aplikasi tujuan melewati SSO untuk menyiapkan & mengaktifkan outlet ini.
        return redirect()->away($app['url'] . $app['entry_path'] . '?' . http_build_query(['outlet' => $outlet->id]));
    }

    public function destroy(Request $request, int $outlet): RedirectResponse
    {
        $outlet = $request->user()->outlets()->findOrFail($outlet);
        $outlet->delete();

        return redirect()->route('dashboard')->with('status', 'Outlet "' . $outlet->name . '" telah dihapus.');
    }
}
