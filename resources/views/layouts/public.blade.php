<!doctype html>
<html lang="id" class="no-js">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Pabalu adalah platform kasir (POS) sekaligus marketplace untuk UMKM. Kelola transaksi, stok, banyak outlet, dan etalase digital dalam satu sistem.">
        <meta property="og:title" content="@yield('title', 'Pabalu — Kasir & Marketplace untuk UMKM')">
        <meta property="og:description" content="Kasir, stok, banyak outlet, dan etalase digital dalam satu sistem untuk UMKM Indonesia.">
        <meta property="og:type" content="website">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="theme-color" content="#ea0201">
        <title>@yield('title', 'Pabalu — Kasir & Marketplace untuk UMKM')</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white">
        @include('partials.public.icons')

        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-brand-600 focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-white">
            Lewati ke konten
        </a>

        @include('partials.public.navbar')

        @if (session('status'))
            <div class="border-b border-emerald-100 bg-emerald-50" role="status">
                <div class="container-pabalu flex items-center gap-3 py-3 text-sm font-semibold text-emerald-800">
                    <svg class="size-5 shrink-0 text-emerald-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>
                    {{ session('status') }}
                </div>
            </div>
        @endif

        <main id="main-content">
            @yield('content')
        </main>

        @include('partials.public.footer')
        @include('partials.public.floating')
        @include('partials.public.chatbot')
    </body>
</html>
