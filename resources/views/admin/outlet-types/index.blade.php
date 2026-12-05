@extends('layouts.app')

@section('title', 'Jenis Outlet')

@section('content')
    @include('admin._header', [
        'title' => 'Jenis Outlet',
        'subtitle' => 'Jenis yang dinonaktifkan tidak bisa dipilih saat daftar atau tambah outlet. Outlet yang sudah ada tetap berjalan.',
    ])

    <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($types as $type)
            <article class="surface-card flex flex-col p-5 {{ $type['active'] ? '' : 'opacity-75' }}">
                <div class="flex items-start gap-3">
                    <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#{{ $type['icon'] }}"></use></svg></span>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-display text-base font-bold">{{ $type['label'] }}</h2>
                        <p class="text-xs font-semibold {{ $type['active'] ? 'text-emerald-600' : 'text-ink-400' }}">{{ $type['active'] ? 'Aktif' : 'Nonaktif' }}</p>
                    </div>
                </div>
                <p class="mt-3 text-sm text-ink-500">{{ $type['desc'] }}</p>
                <p class="mt-3 text-xs text-ink-400">
                    {{ $type['outlets'] }} outlet ·
                    {{ $type['app'] ? 'dibuka di ' . $type['app'] : 'aplikasi belum tersedia' }}
                </p>

                <form method="POST" action="{{ route('admin.outlet-types.update', $type['key']) }}" class="mt-auto pt-5">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="active" value="{{ $type['active'] ? 0 : 1 }}">
                    <button type="submit" class="{{ $type['active'] ? 'btn-outline' : 'btn-primary' }} w-full rounded-xl py-2.5"
                        @if ($type['active']) onclick="return confirm('Nonaktifkan jenis {{ addslashes($type['label']) }}?')" @endif>
                        {{ $type['active'] ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
            </article>
        @endforeach
    </div>
@endsection
