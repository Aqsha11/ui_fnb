@extends('layouts.auth')

@section('title', 'Izinkan Akses | Pabalu')

@section('aside')
    <h2 class="font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-white">Satu Akun Pabalu untuk semua aplikasi.</h2>
    <p class="mt-4 text-base leading-relaxed text-white/80">Anda tetap memegang kendali atas aplikasi yang boleh memakai akun Anda.</p>
@endsection

@section('content')
    <div class="surface-card p-6 sm:p-8">
        <span class="grid size-12 place-items-center rounded-xl bg-brand-50 text-brand-600">
            <svg class="size-6" aria-hidden="true"><use href="#i-shield"></use></svg>
        </span>
        <h1 class="mt-5 font-display text-2xl font-extrabold tracking-tight">Izinkan {{ $client->name }}?</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-500">
            <strong class="text-ink-800">{{ $client->name }}</strong> meminta akses untuk masuk memakai akun Pabalu
            <strong class="text-ink-800">{{ $user->email }}</strong>.
        </p>

        <p class="mt-6 text-xs font-bold uppercase tracking-[0.14em] text-ink-400">Aplikasi ini dapat melihat</p>
        <ul class="mt-3 grid gap-2 text-sm text-ink-700">
            <li class="flex items-center gap-2.5"><svg class="size-4 text-emerald-500" aria-hidden="true"><use href="#i-check-circle"></use></svg> Nama dan alamat email Anda</li>
            <li class="flex items-center gap-2.5"><svg class="size-4 text-emerald-500" aria-hidden="true"><use href="#i-check-circle"></use></svg> Data usaha dan daftar outlet Anda</li>
            @foreach ($scopes as $scope)
                <li class="flex items-center gap-2.5"><svg class="size-4 text-emerald-500" aria-hidden="true"><use href="#i-check-circle"></use></svg> {{ $scope->description }}</li>
            @endforeach
        </ul>

        <div class="mt-8 grid gap-3 sm:grid-cols-2">
            <form method="POST" action="{{ route('passport.authorizations.deny') }}">
                @csrf
                @method('DELETE')
                <input type="hidden" name="state" value="{{ $request->state }}">
                <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                <button type="submit" class="btn-outline w-full rounded-xl py-3">Tolak</button>
            </form>
            <form method="POST" action="{{ route('passport.authorizations.approve') }}">
                @csrf
                <input type="hidden" name="state" value="{{ $request->state }}">
                <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                <button type="submit" class="btn-primary w-full rounded-xl py-3">Izinkan</button>
            </form>
        </div>
    </div>
@endsection
