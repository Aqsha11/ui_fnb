{{-- Indikator langkah tambah outlet. Variabel: $step (1|2) --}}
<ol class="flex items-center gap-3 text-xs font-bold sm:text-sm" aria-label="Langkah tambah outlet">
    @foreach ([1 => 'Pilih jenis', 2 => 'Detail outlet'] as $number => $text)
        <li class="flex items-center gap-2.5 {{ $step >= $number ? 'text-ink-900' : 'text-ink-400' }}" @if ($step === $number) aria-current="step" @endif>
            <span class="grid size-7 place-items-center rounded-full {{ $step > $number ? 'bg-emerald-500 text-white' : ($step === $number ? 'bg-brand-600 text-white' : 'bg-ink-100 text-ink-500') }}">
                @if ($step > $number)
                    <svg class="size-3.5" aria-hidden="true"><use href="#i-check"></use></svg>
                @else
                    {{ $number }}
                @endif
            </span>
            {{ $text }}
        </li>
        @if (! $loop->last)
            <li aria-hidden="true" class="h-px w-8 bg-ink-200 sm:w-14"></li>
        @endif
    @endforeach
</ol>
