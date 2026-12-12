@php
    /*
     * Halaman error pabalu.id (dipakai errors/4xx & errors/5xx untuk semua kode).
     * Pesan abort() kustom (berbahasa Indonesia) hanya ditampilkan untuk 401/403/429; pesan bawaan
     * (Inggris) dan pesan error server tidak pernah ditampilkan.
     */
    $code = isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500;

    $pages = [
        401 => ['i-lock', 'Perlu masuk dulu', 'Silakan masuk dengan Akun Pabalu Anda untuk membuka halaman ini.'],
        403 => ['i-shield', 'Akses ditolak', 'Akun Anda tidak memiliki izin untuk membuka halaman ini.'],
        404 => ['i-layers', 'Halaman tidak ditemukan', 'Alamat yang Anda buka tidak ada atau sudah dipindahkan. Periksa kembali tautannya.'],
        405 => ['i-close', 'Permintaan tidak didukung', 'Cara membuka halaman ini tidak didukung. Silakan kembali dan coba lagi.'],
        419 => ['i-clock', 'Sesi telah berakhir', 'Halaman ini terlalu lama dibiarkan terbuka. Muat ulang halaman, lalu coba lagi.'],
        429 => ['i-clock', 'Terlalu banyak percobaan', 'Tunggu sebentar sebelum mencoba lagi.'],
        500 => ['i-sparkles', 'Terjadi kesalahan', 'Ada masalah di sisi kami. Tim Pabalu sudah dicatat otomatis; silakan coba lagi beberapa saat lagi.'],
        503 => ['i-clock', 'Sedang dalam perawatan', 'Pabalu sedang diperbarui dan akan kembali sebentar lagi.'],
    ];
    [$icon, $title, $description] = $pages[$code] ?? ($code >= 500 ? $pages[500] : [$pages[404][0], 'Permintaan tidak dapat diproses', 'Silakan kembali dan coba lagi.']);

    $message = isset($exception) ? trim((string) $exception->getMessage()) : '';
    $english = ['Forbidden', 'Unauthorized', 'This action is unauthorized.', 'Unauthenticated.', 'Too Many Attempts.', 'Not Found', 'Page Expired', 'Service Unavailable'];
    $detail = in_array($code, [401, 403, 429], true) && $message !== '' && ! in_array($message, $english, true) ? $message : null;

    $user = auth()->user();
    $home = $user ? ($user->isSuperAdmin() ? route('admin.dashboard') : route('dashboard')) : url('/');
    $homeLabel = $user ? ($user->isSuperAdmin() ? 'Ke Panel Admin' : 'Ke dashboard') : 'Ke beranda';
@endphp
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <meta name="theme-color" content="#ea0201">
        <title>{{ $code }} · {{ $title }} | Pabalu</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-ink-50/60">
        @include('partials.public.icons')

        <div class="flex min-h-screen flex-col">
            <header class="flex items-center justify-between gap-4 px-5 py-5 sm:px-10">
                @include('partials.public.logo')
                @if ($user)
                    <span class="hidden text-sm text-ink-500 sm:block">{{ $user->name }}</span>
                @endif
            </header>

            <main id="main-content" class="flex flex-1 items-center justify-center px-5 pb-16 sm:px-10">
                <div class="w-full max-w-lg text-center">
                    <div class="relative mx-auto grid size-24 place-items-center">
                        <span class="absolute inset-0 rounded-[2rem] bg-brand-100/70 rotate-6"></span>
                        <span class="relative grid size-24 place-items-center rounded-[2rem] bg-white text-brand-600 shadow-lg shadow-brand-600/10 ring-1 ring-brand-100">
                            <svg class="size-10" aria-hidden="true"><use href="#{{ $icon }}"></use></svg>
                        </span>
                    </div>

                    <p class="mt-8 font-display text-sm font-extrabold tracking-[0.3em] text-brand-600">ERROR {{ $code }}</p>
                    <h1 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-ink-900 sm:text-4xl">{{ $title }}</h1>
                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-ink-500 sm:text-base">{{ $description }}</p>

                    @if ($detail)
                        <p class="mx-auto mt-5 max-w-md rounded-2xl border border-brand-100 bg-brand-50 px-4 py-3 text-sm font-semibold text-brand-700" role="alert">{{ $detail }}</p>
                    @endif

                    @if ($code === 403 && $user)
                        <div class="mx-auto mt-5 flex max-w-md items-center gap-3 rounded-2xl border border-ink-100 bg-white p-4 text-left">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-ink-50 text-ink-500">
                                <svg class="size-5" aria-hidden="true"><use href="#i-user"></use></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-ink-400">Anda masuk sebagai</p>
                                <p class="truncate text-sm font-bold text-ink-900">{{ $user->name }}</p>
                                <p class="truncate text-xs text-ink-500">{{ $user->email }}{{ $user->isSuperAdmin() ? ' · super admin' : '' }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="mt-8 flex flex-col-reverse justify-center gap-3 sm:flex-row">
                        @if (in_array($code, [419, 500, 503], true))
                            <button type="button" onclick="location.reload()" class="btn-outline rounded-xl px-5 py-3">Muat ulang</button>
                        @else
                            <button type="button" onclick="history.length > 1 ? history.back() : (location.href = '{{ $home }}')" class="btn-outline rounded-xl px-5 py-3">
                                <svg class="size-4 rotate-180" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                                Kembali
                            </button>
                        @endif

                        @if ($code === 401 && ! $user)
                            <a href="{{ route('login') }}" class="btn-primary rounded-xl px-5 py-3">Masuk</a>
                        @else
                            <a href="{{ $home }}" class="btn-primary rounded-xl px-5 py-3">
                                {{ $homeLabel }}
                                <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                            </a>
                        @endif
                    </div>

                    @if ($code === 403 && $user)
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-500 transition hover:text-brand-600">
                                <svg class="size-4" aria-hidden="true"><use href="#i-logout"></use></svg>
                                Keluar &amp; masuk dengan akun lain
                            </button>
                        </form>
                    @endif
                </div>
            </main>

            <footer class="px-5 pb-6 text-center text-xs text-ink-400 sm:px-10">
                &copy; {{ date('Y') }} Pabalu. Butuh bantuan? Hubungi tim Pabalu.
            </footer>
        </div>
    </body>
</html>
