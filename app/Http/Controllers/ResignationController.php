<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResignationController extends Controller
{
    // Form Pengajuan (Tampilan tetap sama, hanya logika simpan yang berubah)
    public function create($id)
    {
        $employee = User::findOrFail($id);

        if (!$employee->isKaryawan() || !$employee->isActive()) {
            return back()->withErrors('User ini tidak valid untuk diproses resign.');
        }

        return view('user_management.resign_request', compact('employee'));
    }

    /**
     * EKSEKUSI RESIGN LANGSUNG (Direct Archive)
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|min:5',
            'date' => 'required|date',
        ]);

        $employee = User::findOrFail($id);
        $adminOps = Auth::user(); // Siapa yang mengeksekusi

        // 1. Catat "Siapa yang melakukan" ke dalam alasan (Audit Trail Sederhana)
        $auditReason = $request->reason . " [Diproses oleh: " . $adminOps->name . " pada " . now()->format('d M Y H:i') . "]";

        // 2. Update Data Terakhir sebelum dihapus
        $employee->update([
            'account_status' => 'blocked', // Non-aktifkan login
            'resignation_date' => $request->date,
            'resignation_reason' => $auditReason, // Simpan jejak audit di sini
        ]);

        // 3. ARSIPKAN DATA (Soft Delete) - Langsung hilang dari daftar aktif
        $employee->delete();

        // 4. Notifikasi WA ke Karyawan ybs (Sebagai pemberitahuan resmi)
        if ($employee->phone) {
            $pesan = "⚠️ *STATUS KEPEGAWAIAN*\n\n" .
                "Halo {$employee->name},\n" .
                "Akun Anda telah dinonaktifkan (Resign/Berhenti) oleh Admin.\n\n" .
                "Tgl Efektif: {$request->date}\n" .
                "Ket: {$request->reason}\n\n" .
                "Terima kasih atas kontribusi Anda.";

            FonnteService::send($employee->phone, $pesan);
        }

        // 5. (Opsional) Notifikasi ke Administrator IT (Hanya info, bukan request)
        // Agar IT tahu ada user yang dihapus hari ini.
        /*
        $adminIT = User::where('role_id', 2)->first();
        if ($adminIT && $adminIT->phone) {
            FonnteService::send($adminIT->phone, "ℹ️ INFO: User {$employee->name} telah diarsipkan oleh {$adminOps->name}.");
        }
        */

        return redirect()->route('salary.index')->with('success', "Karyawan {$employee->name} berhasil diarsipkan (Resign).");
    }
}
