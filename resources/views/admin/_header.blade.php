<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Super admin</p>
        <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $title }}</h1>
        @isset($subtitle)
            <p class="mt-1.5 text-sm text-ink-500">{{ $subtitle }}</p>
        @endisset
    </div>
    {{ $slot ?? '' }}
</div>
