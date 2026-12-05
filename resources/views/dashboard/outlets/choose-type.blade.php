@extends('layouts.app')

@section('title', 'Tambah Outlet')

@section('content')
    <a href="{{ $returnTo ?? route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-500 transition hover:text-brand-600">
        <svg class="size-4 rotate-180" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        {{ $returnTo ? 'Kembali ke ' . $appConfig['name'] : 'Kembali ke dashboard' }}
    </a>

    <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-extrabold tracking-tight sm:text-3xl">Tambah outlet{{ $appConfig ? ' ' . ($appConfig['category'] ?? $appConfig['name']) : '' }}</h1>
            <p class="mt-1.5 text-sm text-ink-500">
                {{ $appConfig ? 'Pilih jenis usaha. Setelah disimpan, Anda langsung masuk ke ' . $appConfig['name'] . ' (' . parse_url($appConfig['url'], PHP_URL_HOST) . ').' : 'Pilih jenis usaha outlet ini. Fitur kasir dan isian akan menyesuaikan.' }}
            </p>
        </div>
        @include('dashboard.outlets._steps', ['step' => 1])
    </div>

    @error('type')
        <p class="mt-6 rounded-2xl border border-brand-100 bg-brand-50 px-4 py-3 text-sm font-semibold text-brand-700" role="alert">{{ $message }}</p>
    @enderror

    @foreach ($groups as $group)
        @php
            $quota = $group['app'] ? ($quotas[$group['app']] ?? null) : null;
            $full = $quota !== null && ! $quota['can_add'];
        @endphp
        <section class="mt-8" aria-labelledby="group-{{ $group['app'] ?? 'lain' }}">
            @if ($group['config'])
                <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 id="group-{{ $group['app'] }}" class="font-display text-lg font-bold">{{ $group['config']['category'] ?? $group['config']['name'] }}</h2>
                        <p class="mt-0.5 text-sm text-ink-500">{{ $group['config']['tagline'] ?? 'Dikelola di ' . $group['config']['name'] . '.' }}</p>
                    </div>
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                        <svg class="size-3.5" aria-hidden="true"><use href="#i-arrow-up-right"></use></svg>
                        {{ parse_url($group['config']['url'], PHP_URL_HOST) }}
                    </span>
                </div>

                {{-- Kuota paket dari aplikasinya (mis. Pabalu F&B). --}}
                @if ($quota !== null && ($quota['max'] !== null || $full))
                    <div class="mt-4 flex flex-col gap-3 rounded-2xl border px-4 py-3 text-sm sm:flex-row sm:items-center sm:justify-between {{ $full ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-ink-100 bg-white text-ink-600' }}">
                        <p>
                            <strong>{{ $group['config']['name'] }}</strong>
                            @if ($quota['max'] !== null)
                                · Paket {{ $quota['plan_name'] }}: {{ $quota['used'] }} dari {{ $quota['max'] }} outlet terpakai.
                            @endif
                            @if ($full)
                                <span class="block">{{ $quota['message'] }}</span>
                            @endif
                        </p>
                        @if ($full && $quota['upgrade_url'])
                            <a href="{{ $quota['upgrade_url'] }}" class="btn-primary shrink-0 rounded-xl px-4 py-2 text-xs">Upgrade paket</a>
                        @endif
                    </div>
                @endif
            @else
                <h2 id="group-lain" class="font-display text-lg font-bold">Jenis usaha lain</h2>
                <p class="mt-0.5 text-sm text-ink-500">Aplikasi kasir untuk jenis ini segera hadir. Outlet disimpan dulu di Akun Pabalu Anda.</p>
            @endif

            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($group['types'] as $key => $type)
                    @if ($full)
                        <div class="surface-card relative flex flex-col p-6 opacity-60" aria-disabled="true">
                            <span class="grid size-12 place-items-center rounded-xl bg-ink-50 text-ink-400">
                                <svg class="size-6" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg>
                            </span>
                            <h3 class="mt-4 font-display text-base font-bold">{{ $type['label'] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-ink-500">{{ $type['desc'] }}</p>
                            <p class="mt-auto pt-5 text-sm font-bold text-ink-500">Kuota paket penuh</p>
                        </div>
                        @continue
                    @endif
                    <a href="{{ route('outlets.create', ['jenis' => $key] + $filter) }}"
                        class="surface-card-hover group relative flex flex-col p-6 {{ $suggested === $key ? 'ring-2 ring-brand-200' : '' }}">
                        @if ($suggested === $key)
                            <span class="absolute right-4 top-4 rounded-full bg-brand-50 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600">Sesuai akun Anda</span>
                        @endif
                        <span class="grid size-12 place-items-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                            <svg class="size-6" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg>
                        </span>
                        <h3 class="mt-4 font-display text-base font-bold group-hover:text-brand-600">{{ $type['label'] }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-ink-500">{{ $type['desc'] }}</p>
                        <div class="mt-auto flex flex-wrap gap-1.5 pt-4">
                            @foreach ($type['features'] as $feature)
                                <span class="rounded-full bg-ink-50 px-2.5 py-1 text-[11px] font-semibold text-ink-600">{{ $feature }}</span>
                            @endforeach
                        </div>
                        <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-brand-600">
                            Pilih jenis ini
                            <svg class="size-4 transition group-hover:translate-x-0.5" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach
@endsection
