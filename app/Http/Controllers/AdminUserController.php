<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        // 1. Mulai Query (Exclude diri sendiri)
        $query = User::where('id', '!=', Auth::id())
            ->withTrashed(); // Sertakan yang terhapus (Soft Delete)

        // 2. Filter Pencarian (Nama / Username / Email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 3. Logika Pengurutan (Sorting)
        // Prioritas: Aktif -> Blocked -> Arsip(Deleted)
        $users = $query->orderByRaw("
                CASE
                    WHEN deleted_at IS NOT NULL THEN 2
                    WHEN account_status = 'blocked' THEN 1
                    ELSE 0
                END ASC
            ")
            ->orderBy('name', 'asc') // Urutkan nama A-Z dalam setiap grup
            ->paginate(10); // <--- PERBAIKAN UTAMA: Ganti get() dengan paginate()

        return view('user_management.admin_index', compact('users'));
    }

    public function create()
    {
        return view('user_management.admin_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users', // Validasi email wajib
            'role_id' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make('123456'), // Password default
            'role_id' => $request->role_id,
            'position' => $request->position,
            'phone' => $request->phone,
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number, // Sesuaikan nama kolom DB
            'account_status' => 'active',
        ]);

        return redirect()->route('super.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        // Gunakan withTrashed() agar user yang terhapus pun bisa diedit jika perlu
        $user = User::withTrashed()->findOrFail($id);
        return view('user_management.admin_edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::withTrashed()->findOrFail($id);

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number, // Pastikan sesuai kolom DB
            'role_id' => $request->role_id,
            'position' => $request->position,
        ]);

        if ($request->filled('new_password')) {
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
        }

        return redirect()->route('super.users.index')->with('success', 'Data User diperbarui.');
    }

    // Method Hapus (Arsip)
    public function destroy($id)
    {
        User::destroy($id); // Ini melakukan Soft Delete
        return back()->with('success', 'User berhasil diarsipkan (Soft Delete).');
    }

    // FITUR: RESTORE (MENGEMBALIKAN USER)
    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();
        $user->update(['account_status' => 'active']);

        return back()->with('success', 'User berhasil dipulihkan (Restore) dan Aktif kembali.');
    }
}
