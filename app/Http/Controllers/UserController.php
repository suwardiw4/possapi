<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

// use Illuminate\Support\Facades\Password;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {

        $users = User::all();
        confirmDelete('Hapus User', 'Apakah anda yakin ingin menghapus data ini ?');
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $request->validate([
            'email' => [
                'required',
                Rule::unique('users', 'email')->ignore($id),
            ],
            'name' => 'required',
            'role' => 'required|exists:roles,name' // Validasi Spatie Role
        ], [
            'name.required' => 'Nama harus diisi',
            'email.unique'   => 'Email sudah ada',
            'email.required'     => 'Email harus diisi',
            'role.required'     => 'Peran/Role harus dipilih',
        ]);

        // 1. Ambil semua data inputan form
        $newRequest = $request->all();

        if (!$id) {
            $newRequest['password'] = Hash::make('12345678');
        }

        // =====================================================================
        // PERBAIKAN DI SINI:
        // Hapus key 'role' dari array $newRequest agar tidak dikirim ke tabel 'users'
        // =====================================================================
        unset($newRequest['role']);
        // =====================================================================

        // 2. Simpan atau Update ke database secara bersih
        $user = User::updateOrCreate(['id' => $id], $newRequest);

        // 3. Jalankan fungsi Spatie untuk menyinkronkan Role baru/lama
        $user->syncRoles($request->role);

        toast()->success('Data berhasil di simpan');

        return redirect()->route('administrator.users.index');
    }

    public function destroy(String $id)
    {
        $user = User::find($id);

        // 1. Validasi: Mencegah admin menghapus dirinya sendiri
        if (Auth::id() == $id) {
            toast()->error('Anda tidak dapat menghapus diri sendiri');
            return redirect()->route('administrator.users.index');
        }

        if ($user) {
            // =====================================================================
            // TAMBAHKAN INI:
            // Hapus semua keterikatan role Spatie yang dimiliki user ini terlebih dahulu
            // =====================================================================
            $user->syncRoles([]);
            // =====================================================================

            // 2. Hapus data user utama dari tabel users
            $user->delete();

            toast()->success('Data berhasil di Hapus');
        } else {
            toast()->error('Data user tidak ditemukan');
        }

        return redirect()->route('administrator.users.index');
    }


    public function gantiPassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password'     => 'required|min:8|confirmed',
            // 'password' => [Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ], [
            'old_password.required' => 'Password lama harus diisi',
            'password.required'     => 'Password baru harus diisi',
            'password.min'          => 'Password baru minimal 8 karakter',
            'password.confirmed'    => 'Password baru tidak sama dengan konfirmasi password',
        ]);

        $user = User::find(Auth::id());

        // check old password
        if (!Hash::check($request->old_password, $user->password)) {
            toast()->error('Password lama tidak sesuai');
            return redirect()->route('dashboard');
        }

        $user->update(['password' => Hash::make($request->password)]);

        toast()->success('Password berhasil di rubah');

        return redirect()->route('dashboard');
    }

    function resetPassword(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        $user = User::find($request->id);
        $user->update([
            'password' => Hash::make('12345678')
        ]);

        toast()->success('Password berhasil di reset');
        return redirect()->route('administrator.users.index');
    }
}
