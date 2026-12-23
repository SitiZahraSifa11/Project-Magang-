<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->withCount('users')->orderBy('id')->get();
        $permissionGroups = Permission::orderBy('id')->get()->groupBy('group');

        return view('roles.index', compact('roles', 'permissionGroups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_role' => 'required|string|max:100|unique:roles,nama_role',
            'deskripsi' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'nama_role' => $validated['nama_role'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('roles.index')
            ->with('success', "Role {$role->nama_role} berhasil dibuat.");
    }

    public function edit(Role $role)
    {
        $role->load('permissions');
        $permissionGroups = Permission::orderBy('id')->get()->groupBy('group');
        $selectedPermissionIds = $role->permissions->pluck('id')->all();

        return view('roles.edit', compact('role', 'permissionGroups', 'selectedPermissionIds'));
    }

    public function update(Request $request, Role $role)
    {
        $isAdministrator = $role->nama_role === 'Administrator';

        $rules = [
            'deskripsi' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ];

        if (!$isAdministrator) {
            $rules['nama_role'] = 'required|string|max:100|unique:roles,nama_role,' . $role->id;
        }

        $validated = $request->validate($rules);

        $role->update([
            'nama_role' => $isAdministrator ? 'Administrator' : $validated['nama_role'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        if ($isAdministrator) {
            $role->permissions()->sync(Permission::pluck('id')->all());
        } else {
            $role->permissions()->sync($validated['permissions'] ?? []);
        }

        return redirect()->route('roles.index')
            ->with('success', "Role {$role->nama_role} berhasil diperbarui.");
    }

    public function destroy(Role $role)
    {
        if ($role->nama_role === 'Administrator') {
            return redirect()->route('roles.index')
                ->with('error', 'Role Administrator tidak dapat dihapus.');
        }

        if ($role->users()->exists()) {
            return redirect()->route('roles.index')
                ->with('error', "Role {$role->nama_role} masih digunakan oleh user dan tidak dapat dihapus.");
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', "Role {$role->nama_role} berhasil dihapus.");
    }
}
