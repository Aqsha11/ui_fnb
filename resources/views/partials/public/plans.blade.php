{{-- Kartu paket F&B; harga diambil dari fnb.pabalu.id (App\Support\AppPlans). --}}
@php
    $plans = \App\Support\AppPlans::all('fnb');
    $rupiah = fn (int $value) => 'Rp' . number_format($value, 0, ',', '.');
    $whatsapp = config('public-pages.whatsapp');
@endphp

@if ($plans === [])
    <div class="surface-card mx-auto mt-12 max-w-2xl p-8 text-center">
        <p class="font-display text-lg font-bold">Daftar harga sedang tidak bisa dimuat</p>
        <p class="mt-2 text-sm text-ink-500">Anda tetap bisa mulai dengan paket Free. Untuk harga paket berbayar, coba muat ulang halaman ini nanti atau tanyakan ke tim Pabalu.</p>
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ url('/register') }}" class="btn-primary">Mulai gratis</a>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-outline">Tanya harga</a>
        </div>
    </div>
@else
    <div class="mt-12 flex flex-wrap justify-center gap-6">
        @foreach ($plans as $plan)
            @php
                $free = ! $plan['custom'] && ! $plan['price_monthly'];
                $saving = $plan['price_monthly'] && $plan['price_yearly'] ? $plan['price_monthly'] * 12 - $plan['price_yearly'] : 0;
            @endphp
            <article class="relative flex w-full flex-col rounded-3xl bg-white p-7 sm:w-[21rem] {{ $plan['featured'] ? 'border-2 border-brand-600 shadow-soft' : 'border border-ink-100' }}">
                @if ($plan['featured'])
                    <span class="absolute -top-3 right-6 rounded-full bg-brand-600 px-3 py-1 text-[11px] font-extrabold text-white">Paket unggulan</span>
                @endif
                <h3 class="font-display text-lg font-bold text-ink-900">{{ $plan['name'] }}</h3>
                <p class="mt-1 text-sm text-ink-500">{{ $plan['tagline'] }}</p>

                @if ($plan['custom'])
                    <p class="mt-5 font-display text-2xl font-extrabold text-ink-900">Harga khusus</p>
                    <p class="mt-1 text-xs text-ink-500">Disesuaikan dengan kebutuhan usaha Anda</p>
                @else
                    <p class="mt-5 font-display text-3xl font-extrabold text-ink-900">{{ $rupiah((int) $plan['price_monthly']) }}<span class="ml-1 text-sm font-medium text-ink-400">{{ $free ? '/selamanya' : '/bulan' }}</span></p>
                    @if ($plan['price_yearly'])
                        <p class="mt-1 text-xs text-ink-500">atau {{ $rupiah($plan['price_yearly']) }}/tahun @if ($saving > 0)<span class="font-bold text-emerald-700">(hemat {{ $rupiah($saving) }})</span>@endif</p>
                    @endif
                @endif

                <ul class="mt-6 grid gap-3 border-t border-ink-100 pt-6 text-sm text-ink-600">
                    @foreach (array_filter([
                        $plan['max_outlets'] === null ? 'Outlet tak terbatas' : $plan['max_outlets'] . ' outlet',
                        $plan['max_users'] === null ? 'Pengguna tak terbatas' : $plan['max_users'] . ' pengguna (termasuk pemilik)',
                        $plan['includes'] ? 'Semua fitur paket ' . $plan['includes'] : null,
                        ...$plan['features'],
                    ]) as $point)
                        <li class="flex items-start gap-2.5"><svg class="mt-0.5 size-4 shrink-0 text-brand-600" aria-hidden="true"><use href="#i-check"></use></svg>{{ $point }}</li>
                    @endforeach
                </ul>

                <div class="mt-auto pt-7">
                    @if ($plan['custom'])
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-outline w-full">Hubungi tim Pabalu</a>
                    @else
                        <a href="{{ url('/register') }}" class="{{ $plan['featured'] ? 'btn-primary' : 'btn-outline' }} w-full">{{ $free ? 'Mulai gratis' : 'Daftar sekarang' }}</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    <p class="mx-auto mt-8 max-w-2xl text-center text-xs leading-relaxed text-ink-500">Harga untuk outlet F&amp;B. Semua akun mulai dari paket gratis; upgrade dilakukan dari menu Langganan di aplikasi F&amp;B setelah outlet pertama dibuat.</p>
@endif
