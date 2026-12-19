@extends('layouts.public')

@section('title', $page['title'] . ' | Pabalu')

@section('content')
    @php
        $sectionIcon = config('public-pages.menus.' . $section . '.icon', 'i-chart');
    @endphp

    @include('partials.public.breadcrumb', ['items' => [['label' => $page['eyebrow']]]])

    <section class="section-anchor relative overflow-hidden bg-brand-50/60 py-14 sm:py-20">
        <div class="pointer-events-none absolute inset-0 bg-grid opacity-60"></div>
        <div class="pointer-events-none absolute -left-32 top-0 size-80 rounded-full bg-brand-100/70 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 size-96 rounded-full bg-white blur-3xl"></div>

        <div class="container-pabalu relative grid items-center gap-12 lg:grid-cols-[1.15fr_0.85fr]">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.12em] text-brand-600 shadow-sm">
                    <svg class="size-3.5" aria-hidden="true"><use href="#{{ $sectionIcon }}"></use></svg>
                    {{ $page['eyebrow'] }}
                </span>
                <h1 class="heading-hero mt-6 text-balance">{{ $page['title'] }}</h1>
                <p class="mt-6 max-w-2xl text-lead">{{ $page['lead'] }}</p>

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
                <div class="flex items-center gap-3 border-b border-ink-100 pb-5">
                    <span class="grid size-11 place-items-center rounded-xl bg-brand-600 font-display text-lg font-extrabold text-white">
                        <svg class="size-5" aria-hidden="true"><use href="#{{ $sectionIcon }}"></use></svg>
                    </span>
                    <div>
                        <p class="font-display text-sm font-bold text-ink-800">Pabalu {{ $page['eyebrow'] }}</p>
                        <p class="text-xs text-ink-400">Semua dalam satu sistem</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                    @foreach ($page['stats'] as $stat)
                        <div class="rounded-xl bg-ink-50 p-4 text-center">
                            <p class="font-display text-xl font-extrabold text-brand-600">{{ $stat['value'] }}</p>
                            <p class="mt-1 text-[11px] leading-snug text-ink-400">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>

                <p class="mt-6 text-[11px] font-extrabold uppercase tracking-[0.14em] text-ink-400">Di halaman ini</p>
                <ul class="mt-3 grid gap-2">
                    @foreach ($page['sections'] as $index => $sectionData)
                        <li>
                            <a href="#section-{{ $index + 1 }}" class="flex items-center gap-2.5 rounded-lg px-2 py-1.5 text-sm font-medium text-ink-600 transition hover:bg-brand-50 hover:text-brand-600">
                                <span class="grid size-6 shrink-0 place-items-center rounded-md bg-brand-50 text-[10px] font-extrabold text-brand-600">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                {{ $sectionData['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    @foreach ($page['sections'] as $index => $sectionData)
        <section id="section-{{ $index + 1 }}" class="section-anchor section-pad {{ $index % 2 === 0 ? 'bg-white' : 'bg-ink-50/70' }}">
            <div class="container-pabalu">
                @include('partials.public.section-heading', [
                    'eyebrow' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) . ' — ' . $sectionData['title'],
                    'title' => $sectionData['title'],
                    'text' => $sectionData['text'],
                ])

                @if (isset($sectionData['partial']))
                    @include($sectionData['partial'])
                @else
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($sectionData['cards'] as $card)
                        <a href="{{ url($card['href']) }}" class="surface-card-hover group flex h-full flex-col p-6 sm:p-7">
                            <span class="acc-icon transition group-hover:bg-brand-600 group-hover:text-white">
                                <svg class="size-6" aria-hidden="true"><use href="#{{ $card['icon'] }}"></use></svg>
                            </span>
                            <h3 class="mt-5 font-display text-lg font-bold text-ink-800">{{ $card['title'] }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $card['text'] }}</p>
                            <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-brand-600 transition group-hover:text-brand-700">
                                Lihat selengkapnya
                                <svg class="size-4 transition group-hover:translate-x-1" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                            </span>
                        </a>
                    @endforeach
                </div>
                @endif
            </div>
        </section>
    @endforeach

    @include('partials.public.cta')
@endsection
