@extends('layouts.auth')

@section('title', 'Daftar Akun | Pabalu')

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
        <svg class="size-3.5" aria-hidden="true"><use href="#i-sparkles"></use></svg>
        Gratis untuk 1 outlet
    </span>
    <h2 class="mt-6 font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-white xl:text-[2.75rem]">
        Waktunya UMKM Naik Kelas.
    </h2>
    <p class="mt-4 text-base leading-relaxed text-white/80">
        Kasir, stok, laporan, dan etalase digital dalam satu sistem. Daftar dalam hitungan menit, tanpa kartu kredit.
    </p>

    <ul class="mt-8 grid gap-3.5">
        @foreach ([
            ['i-cash', 'Kasir cepat dengan mode dapur & sistem shift'],
            ['i-box', 'Stok berkurang otomatis setiap transaksi'],
            ['i-chart', 'Laporan penjualan real time per outlet'],
            ['i-store', 'Produk tampil di etalase publik Pabalu'],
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
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-ink-900 sm:text-[2rem]">Buat akun Pabalu</h1>
        <p class="mt-2 text-sm text-ink-500 sm:text-base">Mulai kelola usaha Anda dengan paket Free. Bisa upgrade kapan saja.</p>
    </div>

    @if ($googleEnabled)
        @include('partials.auth.google-button', ['label' => 'Daftar dengan Google', 'from' => 'register'])

        @error('google')
            <p class="mt-3 rounded-xl bg-brand-50 px-4 py-2.5 text-sm font-medium text-brand-700" role="alert">{{ $message }}</p>
        @enderror

        <div class="my-7 flex items-center gap-4 text-xs font-semibold uppercase tracking-[0.14em] text-ink-400">
            <span class="h-px flex-1 bg-ink-100"></span>
            atau daftar dengan email
            <span class="h-px flex-1 bg-ink-100"></span>
        </div>
    @else
        <div class="mt-8"></div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="grid gap-5" novalidate
        data-loading="Membuat akun & mengirim email verifikasi…" data-loading-hint="Mohon tunggu, jangan tutup halaman ini. Proses ini bisa memakan waktu beberapa detik.">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="{{ $label }}">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Budi Santoso"
                    class="{{ $field }} px-4 {{ $fieldState('name') }}" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name') <p id="name-error" class="{{ $error }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="{{ $label }}">Nomor WhatsApp</label>
                <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" required autocomplete="tel" placeholder="0812 3456 7890"
                    class="{{ $field }} px-4 {{ $fieldState('phone') }}" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                @error('phone') <p id="phone-error" class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="business_name" class="{{ $label }}">Nama usaha</label>
                <input id="business_name" name="business_name" type="text" value="{{ old('business_name') }}" required autocomplete="organization" placeholder="Warung Bu Sari"
                    class="{{ $field }} px-4 {{ $fieldState('business_name') }}" @error('business_name') aria-invalid="true" aria-describedby="business_name-error" @enderror>
                @error('business_name') <p id="business_name-error" class="{{ $error }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="business_type" class="{{ $label }}">Jenis usaha</label>
                <div class="relative">
                    <select id="business_type" name="business_type" required
                        class="{{ $field }} appearance-none pl-4 pr-10 {{ old('business_type') ? '' : 'text-ink-400' }} {{ $fieldState('business_type') }}"
                        onchange="this.classList.toggle('text-ink-400', !this.value)"
                        @error('business_type') aria-invalid="true" aria-describedby="business_type-error" @enderror>
                        <option value="" disabled @selected(! old('business_type'))>Pilih jenis usaha</option>
                        @foreach ($businessTypes as $value => $text)
                            <option value="{{ $value }}" class="text-ink-900" @selected(old('business_type') === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-3.5 top-1/2 size-4 -translate-y-1/2 text-ink-400" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
                </div>
                @error('business_type') <p id="business_type-error" class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="email" class="{{ $label }}">Email</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-ink-400" aria-hidden="true"><use href="#i-mail"></use></svg>
                <input id="email" name="email" type="email" value="{{ old('email', is_string(request()->query('email')) ? request()->query('email') : '') }}" required autocomplete="email" placeholder="nama@usaha.com"
                    class="{{ $field }} pl-11 pr-4 {{ $fieldState('email') }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email') <p id="email-error" class="{{ $error }}">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            @foreach ([['password', 'Kata sandi', 'new-password'], ['password_confirmation', 'Ulangi kata sandi', 'new-password']] as [$name, $text, $auto])
                <div>
                    <label for="{{ $name }}" class="{{ $label }}">{{ $text }}</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-ink-400" aria-hidden="true"><use href="#i-lock"></use></svg>
                        <input id="{{ $name }}" name="{{ $name }}" type="password" required autocomplete="{{ $auto }}" placeholder="••••••••"
                            class="{{ $field }} pl-11 pr-12 {{ $fieldState('password') }}"
                            @if ($name === 'password') aria-describedby="password-hint{{ $errors->has('password') ? ' password-error' : '' }}" @endif
                            @error('password') aria-invalid="true" @enderror>
                        <button type="button" data-password-toggle="{{ $name }}" aria-label="Tampilkan kata sandi" aria-pressed="false"
                            class="absolute right-2 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-lg text-ink-400 transition hover:bg-ink-50 hover:text-ink-700">
                            <svg class="size-4" aria-hidden="true"><use href="#i-eye"></use></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="-mt-3">
            @error('password')
                <p id="password-error" class="{{ $error }}">{{ $message }}</p>
            @else
                <p id="password-hint" class="text-xs text-ink-400">Minimal 8 karakter, kombinasi huruf dan angka.</p>
            @enderror
        </div>

        <div>
            <label class="flex items-start gap-3 text-sm text-ink-600">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required
                    class="mt-0.5 size-4 shrink-0 rounded border-ink-300 accent-brand-600">
                <span>
                    Saya menyetujui
                    <a href="{{ url('/resources/kebijakan-privasi') }}" target="_blank" class="font-semibold text-brand-600 hover:text-brand-700">Kebijakan Privasi</a>
                    serta syarat &amp; ketentuan penggunaan Pabalu.
                </span>
            </label>
            @error('terms') <p class="{{ $error }}">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary mt-1 w-full rounded-xl py-3.5 text-base">
            Buat akun
            <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </button>

        <p class="text-center text-sm text-ink-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700">Masuk</a>
        </p>
    </form>
@endsection
