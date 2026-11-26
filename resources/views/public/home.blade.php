@extends('layouts.public')

@section('content')
    @php
        $whatsapp = config('public-pages.whatsapp');

        $valueProps = [
            ['icon' => 'i-cash', 'title' => 'Kasir Cepat', 'desc' => 'Catat transaksi harian tanpa ribet, termasuk mode dapur untuk warung dan kafe.', 'tone' => 'bg-brand-50 text-brand-600', 'span' => 'lg:col-span-2'],
            ['icon' => 'i-box', 'title' => 'Stok Otomatis', 'desc' => 'Persediaan berkurang otomatis setiap penjualan, sehingga stok selalu terkini.', 'tone' => 'bg-ink-100 text-ink-700', 'span' => ''],
            ['icon' => 'i-chart', 'title' => 'Laporan Jelas', 'desc' => 'Penjualan, kas per shift, dan performa outlet tersaji dalam satu tempat.', 'tone' => 'bg-brand-50 text-brand-600', 'span' => ''],
            ['icon' => 'i-store', 'title' => 'Etalase Digital', 'desc' => 'Produk Anda tampil di halaman etalase publik untuk dilihat calon pelanggan.', 'tone' => 'bg-ink-100 text-ink-700', 'span' => 'lg:col-span-2'],
        ];

        $products = [
            ['icon' => 'i-cash', 'title' => 'Pabalu POS', 'headline' => 'Proses Transaksi Lebih Cepat', 'desc' => 'Aplikasi kasir yang bisa mencatat orderan, mengatur meja, dan melihat laporan penjualan secara real time.', 'href' => '/produk/pabalu-pos'],
            ['icon' => 'i-store', 'title' => 'Etalase Digital', 'headline' => 'Buat Pelanggan Lebih Mudah Menemukan', 'desc' => 'Tampilkan katalog produk Usaha Anda di etalase publik Pabalu agar dilihat lebih banyak calon pelanggan.', 'href' => '/produk/etalase-digital'],
            ['icon' => 'i-layers', 'title' => 'Multi-Outlet', 'headline' => 'Kelola Banyak Outlet dalam Satu Akun', 'desc' => 'Satu akun owner untuk mengelola banyak outlet, masing-masing dengan kasir dan laporannya sendiri.', 'href' => '/produk/multi-outlet'],
            ['icon' => 'i-chart', 'title' => 'Laporan Bisnis', 'headline' => 'Pantau Bisnis Lebih Praktis', 'desc' => 'Lihat penjualan, kas per shift, dan kondisi stok dalam satu tempat yang mudah dipahami.', 'href' => '/produk/laporan-penjualan'],
        ];

        $featureTabs = [
            'kasir' => [
                'label' => 'Kasir & Operasional',
                'icon' => 'i-cash',
                'items' => [
                    ['icon' => 'i-receipt', 'title' => 'Kasir Cepat', 'desc' => 'Proses transaksi harian dengan alur yang singkat dan mudah dipahami tim.', 'href' => '/fitur/kasir-cepat'],
                    ['icon' => 'i-utensils', 'title' => 'Mode Dapur', 'desc' => 'Order masuk, diproses dapur, lalu checkout — status terlihat jelas.', 'href' => '/fitur/mode-dapur'],
                    ['icon' => 'i-clock', 'title' => 'Sistem Shift', 'desc' => 'Pantau kas harian dan pertanggungjawaban tiap shift dengan rapi.', 'href' => '/fitur/sistem-shift'],
                    ['icon' => 'i-car', 'title' => 'Booking Sewa', 'desc' => 'Atur unit, durasi sewa, dan deposit untuk bisnis rental.', 'href' => '/fitur/booking-deposit'],
                ],
            ],
            'manajemen' => [
                'label' => 'Manajemen Bisnis',
                'icon' => 'i-box',
                'items' => [
                    ['icon' => 'i-layers', 'title' => 'Multi-Outlet', 'desc' => 'Satu akun owner, banyak outlet, masing-masing dengan kasir sendiri.', 'href' => '/fitur/multi-outlet'],
                    ['icon' => 'i-box', 'title' => 'Stok Otomatis', 'desc' => 'Stok berkurang otomatis mengikuti transaksi, cocok untuk retail.', 'href' => '/fitur/stok-otomatis'],
                    ['icon' => 'i-sparkles', 'title' => 'Pelacakan Bahan', 'desc' => 'Catat pemakaian bahan layanan salon untuk perhitungan HPP.', 'href' => '/fitur/pelacakan-bahan'],
                    ['icon' => 'i-chart', 'title' => 'Laporan Penjualan', 'desc' => 'Lihat performa bisnis dan ambil keputusan berdasarkan data.', 'href' => '/fitur/laporan-penjualan'],
                ],
            ],
            'pertumbuhan' => [
                'label' => 'Pertumbuhan',
                'icon' => 'i-chart',
                'items' => [
                    ['icon' => 'i-store', 'title' => 'Etalase Publik', 'desc' => 'Tampilkan produk Anda kepada calon pelanggan lewat etalase digital.', 'href' => '/fitur/etalase-publik'],
                    ['icon' => 'i-box', 'title' => 'Katalog Produk', 'desc' => 'Makanan, minuman, kebutuhan harian, dan jasa sewa dalam satu katalog.', 'href' => '/fitur/katalog-produk'],
                    ['icon' => 'i-shield', 'title' => 'Identitas Usaha', 'desc' => 'Perkenalkan outlet dan katalog usaha Anda dalam satu halaman.', 'href' => '/resources/tentang-pabalu'],
                    ['icon' => 'i-chart', 'title' => 'Laporan Lanjutan', 'desc' => 'Analisis lebih dalam tersedia pada paket Pro.', 'href' => '/fitur/laporan-lanjutan'],
                ],
            ],
        ];

        $solutions = [
            ['icon' => 'i-utensils', 'title' => 'Warung Makan & Kafe', 'desc' => 'Kasir cepat dengan mode dapur: order masuk → diproses → checkout.', 'href' => '/solusi/warung-makan'],
            ['icon' => 'i-coffee', 'title' => 'Kafe & Coffee Shop', 'desc' => 'Transaksi minuman dan etalase menu yang mudah dilihat pelanggan.', 'href' => '/solusi/kafe-coffee-shop'],
            ['icon' => 'i-box', 'title' => 'Retail', 'desc' => 'Kasir disertai pencatatan stok otomatis untuk setiap penjualan.', 'href' => '/solusi/retail-toko'],
            ['icon' => 'i-scissors', 'title' => 'Salon', 'desc' => 'Kasir layanan sekaligus pelacakan bahan dan perhitungan HPP.', 'href' => '/solusi/salon'],
            ['icon' => 'i-washing', 'title' => 'Laundry', 'desc' => 'Alur kerja jelas: masuk → proses → selesai → diambil & dibayar.', 'href' => '/solusi/laundry'],
            ['icon' => 'i-car', 'title' => 'Sewa / Rental', 'desc' => 'Kelola booking unit, durasi sewa, dan deposit dalam satu sistem.', 'href' => '/solusi/sewa-rental'],
        ];

        $faqs = [
            ['q' => 'Apa itu Pabalu?', 'a' => 'Pabalu adalah platform kasir (POS) sekaligus marketplace yang dibangun untuk membantu UMKM mengelola bisnis lebih mudah dan rapi — mulai dari pencatatan transaksi harian hingga tampil di etalase digital.'],
            ['q' => 'Apakah Pabalu bisa untuk banyak outlet?', 'a' => 'Bisa. Dengan satu akun owner, Anda dapat mengelola banyak outlet. Setiap outlet memiliki kasir sendiri dan sistem shift untuk mengontrol kas harian.'],
            ['q' => 'Berapa biaya menggunakan Pabalu?', 'a' => 'Paket Free dapat digunakan tanpa biaya untuk 1 outlet. Paket Pro berbayar menyediakan multi-outlet, laporan lanjutan, dan fitur yang disesuaikan dengan jenis usaha.'],
            ['q' => 'Jenis usaha apa saja yang didukung?', 'a' => 'Pabalu mendukung warung makan, kafe & coffee shop, retail, salon, laundry, dan usaha sewa/rental. Setiap jenis usaha memiliki alur kerja yang sesuai.'],
            ['q' => 'Bagaimana cara mulai menggunakan Pabalu?', 'a' => 'Daftar, atur outlet pertama, lalu mulai catat transaksi dan tampilkan produk di etalase. Jika butuh pendampingan, hubungi tim kami melalui WhatsApp.'],
        ];

        $partners = [
            ['slug' => 'kopi-senja', 'name' => 'Kopi Senja', 'icon' => 'i-coffee'],
            ['slug' => 'sembako-jaya', 'name' => 'Sembako Jaya', 'icon' => 'i-box'],
            ['slug' => 'salon-luna', 'name' => 'Salon Luna', 'icon' => 'i-scissors'],
            ['slug' => 'laundry-bersih', 'name' => 'Laundry Bersih', 'icon' => 'i-washing'],
            ['slug' => 'rental-jaya', 'name' => 'Rental Jaya', 'icon' => 'i-car'],
            ['slug' => 'warung-tani', 'name' => 'Warung Tani', 'icon' => 'i-utensils'],
        ];
    @endphp

    {{-- HERO --}}
    <section class="section-anchor relative overflow-hidden bg-brand-50/60">
        <div class="pointer-events-none absolute inset-0 bg-grid opacity-60"></div>
        <div class="pointer-events-none absolute -left-40 -top-24 size-[28rem] rounded-full bg-brand-100/80 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-32 size-[30rem] rounded-full bg-white blur-3xl"></div>

        <div class="container-pabalu relative grid items-center gap-16 py-20 lg:grid-cols-[1.02fr_.98fr] lg:py-28">
            <div class="reveal">
                <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.12em] text-brand-600">
                    Solusi Bisnis Terintegrasi
                </span>

                <h1 class="heading-hero mt-6 text-balance">
                    Kelola Bisnis Mudah,
                    <span class="mt-1 block text-brand-600">Pabalu Solusinya!</span>
                </h1>

                <p class="mt-6 max-w-xl text-lead">
                    Tingkatkan produktivitas dan kerapian pengelolaan bisnis UMKM Anda dengan satu sistem terintegrasi, dari kasir hingga etalase digital.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-primary">
                        Diskusi Kebutuhan
                        <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </a>
                    <a href="{{ url('/register') }}" class="btn-outline">
                        Mulai Gratis
                        <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </a>
                </div>

                <ul class="mt-9 grid gap-3 border-t border-brand-200/70 pt-6 text-sm font-medium text-ink-600 sm:grid-cols-3">
                    <li class="inline-flex items-center gap-2"><svg class="size-4 shrink-0 text-brand-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>Gratis 1 outlet</li>
                    <li class="inline-flex items-center gap-2"><svg class="size-4 shrink-0 text-brand-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>6 jenis usaha</li>
                    <li class="inline-flex items-center gap-2"><svg class="size-4 shrink-0 text-brand-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>Etalase publik</li>
                </ul>
            </div>

            {{-- Mockup dashboard --}}
            <div class="reveal relative mx-auto w-full max-w-lg lg:max-w-none" aria-hidden="true">
                <div class="animate-float-slow overflow-hidden rounded-[1.75rem] border border-ink-100 bg-white shadow-soft">
                    <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-4">
                        <div class="flex items-center gap-2.5">
                            <span class="grid size-9 place-items-center rounded-xl bg-brand-600 font-display text-sm font-extrabold text-white">P</span>
                            <div>
                                <p class="text-xs font-bold text-ink-800">Pabalu POS</p>
                                <p class="text-[10px] text-ink-400">Outlet Pabalu Coffee</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-ink-100 px-2.5 py-1 text-[10px] font-bold text-ink-700">
                            <span class="size-1.5 rounded-full bg-whatsapp"></span> Aktif
                        </span>
                    </div>

                    <div class="grid grid-cols-[3.25rem_1fr]">
                        <aside class="hidden gap-2 border-r border-ink-100 bg-ink-50/70 p-2 sm:grid">
                            @foreach (['i-chart', 'i-cash', 'i-box', 'i-store'] as $sidebarIcon)
                                <span class="grid size-9 place-items-center rounded-lg {{ $loop->first ? 'bg-brand-600 text-white' : 'bg-white text-ink-400' }}">
                                    <svg class="size-4"><use href="#{{ $sidebarIcon }}"></use></svg>
                                </span>
                            @endforeach
                        </aside>

                        <div class="p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-medium text-ink-400">Penjualan hari ini</p>
                                    <p class="mt-1 font-display text-2xl font-extrabold text-ink-900 sm:text-3xl">Rp1.250.000</p>
                                </div>
                                <span class="rounded-lg bg-brand-50 px-2.5 py-1 text-[10px] font-bold text-brand-600">+18% vs kemarin</span>
                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-2.5">
                                <div class="rounded-xl bg-ink-50 p-3">
                                    <p class="text-[10px] text-ink-400">Transaksi</p>
                                    <p class="mt-1 font-display text-lg font-bold text-ink-800">42</p>
                                </div>
                                <div class="rounded-xl bg-ink-50 p-3">
                                    <p class="text-[10px] text-ink-400">Stok terpantau</p>
                                    <p class="mt-1 font-display text-lg font-bold text-ink-800">128</p>
                                </div>
                                <div class="rounded-xl bg-ink-50 p-3">
                                    <p class="text-[10px] text-ink-400">Shift</p>
                                    <p class="mt-1 font-display text-lg font-bold text-ink-800">02</p>
                                </div>
                            </div>

                            <div class="mt-5 rounded-xl border border-ink-100 p-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-[11px] font-bold text-ink-700">Grafik penjualan</p>
                                    <span class="text-[10px] text-ink-400">7 hari terakhir</span>
                                </div>
                                <div class="mt-4 flex h-24 items-end justify-between gap-2">
                                    @foreach ([40, 62, 48, 76, 60, 92, 70] as $height)
                                        <div class="flex w-full flex-col items-center gap-1.5">
                                            <div class="w-full rounded-t-md bg-gradient-to-t from-brand-600 to-brand-400" style="height: {{ $height }}%"></div>
                                            <span class="text-[9px] text-ink-400">{{ ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'][$loop->index] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-4 space-y-2.5">
                                @foreach ([['Coffee Late', 'Rp25.000'], ['Ice Matcha', 'Rp20.000'], ['Ayam Geprek', 'Rp20.000']] as $transaction)
                                    <div class="flex items-center justify-between rounded-xl bg-ink-50/80 px-3 py-2.5">
                                        <div class="flex items-center gap-2.5">
                                            <span class="grid size-7 place-items-center rounded-lg bg-white text-ink-500"><svg class="size-3.5"><use href="#i-receipt"></use></svg></span>
                                            <span class="text-[11px] font-semibold text-ink-700">{{ $transaction[0] }}</span>
                                        </div>
                                        <span class="text-[11px] font-bold text-ink-800">{{ $transaction[1] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="absolute -right-3 top-16 hidden max-w-[14rem] rounded-2xl border border-ink-100 bg-white p-3.5 shadow-soft sm:block">
                    <div class="flex items-center gap-2">
                        <span class="grid size-8 place-items-center rounded-lg bg-ink-100 text-ink-700"><svg class="size-4"><use href="#i-store"></use></svg></span>
                        <div>
                            <p class="text-[11px] font-bold text-ink-800">Etalase aktif</p>
                            <p class="text-[10px] text-ink-400">12 produk tayang</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-5 -left-4 hidden max-w-[15rem] rounded-2xl border border-ink-100 bg-white p-3.5 shadow-soft sm:block">
                    <div class="flex items-center gap-2">
                        <span class="grid size-8 place-items-center rounded-lg bg-brand-50 text-brand-600"><svg class="size-4"><use href="#i-utensils"></use></svg></span>
                        <div>
                            <p class="text-[11px] font-bold text-ink-800">Mode Dapur</p>
                            <p class="text-[10px] text-ink-400">3 order sedang diproses</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SOCIAL PROOF --}}
    <section class="border-b border-ink-100 bg-white py-12" aria-label="Bisnis yang menggunakan Pabalu">
        <div class="container-pabalu">
            <p class="text-center text-sm font-medium text-ink-500">
                Telah dipercaya oleh bisnis, dari UKM hingga berbagai perusahaan
            </p>
        </div>

        <div class="mt-8">
            @include('partials.public.partner-marquee')
        </div>
    </section>

    {{-- VALUE PROPS / BENTO --}}
    <section class="section-pad">
        <div class="container-pabalu">
            @include('partials.public.section-heading', [
                'eyebrow' => 'Kenapa Pabalu',
                'title' => 'Satu sistem untuk kebutuhan bisnis sehari-hari',
                'text' => 'Dari transaksi di kasir sampai produk yang dilihat pelanggan, semuanya tersatu dalam Pabalu.',
            ])

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($valueProps as $value)
                    <article class="surface-card reveal flex items-start gap-3.5 p-5">
                        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600">
                            <svg class="size-5" aria-hidden="true"><use href="#{{ $value['icon'] }}"></use></svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold">{{ $value['title'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-ink-500">{{ $value['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PRODUK --}}
    <section id="produk" class="section-anchor section-pad bg-ink-50/70">
        <div class="container-pabalu">
            <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <span class="eyebrow inline-flex items-center gap-3"><span class="h-px w-6 bg-current opacity-40"></span>Produk</span>
                    <h2 class="mt-4 heading-section text-balance">Semua yang dibutuhkan bisnis, dalam satu platform</h2>
                    <p class="mt-4 text-lead">Mulai dari kasir, pengelolaan outlet, hingga etalase digital yang membantu usaha Anda dikenal lebih banyak orang.</p>
                </div>
                <a href="{{ url('/produk') }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                    Lihat semua produk
                    <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </a>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ($products as $product)
                    <article class="surface-card-hover reveal group flex h-full flex-col overflow-hidden">
                        {{-- Area visual menyerupai screenshot produk --}}
                        <div class="acc-visual h-52 border-b border-ink-100 p-5">
                            <div class="flex h-full flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-ink-400">Tampilan aplikasi</span>
                                    <span class="rounded-full bg-white/80 px-2.5 py-1 text-[9px] font-extrabold text-brand-600">Pabalu</span>
                                </div>
                                <div class="rounded-xl border border-ink-100 bg-white p-3.5 shadow-sm">
                                    <div class="flex items-center gap-2.5">
                                        <span class="grid size-8 place-items-center rounded-lg bg-brand-600 text-white">
                                            <svg class="size-4" aria-hidden="true"><use href="#{{ $product['icon'] }}"></use></svg>
                                        </span>
                                        <span class="h-2.5 w-24 rounded-full bg-ink-100"></span>
                                    </div>
                                    <div class="mt-3 grid grid-cols-3 gap-2">
                                        <span class="h-9 rounded-lg bg-ink-50"></span>
                                        <span class="h-9 rounded-lg bg-brand-50"></span>
                                        <span class="h-9 rounded-lg bg-ink-50"></span>
                                    </div>
                                    <div class="mt-3 h-2 w-3/4 rounded-full bg-brand-100"></div>
                                    <div class="mt-2 h-2 w-1/2 rounded-full bg-ink-100"></div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-6 sm:p-7">
                            <div class="flex items-center gap-2.5">
                                <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600">
                                    <svg class="size-5" aria-hidden="true"><use href="#{{ $product['icon'] }}"></use></svg>
                                </span>
                                <span class="font-display text-sm font-extrabold tracking-tight">{{ $product['title'] }}</span>
                            </div>
                            <h3 class="mt-4 font-display text-xl font-extrabold text-balance">{{ $product['headline'] }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $product['desc'] }}</p>
                            <a href="{{ url($product['href']) }}" class="mt-6 inline-flex w-fit items-center gap-2 rounded-full border border-brand-200 px-5 py-2 text-xs font-extrabold text-brand-600 transition duration-200 hover:bg-brand-600 hover:text-white">
                                Lihat Selengkapnya
                                <svg class="size-3.5 transition duration-300 group-hover:translate-x-1" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section id="fitur" class="section-anchor section-pad">
        <div class="container-pabalu">
            @include('partials.public.section-heading', [
                'eyebrow' => 'Fitur',
                'title' => 'Dirancang untuk kerja sehari-hari UMKM',
                'text' => 'Pilih bagian yang paling Anda butuhkan. Semua fitur bekerja bersama dalam satu akun Pabalu.',
            ])

            <div class="reveal mt-12" data-tabs>
                <div class="mx-auto flex max-w-2xl flex-wrap justify-center gap-2 rounded-2xl border border-ink-100 bg-ink-50 p-1.5" role="tablist" aria-label="Kategori fitur">
                    @foreach ($featureTabs as $key => $tab)
                        <button
                            type="button"
                            role="tab"
                            data-tab-trigger="{{ $key }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            aria-controls="tab-{{ $key }}"
                            class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition data-[selected=true]:bg-white data-[selected=true]:text-brand-600 data-[selected=true]:shadow-card {{ $loop->first ? 'bg-white text-brand-600 shadow-card' : 'text-ink-500 hover:text-ink-800' }}"
                        >
                            <svg class="size-4" aria-hidden="true"><use href="#{{ $tab['icon'] }}"></use></svg>
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>

                @foreach ($featureTabs as $key => $tab)
                    <div id="tab-{{ $key }}" role="tabpanel" data-tab-panel="{{ $key }}" @if (! $loop->first) hidden @endif class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($tab['items'] as $item)
                            <a href="{{ url($item['href']) }}" class="surface-card-hover group flex h-full flex-col p-6">
                                <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#{{ $item['icon'] }}"></use></svg></span>
                                <h3 class="mt-4 text-base font-bold">{{ $item['title'] }}</h3>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $item['desc'] }}</p>
                                <span class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-brand-600">
                                    Lihat selengkapnya
                                    <svg class="size-3.5 transition group-hover:translate-x-1" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SOLUSI --}}
    <section id="solusi" class="section-anchor section-pad relative overflow-hidden bg-ink-900 text-white">
        <div class="pointer-events-none absolute inset-0 bg-grid opacity-20"></div>
        <div class="container-pabalu relative">
            @include('partials.public.section-heading', [
                'eyebrow' => 'Solusi',
                'title' => 'Solusi yang mengikuti cara kerja usaha Anda',
                'text' => 'Setiap jenis usaha punya alur berbeda. Pabalu menyesuaikan fiturnya agar bisnis Anda tetap berjalan lancar.',
                'light' => true,
            ])

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($solutions as $solution)
                    <a href="{{ url($solution['href']) }}" class="group rounded-2xl border border-white/10 bg-white/5 p-6 transition duration-300 hover:-translate-y-1 hover:border-brand-400/60 hover:bg-white/10">
                        <span class="grid size-12 place-items-center rounded-xl bg-white/10 text-white"><svg class="size-6" aria-hidden="true"><use href="#{{ $solution['icon'] }}"></use></svg></span>
                        <h3 class="mt-5 text-lg font-bold text-white">{{ $solution['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-300">{{ $solution['desc'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-brand-200 transition group-hover:text-white">
                            Lihat solusi
                            <svg class="size-3.5 transition group-hover:translate-x-1" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                        </span>
                    </a>
                @endforeach

                <div class="reveal flex flex-col justify-between rounded-2xl border border-brand-400/40 bg-gradient-to-br from-brand-600/30 to-brand-600/10 p-6">
                    <div>
                        <span class="grid size-12 place-items-center rounded-xl bg-white/10 text-white"><svg class="size-6" aria-hidden="true"><use href="#i-chat"></use></svg></span>
                        <h3 class="mt-5 text-lg font-bold text-white">Usaha Anda belum ada?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-300">Ceritakan kebutuhan Anda, kami bantu carikan alur yang paling pas.</p>
                    </div>
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-brand-200 transition hover:text-white">
                        Diskusi kebutuhan
                        <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONI --}}
    @include('partials.public.testimonials')

    {{-- INTEGRASI --}}
    <section class="section-pad">
        <div class="container-pabalu">
            @include('partials.public.section-heading', [
                'eyebrow' => 'Integrasi',
                'title' => 'Integrasi dengan Berbagai Sistem',
                'text' => 'Hubungkan Pabalu dengan layanan atau aplikasi lainnya yang mendukung perkembangan bisnis Anda.',
            ])

            <div class="mt-12 grid gap-x-10 gap-y-9 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['icon' => 'i-box', 'title' => 'e-Commerce & Marketplace', 'desc' => 'Data penjualan dan stok tersinkron dari toko online ke kasir.', 'href' => '/fitur/etalase-publik'],
                    ['icon' => 'i-cash', 'title' => 'Bank & Pembayaran', 'desc' => 'Rekonsiliasi pembayaran lebih mudah dengan catatan kas yang rapi.', 'href' => '/fitur/sistem-shift'],
                    ['icon' => 'i-store', 'title' => 'Point of Sale', 'desc' => 'Semua transaksi kasir masuk otomatis ke laporan penjualan.', 'href' => '/fitur/kasir-cepat'],
                    ['icon' => 'i-shield', 'title' => 'Perpajakan', 'desc' => 'Ringkasan transaksi membantu preparation laporan pajak Anda.', 'href' => '/fitur/laporan-penjualan'],
                    ['icon' => 'i-users', 'title' => 'Pelanggan & Loyalty', 'desc' => 'Kenali pelanggan dan susun program loyalitas dari data transaksi.', 'href' => '/fitur/katalog-produk'],
                    ['icon' => 'i-chart', 'title' => 'Laporan Real-time', 'desc' => 'Pantau performa outlet dan keadaan stok kapan saja.', 'href' => '/fitur/laporan-lanjutan'],
                ] as $integration)
                    <a href="{{ url($integration['href']) }}" class="reveal group flex h-full items-start gap-4">
                        <span class="acc-icon shrink-0 transition duration-300 group-hover:bg-brand-600 group-hover:text-white"><svg class="size-6" aria-hidden="true"><use href="#{{ $integration['icon'] }}"></use></svg></span>
                        <span class="block">
                            <h3 class="font-display text-base font-bold text-ink-900">{{ $integration['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ $integration['desc'] }}</p>
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="mt-14 border-y border-ink-100 py-7">
                @include('partials.public.partner-marquee')
            </div>
        </div>
    </section>

    {{-- HARGA --}}
    <section id="harga" class="section-anchor section-pad bg-brand-50/60">
        <div class="container-pabalu">
            @include('partials.public.section-heading', [
                'eyebrow' => 'Harga',
                'title' => 'Mulai dari yang paling sederhana',
                'text' => 'Coba Pabalu secara gratis untuk satu outlet. Saat bisnis berkembang, naik ke paket Pro untuk fitur yang lebih lengkap.',
            ])

            <div class="mx-auto mt-12 grid max-w-4xl gap-6 lg:grid-cols-2">
                <article class="surface-card reveal p-7 sm:p-8">
                    <span class="grid size-11 place-items-center rounded-xl bg-ink-100 text-ink-700"><svg class="size-5" aria-hidden="true"><use href="#i-check-circle"></use></svg></span>
                    <p class="mt-5 font-display text-lg font-bold">Free</p>
                    <p class="mt-2 text-sm text-ink-500">Untuk UMKM yang baru mulai merapikan bisnis.</p>
                    <p class="mt-6 font-display text-4xl font-extrabold text-ink-900">Rp0<span class="ml-1 text-sm font-medium text-ink-400">/selamanya</span></p>
                    <a href="{{ url('/register') }}" class="btn-outline mt-6 w-full">
                        Register
                        <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </a>
                    <ul class="mt-7 grid gap-3 border-t border-ink-100 pt-6 text-sm text-ink-600">
                        @foreach (['1 outlet', 'Kasir harian', 'Halaman etalase publik', 'Laporan penjualan dasar', 'Sistem shift'] as $point)
                            <li class="inline-flex items-start gap-2.5"><svg class="mt-0.5 size-4 shrink-0 text-brand-600" aria-hidden="true"><use href="#i-check"></use></svg>{{ $point }}</li>
                        @endforeach
                    </ul>
                </article>

                <article class="reveal relative rounded-3xl border-2 border-brand-600 bg-white p-7 shadow-soft sm:p-8">
                    <span class="absolute -top-3 right-6 rounded-full bg-brand-600 px-3 py-1 text-[11px] font-extrabold text-white">Paling lengkap</span>
                    <span class="grid size-11 place-items-center rounded-xl bg-brand-600 text-white"><svg class="size-5" aria-hidden="true"><use href="#i-sparkles"></use></svg></span>
                    <p class="mt-5 font-display text-lg font-bold">Pro</p>
                    <p class="mt-2 text-sm text-ink-500">Untuk bisnis yang berkembang dan punya banyak outlet.</p>
                    <p class="mt-6 font-display text-4xl font-extrabold text-ink-900">Sesuai kebutuhan<span class="ml-1 text-sm font-medium text-ink-400">/diskusi</span></p>
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-primary mt-6 w-full">
                        Diskusi Paket Pro
                        <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </a>
                    <ul class="mt-7 grid gap-3 border-t border-ink-100 pt-6 text-sm text-ink-600">
                        @foreach (['Semua fitur paket Free', 'Multi-outlet dalam satu akun', 'Laporan lanjutan', 'Fitur sesuai jenis usaha', 'Pendampingan implementasi'] as $point)
                            <li class="inline-flex items-start gap-2.5"><svg class="mt-0.5 size-4 shrink-0 text-brand-600" aria-hidden="true"><use href="#i-check"></use></svg>{{ $point }}</li>
                        @endforeach
                    </ul>
                </article>
            </div>
            <p class="mt-6 text-center text-xs text-ink-400">Butuh paket untuk banyak outlet atau jenis usaha tertentu? <a href="{{ url('/harga') }}" class="font-bold text-brand-600 hover:text-brand-700">Lihat detail harga →</a></p>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section class="section-pad">
        <div class="container-pabalu">
            @include('partials.public.section-heading', [
                'eyebrow' => 'Cara Mulai',
                'title' => 'Tiga langkah, langsung bisa dipakai',
            ])

            <div class="relative mt-12 grid gap-8 md:grid-cols-3">
                <div class="absolute left-0 right-0 top-6 hidden h-px bg-ink-200 md:block"></div>
                @foreach ([
                    ['icon' => 'i-users', 'title' => 'Daftar akun', 'text' => 'Buat akun Pabalu dan pilih paket Free untuk mulai.'],
                    ['icon' => 'i-store', 'title' => 'Atur outlet', 'text' => 'Tambahkan outlet, produk, dan jenis usaha yang dijalankan.'],
                    ['icon' => 'i-cash', 'title' => 'Mulai jualan', 'text' => 'Catat transaksi di kasir dan tampilkan produk di etalase.'],
                ] as $step)
                    <div class="reveal relative text-center">
                        <span class="relative z-10 mx-auto grid size-12 place-items-center rounded-full border-4 border-white bg-brand-600 font-display text-sm font-extrabold text-white shadow-card">
                            <svg class="size-5" aria-hidden="true"><use href="#{{ $step['icon'] }}"></use></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-bold">{{ $step['title'] }}</h3>
                        <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-ink-500">{{ $step['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- RESOURCES --}}
    <section id="resources" class="section-anchor section-pad bg-ink-50/70">
        <div class="container-pabalu">
            <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <span class="eyebrow inline-flex items-center gap-3"><span class="h-px w-6 bg-current opacity-40"></span>Resources</span>
                    <h2 class="mt-4 heading-section text-balance">Informasi dan bantuan untuk Anda</h2>
                    <p class="mt-4 text-lead">Kenali Pabalu lebih dekat, cari jawaban, dan jelajahi kategori yang tersedia di etalase.</p>
                </div>
                <a href="{{ url('/resources') }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                    Semua resources
                    <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </a>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['icon' => 'i-users', 'title' => 'Tentang Pabalu', 'desc' => 'Kenali visi dan alasan Pabalu dibangun untuk UMKM Indonesia.', 'href' => '/resources/tentang-pabalu', 'cta' => 'Baca selengkapnya'],
                    ['icon' => 'i-chat', 'title' => 'Pusat Bantuan', 'desc' => 'Temukan jawaban atas pertanyaan yang sering diajukan pengguna.', 'href' => '/resources/pusat-bantuan', 'cta' => 'Lihat pusat bantuan'],
                    ['icon' => 'i-store', 'title' => 'Etalase & Kategori', 'desc' => 'Jelajahi makanan, sembako, minuman, dan jasa sewa di Pabalu.', 'href' => '/resources', 'cta' => 'Jelajahi kategori'],
                ] as $resource)
                    <a href="{{ url($resource['href']) }}" class="surface-card-hover group flex h-full flex-col p-6">
                        <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#{{ $resource['icon'] }}"></use></svg></span>
                        <h3 class="mt-5 text-lg font-bold">{{ $resource['title'] }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $resource['desc'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-brand-600 transition group-hover:text-brand-700">
                            {{ $resource['cta'] }}
                            <svg class="size-4 transition group-hover:translate-x-1" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="section-anchor section-pad">
        <div class="container-pabalu grid gap-10 lg:grid-cols-[.8fr_1.2fr]">
            <div class="reveal">
                <span class="eyebrow inline-flex items-center gap-3"><span class="h-px w-6 bg-current opacity-40"></span>Pertanyaan Umum</span>
                <h2 class="mt-4 heading-section">Hal yang sering ditanyakan</h2>
                <p class="mt-4 text-lead">Belum menemukan jawabannya? Hubungi tim Pabalu lewat WhatsApp, kami siap membantu.</p>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-primary mt-6">
                    <svg class="size-4" aria-hidden="true"><use href="#i-chat"></use></svg>
                    Chat tim Pabalu
                </a>
            </div>

            <div class="reveal divide-y divide-ink-100 rounded-2xl border border-ink-100 bg-white px-5 shadow-card sm:px-7">
                @foreach ($faqs as $faq)
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-sm font-bold text-ink-800 [&::-webkit-details-marker]:hidden sm:text-base">
                            {{ $faq['q'] }}
                            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600 transition-transform group-open:rotate-180">
                                <svg class="size-4" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
                            </span>
                        </summary>
                        <p class="mt-3 pr-10 text-sm leading-relaxed text-ink-500">{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    @include('partials.public.cta')
@endsection
