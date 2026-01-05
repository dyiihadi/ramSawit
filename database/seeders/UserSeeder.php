<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123'); // Password default untuk semua

        // Level 1: Administrasi (Si Eksekutor) - Ops Manager/Kasir
        User::create([
            'name' => 'Budi Kasir',
            'username' => 'kasir',
            'password' => $password,
            'role_id' => 1,
        ]);

        // Level 2: Administrator (Si Penjaga Sistem/IT)
        User::create([
            'name' => 'Andi IT',
            'username' => 'admin_it',
            'password' => $password,
            'role_id' => 2,
        ]);

        // Level 3: Owner (Si Pemilik/Auditor)
        User::create([
            'name' => 'Pak Bos Owner',
            'username' => 'owner',
            'password' => $password,
            'role_id' => 3,
        ]);

        // Level 4: Pemasok (Contoh Petani)
        User::create([
            'name' => 'Pak Tani Sawit',
            'username' => 'petani01',
            'password' => $password,
            'role_id' => 4,
        ]);

        // Level 5: Karyawan (Contoh Sopir)
        User::create([
            'name' => 'Mang Ujang Sopir',
            'username' => 'sopir01',
            'password' => $password,
            'role_id' => 5,
        ]);
    }
}
