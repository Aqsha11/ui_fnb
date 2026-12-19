<!doctype html>
<html lang="id" class="no-js">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <meta name="theme-color" content="#ea0201">
        <title>@yield('title', 'Dashboard') | Pabalu</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-ink-50/70">
        @include('partials.public.icons')

        @php
            $user = auth()->user();
            $navItems = [
                ['label' => 'Ringkasan', 'icon' => 'i-chart', 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
                ['label' => 'Tambah Outlet', 'icon' => 'i-layers', 'href' => route('outlets.create'), 'active' => request()->routeIs('outlets.*')],
            ];
            $adminItems = $user->isSuperAdmin() ? [
                ['label' => 'Panel Admin', 'icon' => 'i-shield', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
                ['label' => 'Pengguna', 'icon' => 'i-users', 'href' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*')],
                ['label' => 'Role & Hak Akses', 'icon' => 'i-lock', 'href' => route('admin.apps.index'), 'active' => request()->routeIs('admin.apps.*')],
                ['label' => 'Jenis Outlet', 'icon' => 'i-store', 'href' => route('admin.outlet-types.index'), 'active' => request()->routeIs('admin.outlet-types.*')],
            ] : [];
            $currentPlan = \App\Support\AppPlans::current($user);
            $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
        @endphp

        <div class="lg:grid lg:min-h-screen lg:grid-cols-[17rem_minmax(0,1fr)]">
            {{-- Sidebar (desktop) --}}
            <aside class="hidden border-r border-ink-100 bg-white lg:flex lg:flex-col">
                <div class="flex h-[72px] items-center border-b border-ink-100 px-6">
                    @include('partials.public.logo')
                </div>

                <nav class="flex-1 space-y-1 p-4" aria-label="Navigasi dashboard">
                    <p class="px-3 pb-2 pt-1 text-[11px] font-extrabold uppercase tracking-[0.14em] text-ink-400">Menu</p>
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $item['active'] ? 'bg-brand-50 text-brand-700' : 'text-ink-600 hover:bg-ink-50 hover:text-ink-900' }}">
                            <span class="grid size-8 place-items-center rounded-lg {{ $item['active'] ? 'bg-brand-600 text-white' : 'bg-ink-50 text-ink-500' }}">
                                <svg class="size-4" aria-hidden="true"><use href="#{{ $item['icon'] }}"></use></svg>
                            </span>
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    @if ($adminItems)
                        <p class="px-3 pb-2 pt-5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-ink-400">Super admin</p>
                        @foreach ($adminItems as $item)
                            <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $item['active'] ? 'bg-brand-50 text-brand-700' : 'text-ink-600 hover:bg-ink-50 hover:text-ink-900' }}">
                                <span class="grid size-8 place-items-center rounded-lg {{ $item['active'] ? 'bg-brand-600 text-white' : 'bg-ink-50 text-ink-500' }}">
                                    <svg class="size-4" aria-hidden="true"><use href="#{{ $item['icon'] }}"></use></svg>
                                </span>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    @endif
                </nav>

                <div class="m-4 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-700 p-4 text-white">
                    <p class="text-sm font-bold">{{ $currentPlan ? 'Paket F&B: ' . $currentPlan['name'] : 'Paket & harga' }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-white/75">Butuh lebih banyak outlet, pengguna, atau fitur? Lihat pilihan paketnya.</p>
                    <a href="{{ $currentPlan['upgrade_url'] ?? url('/harga') }}" class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold transition hover:bg-white/25">
                        Lihat paket
                        <svg class="size-3.5" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </a>
                </div>

                <div class="flex items-center gap-3 border-t border-ink-100 p-4">
                    @if ($user->avatar)
                        <img src="{{ $user->avatar }}" alt="" class="size-10 shrink-0 rounded-full object-cover" referrerpolicy="no-referrer">
                    @else
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-50 font-display text-sm font-extrabold text-brand-600">{{ $initial }}</span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-ink-900">{{ $user->name }}</p>
                        <p class="truncate text-xs text-ink-400">{{ $user->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" aria-label="Keluar" title="Keluar" class="grid size-9 place-items-center rounded-lg text-ink-400 transition hover:bg-brand-50 hover:text-brand-600">
                            <svg class="size-4" aria-hidden="true"><use href="#i-logout"></use></svg>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex min-w-0 flex-col">
                {{-- Topbar (mobile) --}}
                <header class="sticky top-0 z-40 border-b border-ink-100 bg-white/95 backdrop-blur-md lg:hidden">
                    <div class="flex h-16 items-center justify-between gap-4 px-5">
                        @include('partials.public.logo')
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-ink-200 px-4 py-2 text-xs font-bold text-ink-700">
                                <svg class="size-4" aria-hidden="true"><use href="#i-logout"></use></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                    <nav class="flex gap-2 overflow-x-auto px-5 pb-3" aria-label="Navigasi dashboard">
                        @foreach (array_merge($navItems, $adminItems) as $item)
                            <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                                class="inline-flex shrink-0 items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-bold {{ $item['active'] ? 'bg-brand-600 text-white' : 'bg-ink-50 text-ink-600' }}">
                                <svg class="size-3.5" aria-hidden="true"><use href="#{{ $item['icon'] }}"></use></svg>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </header>

                <main id="main-content" class="flex-1 px-5 py-8 sm:px-8 lg:px-10 lg:py-10">
                    <div class="mx-auto max-w-6xl">
                        @if (session('status'))
                            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">
                                <svg class="size-5 shrink-0 text-emerald-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>
                                {{ session('status') }}
                            </div>
                        @endif

                        {{-- Error aksi (bukan error isian form) ditampilkan di atas halaman. --}}
                        @if ($errors->any())
                            @foreach (collect(['type', 'active', 'password_link'])->flatMap(fn ($key) => $errors->get($key)) as $message)
                                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-brand-100 bg-brand-50 px-4 py-3 text-sm font-semibold text-brand-700" role="alert">{{ $message }}</div>
                            @endforeach
                        @endif

                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
