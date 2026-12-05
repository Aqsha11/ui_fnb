@extends('layouts.app')

@section('title', 'Tambah Outlet ' . $type['label'])

@php
    $label = 'mb-1.5 block text-sm font-semibold text-ink-800';
    $field = 'block w-full rounded-xl border bg-white py-3 text-sm text-ink-900 placeholder:text-ink-400 transition focus:outline-none focus:ring-4';
    $fieldState = fn (string $name) => $errors->has($name)
        ? 'border-brand-400 focus:border-brand-500 focus:ring-brand-100'
        : 'border-ink-200 hover:border-ink-300 focus:border-brand-500 focus:ring-brand-100';
    $error = 'mt-1.5 text-xs font-medium text-brand-600';
    $optional = '<span class="font-normal text-ink-400">(opsional)</span>';
    $capacity = $type['capacity'];
@endphp

@section('content')
    <a href="{{ route('outlets.create', $filter) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-500 transition hover:text-brand-600">
        <svg class="size-4 rotate-180" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        Ganti jenis outlet
    </a>

    <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-extrabold tracking-tight sm:text-3xl">Detail outlet {{ $type['label'] }}</h1>
            <p class="mt-1.5 text-sm text-ink-500">Lengkapi informasi dasar outlet. Semua bisa diubah nanti.</p>
        </div>
        @include('dashboard.outlets._steps', ['step' => 2])
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <form method="POST" action="{{ route('outlets.store') }}" class="surface-card grid gap-5 p-6 sm:p-8" novalidate>
            @csrf
            <input type="hidden" name="type" value="{{ $typeKey }}">
            @foreach ($filter as $param => $value)
                <input type="hidden" name="{{ $param }}" value="{{ $value }}">
            @endforeach
            @error('type') <p class="{{ $error }}" role="alert">{{ $message }}</p> @enderror

            <div>
                <label for="name" class="{{ $label }}">Nama outlet</label>
                <input id="name" name="name" type="text" value="{{ old('name', $defaults['name']) }}" required autofocus maxlength="100"
                    placeholder="{{ $type['label'] }} Cabang Utama"
                    class="{{ $field }} px-4 {{ $fieldState('name') }}" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name') <p id="name-error" class="{{ $error }}">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                @if ($capacity)
                    <div>
                        <label for="capacity" class="{{ $label }}">{{ $capacity['label'] }} {!! $optional !!}</label>
                        <div class="relative">
                            <input id="capacity" name="capacity" type="number" inputmode="numeric" min="1" max="{{ $capacity['max'] }}" value="{{ old('capacity') }}"
                                placeholder="{{ $capacity['placeholder'] }}"
                                class="{{ $field }} pl-4 pr-16 {{ $fieldState('capacity') }}" @error('capacity') aria-invalid="true" aria-describedby="capacity-error" @enderror>
                            <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-sm text-ink-400">{{ $capacity['suffix'] }}</span>
                        </div>
                        @error('capacity') <p id="capacity-error" class="{{ $error }}">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div>
                    <label for="phone" class="{{ $label }}">Telepon outlet {!! $optional !!}</label>
                    <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone', $defaults['phone']) }}" autocomplete="tel" placeholder="0812 3456 7890"
                        class="{{ $field }} px-4 {{ $fieldState('phone') }}" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                    @error('phone') <p id="phone-error" class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <div class="{{ $capacity ? 'sm:col-span-2' : '' }}">
                    <label for="city" class="{{ $label }}">Kota / Kabupaten {!! $optional !!}</label>
                    <input id="city" name="city" type="text" value="{{ old('city') }}" autocomplete="address-level2" maxlength="100" placeholder="Kendari"
                        class="{{ $field }} px-4 {{ $fieldState('city') }}" @error('city') aria-invalid="true" aria-describedby="city-error" @enderror>
                    @error('city') <p id="city-error" class="{{ $error }}">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="address" class="{{ $label }}">Alamat lengkap {!! $optional !!}</label>
                <textarea id="address" name="address" rows="3" maxlength="500" autocomplete="street-address" placeholder="Jl. Contoh No. 10, Kel. ..., Kec. ..."
                    class="{{ $field }} resize-y px-4 {{ $fieldState('address') }}" @error('address') aria-invalid="true" aria-describedby="address-error" @enderror>{{ old('address') }}</textarea>
                @error('address') <p id="address-error" class="{{ $error }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-ink-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ $returnTo ?? route('dashboard') }}" class="btn-outline rounded-xl px-5 py-3">Batal</a>
                <button type="submit" class="btn-primary rounded-xl px-6 py-3">
                    Simpan outlet
                    <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </button>
            </div>
        </form>

        <aside class="h-fit rounded-2xl bg-ink-900 p-6 text-white lg:sticky lg:top-10">
            <span class="grid size-12 place-items-center rounded-xl bg-brand-600">
                <svg class="size-6" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg>
            </span>
            <p class="mt-4 text-[11px] font-extrabold uppercase tracking-[0.14em] text-brand-300">Jenis outlet</p>
            <h2 class="mt-1 font-display text-xl font-bold text-white">{{ $type['label'] }}</h2>
            <p class="mt-2 text-sm leading-relaxed text-ink-300">{{ $type['desc'] }}</p>

            @if ($app = config('pabalu-apps.apps.' . ($type['app'] ?? '')))
                <p class="mt-5 flex items-start gap-2.5 rounded-xl bg-white/10 p-3 text-xs leading-relaxed text-ink-200">
                    <svg class="mt-0.5 size-4 shrink-0 text-brand-300" aria-hidden="true"><use href="#i-arrow-up-right"></use></svg>
                    Outlet ini dikelola di {{ $app['name'] }} ({{ parse_url($app['url'], PHP_URL_HOST) }}). Setelah disimpan, Anda langsung masuk ke sana tanpa login ulang.
                </p>
            @endif

            <p class="mt-6 text-xs font-bold text-white">Fitur yang langsung aktif</p>
            <ul class="mt-3 grid gap-2.5">
                @foreach ($type['features'] as $feature)
                    <li class="flex items-center gap-2.5 text-sm text-ink-200">
                        <svg class="size-4 shrink-0 text-emerald-400" aria-hidden="true"><use href="#i-check-circle"></use></svg>
                        {{ $feature }}
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
@endsection
