<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Support\OutletTypes;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OutletController extends Controller
{
    public function create(Request $request): View
    {
        $types = OutletTypes::active();
        $selected = $request->query('jenis');

        // Langkah 1: pilih jenis outlet. Langkah 2: isi detail sesuai jenis.
        if (! is_string($selected) || ! array_key_exists($selected, $types)) {
            return view('dashboard.outlets.choose-type', [
                'types' => $types,
                'suggested' => $request->user()->business_type,
            ]);
        }

        $user = $request->user();
        $isFirst = ! $user->outlets()->exists();

        return view('dashboard.outlets.create', [
            'typeKey' => $selected,
            'type' => $types[$selected],
            'defaults' => [
                // Prefill dari data register untuk outlet pertama.
                'name' => $isFirst && $user->business_type === $selected ? $user->business_name : null,
                'phone' => $isFirst ? $user->phone : null,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $types = OutletTypes::active();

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

        $outlet = $request->user()->outlets()->create($data);

        $app = config('pabalu-apps.apps.' . ($type['app'] ?? ''));

        return redirect()->route('dashboard')->with('status', 'Outlet "' . $outlet->name . '" berhasil ditambahkan.'
            . ($app ? ' Klik "Buka Dashboard" pada kartunya untuk masuk ke ' . $app['name'] . '.' : ''));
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
