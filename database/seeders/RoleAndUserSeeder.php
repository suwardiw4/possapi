<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role; // <-- PASTIKAN BARIS INI ADA DAN BENAR

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Role (jika belum ada)
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // 2. Buat Akun Admin Pertama
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'], // Cek apakah email sudah terdaftar
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'), // Password untuk login
            ]
        );

        // 3. Pasangkan Role Admin ke User tersebut
        $admin->assignRole($adminRole);
    }
}
