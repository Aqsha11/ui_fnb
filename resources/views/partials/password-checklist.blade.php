{{-- Daftar centang syarat kata sandi; diperbarui saat mengetik oleh resources/js/password-checklist.js.
     $for: id input kata sandi, $confirm (opsional): id input ulangi kata sandi. --}}
@php($rules = [
    'length' => 'Minimal ' . \App\Support\PasswordPolicy::MIN . ' karakter',
    'upper' => 'Huruf kapital (A–Z)',
    'lower' => 'Huruf kecil (a–z)',
    'number' => 'Angka (0–9)',
    'symbol' => 'Simbol (! @ # * ...)',
])
@if (! empty($confirm))
    @php($rules['match'] = 'Kedua kata sandi sama')
@endif
<div id="{{ $for }}-checklist" data-password-checklist="{{ $for }}" @if (! empty($confirm)) data-password-confirm="{{ $confirm }}" @endif
     class="rounded-xl border border-ink-100 bg-ink-50/60 px-4 py-3">
    <p class="text-xs font-semibold text-ink-600">Kata sandi harus berisi:</p>
    <ul class="mt-2 grid gap-1.5 text-xs sm:grid-cols-2">
        @foreach ($rules as $key => $text)
            <li data-rule="{{ $key }}" data-ok="0" class="group flex items-center gap-2 text-ink-500 data-[ok=1]:font-semibold data-[ok=1]:text-emerald-700">
                <span class="grid size-4 shrink-0 place-items-center rounded-full border border-ink-300 bg-white transition group-data-[ok=1]:border-emerald-500 group-data-[ok=1]:bg-emerald-500">
                    <svg class="size-2.5 text-white opacity-0 group-data-[ok=1]:opacity-100" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 6.5l2.2 2.2 4.8-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span>{{ $text }}</span>
                <span class="sr-only" data-rule-state>belum terpenuhi</span>
            </li>
        @endforeach
    </ul>
</div>
