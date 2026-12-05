<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $role = $request->query('role');
        $status = $request->query('status');

        $users = User::query()
            ->with('role')
            ->withCount('outlets')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('business_name', 'like', '%' . $search . '%')))
            ->when(is_string($role) && $role !== '', fn ($query) => $query->whereHas('role', fn ($q) => $q->where('slug', $role)))
            ->when($status === 'aktif', fn ($query) => $query->whereNull('deactivated_at'))
            ->when($status === 'nonaktif', fn ($query) => $query->whereNotNull('deactivated_at'))
            ->when($status === 'super-admin', fn ($query) => $query->where('is_super_admin', true))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::orderBy('id')->get(),
            'filters' => ['q' => $search, 'role' => $role, 'status' => $status],
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user->load('role')->loadCount('outlets'),
            'outlets' => $user->outlets()->latest()->get(),
            'roles' => Role::orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', Rule::exists('roles', 'id')],
            'is_super_admin' => ['boolean'],
            'active' => ['boolean'],
        ], [
            'role_id.required' => 'Pilih role.',
            'role_id.exists' => 'Role tidak ditemukan.',
        ]);

        $superAdmin = $request->boolean('is_super_admin');
        $active = $request->boolean('active');

        // Jangan sampai super admin mengunci dirinya sendiri.
        if ($user->is($request->user()) && (! $superAdmin || ! $active)) {
            throw ValidationException::withMessages(['active' => 'Anda tidak dapat menonaktifkan atau mencabut status super admin akun sendiri.']);
        }

        $wasActive = ! $user->isDeactivated();

        $user->forceFill([
            'role_id' => $data['role_id'],
            'is_super_admin' => $superAdmin,
            'deactivated_at' => $active ? null : ($user->deactivated_at ?? now()),
        ])->save();

        // Akun dinonaktifkan: sesi SSO di aplikasi Pabalu lain ikut dicabut.
        if ($wasActive && ! $active) {
            $user->revokeOAuthTokens();
        }

        return redirect()->route('admin.users.edit', $user)->with('status', 'Data akun ' . $user->name . ' disimpan.');
    }
}
