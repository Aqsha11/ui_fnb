@php
    $navMenus = config('public-pages.menus');

    $btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-brand-600 px-5 py-2.5 text-sm font-bold text-white shadow-card transition duration-200 hover:-translate-y-0.5 hover:bg-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600';
    $btnGhost = 'inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold text-ink-700 transition hover:bg-ink-50 hover:text-brand-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600';
@endphp

<header id="site-header" class="sticky top-0 z-50 border-b border-ink-100 bg-white/95 backdrop-blur-md">
    <div class="container-pabalu flex h-[72px] items-center justify-between gap-6">
        @include('partials.public.logo')

        <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Navigasi utama">
            @foreach ($navMenus as $key => $menu)
                @php
                    $active = request()->is($key, $key . '/*');
                @endphp
                <div class="relative" data-nav-item>
                    <button
                        type="button"
                        data-nav-trigger="desktop-menu-{{ $key }}"
                        aria-expanded="false"
                        aria-controls="desktop-menu-{{ $key }}"
                        class="group relative inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 {{ $active ? 'text-brand-600' : 'text-ink-700 hover:text-brand-600' }}"
                    >
                        {{ $menu['label'] }}
                        <svg class="size-3.5 text-ink-400 transition-transform" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
                        <span class="absolute inset-x-3 -bottom-2 h-0.5 rounded-full bg-brand-600 {{ $active ? 'opacity-100' : 'opacity-0' }}"></span>
                    </button>

                    <div
                        id="desktop-menu-{{ $key }}"
                        data-nav-panel
                        hidden
                        class="absolute top-full z-50 mt-3 w-[46rem] overflow-hidden rounded-2xl border border-ink-100 bg-white p-5 shadow-soft {{ ($menu['align'] ?? 'left') === 'right' ? 'right-0' : 'left-0' }}"
                    >
                        <div class="grid grid-cols-3 gap-5">
                            @foreach ($menu['columns'] as $column)
                                <div>
                                    <p class="mb-3 flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.14em] text-ink-400">
                                        <span class="h-px w-4 bg-brand-300"></span>
                                        {{ $column['title'] }}
                                    </p>
                                    <ul class="space-y-1">
                                        @foreach ($column['items'] as $item)
                                            <li>
                                                <a href="{{ $item['href'] }}" class="group flex items-start gap-2.5 rounded-xl px-2.5 py-2 transition hover:bg-brand-50">
                                                    <span class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-lg bg-ink-50 text-ink-500 transition group-hover:bg-brand-600 group-hover:text-white">
                                                        <svg class="size-3.5" aria-hidden="true"><use href="#{{ $item['icon'] ?? 'i-arrow-right' }}"></use></svg>
                                                    </span>
                                                    <span class="min-w-0">
                                                        <span class="block text-sm font-semibold text-ink-800 group-hover:text-brand-600">{{ $item['label'] }}</span>
                                                        <span class="mt-0.5 block text-xs leading-snug text-ink-400">{{ $item['desc'] }}</span>
                                                    </span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-4 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 px-4 py-3.5 text-white">
                            <div>
                                <p class="text-sm font-bold">{{ $menu['highlight']['title'] }}</p>
                                <p class="text-xs text-white/75">{{ $menu['highlight']['desc'] }}</p>
                            </div>
                            <a
                                href="{{ $menu['highlight']['href'] }}"
                                @if (str_starts_with($menu['highlight']['href'], 'http')) target="_blank" rel="noopener" @endif
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white/15 px-3.5 py-2 text-xs font-bold transition hover:bg-white/25"
                            >
                                {{ $menu['highlight']['cta'] }}
                                <svg class="size-3.5" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                            </a>
                        </div>

                        <a href="{{ $menu['footer']['href'] }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-ink-700 transition hover:text-brand-600">
                            {{ $menu['footer']['label'] }}
                            <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                        </a>
                    </div>
                </div>
            @endforeach

            <a
                href="{{ url('/harga') }}"
                class="rounded-lg px-3 py-2 text-sm font-semibold transition hover:bg-ink-50 hover:text-brand-600 {{ request()->is('harga') ? 'bg-brand-50 text-brand-600' : 'text-ink-700' }}"
            >
                Harga
            </a>
        </nav>

        <div class="hidden items-center gap-2 lg:flex">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2.5 rounded-full border border-ink-100 py-1 pl-1 pr-4 text-sm font-semibold text-ink-800 transition hover:border-brand-200 hover:text-brand-600">
                    @if (auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="" class="size-8 rounded-full object-cover" referrerpolicy="no-referrer">
                    @else
                        <span class="grid size-8 place-items-center rounded-full bg-brand-50 font-display text-xs font-extrabold text-brand-600">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    @endif
                    <span class="max-w-[10rem] truncate">Dashboard</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $btnGhost }}">
                        <svg class="size-4" aria-hidden="true"><use href="#i-logout"></use></svg>
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="{{ $btnGhost }}">Login</a>
                <a href="{{ route('register') }}" class="{{ $btnPrimary }}">
                    Register
                    <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </a>
            @endauth
        </div>

        <button
            id="mobile-menu-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="mobile-menu"
            aria-label="Buka menu"
            class="grid size-11 place-items-center rounded-xl border border-ink-100 text-ink-700 transition hover:bg-ink-50 lg:hidden"
        >
            <svg class="size-5" aria-hidden="true"><use href="#i-menu"></use></svg>
        </button>
    </div>

    <div id="mobile-menu" hidden class="max-h-[calc(100vh-5rem)] overflow-y-auto border-t border-ink-100 bg-white lg:hidden">
        <div class="container-pabalu py-4">
            @foreach ($navMenus as $key => $menu)
                @php $active = request()->is($key, $key . '/*'); @endphp
                <details class="group border-b border-ink-100" @if ($active) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between py-3 font-display text-sm font-bold {{ $active ? 'text-brand-600' : 'text-ink-800' }} [&::-webkit-details-marker]:hidden">
                        {{ $menu['label'] }}
                        <svg class="size-4 text-ink-400 transition-transform group-open:rotate-180" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
                    </summary>
                    <div class="space-y-4 pb-4 pl-1">
                        @foreach ($menu['columns'] as $column)
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-ink-400">{{ $column['title'] }}</p>
                                <div class="mt-1.5 grid gap-0.5">
                                    @foreach ($column['items'] as $item)
                                        <a
                                            href="{{ $item['href'] }}"
                                            class="flex items-center gap-2.5 rounded-lg px-2 py-1.5 text-sm font-medium transition hover:bg-brand-50 hover:text-brand-600 {{ request()->is(ltrim($item['href'], '/')) ? 'bg-brand-50 text-brand-600' : 'text-ink-700' }}"
                                        >
                                            <svg class="size-3.5 shrink-0 text-ink-400" aria-hidden="true"><use href="#{{ $item['icon'] ?? 'i-arrow-right' }}"></use></svg>
                                            {{ $item['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </details>
            @endforeach

            <a href="{{ url('/harga') }}" class="block border-b border-ink-100 py-3 font-display text-sm font-bold {{ request()->is('harga') ? 'text-brand-600' : 'text-ink-800' }}">
                Harga
            </a>

            <div class="mt-5 grid gap-2.5">
                @auth
                    <p class="text-center text-sm text-ink-500">Masuk sebagai <span class="font-bold text-ink-800">{{ auth()->user()->name }}</span></p>
                    <a href="{{ route('dashboard') }}" class="{{ $btnPrimary }} w-full px-5 py-3">Buka Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-ink-200 px-5 py-3 text-sm font-bold text-ink-700">
                            <svg class="size-4" aria-hidden="true"><use href="#i-logout"></use></svg>
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-ink-200 px-5 py-3 text-sm font-bold text-ink-700">Login</a>
                    <a href="{{ route('register') }}" class="{{ $btnPrimary }} w-full px-5 py-3">Register</a>
                @endauth
            </div>
        </div>
    </div>
</header>
