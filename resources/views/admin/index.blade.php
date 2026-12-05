@extends('layouts.app')

@section('title', 'Panel Admin')

@section('content')
    @include('admin._header', ['title' => 'Panel Admin', 'subtitle' => 'Kelola Akun Pabalu dan jenis outlet. Role & hak akses karyawan diatur di panel admin setiap aplikasi.'])

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="surface-card flex items-center gap-4 p-5">
                <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#{{ $stat['icon'] }}"></use></svg></span>
                <div>
                    <p class="text-xs font-semibold text-ink-400">{{ $stat['label'] }}</p>
                    <p class="font-display text-2xl font-extrabold text-ink-900">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2">
        <section class="surface-card p-5" aria-labelledby="types-heading">
            <div class="flex items-center justify-between gap-3">
                <h2 id="types-heading" class="font-display text-lg font-bold">Jenis outlet</h2>
                <a href="{{ route('admin.outlet-types.index') }}" class="text-sm font-bold text-brand-600 hover:text-brand-700">Atur</a>
            </div>
            <ul class="mt-4 divide-y divide-ink-100">
                @foreach ($types as $type)
                    <li class="flex items-center gap-3 py-2.5">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-ink-50 text-ink-500">
                            <svg class="size-4" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg>
                        </span>
                        <span class="min-w-0 flex-1 text-sm font-semibold text-ink-800">{{ $type['label'] }}</span>
                        <span class="text-xs text-ink-400">{{ $type['outlets'] }} outlet</span>
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $type['active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-ink-100 text-ink-500' }}">
                            {{ $type['active'] ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="surface-card p-5" aria-labelledby="users-heading">
            <div class="flex items-center justify-between gap-3">
                <h2 id="users-heading" class="font-display text-lg font-bold">Pengguna terbaru</h2>
                <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-brand-600 hover:text-brand-700">Lihat semua</a>
            </div>
            <ul class="mt-4 divide-y divide-ink-100">
                @forelse ($latestUsers as $item)
                    <li>
                        <a href="{{ route('admin.users.edit', $item) }}" class="flex items-center gap-3 py-2.5 hover:text-brand-600">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-50 text-sm font-extrabold text-brand-600">{{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold">{{ $item->name }}</span>
                                <span class="block truncate text-xs text-ink-400">{{ $item->email }}</span>
                            </span>
                            <span class="text-xs text-ink-400">{{ $item->outlets_count }} outlet</span>
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-ink-400">Belum ada pengguna.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
