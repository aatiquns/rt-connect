<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('administrasi.roles.index', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name'
        ]);

        Role::create(['name' => $request->name]);
        return redirect()->route('administrasi.roles.index')->with('success', 'Role berhasil dibuat.');
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'array'
        ]);

        // Sync permissions
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            $role->syncPermissions([]); // Revoke all if none checked
        }

        return redirect()->route('administrasi.roles.index')->with('success', 'Permission untuk role ' . $role->name . ' berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'ketua') {
            return redirect()->route('administrasi.roles.index')->with('error', 'Role ketua tidak dapat dihapus.');
        }

        $role->delete();
        return redirect()->route('administrasi.roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
