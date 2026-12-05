@extends('layouts.app')

@section('title', $role->exists ? 'Role ' . $role->name : 'Tambah Role')

@php
    $field = 'block w-full rounded-xl border border-ink-200 bg-white px-3.5 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-4 focus:ring-brand-100';
    $locked = $role->hasAllPermissions();
    $oldPermissions = old('permissions');
@endphp

@section('content')
    @include('admin._header', [
        'title' => $role->exists ? 'Role ' . $role->name : 'Tambah role',
        'subtitle' => 'Centang hak akses untuk setiap jenis outlet. Tanda "—" berarti hak akses itu tidak berlaku untuk jenis tsb.',
    ])

    <form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="mt-8 grid gap-6">
        @csrf
        @if ($role->exists) @method('PUT') @endif

        <div class="surface-card grid gap-5 p-6 md:grid-cols-3">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold text-ink-800">Nama role</label>
                <input id="name" name="name" value="{{ old('name', $role->name) }}" required maxlength="100" class="{{ $field }}">
                @error('name') <p class="mt-1.5 text-xs font-medium text-brand-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="slug" class="mb-1.5 block text-sm font-semibold text-ink-800">Kode role</label>
                <input id="slug" name="slug" value="{{ old('slug', $role->slug) }}" maxlength="50" placeholder="otomatis dari nama" @disabled($role->is_system) class="{{ $field }} disabled:bg-ink-50 disabled:text-ink-400">
                @error('slug') <p class="mt-1.5 text-xs font-medium text-brand-600">{{ $message }}</p> @enderror
                <p class="mt-1.5 text-xs text-ink-400">Dipakai aplikasi lain untuk mengenali role.</p>
            </div>
            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-ink-800">Deskripsi</label>
                <input id="description" name="description" value="{{ old('description', $role->description) }}" maxlength="255" class="{{ $field }}">
                @error('description') <p class="mt-1.5 text-xs font-medium text-brand-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <section class="surface-card overflow-x-auto" aria-labelledby="matrix-heading">
            <div class="flex flex-col gap-1 border-b border-ink-100 p-5">
                <h2 id="matrix-heading" class="font-display text-lg font-bold">Hak akses per jenis outlet</h2>
                @if ($locked)
                    <p class="text-sm text-ink-500">Role sistem ini selalu memiliki semua hak akses dan tidak bisa dibatasi.</p>
                @endif
            </div>

            <table class="w-full min-w-[900px] text-sm">
                <thead class="text-xs font-bold text-ink-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left">Hak akses</th>
                        @foreach ($types as $key => $type)
                            <th scope="col" class="px-2 py-3 text-center align-bottom">
                                <span class="block">{{ $type['label'] }}</span>
                                @if (in_array($key, $inactiveTypes, true))
                                    <span class="mt-0.5 block text-[10px] font-semibold text-ink-400">(nonaktif)</span>
                                @endif
                                @unless ($locked)
                                    <button type="button" data-toggle-column="{{ $key }}" class="mt-1 text-[11px] font-bold text-brand-600 hover:text-brand-700">semua</button>
                                @endunless
                            </th>
                        @endforeach
                    </tr>
                </thead>
                @foreach ($groups as $groupKey => $groupLabel)
                    <tbody class="border-t border-ink-100">
                        <tr><th colspan="{{ count($types) + 1 }}" scope="colgroup" class="bg-ink-50/70 px-5 py-2 text-left text-[11px] font-extrabold uppercase tracking-[0.12em] text-ink-400">{{ $groupLabel }}</th></tr>
                        @foreach ($permissions as $permKey => $permission)
                            @continue($permission['group'] !== $groupKey)
                            <tr class="border-t border-ink-100/70">
                                <th scope="row" class="px-5 py-2.5 text-left font-semibold text-ink-800">
                                    {{ $permission['label'] }}
                                    <span class="block text-[11px] font-normal text-ink-400">{{ $permKey }}</span>
                                </th>
                                @foreach ($types as $typeKey => $type)
                                    <td class="px-2 py-2.5 text-center">
                                        @if (\App\Support\Permissions::appliesTo($permKey, $typeKey))
                                            @php $checked = is_array($oldPermissions) ? in_array($permKey, $oldPermissions[$typeKey] ?? [], true) : in_array($permKey, $granted[$typeKey], true); @endphp
                                            <input type="checkbox" name="permissions[{{ $typeKey }}][]" value="{{ $permKey }}" data-column="{{ $typeKey }}"
                                                aria-label="{{ $permission['label'] }} — {{ $type['label'] }}"
                                                @checked($locked || $checked) @disabled($locked)
                                                class="size-4 rounded border-ink-300 accent-brand-600">
                                        @else
                                            <span class="text-ink-300" aria-label="Tidak berlaku">—</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                @endforeach
            </table>
        </section>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.roles.index') }}" class="btn-outline rounded-xl px-5 py-2.5">Kembali</a>
            <button type="submit" class="btn-primary rounded-xl px-5 py-2.5">{{ $role->exists ? 'Simpan' : 'Buat role' }}</button>
        </div>
    </form>

    <script>
        document.querySelectorAll('[data-toggle-column]').forEach((button) => {
            button.addEventListener('click', () => {
                const boxes = [...document.querySelectorAll(`input[data-column="${button.dataset.toggleColumn}"]`)];
                const check = boxes.some((box) => ! box.checked);
                boxes.forEach((box) => { box.checked = check; });
            });
        });
    </script>
@endsection
