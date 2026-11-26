@extends('layouts.public')

@section('title', $item['title'] . ' | ' . $sectionLabel . ' | Pabalu')

@section('content')
    @include('partials.public.breadcrumb', [
        'items' => [
            ['label' => $sectionLabel, 'href' => url('/' . $section)],
            ['label' => $item['title']],
        ],
    ])

    <section class="section-anchor relative overflow-hidden bg-brand-50/60 py-14 sm:py-20">
        <div class="pointer-events-none absolute inset-0 bg-grid opacity-60"></div>
        <div class="pointer-events-none absolute -left-32 top-0 size-80 rounded-full bg-brand-100/70 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 size-96 rounded-full bg-white blur-3xl"></div>

        <div class="container-pabalu relative grid items-center gap-12 lg:grid-cols-[1.15fr_0.85fr]">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.12em] text-brand-600 shadow-sm">
                    <svg class="size-3.5" aria-hidden="true"><use href="#{{ $item['icon'] }}"></use></svg>
                    {{ $sectionLabel }}
                </span>
                <h1 class="heading-hero mt-6 text-balance">{{ $item['title'] }}</h1>
                <p class="mt-6 max-w-2xl text-lead">{{ $item['lead'] }}</p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ url('/register') }}" class="btn-primary">
                        Register
                        <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </a>
                    <a href="{{ config('public-pages.whatsapp') }}" target="_blank" rel="noopener" class="btn-outline">
                        <svg class="size-4" aria-hidden="true"><use href="#i-chat"></use></svg>
                        Diskusi Kebutuhan
                    </a>
                </div>
            </div>

            <div class="reveal animate-float-slow rounded-[1.75rem] border border-ink-100 bg-white p-6 shadow-soft sm:p-8">
                <div class="flex items-center gap-4 border-b border-ink-100 pb-5">
                    <span class="grid size-14 place-items-center rounded-2xl bg-brand-600 text-white shadow-card">
                        <svg class="size-7" aria-hidden="true"><use href="#{{ $item['icon'] }}"></use></svg>
                    </span>
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-brand-600">Ringkasan</p>
                        <p class="mt-1 font-display text-lg font-bold text-ink-800">{{ $item['title'] }}</p>
                    </div>
                </div>

                <ul class="mt-5 grid gap-3">
                    @foreach ($item['points'] as $point)
                        <li class="flex items-start gap-3 rounded-xl bg-ink-50 px-4 py-3 text-sm font-medium text-ink-600">
                            <svg class="mt-0.5 size-4 shrink-0 text-brand-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>

                <a href="{{ url('/' . $section) }}" class="mt-6 inline-flex items-center gap-1.5 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                    Kembali ke {{ $sectionLabel }}
                    <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </a>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container-pabalu">
            @include('partials.public.section-heading', [
                'eyebrow' => 'Yang Anda dapatkan',
                'title' => 'Manfaat ' . $item['title'],
                'text' => 'Semua poin berikut bekerja bersama dalam satu akun Pabalu.',
            ])

            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ($item['points'] as $index => $point)
                    <article class="surface-card-hover reveal p-6 sm:p-7">
                        <span class="acc-icon font-display text-sm font-extrabold">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="mt-5 font-display text-base font-bold text-ink-800">{{ $point }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-500">
                            Bagian dari alur {{ strtolower($item['title']) }} yang bisa langsung Anda gunakan di Pabalu.
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-anchor section-pad border-y border-ink-100 bg-ink-50/70">
        <div class="container-pabalu">
            @include('partials.public.section-heading', [
                'eyebrow' => 'Alur singkat',
                'title' => 'Tiga langkah untuk mulai',
                'text' => 'Pahami alurnya, lalu sesuaikan dengan cara kerja usaha Anda.',
            ])

            <div class="relative mt-12 grid gap-8 md:grid-cols-3">
                <div class="absolute left-0 right-0 top-6 hidden h-px bg-ink-200 md:block"></div>
                @foreach ($item['points'] as $index => $point)
                    <div class="reveal relative text-center">
                        <span class="relative z-10 mx-auto grid size-12 place-items-center rounded-full border-4 border-white bg-brand-600 font-display text-sm font-extrabold text-white shadow-card">
                            {{ $index + 1 }}
                        </span>
                        <p class="mx-auto mt-4 max-w-xs text-sm font-semibold leading-relaxed text-ink-700">{{ $point }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container-pabalu">
            <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="eyebrow inline-flex items-center gap-3"><span class="h-px w-6 bg-current opacity-40"></span>Jelajahi lainnya</span>
                    <h2 class="mt-4 heading-section">Halaman terkait di {{ $sectionLabel }}</h2>
                </div>
                <a href="{{ url('/' . $section) }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                    Lihat semua {{ $sectionLabel }}
                    <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </a>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $card)
                    <a href="{{ url($card['href']) }}" class="surface-card-hover group flex h-full flex-col p-6">
                        <span class="acc-icon transition group-hover:bg-brand-600 group-hover:text-white">
                            <svg class="size-5" aria-hidden="true"><use href="#{{ $card['icon'] }}"></use></svg>
                        </span>
                        <h3 class="mt-4 font-display text-base font-bold text-ink-800">{{ $card['title'] }}</h3>
                        <p class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $card['text'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-brand-600">
                            Lihat selengkapnya
                            <svg class="size-3.5 transition group-hover:translate-x-1" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.public.cta')
@endsection
