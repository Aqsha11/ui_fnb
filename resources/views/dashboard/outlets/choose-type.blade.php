@extends('layouts.app')

@section('title', 'Tambah Outlet')

@section('content')
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-500 transition hover:text-brand-600">
        <svg class="size-4 rotate-180" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        Kembali ke dashboard
    </a>

    <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-extrabold tracking-tight sm:text-3xl">Tambah outlet</h1>
            <p class="mt-1.5 text-sm text-ink-500">Pilih jenis usaha outlet ini. Fitur kasir dan isian akan menyesuaikan.</p>
        </div>
        @include('dashboard.outlets._steps', ['step' => 1])
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($types as $key => $type)
            <a href="{{ route('outlets.create', ['jenis' => $key]) }}"
                class="surface-card-hover group relative flex flex-col p-6 {{ $suggested === $key ? 'ring-2 ring-brand-200' : '' }}">
                @if ($suggested === $key)
                    <span class="absolute right-4 top-4 rounded-full bg-brand-50 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600">Sesuai akun Anda</span>
                @endif
                <span class="grid size-12 place-items-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                    <svg class="size-6" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg>
                </span>
                <h2 class="mt-4 font-display text-base font-bold group-hover:text-brand-600">{{ $type['label'] }}</h2>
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
@endsection
