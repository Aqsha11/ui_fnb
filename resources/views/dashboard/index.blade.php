@extends('layouts.app')

@section('title', 'Ringkasan')

@section('content')
    @php
        $firstName = strtok($user->name, ' ');
        $stats = [
            ['label' => 'Total outlet', 'value' => $outlets->count(), 'icon' => 'i-store'],
            ['label' => 'Jenis usaha', 'value' => $typeCount, 'icon' => 'i-layers'],
            ['label' => 'Paket F&B', 'value' => $plan['name'] ?? '—', 'icon' => 'i-sparkles'],
        ];
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ $firstName }} 👋</h1>
            <p class="mt-1.5 text-sm text-ink-500">
                {{ $user->business_name ? 'Kelola outlet ' . $user->business_name . ' dari sini.' : 'Kelola semua outlet usaha Anda dari sini.' }}
            </p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            @foreach ($groups as $group)
                @continue(! $group['config'])
                <a href="{{ route('outlets.create', ['kategori' => $group['app']]) }}" class="btn-primary rounded-xl px-5 py-3">
                    <svg class="size-4" aria-hidden="true"><use href="#{{ reset($group['types'])['icon'] }}"></use></svg>
                    Tambah outlet {{ str_replace('Pabalu ', '', $group['config']['name']) }}
                </a>
            @endforeach
            <a href="{{ route('outlets.create') }}" class="btn-outline rounded-xl px-5 py-3">
                <svg class="size-4" aria-hidden="true"><use href="#i-layers"></use></svg>
                Jenis lain
            </a>
        </div>
    </div>


    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        @foreach ($stats as $stat)
            <div class="surface-card flex items-center gap-4 p-5">
                <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#{{ $stat['icon'] }}"></use></svg></span>
                <div>
                    <p class="text-xs font-semibold text-ink-400">{{ $stat['label'] }}</p>
                    <p class="font-display text-2xl font-extrabold text-ink-900">{{ $stat['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <section class="mt-10" aria-labelledby="outlet-heading">
        <div class="flex items-center justify-between gap-4">
            <h2 id="outlet-heading" class="font-display text-lg font-bold">Outlet Anda</h2>
            @if ($outlets->isNotEmpty())
                <span class="text-sm text-ink-400">{{ $outlets->count() }} outlet</span>
            @endif
        </div>

        @if ($outlets->isEmpty())
            @php $suggested = $types[$user->business_type] ?? null; @endphp
            <div class="mt-4 rounded-2xl border-2 border-dashed border-ink-200 bg-white px-6 py-12 text-center">
                <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-brand-50 text-brand-600">
                    <svg class="size-7" aria-hidden="true"><use href="#i-store"></use></svg>
                </span>
                <h3 class="mt-5 font-display text-lg font-bold">Belum ada outlet</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-ink-500">
                    Tambahkan outlet pertama Anda. Fitur kasir akan menyesuaikan dengan jenis usaha yang dipilih.
                </p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    @if ($suggested)
                        <a href="{{ route('outlets.create', ['jenis' => $user->business_type]) }}" class="btn-primary rounded-xl px-5 py-3">
                            <svg class="size-4" aria-hidden="true"><use href="#{{ $suggested['icon'] }}"></use></svg>
                            Tambah {{ $user->business_name ?: $suggested['label'] }}
                        </a>
                        <a href="{{ route('outlets.create') }}" class="btn-outline rounded-xl px-5 py-3">Pilih jenis lain</a>
                    @else
                        <a href="{{ route('outlets.create') }}" class="btn-primary rounded-xl px-5 py-3">
                            Tambah outlet pertama
                            <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($outlets as $outlet)
                    @php $type = $outlet->typeConfig(); @endphp
                    <article class="surface-card flex flex-col p-5 {{ $outlet->is_active ? '' : 'bg-ink-50/60' }}">
                        <div class="flex items-start gap-3.5">
                            <span class="acc-icon {{ $outlet->is_active ? '' : 'grayscale opacity-60' }}"><svg class="size-5" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg></span>
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate font-display text-base font-bold {{ $outlet->is_active ? '' : 'text-ink-500' }}">{{ $outlet->name }}</h3>
                                <p class="mt-0.5 text-xs font-semibold {{ $outlet->is_active ? 'text-brand-600' : 'text-ink-400' }}">{{ $type['label'] }}</p>
                            </div>
                            {{-- Status outlet: aktif / nonaktif (outlet tidak dihapus, data tetap tersimpan). --}}
                            <form method="POST" action="{{ route('outlets.status', $outlet->id) }}" class="shrink-0"
                                @if ($outlet->is_active) onsubmit="return confirm('Nonaktifkan outlet {{ addslashes($outlet->name) }}? Outlet tidak bisa dibuka sampai diaktifkan kembali. Data tetap tersimpan.')" @endif>
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="active" value="{{ $outlet->is_active ? '0' : '1' }}">
                                <button type="submit" role="switch" aria-checked="{{ $outlet->is_active ? 'true' : 'false' }}"
                                    aria-label="{{ $outlet->is_active ? 'Nonaktifkan' : 'Aktifkan' }} outlet {{ $outlet->name }}"
                                    title="{{ $outlet->is_active ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}"
                                    class="group inline-flex items-center gap-2 rounded-full py-1 pl-1 pr-2.5 text-xs font-bold transition {{ $outlet->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-ink-100 text-ink-500 hover:bg-ink-200' }}">
                                    <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition {{ $outlet->is_active ? 'bg-emerald-500' : 'bg-ink-300' }}">
                                        <span class="absolute size-4 rounded-full bg-white shadow transition {{ $outlet->is_active ? 'left-[18px]' : 'left-0.5' }}"></span>
                                    </span>
                                    {{ $outlet->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </div>

                        <dl class="mt-4 grid gap-1.5 text-sm">
                            @if ($outlet->city || $outlet->address)
                                <div class="flex gap-2 text-ink-500">
                                    <dt class="sr-only">Lokasi</dt>
                                    <dd class="line-clamp-2">{{ collect([$outlet->address, $outlet->city])->filter()->implode(', ') }}</dd>
                                </div>
                            @endif
                            @if ($outlet->capacity && $type['capacity'])
                                <div class="flex gap-1.5 text-ink-500">
                                    <dt>{{ $type['capacity']['label'] }}:</dt>
                                    <dd class="font-semibold text-ink-800">{{ number_format($outlet->capacity, 0, ',', '.') }} {{ $type['capacity']['suffix'] }}</dd>
                                </div>
                            @endif
                            @if ($outlet->opens_at && $outlet->closes_at)
                                <div class="flex gap-1.5 text-ink-500">
                                    <dt>Jam buka:</dt>
                                    <dd class="font-semibold text-ink-800">{{ substr($outlet->opens_at, 0, 5) }}–{{ substr($outlet->closes_at, 0, 5) }}</dd>
                                </div>
                            @endif
                            @if ($outlet->service_types)
                                <div class="flex gap-1.5 text-ink-500">
                                    <dt>Layanan:</dt>
                                    <dd class="font-semibold text-ink-800">
                                        {{ collect($outlet->service_types)->map(fn ($s) => \App\Models\Outlet::SERVICE_TYPES[$s]['label'] ?? $s)->implode(', ') }}{{ $outlet->tables_enabled ? ' · pakai meja' : '' }}
                                    </dd>
                                </div>
                            @endif
                            @if ($outlet->phone)
                                <div class="flex gap-1.5 text-ink-500">
                                    <dt>Telepon:</dt>
                                    <dd class="font-semibold text-ink-800">{{ $outlet->phone }}</dd>
                                </div>
                            @endif
                        </dl>

                        <div class="mt-auto flex flex-wrap gap-1.5 pt-4">
                            @foreach ($type['features'] as $feature)
                                <span class="rounded-full bg-ink-50 px-2.5 py-1 text-[11px] font-semibold text-ink-600">{{ $feature }}</span>
                            @endforeach
                        </div>

                        @php $app = config('pabalu-apps.apps.' . ($type['app'] ?? '')); @endphp
                        <div class="mt-5 border-t border-ink-100 pt-4">
                            @if (! $outlet->is_active)
                                <p class="flex items-center justify-center gap-2 rounded-xl bg-ink-100 py-2.5 text-xs font-semibold text-ink-500">
                                    <svg class="size-4" aria-hidden="true"><use href="#i-lock"></use></svg>
                                    Outlet nonaktif. Aktifkan untuk membuka dashboard.
                                </p>
                            @elseif ($app)
                                <a href="{{ route('outlets.open', $outlet->id) }}" class="btn-primary w-full rounded-xl py-2.5">
                                    Buka Dashboard {{ str_replace('Pabalu ', '', $app['name']) }}
                                    <svg class="size-4" aria-hidden="true"><use href="#i-arrow-up-right"></use></svg>
                                </a>
                            @else
                                <p class="flex items-center justify-center gap-2 rounded-xl bg-ink-50 py-2.5 text-xs font-semibold text-ink-500">
                                    <svg class="size-4" aria-hidden="true"><use href="#i-clock"></use></svg>
                                    Dashboard {{ $type['label'] }} segera hadir
                                </p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-12" aria-labelledby="type-heading">
        <h2 id="type-heading" class="font-display text-lg font-bold">Tambah outlet berdasarkan jenis</h2>
        <p class="mt-1 text-sm text-ink-500">Pilih jenis usaha, fitur kasir langsung disesuaikan.</p>

        @foreach ($groups as $group)
            <div class="mt-5">
                <p class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.12em] text-ink-400">
                    {{ $group['config'] ? ($group['config']['category'] ?? $group['config']['name']) : 'Jenis usaha lain' }}
                    @if ($group['config'])
                        <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[10px] normal-case tracking-normal text-brand-700">{{ parse_url($group['config']['url'], PHP_URL_HOST) }}</span>
                    @else
                        <span class="rounded-full bg-ink-50 px-2 py-0.5 text-[10px] normal-case tracking-normal text-ink-500">segera hadir</span>
                    @endif
                </p>
                <div class="mt-2 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($group['types'] as $key => $type)
                        <a href="{{ route('outlets.create', array_filter(['jenis' => $key, 'kategori' => $group['app']])) }}" class="surface-card-hover group flex items-center gap-3 p-4">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-ink-50 text-ink-500 transition group-hover:bg-brand-600 group-hover:text-white">
                                <svg class="size-5" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg>
                            </span>
                            <span class="min-w-0 flex-1 text-sm font-bold text-ink-800 group-hover:text-brand-600">{{ $type['label'] }}</span>
                            <svg class="size-4 text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-brand-600" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
@endsection
