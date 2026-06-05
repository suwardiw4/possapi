<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    // 1. Tampilkan daftar Role
    public function index()
    {
        $roles = Role::with('permissions')->get();
        return view('akses.role.index', compact('roles'));
    }

    // 2. Tampilkan halaman checklist Permission untuk Role tertentu
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();

        // Ambil daftar nama permission yang sudah dimiliki oleh role ini
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('akses.role.manage', compact('role', 'permissions', 'rolePermissions'));
    }

    // 3. Simpan perubahan checklist Permission ke dalam Role (Sync)
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        // Jika tidak ada checkbox yang dicentang, kirim array kosong []
        $permissions = $request->input('permissions', []);

        // Spatie otomatis menghapus permission lama dan mengganti dengan yang baru dicentang
        $role->syncPermissions($permissions);

        toast()->success('Hak akses Role berhasil diperbarui');
        return redirect()->route('administrator.role.index');
    }
}
