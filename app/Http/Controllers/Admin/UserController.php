<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PasswordPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $users = User::query()
            ->withCount('outlets')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('business_name', 'like', '%' . $search . '%')))
            ->when($status === 'aktif', fn ($query) => $query->whereNull('deactivated_at'))
            ->when($status === 'nonaktif', fn ($query) => $query->whereNotNull('deactivated_at'))
            ->when($status === 'super-admin', fn ($query) => $query->where('is_super_admin', true))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'filters' => ['q' => $search, 'status' => $status],
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'outlets' => $user->outlets()->latest()->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'is_super_admin' => ['boolean'],
            'active' => ['boolean'],
        ]);

        $superAdmin = $request->boolean('is_super_admin');
        $active = $request->boolean('active');

        // Jangan sampai super admin mengunci dirinya sendiri.
        if ($user->is($request->user()) && (! $superAdmin || ! $active)) {
            throw ValidationException::withMessages(['active' => 'Anda tidak dapat menonaktifkan atau mencabut status super admin akun sendiri.']);
        }

        $wasActive = ! $user->isDeactivated();

        $user->forceFill([
            'is_super_admin' => $superAdmin,
            'deactivated_at' => $active ? null : ($user->deactivated_at ?? now()),
        ])->save();

        // Akun dinonaktifkan: sesi SSO di aplikasi Pabalu lain ikut dicabut.
        if ($wasActive && ! $active) {
            $user->revokeOAuthTokens();
        }

        return redirect()->route('admin.users.edit', $user)->with('status', 'Data akun ' . $user->name . ' disimpan.');
    }

    /** Super admin mengganti kata sandi akun (mis. pemilik lupa & tidak bisa menerima email). */
    public function password(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', PasswordPolicy::rule()],
        ], PasswordPolicy::messages() + ['password.required' => 'Kata sandi baru wajib diisi.']);

        $user->forceFill([
            'password' => $request->input('password'),
            'remember_token' => Str::random(60),
        ])->save();

        // Akun orang lain: semua sesinya dikeluarkan agar masuk ulang dengan kata sandi baru.
        if (! $user->is($request->user())) {
            $user->revokeOAuthTokens();
            $this->endSessions($user);
        }

        return back()->with('status', 'Kata sandi ' . $user->name . ' diganti. Beri tahu pemilik akun kata sandi barunya.');
    }

    /** Kirim link atur ulang kata sandi ke email pemilik akun. */
    public function sendPasswordReset(User $user): RedirectResponse
    {
        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors(['password_link' => 'Link baru saja dikirim. Tunggu sebentar sebelum mengirim lagi.']);
        }

        return back()->with('status', 'Link atur ulang kata sandi dikirim ke ' . $user->email . '.');
    }

    /** Tandai email terverifikasi secara manual. */
    public function verifyEmail(User $user): RedirectResponse
    {
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        return back()->with('status', 'Email ' . $user->email . ' ditandai terverifikasi. Pemilik akun sudah bisa masuk.');
    }

    /** Kirim ulang email verifikasi ke pemilik akun. */
    public function sendVerification(User $user): RedirectResponse
    {
        if ($user->hasVerifiedEmail()) {
            return back()->with('status', 'Email ' . $user->email . ' sudah terverifikasi.');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'Email verifikasi dikirim ulang ke ' . $user->email . '.');
    }

    private function endSessions(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }
}
