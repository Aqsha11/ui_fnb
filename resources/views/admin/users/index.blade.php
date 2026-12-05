@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    @include('admin._header', ['title' => 'Pengguna', 'subtitle' => 'Semua Akun Pabalu. Atur role, status super admin, dan aktif/nonaktif akun.'])

    @php $input = 'rounded-xl border border-ink-200 bg-white px-3.5 py-2.5 text-sm text-ink-900 focus:border-brand-500 focus:outline-none focus:ring-4 focus:ring-brand-100'; @endphp

    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <label class="sr-only" for="q">Cari</label>
        <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Cari nama, email, atau nama usaha" class="{{ $input }} flex-1">
        <label class="sr-only" for="role">Role</label>
        <select id="role" name="role" class="{{ $input }}">
            <option value="">Semua role</option>
            @foreach ($roles as $role)
                <option value="{{ $role->slug }}" @selected($filters['role'] === $role->slug)>{{ $role->name }}</option>
            @endforeach
        </select>
        <label class="sr-only" for="status">Status</label>
        <select id="status" name="status" class="{{ $input }}">
            <option value="">Semua status</option>
            <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
            <option value="super-admin" @selected($filters['status'] === 'super-admin')>Super admin</option>
        </select>
        <button type="submit" class="btn-primary rounded-xl px-5 py-2.5">Terapkan</button>
    </form>

    <div class="surface-card mt-6 overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="border-b border-ink-100 text-xs font-bold uppercase tracking-wide text-ink-400">
                <tr>
                    <th scope="col" class="px-5 py-3">Pengguna</th>
                    <th scope="col" class="px-5 py-3">Usaha</th>
                    <th scope="col" class="px-5 py-3">Role</th>
                    <th scope="col" class="px-5 py-3 text-center">Outlet</th>
                    <th scope="col" class="px-5 py-3">Status</th>
                    <th scope="col" class="px-5 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @forelse ($users as $item)
                    <tr class="{{ $item->isDeactivated() ? 'bg-ink-50/60 text-ink-400' : '' }}">
                        <td class="px-5 py-3">
                            <p class="font-semibold text-ink-900">{{ $item->name }}</p>
                            <p class="text-xs text-ink-400">{{ $item->email }}</p>
                        </td>
                        <td class="px-5 py-3">{{ $item->business_name ?: '—' }}</td>
                        <td class="px-5 py-3">
                            {{ $item->role?->name ?? 'Tanpa role' }}
                            @if ($item->isSuperAdmin())
                                <span class="ml-1 rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-bold text-brand-700">Super admin</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center">{{ $item->outlets_count }}</td>
                        <td class="px-5 py-3">
                            @if ($item->isDeactivated())
                                <span class="rounded-full bg-ink-100 px-2.5 py-1 text-[11px] font-bold text-ink-500">Nonaktif</span>
                            @elseif (! $item->hasVerifiedEmail())
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700">Belum verifikasi</span>
                            @else
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">Aktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.users.edit', $item) }}" class="font-bold text-brand-600 hover:text-brand-700">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-ink-400">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
