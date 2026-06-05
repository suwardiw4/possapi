<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    // 1. Tampilkan Halaman Utama Permission
    public function index()
    {
        $permissions = Permission::with('roles')->get();
        $roles = Role::all(); // Diperlukan untuk mapping ke role nanti

        confirmDelete('Hapus Permission', 'Apakah anda yakin ingin menghapus hak akses ini ?');

        return view('akses.permission.index', compact('permissions', 'roles'));
    }

    // 2. Simpan atau Update Permission
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name,' . $request->id,
        ], [
            'name.required' => 'Nama permission wajib diisi',
            'name.unique' => 'Nama permission sudah terdaftar',
        ]);

        Permission::updateOrCreate(
            ['id' => $request->id],
            [
                'name' => strtolower($request->name), // Disarankan huruf kecil tanpa spasi (contoh: edit-sapi)
                'guard_name' => 'web'
            ]
        );

        toast()->success('Permission berhasil disimpan');
        return redirect()->route('administrator.permission.index');
    }

    // 3. Hapus Permission
    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);

        // Putus hubungan dengan semua role dulu sebelum dihapus
        $permission->syncRoles([]);
        $permission->delete();

        toast()->success('Permission berhasil dihapus');
        return redirect()->route('administrator.permission.index');
    }
}
