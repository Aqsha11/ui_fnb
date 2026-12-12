@extends('layouts.auth')

@section('title', 'Verifikasi Email | Pabalu')

@section('aside')
    <h2 class="font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-white">Satu langkah lagi.</h2>
    <p class="mt-4 text-base leading-relaxed text-white/80">
        Verifikasi email memastikan akun benar-benar milik Anda. Setelah terverifikasi, Anda bisa masuk ke pabalu.id dan semua aplikasi Pabalu, seperti dashboard F&amp;B.
    </p>
@endsection

@section('content')
    <span class="grid size-14 place-items-center rounded-2xl bg-brand-50 text-brand-600">
        <svg class="size-7" aria-hidden="true"><use href="#i-mail"></use></svg>
    </span>
    <h1 class="mt-6 font-display text-3xl font-extrabold tracking-tight text-ink-900">Cek email Anda</h1>
    <p class="mt-3 text-sm leading-relaxed text-ink-500 sm:text-base">
        @if ($email)
            Kami sudah mengirim link verifikasi ke <strong class="text-ink-800">{{ $email }}</strong>.
        @else
            Kami sudah mengirim link verifikasi ke email yang Anda daftarkan.
        @endif
        Buka email tersebut dan klik tombol <em>Verifikasi Email</em>, lalu masuk ke akun Anda.
    </p>

    @error('email')
        <p class="mt-6 flex items-start gap-2.5 rounded-xl bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900" role="alert">
            <svg class="mt-0.5 size-5 shrink-0 text-amber-600" aria-hidden="true"><use href="#i-lock"></use></svg>
            {{ $message }}
        </p>
    @enderror

    @if (session('status'))
        <p class="mt-6 flex items-start gap-2.5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">
            <svg class="mt-0.5 size-5 shrink-0 text-emerald-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>
            {{ session('status') }}
        </p>
    @endif

    <ul class="mt-6 grid gap-2 rounded-2xl bg-ink-50 p-4 text-sm text-ink-600">
        <li class="flex gap-2"><svg class="mt-0.5 size-4 shrink-0 text-ink-400" aria-hidden="true"><use href="#i-check"></use></svg>Email biasanya tiba dalam 1–2 menit.</li>
        <li class="flex gap-2"><svg class="mt-0.5 size-4 shrink-0 text-ink-400" aria-hidden="true"><use href="#i-check"></use></svg>Tidak ada di kotak masuk? Cek folder <strong>Spam</strong> atau <strong>Promosi</strong>.</li>
        <li class="flex gap-2"><svg class="mt-0.5 size-4 shrink-0 text-ink-400" aria-hidden="true"><use href="#i-check"></use></svg>Pastikan alamat email benar. Email ke alamat yang tidak ada tidak akan pernah sampai.</li>
    </ul>

    <form method="POST" action="{{ route('verification.send') }}" class="mt-6 grid gap-3" data-loading="Mengirim link verifikasi…" novalidate>
        @csrf
        @if ($email)
            <input type="hidden" name="email" value="{{ $email }}">
        @else
            <label for="email" class="text-sm font-semibold text-ink-800">Email akun Anda</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com"
                class="block w-full rounded-xl border border-ink-200 bg-white px-4 py-3 text-sm text-ink-900 placeholder:text-ink-400 transition hover:border-ink-300 focus:border-brand-500 focus:outline-none focus:ring-4 focus:ring-brand-100">
        @endif
        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="submit" class="btn-primary rounded-xl px-5 py-3">Kirim ulang link verifikasi</button>
            <a href="{{ route('login') }}" class="btn-outline rounded-xl px-5 py-3">Ke halaman masuk</a>
        </div>
    </form>
@endsection
