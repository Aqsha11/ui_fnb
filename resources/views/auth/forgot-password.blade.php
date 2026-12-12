@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi | Pabalu')

@php
    $field = 'block w-full rounded-xl border bg-white py-3 text-sm text-ink-900 placeholder:text-ink-400 transition focus:outline-none focus:ring-4';
    $fieldState = $errors->has('email')
        ? 'border-brand-400 focus:border-brand-500 focus:ring-brand-100'
        : 'border-ink-200 hover:border-ink-300 focus:border-brand-500 focus:ring-brand-100';
@endphp

@section('aside')
    <h2 class="font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-white">Satu kata sandi untuk semua aplikasi Pabalu.</h2>
    <p class="mt-4 text-base leading-relaxed text-white/80">
        Kata sandi baru langsung berlaku di pabalu.id, dashboard F&amp;B, dan aplikasi kasir.
    </p>
@endsection

@section('content')
    <span class="grid size-14 place-items-center rounded-2xl bg-brand-50 text-brand-600">
        <svg class="size-7" aria-hidden="true"><use href="#i-lock"></use></svg>
    </span>
    <h1 class="mt-6 font-display text-3xl font-extrabold tracking-tight text-ink-900">Lupa kata sandi?</h1>
    <p class="mt-2 text-sm leading-relaxed text-ink-500 sm:text-base">
        Masukkan email Akun Pabalu Anda. Kami akan mengirim link untuk membuat kata sandi baru.
    </p>

    @if (session('status'))
        <p class="mt-6 flex items-start gap-2.5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">
            <svg class="mt-0.5 size-5 shrink-0 text-emerald-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>
            {{ session('status') }}
        </p>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 grid gap-5" novalidate data-loading="Mengirim link atur ulang…">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-ink-800">Email</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-ink-400" aria-hidden="true"><use href="#i-mail"></use></svg>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@usaha.com"
                    class="{{ $field }} pl-11 pr-4 {{ $fieldState }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email') <p id="email-error" class="mt-1.5 text-xs font-medium text-brand-600" role="alert">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary w-full rounded-xl py-3.5 text-base">
            Kirim link atur ulang
            <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </button>

        <p class="text-center text-sm text-ink-500">
            Ingat kata sandi? <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700">Kembali masuk</a>
        </p>
    </form>
@endsection
