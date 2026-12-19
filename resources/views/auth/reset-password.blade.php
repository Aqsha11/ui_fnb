@extends('layouts.auth')

@section('title', 'Atur Ulang Kata Sandi | Pabalu')

@php
    $label = 'mb-1.5 block text-sm font-semibold text-ink-800';
    $field = 'block w-full rounded-xl border bg-white py-3 text-sm text-ink-900 placeholder:text-ink-400 transition focus:outline-none focus:ring-4';
    $fieldState = fn (string $name) => $errors->has($name)
        ? 'border-brand-400 focus:border-brand-500 focus:ring-brand-100'
        : 'border-ink-200 hover:border-ink-300 focus:border-brand-500 focus:ring-brand-100';
    $error = 'mt-1.5 text-xs font-medium text-brand-600';
@endphp

@section('aside')
    <h2 class="font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-white">Buat kata sandi baru.</h2>
    <p class="mt-4 text-base leading-relaxed text-white/80">
        Setelah disimpan, Anda keluar dari aplikasi Pabalu lain dan perlu masuk ulang dengan kata sandi baru.
    </p>
@endsection

@section('content')
    <h1 class="font-display text-3xl font-extrabold tracking-tight text-ink-900">Atur ulang kata sandi</h1>
    <p class="mt-2 text-sm text-ink-500 sm:text-base">Minimal 8 karakter, kombinasi huruf dan angka.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-8 grid gap-5" novalidate data-loading="Menyimpan kata sandi…">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="{{ $label }}">Email</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-ink-400" aria-hidden="true"><use href="#i-mail"></use></svg>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="username"
                    class="{{ $field }} pl-11 pr-4 {{ $fieldState('email') }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email')
                <p id="email-error" class="{{ $error }}" role="alert">
                    {{ $message }}
                    <a href="{{ route('password.request') }}" class="font-bold underline">Minta link baru</a>
                </p>
            @enderror
        </div>

        @foreach ([['password', 'Kata sandi baru'], ['password_confirmation', 'Ulangi kata sandi baru']] as [$name, $text])
            <div>
                <label for="{{ $name }}" class="{{ $label }}">{{ $text }}</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-ink-400" aria-hidden="true"><use href="#i-lock"></use></svg>
                    <input id="{{ $name }}" name="{{ $name }}" type="password" required autocomplete="new-password" placeholder="••••••••" @if ($loop->first) autofocus @endif
                        class="{{ $field }} pl-11 pr-12 {{ $fieldState('password') }}" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <button type="button" data-password-toggle="{{ $name }}" aria-label="Tampilkan kata sandi" aria-pressed="false"
                        class="absolute right-2 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-lg text-ink-400 transition hover:bg-ink-50 hover:text-ink-700">
                        <svg class="size-4" aria-hidden="true"><use href="#i-eye"></use></svg>
                    </button>
                </div>
            </div>
        @endforeach
        <div class="-mt-3 grid gap-2">
            @error('password') <p id="password-error" class="{{ $error }}">{{ $message }}</p> @enderror
            @include('partials.password-checklist', ['for' => 'password', 'confirm' => 'password_confirmation'])
        </div>

        <button type="submit" class="btn-primary mt-1 w-full rounded-xl py-3.5 text-base">
            Simpan kata sandi baru
            <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </button>
    </form>
@endsection
