@extends('layouts.auth')

@section('title', 'Masuk | Pabalu')

@php
    $label = 'mb-1.5 block text-sm font-semibold text-ink-800';
    $field = 'block w-full rounded-xl border bg-white py-3 text-sm text-ink-900 placeholder:text-ink-400 transition focus:outline-none focus:ring-4';
    $fieldState = fn (string $name) => $errors->has($name)
        ? 'border-brand-400 focus:border-brand-500 focus:ring-brand-100'
        : 'border-ink-200 hover:border-ink-300 focus:border-brand-500 focus:ring-brand-100';
    $error = 'mt-1.5 text-xs font-medium text-brand-600';
@endphp

@section('aside')
    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3.5 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-white ring-1 ring-white/20">
        <svg class="size-3.5" aria-hidden="true"><use href="#i-store"></use></svg>
        Dashboard Pabalu
    </span>
    <h2 class="mt-6 font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-white xl:text-[2.75rem]">
        Semua outlet Anda, dalam satu layar.
    </h2>
    <p class="mt-4 text-base leading-relaxed text-white/80">
        Masuk untuk mengelola outlet, memantau transaksi, dan melihat laporan penjualan kapan saja.
    </p>

    <ul class="mt-8 grid gap-3.5">
        @foreach ([
            ['i-layers', 'Tambah outlet sesuai jenis usahanya'],
            ['i-cash', 'Pantau transaksi kasir setiap outlet'],
            ['i-chart', 'Laporan penjualan dan kas per shift'],
        ] as [$icon, $text])
            <li class="flex items-center gap-3 text-sm font-medium text-white/90">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-white/15 ring-1 ring-white/20">
                    <svg class="size-4" aria-hidden="true"><use href="#{{ $icon }}"></use></svg>
                </span>
                {{ $text }}
            </li>
        @endforeach
    </ul>
@endsection

@section('content')
    <div>
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-ink-900 sm:text-[2rem]">Masuk ke Pabalu</h1>
        <p class="mt-2 text-sm text-ink-500 sm:text-base">Selamat datang kembali. Lanjutkan kelola usaha Anda.</p>
    </div>

    @if (session('status'))
        <p class="mt-6 flex items-start gap-2.5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">
            <svg class="mt-0.5 size-5 shrink-0 text-emerald-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>
            {{ session('status') }}
        </p>
    @endif

    @if ($googleEnabled)
        @include('partials.auth.google-button', ['label' => 'Masuk dengan Google', 'from' => 'login'])

        @error('google')
            <p class="mt-3 rounded-xl bg-brand-50 px-4 py-2.5 text-sm font-medium text-brand-700" role="alert">{{ $message }}</p>
        @enderror

        <div class="my-7 flex items-center gap-4 text-xs font-semibold uppercase tracking-[0.14em] text-ink-400">
            <span class="h-px flex-1 bg-ink-100"></span>
            atau masuk dengan email
            <span class="h-px flex-1 bg-ink-100"></span>
        </div>
    @else
        <div class="mt-8"></div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="grid gap-5" novalidate data-loading="Memproses…">
        @csrf

        <div>
            <label for="email" class="{{ $label }}">Email</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-ink-400" aria-hidden="true"><use href="#i-mail"></use></svg>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" autofocus placeholder="nama@usaha.com"
                    class="{{ $field }} pl-11 pr-4 {{ $fieldState('email') }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email') <p id="email-error" class="{{ $error }}" role="alert">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <label for="password" class="{{ $label }}">Kata sandi</label>
                <a href="{{ route('password.request') }}" class="mb-1.5 text-xs font-bold text-brand-600 hover:text-brand-700">Lupa kata sandi?</a>
            </div>
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-ink-400" aria-hidden="true"><use href="#i-lock"></use></svg>
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••"
                    class="{{ $field }} pl-11 pr-12 {{ $fieldState('password') }}" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false"
                    class="absolute right-2 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-lg text-ink-400 transition hover:bg-ink-50 hover:text-ink-700">
                    <svg class="size-4" aria-hidden="true"><use href="#i-eye"></use></svg>
                </button>
            </div>
            @error('password') <p id="password-error" class="{{ $error }}">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-3 text-sm text-ink-600">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-4 rounded border-ink-300 accent-brand-600">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="btn-primary mt-1 w-full rounded-xl py-3.5 text-base">
            Masuk
            <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </button>

        <p class="text-center text-sm text-ink-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:text-brand-700">Daftar gratis</a>
        </p>
    </form>
@endsection
