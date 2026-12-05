@extends('layouts.app')

@section('title', 'Role & Hak Akses')

@section('content')
    @include('admin._header', [
        'title' => 'Role & Hak Akses',
        'subtitle' => 'Setiap aplikasi Pabalu punya role dan hak akses sendiri. Pilih aplikasinya: Anda masuk ke panel super admin aplikasi tsb. dengan Akun Pabalu ini.',
    ])

    <div class="mt-8 grid gap-4 md:grid-cols-2">
        @foreach ($apps as $app)
            <article class="surface-card flex flex-col p-6">
                <div class="flex items-start gap-3">
                    <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#i-shield"></use></svg></span>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-display text-lg font-bold">{{ $app['name'] }}</h2>
                        <p class="text-xs font-semibold text-ink-400">{{ $app['host'] }}</p>
                    </div>
                </div>

                <p class="mt-4 text-xs font-bold uppercase tracking-[0.12em] text-ink-400">Jenis outlet</p>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    @forelse ($app['types'] as $type)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-ink-50 px-2.5 py-1 text-xs font-semibold {{ $type['active'] ? 'text-ink-700' : 'text-ink-400 line-through' }}">
                            <svg class="size-3.5" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg>
                            {{ $type['label'] }}
                        </span>
                    @empty
                        <span class="text-xs text-ink-400">Belum ada jenis outlet.</span>
                    @endforelse
                </div>

                <div class="mt-auto pt-6">
                    @if (filled($app['admin_path'] ?? null))
                        <a href="{{ route('admin.apps.open', $app['key']) }}" class="btn-primary w-full rounded-xl py-3">
                            Atur role &amp; hak akses di {{ $app['name'] }}
                            <svg class="size-4" aria-hidden="true"><use href="#i-arrow-up-right"></use></svg>
                        </a>
                    @else
                        <p class="rounded-xl bg-ink-50 py-3 text-center text-xs font-semibold text-ink-500">Panel admin aplikasi ini belum tersedia.</p>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    @if ($withoutApp->isNotEmpty())
        <section class="mt-10" aria-labelledby="soon-heading">
            <h2 id="soon-heading" class="font-display text-lg font-bold">Aplikasi segera hadir</h2>
            <p class="mt-1 text-sm text-ink-500">Role &amp; hak akses jenis outlet ini akan diatur di aplikasinya sendiri (mis. retail.pabalu.id) setelah aplikasinya tersedia.</p>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($withoutApp as $type)
                    <span class="inline-flex items-center gap-2 rounded-full border border-ink-200 bg-white px-3.5 py-1.5 text-sm font-semibold text-ink-600">
                        <svg class="size-4 text-ink-400" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg>
                        {{ $type['label'] }}
                    </span>
                @endforeach
            </div>
        </section>
    @endif
@endsection
