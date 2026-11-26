@props([
    'title' => 'Siap membuat bisnis lebih rapi?',
    'text' => 'Register untuk satu outlet, atau diskusikan kebutuhan usaha Anda bersama tim Pabalu.',
])

<section class="section-anchor bg-white py-20 sm:py-24">
    <div class="reveal relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-ink-900 px-6 py-14 sm:px-12 sm:py-16">
        <div class="pointer-events-none absolute inset-0 bg-grid opacity-40"></div>
        <div class="pointer-events-none absolute -left-20 -top-24 size-80 rounded-full bg-brand-600/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -right-16 size-80 rounded-full bg-brand-500/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-3xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.16em] text-brand-200">
                <svg class="size-3.5" aria-hidden="true"><use href="#i-sparkles"></use></svg>
                Waktunya UMKM Naik Kelas
            </span>
            <h2 class="mt-5 heading-section text-balance text-white">{{ $title }}</h2>
            <p class="mx-auto mt-4 max-w-xl text-lead text-ink-300">{{ $text }}</p>

            <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a href="{{ url('/register') }}" class="btn-primary">
                    Register
                    <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </a>
                <a href="{{ config('public-pages.whatsapp') }}" target="_blank" rel="noopener" class="btn-light">
                    <svg class="size-4" aria-hidden="true"><use href="#i-chat"></use></svg>
                    Diskusi Kebutuhan
                </a>
            </div>
            <p class="mt-5 text-xs text-ink-400">Tanpa kartu kredit untuk paket Free · Pendampingan tersedia untuk paket Pro</p>
        </div>
    </div>
</section>
