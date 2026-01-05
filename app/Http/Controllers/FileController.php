<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{
    /**
     * Mengakses file private dengan keamanan ketat.
     * Route: /private-file/{path}
     */
    public function show($path)
    {
        // 1. CEK LOGIN (Wajib)
        if (!Auth::check()) {
            abort(403, 'Akses Ditolak. Harap Login.');
        }

        $user = Auth::user();

        // 2. CEK HAK AKSES FOLDER (Proteksi Tambahan)
        // Pemasok (Role 4) dilarang melihat folder gaji
        if (str_starts_with($path, 'salary_proofs/') && $user->role_id === 4) {
            abort(403, 'Anda tidak berhak mengakses dokumen gaji.');
        }

        // 3. CEK KEBERADAAN FILE DI STORAGE LOCAL
        if (!Storage::disk('local')->exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // 4. SAJIKAN FILE (PERBAIKAN DI SINI)
        // Kita ambil path lengkap (Absolute Path) di server
        $fullPath = Storage::disk('local')->path($path);

        // Gunakan helper response()->file() agar browser menampilkan gambar (bukan download)
        return response()->file($fullPath);
    }
}
