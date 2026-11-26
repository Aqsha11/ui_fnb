@props(['items' => []])

<nav aria-label="Breadcrumb" class="container-pabalu pb-2 pt-8">
    <ol class="flex flex-wrap items-center gap-2 text-xs font-semibold text-ink-400">
        <li>
            <a href="{{ url('/') }}" class="transition hover:text-brand-600">Beranda</a>
        </li>
        @foreach ($items as $item)
            <li aria-hidden="true" class="text-ink-300">/</li>
            <li @if ($loop->last) aria-current="page" class="text-ink-700" @endif>
                @if (! $loop->last && ! empty($item['href']))
                    <a href="{{ $item['href'] }}" class="transition hover:text-brand-600">{{ $item['label'] }}</a>
                @else
                    {{ $item['label'] }}
                @endif
            </li>
        @endforeach
    </ol>
</nav>
