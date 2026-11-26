@php
    $whatsapp = config('public-pages.whatsapp');
@endphp

<div id="chatbot" data-whatsapp="{{ $whatsapp }}" class="fixed bottom-6 right-6 z-[70] flex flex-col items-end gap-3">
    <div
        id="chatbot-panel"
        data-chat-panel
        hidden
        role="dialog"
        aria-label="Pabalu Assistant"
        class="flex w-[min(22rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-2xl border border-ink-100 bg-white shadow-soft"
    >
        <div class="flex items-center gap-3 bg-brand-600 px-4 py-3 text-white">
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-white/15 font-display text-sm font-extrabold">P</span>
            <div class="min-w-0 flex-1">
                <p class="font-display text-sm font-bold">Pabalu Assistant</p>
                <p class="mt-0.5 flex items-center gap-1.5 text-[11px] text-white/80">
                    <span class="size-1.5 rounded-full bg-white"></span>
                    Online · siap membantu
                </p>
            </div>
            <button
                id="chatbot-close"
                type="button"
                aria-label="Tutup chat"
                class="grid size-8 shrink-0 place-items-center rounded-full text-white/80 transition hover:bg-white/15 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
            >
                <svg class="size-4" aria-hidden="true"><use href="#i-close"></use></svg>
            </button>
        </div>

        <div id="chatbot-messages" class="max-h-[22rem] min-h-[15rem] space-y-3 overflow-y-auto bg-ink-50/60 p-4 text-sm" aria-live="polite">
            <div class="flex items-start gap-2">
                <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand-600 text-[10px] font-extrabold text-white">P</span>
                <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-ink-700 shadow-sm">
                    Halo! Saya asisten Pabalu. Ada yang bisa saya bantu hari ini?
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 border-t border-ink-100 bg-white px-4 py-3">
            <button type="button" data-chat-quick="Paket & harga" class="rounded-full border border-ink-200 px-3 py-1.5 text-xs font-semibold text-ink-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-600">Paket &amp; harga</button>
            <button type="button" data-chat-quick="Cara daftar" class="rounded-full border border-ink-200 px-3 py-1.5 text-xs font-semibold text-ink-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-600">Cara daftar</button>
            <button type="button" data-chat-quick="Fitur kasir" class="rounded-full border border-ink-200 px-3 py-1.5 text-xs font-semibold text-ink-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-600">Fitur kasir</button>
            <button type="button" data-chat-quick="Bicara dengan tim" class="rounded-full border border-ink-200 px-3 py-1.5 text-xs font-semibold text-ink-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-600">Bicara dengan tim</button>
        </div>

        <form id="chatbot-form" class="flex items-center gap-2 border-t border-ink-100 bg-white p-3">
            <label for="chatbot-input" class="sr-only">Tulis pesan</label>
            <input
                id="chatbot-input"
                type="text"
                autocomplete="off"
                placeholder="Tulis pertanyaan Anda..."
                class="min-w-0 flex-1 rounded-full border border-ink-200 bg-ink-50/60 px-4 py-2.5 text-sm text-ink-800 placeholder:text-ink-400 focus:border-brand-400 focus:bg-white focus:outline-none"
            >
            <button
                type="submit"
                aria-label="Kirim pesan"
                class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-600 text-white transition hover:bg-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600"
            >
                <svg class="size-4" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
            </button>
        </form>

        <p class="bg-white px-4 pb-3 text-center text-[10px] text-ink-400">Balasan otomatis · Butuh bantuan langsung? Pilih “Bicara dengan tim”.</p>
    </div>

    <button
        id="chatbot-toggle"
        type="button"
        aria-expanded="false"
        aria-controls="chatbot-panel"
        aria-label="Buka chat Pabalu"
        class="relative grid size-14 place-items-center rounded-full bg-brand-600 text-white shadow-soft transition duration-200 hover:-translate-y-0.5 hover:bg-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600"
    >
        <svg id="chatbot-icon-open" class="size-6" aria-hidden="true"><use href="#i-chat"></use></svg>
        <svg id="chatbot-icon-close" class="hidden size-6" aria-hidden="true"><use href="#i-close"></use></svg>
        <span class="absolute -right-0.5 -top-0.5 size-3 rounded-full bg-accent-yellow ring-2 ring-white" aria-hidden="true"></span>
    </button>
</div>
