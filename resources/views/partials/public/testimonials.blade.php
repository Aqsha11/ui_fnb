@php
    $testimonials = [
        [
            'category' => 'F&B',
            'quote' => 'Transaksi harian jadi jauh lebih rapi. Tim bisa langsung lihat mana yang sudah diproses dan mana yang masih menunggu.',
            'name' => 'Rani Wulandari',
            'role' => 'Pemilik Kopi Senja',
            'initial' => 'RW',
            'tone' => 'bg-brand-50 text-brand-600',
        ],
        [
            'category' => 'Retail',
            'quote' => 'Satu akun untuk dua outlet membuat pekerjaan saya lebih ringan. Laporan penjualannya juga mudah dibaca.',
            'name' => 'Bagas Prakoso',
            'role' => 'Pemilik Retail Sembako',
            'initial' => 'BP',
            'tone' => 'bg-ink-100 text-ink-700',
        ],
        [
            'category' => 'Jasa',
            'quote' => 'Produk kami akhirnya punya etalase online. Pelanggan lebih mudah melihat layanan sebelum datang ke salon.',
            'name' => 'Dewi Anggraini',
            'role' => 'Pemilik Salon Luna',
            'initial' => 'DA',
            'tone' => 'bg-brand-50 text-brand-600',
        ],
    ];
@endphp

<section class="section-anchor section-pad bg-ink-50/70">
    <div class="container-pabalu">
        @include('partials.public.section-heading', [
            'eyebrow' => 'Testimoni',
            'title' => 'Dipercaya oleh bisnis yang ingin lebih rapi',
            'text' => 'Cerita singkat dari UMKM yang memakai Pabalu untuk mengelola transaksi dan etalase mereka.',
        ])

        <div class="mt-12 flex flex-wrap justify-center gap-3" aria-label="Pilih testimoni">
            @foreach ($testimonials as $index => $testimonial)
                <button
                    type="button"
                    data-testi-tab="{{ $index }}"
                    aria-controls="testi-panel-{{ $index }}"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                    data-selected="{{ $index === 0 ? 'true' : 'false' }}"
                    class="inline-flex items-center gap-3 rounded-full border px-3 py-2 text-left transition {{ $index === 0 ? 'border-brand-600 bg-white shadow-card' : 'border-ink-200 bg-white/60 hover:border-brand-300' }}"
                >
                    <span class="grid size-9 shrink-0 place-items-center rounded-lg font-display text-[11px] font-extrabold {{ $testimonial['tone'] }}">
                        {{ $testimonial['initial'] }}
                    </span>
                    <span>
                        <span class="block text-xs font-bold text-ink-800">{{ $testimonial['name'] }}</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-ink-400">{{ $testimonial['category'] }}</span>
                    </span>
                </button>
            @endforeach
        </div>

        @foreach ($testimonials as $index => $testimonial)
            <div
                id="testi-panel-{{ $index }}"
                data-testi-panel="{{ $index }}"
                @if ($index !== 0) hidden @endif
                class="mt-10 grid items-center gap-8 lg:grid-cols-2 lg:gap-14"
            >
                <div class="relative aspect-video overflow-hidden rounded-[1.75rem] bg-ink-900 shadow-soft">
                    <div class="absolute inset-0 bg-grid opacity-30"></div>
                    <div class="pointer-events-none absolute -left-16 -top-20 size-64 rounded-full bg-brand-600/40 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -right-10 size-64 rounded-full bg-ink-700 blur-3xl"></div>
                    <div class="relative grid h-full place-items-center">
                        <span class="grid size-16 place-items-center rounded-full bg-white/15 text-white ring-1 ring-white/30 backdrop-blur-sm">
                            <svg class="size-7 translate-x-0.5" aria-hidden="true"><use href="#i-play"></use></svg>
                        </span>
                    </div>
                    <span class="absolute bottom-4 left-5 text-[11px] font-semibold uppercase tracking-[0.16em] text-white/70">
                        Video testimoni {{ $testimonial['name'] }}
                    </span>
                </div>

                <div>
                    <span class="inline-flex rounded-full border border-brand-200 bg-brand-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-brand-600">
                        {{ $testimonial['category'] }}
                    </span>
                    <blockquote class="mt-5 font-display text-xl font-semibold leading-relaxed text-ink-800 sm:text-2xl">
                        “{{ $testimonial['quote'] }}”
                    </blockquote>
                    <div class="mt-7 flex items-center gap-3 border-t border-ink-200 pt-6">
                        <span class="grid size-11 shrink-0 place-items-center rounded-full font-display text-xs font-extrabold {{ $testimonial['tone'] }}">
                            {{ $testimonial['initial'] }}
                        </span>
                        <span>
                            <span class="block text-sm font-bold text-ink-900">{{ $testimonial['name'] }}</span>
                            <span class="block text-xs text-ink-500">{{ $testimonial['role'] }}</span>
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
