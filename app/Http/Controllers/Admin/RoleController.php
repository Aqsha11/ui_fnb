<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Support\OutletTypes;
use App\Support\Permissions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'roles' => Role::withCount(['users', 'grants'])->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.roles.form', $this->formData(new Role));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $role = Role::create($data);
        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('admin.roles.edit', $role)->with('status', 'Role "' . $role->name . '" dibuat.');
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.form', $this->formData($role->load('grants')));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $role->update($this->validated($request, $role));

        if (! $role->hasAllPermissions()) {
            $role->syncPermissions($request->input('permissions', []));
        }

        return redirect()->route('admin.roles.edit', $role)->with('status', 'Role "' . $role->name . '" disimpan.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return back()->withErrors(['role' => 'Role sistem tidak dapat dihapus.']);
        }
        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'Role "' . $role->name . '" masih dipakai ' . $role->users()->count() . ' akun. Pindahkan akun tsb. ke role lain terlebih dahulu.']);
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('status', 'Role "' . $role->name . '" dihapus.');
    }

    /** @return array<string, mixed> */
    private function formData(Role $role): array
    {
        $types = OutletTypes::all();
        $inactive = OutletTypes::inactiveKeys();

        return [
            'role' => $role,
            'types' => $types,
            'inactiveTypes' => $inactive,
            'permissions' => Permissions::all(),
            'groups' => Permissions::groups(),
            'granted' => collect($types)->keys()->mapWithKeys(fn (string $type) => [
                $type => $role->exists ? $role->permissionsFor($type) : [],
            ])->all(),
        ];
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?Role $role = null): array
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:50', Rule::unique('roles', 'slug')->ignore($role?->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['array'],
            'permissions.*' => ['array'],
            'permissions.*.*' => ['string', Rule::in(array_keys(Permissions::all()))],
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'slug.unique' => 'Kode role sudah dipakai.',
            'slug.required' => 'Kode role wajib diisi.',
        ], [
            'name' => 'nama role',
            'slug' => 'kode role',
            'description' => 'deskripsi',
        ]);

        $request->validate(['permissions' => [function (string $attribute, mixed $value, \Closure $fail) {
            foreach (array_keys((array) $value) as $type) {
                if (! array_key_exists($type, OutletTypes::all())) {
                    $fail('Jenis outlet tidak dikenal.');
                }
            }
        }]]);

        // Kode role sistem tidak boleh berubah (dipakai aplikasi lain).
        if ($role?->is_system) {
            $data['slug'] = $role->slug;
        }

        return collect($data)->only(['name', 'slug', 'description'])->all();
    }
}
