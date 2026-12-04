<!doctype html>
<html lang="id" class="no-js">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <meta name="theme-color" content="#ea0201">
        <title>@yield('title', 'Pabalu')</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white">
        @include('partials.public.icons')

        <div class="grid min-h-screen lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
            {{-- Panel brand (desktop) --}}
            <aside class="relative hidden overflow-hidden bg-gradient-to-br from-brand-600 via-brand-700 to-brand-900 text-white lg:flex lg:flex-col">
                <div class="pointer-events-none absolute inset-0 bg-grid opacity-[0.15] invert"></div>
                <div class="pointer-events-none absolute -right-24 -top-24 size-96 rounded-full bg-white/10 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-20 size-[28rem] rounded-full bg-black/20 blur-3xl"></div>

                <div class="relative flex flex-1 flex-col justify-between p-10 xl:p-14">
                    @include('partials.public.logo', ['light' => true])

                    <div class="max-w-md">
                        @yield('aside')
                    </div>

                    <p class="text-xs text-white/60">&copy; {{ date('Y') }} Pabalu. Smart Solution For UMKM.</p>
                </div>
            </aside>

            {{-- Konten form --}}
            <main id="main-content" class="flex flex-col">
                <div class="flex items-center justify-between gap-4 px-5 py-5 sm:px-10">
                    <div class="lg:hidden">@include('partials.public.logo')</div>
                    <a href="{{ url('/') }}" class="ml-auto inline-flex items-center gap-1.5 text-sm font-semibold text-ink-500 transition hover:text-brand-600">
                        <svg class="size-4 rotate-180" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                        Kembali ke beranda
                    </a>
                </div>

                <div class="flex flex-1 items-start justify-center px-5 pb-14 pt-4 sm:px-10 lg:items-center">
                    <div class="w-full max-w-xl">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
