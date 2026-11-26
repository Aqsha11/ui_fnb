@php
    $footerLink = 'text-sm text-ink-300 transition hover:text-white';
@endphp

<footer class="bg-ink-900 text-white">
    <div class="container-pabalu pt-16 sm:pt-20">
        <div class="grid gap-12 lg:grid-cols-[1.3fr_1fr_1fr_1fr]">
            <div>
                @include('partials.public.logo', ['light' => true])
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-ink-300">
                    Belanja kebutuhan harianmu jadi lebih mudah, segar, dan cepat sampai — hanya di Pabalu.
                </p>
                <p class="mt-4 font-display text-sm font-bold text-brand-300">Waktunya UMKM Naik Kelas</p>
                <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2.5 text-sm font-semibold text-white transition hover:text-brand-200">
                    <span class="grid size-9 place-items-center rounded-full bg-whatsapp text-white"><svg class="size-4" aria-hidden="true"><use href="#i-chat"></use></svg></span>
                    Hubungi tim Pabalu
                </a>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-white">Produk</h3>
                <ul class="mt-5 grid gap-3">
                    @foreach ([
                        ['Pabalu POS', '/produk/pabalu-pos'],
                        ['Etalase Digital', '/produk/etalase-digital'],
                        ['Multi-Outlet', '/produk/multi-outlet'],
                        ['Laporan Bisnis', '/fitur/laporan-penjualan'],
                        ['Paket & Harga', '/harga'],
                    ] as $link)
                        <li><a href="{{ $link[1] }}" class="{{ $footerLink }}">{{ $link[0] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-white">Solusi</h3>
                <ul class="mt-5 grid gap-3">
                    @foreach ([
                        ['Warung Makan & Kafe', '/solusi/warung-makan'],
                        ['Kafe & Coffee Shop', '/solusi/kafe-coffee-shop'],
                        ['Retail', '/solusi/retail-toko'],
                        ['Salon', '/solusi/salon'],
                        ['Laundry', '/solusi/laundry'],
                        ['Sewa / Rental', '/solusi/sewa-rental'],
                    ] as $link)
                        <li><a href="{{ $link[1] }}" class="{{ $footerLink }}">{{ $link[0] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-white">Perusahaan</h3>
                <ul class="mt-5 grid gap-3">
                    @foreach ([
                        ['Tentang Kami', '/resources/tentang-pabalu'],
                        ['Kebijakan Privasi', '/resources/kebijakan-privasi'],
                        ['Pusat Bantuan', '/resources/pusat-bantuan'],
                        ['Resources', '/resources'],
                        ['Hubungi Kami', '/resources/hubungi-kami'],
                    ] as $link)
                        <li>
                            <a href="{{ $link[1] }}" @if (str_starts_with($link[1], 'http')) target="_blank" rel="noopener" @endif class="{{ $footerLink }}">{{ $link[0] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-14 grid gap-8 border-t border-white/10 py-10 lg:grid-cols-[1.4fr_1fr] lg:items-center">
            <div>
                <h3 class="text-sm font-extrabold text-white">Dapatkan info terbaru dari Pabalu</h3>
                <p class="mt-2 text-sm text-ink-300">Masukkan email Anda untuk mendapatkan pembaruan produk dan tips mengelola bisnis.</p>
                <form id="newsletter-form" class="mt-4 flex max-w-md flex-col gap-2 sm:flex-row" novalidate>
                    <label for="newsletter-email" class="sr-only">Alamat email</label>
                    <input id="newsletter-email" type="email" required autocomplete="email" placeholder="nama@email.com" class="min-w-0 flex-1 rounded-full border border-white/15 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-ink-400 focus:border-brand-400 focus:outline-none">
                    <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-brand-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-700">
                        Berlangganan
                        <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </button>
                </form>
                <p id="newsletter-message" class="mt-2 text-xs text-brand-300" role="status" aria-live="polite"></p>
            </div>

            <div class="lg:justify-self-end">
                <p class="text-sm font-bold text-white">Ikuti kami</p>
                {{-- Ganti href dengan akun media sosial resmi Pabalu --}}
                <div class="mt-3 flex gap-2.5">
                    @foreach ([['i-instagram', 'Instagram', 'https://www.instagram.com/'], ['i-facebook', 'Facebook', 'https://www.facebook.com/'], ['i-tiktok', 'TikTok', 'https://www.tiktok.com/'], ['i-chat', 'WhatsApp', 'https://wa.me/6281234567890']] as $social)
                        <a href="{{ $social[2] }}" target="_blank" rel="noopener" aria-label="{{ $social[1] }}" class="grid size-10 place-items-center rounded-full border border-white/15 text-ink-300 transition hover:border-brand-400 hover:bg-brand-600 hover:text-white">
                            <svg class="size-4" aria-hidden="true"><use href="#{{ $social[0] }}"></use></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-2 border-t border-white/10 py-6 text-xs text-ink-400 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Pabalu. Seluruh hak dilindungi.</p>
            <p>Smart Solution For UMKM.</p>
        </div>
    </div>
</footer>
