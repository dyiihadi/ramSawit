<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    // Form Pendaftaran
    public function create()
    {
        return view('user_management.register');
    }

    // Proses Simpan Data (LANGSUNG AKTIF)
    public function store(Request $request)
    {
        $request->validate([
            'role_id' => 'required',
            'name' => 'required|string|max:255',
            // Jika email kosong, kita akan generate otomatis nanti
            'email' => 'nullable|email|unique:users,email',
            'position' => 'nullable|string',
            'phone' => 'required|numeric|unique:users,phone',
            'bank_name' => 'nullable|string',
            'account_number' => 'nullable|numeric',
        ]);

        // 1. Generate Username & Password Otomatis
        // Ambil nama depan, bersihkan simbol, tambah angka acak
        $baseName = Str::lower(explode(' ', trim($request->name))[0]);
        $cleanName = preg_replace('/[^a-z0-9]/', '', $baseName);
        $username = $cleanName . rand(100, 999);

        $email = $request->email ?? $username . '@ramsawit.local';

        $plainPassword = '123456'; // Password Default

        // 2. Simpan User Baru (LANGSUNG ACTIVE)
        $user = User::create([
            'name' => $request->name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'role_id' => $request->role_id,
            'position' => $request->role_id == 5 ? $request->position : null,
            'phone' => $request->phone,
            'address' => $request->address,
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->account_number,

            'account_status' => 'active', // <--- KUNCI: LANGSUNG AKTIF
            'must_change_password' => true,
        ]);

        // 3. Kirim WA ke User Baru (Info Login)
        if ($request->phone) {
            $roleName = $request->role_id == 4 ? 'Pemasok' : 'Karyawan';

            $pesan = "✅ REGISTRASI BERHASIL\n\n" .
                "Halo {$request->name}, akun {$roleName} Anda telah aktif.\n\n" .
                "Detail Login:\n" .
                "Username: *{$username}*\n" .
                "Password: *{$plainPassword}*\n\n" .
                "Silakan login ke portal dan segera ganti password Anda.";

            FonnteService::send($request->phone, $pesan);
        }

        // 4. Redirect dengan Pesan Sukses berisi Info Login (Backup jika WA gagal)
        $msg = "Registrasi Berhasil! Akun {$request->name} telah aktif. Detail login (Username & Password) sudah dikirim otomatis ke WhatsApp user.";

        return redirect()->route('dashboard')->with('success', $msg);
    }
}
