@extends('layouts.app')

@section('title', 'Role & Hak Akses')

@section('content')
    @component('admin._header', ['title' => 'Role & Hak Akses', 'subtitle' => 'Hak akses setiap role diatur per jenis outlet dan dikirim ke aplikasi Pabalu lewat SSO.'])
        <a href="{{ route('admin.roles.create') }}" class="btn-primary shrink-0 rounded-xl px-5 py-3">Tambah role</a>
    @endcomponent

    <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($roles as $role)
            <article class="surface-card flex flex-col p-5">
                <div class="flex items-start gap-3">
                    <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#i-shield"></use></svg></span>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-display text-base font-bold">{{ $role->name }}</h2>
                        <p class="text-xs font-semibold text-ink-400">{{ $role->slug }}{{ $role->is_system ? ' · role sistem' : '' }}</p>
                    </div>
                </div>
                @if ($role->description)
                    <p class="mt-3 text-sm text-ink-500">{{ $role->description }}</p>
                @endif
                <p class="mt-3 text-xs text-ink-400">
                    {{ $role->users_count }} akun ·
                    {{ $role->hasAllPermissions() ? 'semua hak akses' : $role->grants_count . ' hak akses (semua jenis outlet)' }}
                </p>
                <div class="mt-auto flex gap-2 pt-5">
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn-outline flex-1 rounded-xl py-2">Atur hak akses</a>
                    @unless ($role->is_system)
                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Hapus role {{ addslashes($role->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl px-3 py-2 text-sm font-bold text-ink-400 transition hover:bg-brand-50 hover:text-brand-600">Hapus</button>
                        </form>
                    @endunless
                </div>
            </article>
        @endforeach
    </div>
@endsection
