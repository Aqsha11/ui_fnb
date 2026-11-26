@props([
    'light' => false,
    'class' => '',
])

@php
    $sourceLogo = base_path('img/lgo.png');

    if (is_file($sourceLogo)) {
        $logoSrc = url('img/lgo.png');
    } else {
        $logoFile = collect(['logo-pabalu.png', 'logo-pabalu.svg', 'logo.png', 'logo.svg', 'lgo.png'])
            ->first(fn (string $file) => file_exists(public_path('img/' . $file)));

        $logoSrc = $logoFile ? asset('img/' . $logoFile) : null;
    }
@endphp

<a href="{{ url('/') }}" {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center gap-2.5 ' . $class]) }} aria-label="Pabalu — Beranda">
    @if ($logoSrc)
        @if ($light)
            <span class="inline-flex items-center rounded-lg bg-white px-2 py-1.5 shadow-sm ring-1 ring-black/5">
                <img src="{{ $logoSrc }}" alt="Pabalu" class="h-8 w-auto max-w-[9rem] object-contain sm:h-9">
            </span>
        @else
            <img src="{{ $logoSrc }}" alt="Pabalu" class="h-10 w-auto max-w-[10rem] object-contain sm:h-11">
        @endif
    @else
        <span class="grid size-10 place-items-center rounded-xl bg-brand-600 font-display text-xl font-extrabold text-white shadow-card sm:size-11">
            P
        </span>
        <span class="font-display text-xl font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-ink-900' }} sm:text-2xl">
            Pabalu
        </span>
    @endif
</a>
