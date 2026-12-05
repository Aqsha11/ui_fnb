@extends('layouts.app')

@section('title', $user->name)

@section('content')
    @include('admin._header', ['title' => $user->name, 'subtitle' => $user->email])

    <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="surface-card grid gap-6 p-6">
            @csrf
            @method('PUT')

            <p class="rounded-xl bg-ink-50 px-4 py-3 text-xs leading-relaxed text-ink-500">
                Role karyawan di outlet (kasir, dapur, manajer, ...) diatur di aplikasi outletnya.
                <a href="{{ route('admin.apps.index') }}" class="font-bold text-brand-600">Lihat Role &amp; Hak Akses</a>.
            </p>

            <label class="flex items-start gap-3">
                <input type="hidden" name="active" value="0">
                <input type="checkbox" name="active" value="1" @checked(old('active', ! $user->isDeactivated())) class="mt-0.5 size-4 rounded border-ink-300 accent-brand-600">
                <span>
                    <span class="block text-sm font-semibold text-ink-800">Akun aktif</span>
                    <span class="block text-xs text-ink-500">Akun nonaktif tidak bisa masuk ke pabalu.id maupun aplikasi Pabalu lain; sesinya langsung dicabut.</span>
                </span>
            </label>

            <label class="flex items-start gap-3">
                <input type="hidden" name="is_super_admin" value="0">
                <input type="checkbox" name="is_super_admin" value="1" @checked(old('is_super_admin', $user->isSuperAdmin())) class="mt-0.5 size-4 rounded border-ink-300 accent-brand-600">
                <span>
                    <span class="block text-sm font-semibold text-ink-800">Super admin</span>
                    <span class="block text-xs text-ink-500">Bisa membuka panel admin ini, dan ikut menjadi super admin di aplikasi Pabalu (mis. fnb.pabalu.id) saat masuk lewat Akun Pabalu.</span>
                </span>
            </label>

            <div class="flex justify-end gap-3 border-t border-ink-100 pt-5">
                <a href="{{ route('admin.users.index') }}" class="btn-outline rounded-xl px-5 py-2.5">Kembali</a>
                <button type="submit" class="btn-primary rounded-xl px-5 py-2.5">Simpan</button>
            </div>
        </form>

        <aside class="grid content-start gap-4">
            <div class="surface-card p-5 text-sm">
                <h2 class="font-display text-base font-bold">Profil</h2>
                <dl class="mt-3 grid gap-2 text-ink-500">
                    <div class="flex justify-between gap-3"><dt>Usaha</dt><dd class="text-right font-semibold text-ink-800">{{ $user->business_name ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>WhatsApp</dt><dd class="font-semibold text-ink-800">{{ $user->phone ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Login Google</dt><dd class="font-semibold text-ink-800">{{ $user->google_id ? 'Ya' : 'Tidak' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Email</dt><dd class="font-semibold text-ink-800">{{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum verifikasi' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Terdaftar</dt><dd class="font-semibold text-ink-800">{{ $user->created_at?->translatedFormat('d M Y') }}</dd></div>
                </dl>
            </div>

            <div class="surface-card p-5 text-sm">
                <h2 class="font-display text-base font-bold">Outlet ({{ $outlets->count() }})</h2>
                <ul class="mt-3 grid gap-2">
                    @forelse ($outlets as $outlet)
                        <li class="flex items-center justify-between gap-3">
                            <span class="truncate font-semibold text-ink-800">{{ $outlet->name }}</span>
                            <span class="shrink-0 text-xs text-ink-400">{{ $outlet->typeConfig()['label'] }}</span>
                        </li>
                    @empty
                        <li class="text-ink-400">Belum ada outlet.</li>
                    @endforelse
                </ul>
            </div>
        </aside>
    </div>
@endsection
