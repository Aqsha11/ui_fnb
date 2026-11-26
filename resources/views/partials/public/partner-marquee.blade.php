<div class="logo-marquee" aria-label="Bisnis yang menggunakan Pabalu">
    <div class="logo-marquee-track px-6">
        @foreach ([1, 2] as $copy)
            @foreach ($partners as $partner)
                @php
                    $partnerLogo = null;

                    foreach (['png', 'svg'] as $extension) {
                        $candidate = public_path('img/partners/' . $partner['slug'] . '.' . $extension);

                        if (is_file($candidate)) {
                            $partnerLogo = asset('img/partners/' . $partner['slug'] . '.' . $extension);
                            break;
                        }
                    }
                @endphp

                <div class="flex min-w-[11rem] shrink-0 items-center justify-center px-3" @if ($copy === 2) aria-hidden="true" @endif>
                    @if ($partnerLogo)
                        <img
                            src="{{ $partnerLogo }}"
                            alt="{{ $partner['name'] }}"
                            class="h-9 w-auto max-w-[9rem] object-contain opacity-60 grayscale transition duration-300 hover:opacity-100 hover:grayscale-0"
                        >
                    @else
                        <span class="inline-flex items-center gap-2 text-ink-400 transition duration-300 hover:text-brand-600">
                            <svg class="size-5 shrink-0" aria-hidden="true"><use href="#{{ $partner['icon'] }}"></use></svg>
                            <span class="font-display text-sm font-extrabold tracking-tight sm:text-base">{{ $partner['name'] }}</span>
                        </span>
                    @endif
                </div>
            @endforeach
        @endforeach
    </div>
</div>
