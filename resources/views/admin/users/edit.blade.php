@extends('layouts.app')

@section('title', $user->name)

@section('content')
    @include('admin._header', ['title' => $user->name, 'subtitle' => $user->email])

    @php($self = $user->is(auth()->user()))

    <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="grid content-start gap-6">
            {{-- Status & peran --}}
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="surface-card grid gap-5 p-6"
                  @unless ($user->isDeactivated()) data-confirm="Nonaktifkan akun {{ $user->name }}? Pengguna langsung dikeluarkan dan tidak bisa masuk sampai diaktifkan kembali." onsubmit="return this.active[1].checked || confirm(this.dataset.confirm)" @endunless>
                @csrf
                @method('PUT')

                <div class="flex items-center gap-3">
                    <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#i-shield"></use></svg></span>
                    <div>
                        <h2 class="font-display text-base font-bold">Status &amp; peran akun</h2>
                        <p class="text-xs text-ink-500">
                            Saat ini:
                            @if ($user->isDeactivated())
                                <span class="font-bold text-ink-500">Nonaktif sejak {{ $user->deactivated_at->translatedFormat('d M Y H:i') }}</span>
                            @else
                                <span class="font-bold text-emerald-600">Aktif</span>
                            @endif
                        </p>
                    </div>
                </div>

                @error('active')
                    <p class="rounded-xl bg-brand-50 px-4 py-3 text-sm font-semibold text-brand-700">{{ $message }}</p>
                @enderror

                <label class="flex items-start gap-3">
                    <input type="hidden" name="active" value="0">
                    <input type="checkbox" name="active" value="1" @checked(old('active', ! $user->isDeactivated())) @disabled($self) class="mt-0.5 size-4 rounded border-ink-300 accent-brand-600">
                    <span>
                        <span class="block text-sm font-semibold text-ink-800">Akun aktif</span>
                        <span class="block text-xs text-ink-500">Hilangkan centang untuk menonaktifkan. Akun nonaktif tidak bisa masuk ke pabalu.id maupun aplikasi Pabalu lain; sesinya langsung dicabut. Data dan outletnya tetap tersimpan dan bisa diaktifkan kembali.</span>
                    </span>
                </label>

                <label class="flex items-start gap-3">
                    <input type="hidden" name="is_super_admin" value="0">
                    <input type="checkbox" name="is_super_admin" value="1" @checked(old('is_super_admin', $user->isSuperAdmin())) @disabled($self) class="mt-0.5 size-4 rounded border-ink-300 accent-brand-600">
                    <span>
                        <span class="block text-sm font-semibold text-ink-800">Super admin</span>
                        <span class="block text-xs text-ink-500">Bisa membuka panel admin ini, dan ikut menjadi super admin di aplikasi Pabalu (mis. fnb.pabalu.id) saat masuk lewat Akun Pabalu.</span>
                    </span>
                </label>

                @if ($self)
                    <p class="text-xs text-ink-400">Ini akun Anda sendiri, jadi status aktif dan super admin tidak bisa diubah di sini.</p>
                @endif

                <p class="rounded-xl bg-ink-50 px-4 py-3 text-xs leading-relaxed text-ink-500">
                    Role karyawan di outlet (kasir, dapur, manajer, ...) diatur di aplikasi outletnya.
                    <a href="{{ route('admin.apps.index') }}" class="font-bold text-brand-600">Lihat Role &amp; Hak Akses</a>.
                </p>

                <div class="flex justify-end gap-3 border-t border-ink-100 pt-5">
                    <a href="{{ route('admin.users.index') }}" class="btn-outline rounded-xl px-5 py-2.5">Kembali</a>
                    @unless ($self)
                        <button type="submit" class="btn-primary rounded-xl px-5 py-2.5">Simpan</button>
                    @endunless
                </div>
            </form>

            {{-- Verifikasi email --}}
            <section class="surface-card grid gap-4 p-6">
                <div class="flex items-center gap-3">
                    <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#i-mail"></use></svg></span>
                    <div>
                        <h2 class="font-display text-base font-bold">Verifikasi email</h2>
                        <p class="text-xs text-ink-500">{{ $user->email }}</p>
                    </div>
                </div>

                @if ($user->hasVerifiedEmail())
                    <p class="flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                        <svg class="size-5 shrink-0 text-emerald-600" aria-hidden="true"><use href="#i-check-circle"></use></svg>
                        Sudah terverifikasi{{ $user->email_verified_at ? ' sejak ' . $user->email_verified_at->translatedFormat('d M Y H:i') : '' }}.
                    </p>
                @else
                    <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
                        <span class="font-bold">Belum terverifikasi.</span> Pemilik akun belum bisa masuk sampai emailnya diverifikasi.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <form method="POST" action="{{ route('admin.users.verification-send', $user) }}" data-loading="Mengirim email…">
                            @csrf
                            <button type="submit" class="btn-outline rounded-xl px-4 py-2.5 text-sm">Kirim ulang email verifikasi</button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.verify', $user) }}" data-loading="Menyimpan…"
                              data-confirm="Tandai email {{ $user->email }} sebagai terverifikasi? Lakukan ini hanya jika Anda yakin email tersebut milik pengguna ini." onsubmit="return confirm(this.dataset.confirm)">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-primary rounded-xl px-4 py-2.5 text-sm">Tandai terverifikasi</button>
                        </form>
                    </div>
                @endif
            </section>

            {{-- Kata sandi --}}
            <section class="surface-card grid gap-5 p-6">
                <div class="flex items-center gap-3">
                    <span class="acc-icon"><svg class="size-5" aria-hidden="true"><use href="#i-lock"></use></svg></span>
                    <div>
                        <h2 class="font-display text-base font-bold">Kata sandi</h2>
                        <p class="text-xs text-ink-500">
                            @if ($user->password)
                                Akun ini memakai kata sandi{{ $user->google_id ? ' dan login Google' : '' }}.
                            @else
                                Akun ini hanya masuk lewat Google, belum punya kata sandi.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-ink-50 px-4 py-3">
                    <p class="text-xs leading-relaxed text-ink-500">Cara yang disarankan: kirim link ke email pengguna, lalu pengguna membuat kata sandinya sendiri.</p>
                    <form method="POST" action="{{ route('admin.users.password-link', $user) }}" data-loading="Mengirim email…">
                        @csrf
                        <button type="submit" class="btn-outline shrink-0 rounded-xl bg-white px-4 py-2 text-sm">Kirim link atur ulang</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('admin.users.password', $user) }}" class="grid gap-4" data-loading="Menyimpan…">
                    @csrf
                    @method('PUT')

                    <p class="text-sm font-semibold text-ink-800">Atau ganti langsung</p>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="grid gap-1.5">
                            <span class="text-xs font-semibold text-ink-600">Kata sandi baru</span>
                            <input type="password" id="admin-password" name="password" autocomplete="new-password" required
                                   class="w-full rounded-xl border border-ink-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none @error('password') border-brand-500 @enderror">
                        </label>
                        <label class="grid gap-1.5">
                            <span class="text-xs font-semibold text-ink-600">Ulangi kata sandi baru</span>
                            <input type="password" id="admin-password-confirmation" name="password_confirmation" autocomplete="new-password" required
                                   class="w-full rounded-xl border border-ink-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                        </label>
                    </div>
                    @error('password')
                        <p class="text-xs font-semibold text-brand-600">{{ $message }}</p>
                    @enderror
                    @include('partials.password-checklist', ['for' => 'admin-password', 'confirm' => 'admin-password-confirmation'])
                    <p class="text-xs text-ink-400">@unless ($self)Pengguna akan dikeluarkan dari semua perangkat dan aplikasi Pabalu, lalu masuk lagi dengan kata sandi baru.@endunless</p>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary rounded-xl px-5 py-2.5">Ganti kata sandi</button>
                    </div>
                </form>
            </section>
        </div>

        <aside class="grid content-start gap-4">
            <div class="surface-card p-5 text-sm">
                <h2 class="font-display text-base font-bold">Profil</h2>
                <dl class="mt-3 grid gap-2 text-ink-500">
                    <div class="flex justify-between gap-3"><dt>Usaha</dt><dd class="text-right font-semibold text-ink-800">{{ $user->business_name ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>WhatsApp</dt><dd class="font-semibold text-ink-800">{{ $user->phone ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Login Google</dt><dd class="font-semibold text-ink-800">{{ $user->google_id ? 'Ya' : 'Tidak' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Email</dt><dd class="font-semibold text-ink-800">{{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum verifikasi' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Terdaftar</dt><dd class="font-semibold text-ink-800">{{ $user->created_at?->translatedFormat('d M Y') }}</dd></div>
                </dl>
            </div>

            <div class="surface-card p-5 text-sm">
                <h2 class="font-display text-base font-bold">Outlet ({{ $outlets->count() }})</h2>
                <ul class="mt-3 grid gap-2">
                    @forelse ($outlets as $outlet)
                        <li class="flex items-center justify-between gap-3">
                            <span class="truncate font-semibold text-ink-800">{{ $outlet->name }}</span>
                            <span class="shrink-0 text-xs text-ink-400">{{ $outlet->typeConfig()['label'] }}</span>
                        </li>
                    @empty
                        <li class="text-ink-400">Belum ada outlet.</li>
                    @endforelse
                </ul>
            </div>
        </aside>
    </div>
@endsection
