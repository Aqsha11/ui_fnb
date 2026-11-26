@props([
    'eyebrow',
    'title',
    'text' => null,
    'light' => false,
    'center' => true,
])

<div class="reveal {{ $center ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    <span class="inline-flex items-center gap-3 {{ $light ? 'eyebrow-light' : 'eyebrow' }}">
        <span class="h-px w-6 bg-current opacity-40"></span>
        {{ $eyebrow }}
        <span class="h-px w-6 bg-current opacity-40"></span>
    </span>
    <h2 class="mt-4 heading-section text-balance {{ $light ? 'text-white' : '' }}">{{ $title }}</h2>
    @if ($text)
        <p class="mt-4 text-lead {{ $light ? 'text-ink-300' : '' }}">{{ $text }}</p>
    @endif
</div>
