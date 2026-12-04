@extends('layouts.auth')

@section('title', 'Verifikasi Email | Pabalu')

@section('aside')
    <h2 class="font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-white">Satu langkah lagi.</h2>
    <p class="mt-4 text-base leading-relaxed text-white/80">
        Email terverifikasi menjaga akun Anda tetap aman dan diperlukan untuk membuka aplikasi Pabalu lain, seperti dashboard F&amp;B.
    </p>
@endsection

@section('content')
    <span class="grid size-14 place-items-center rounded-2xl bg-brand-50 text-brand-600">
        <svg class="size-7" aria-hidden="true"><use href="#i-mail"></use></svg>
    </span>
    <h1 class="mt-6 font-display text-3xl font-extrabold tracking-tight text-ink-900">Verifikasi email Anda</h1>
    <p class="mt-3 text-sm leading-relaxed text-ink-500 sm:text-base">
        Kami sudah mengirim link verifikasi ke <strong class="text-ink-800">{{ auth()->user()->email }}</strong>.
        Buka email tersebut dan klik tombol <em>Verifikasi Email</em>. Cek juga folder spam.
    </p>

    @if (session('status'))
        <p class="mt-6 flex items-center gap-2.5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">
            <svg class="size-5 shrink-0 text-emerald-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>
            {{ session('status') }}
        </p>
    @endif

    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary w-full rounded-xl px-5 py-3 sm:w-auto">Kirim ulang link verifikasi</button>
        </form>
        <a href="{{ route('dashboard') }}" class="btn-outline rounded-xl px-5 py-3">Ke dashboard</a>
    </div>
@endsection
