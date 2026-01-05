<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Delivery;
use App\Models\CashFlow;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalaryController extends Controller
{
    /**
     * HALAMAN UTAMA: DAFTAR KARYAWAN YANG AKAN DIGAJI
     */
    public function index(Request $request)
    {
        // 1. Ambil Daftar Karyawan Aktif (Untuk Tab "Kelola Karyawan")
        // Role: 1 (Admin Ops), 2 (IT), 5 (Karyawan/Sopir)
        $employees = User::whereIn('role_id', [1, 2, 5])
            ->where('account_status', 'active')
            ->orderByRaw("FIELD(role_id, 2, 1, 5)")
            ->orderBy('name')
            ->get();

        // 2. Query Riwayat Gaji (CashFlow kategori 'salary')
        $query = CashFlow::where('category', 'salary')->with('reference');

        // Filter Pencarian (Nama Karyawan)
        if ($request->filled('search')) {
            $search = $request->search;
            // Pencarian Polymorphic (Cari nama di tabel users)
            $query->whereHasMorph('reference', [User::class], function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // 3. Hitung Total Gaji (Sesuai Filter)
        $totalSalaryPaid = $query->clone()->sum('amount');

        // 4. Ambil Data History dengan Pagination
        $salaryHistory = $query->latest('date')->paginate(10);

        return view('salary.index', compact('employees', 'salaryHistory', 'totalSalaryPaid'));
    }

    /**
     * HALAMAN FORM INPUT GAJI
     * Menangani logika: Hitung Trip (Sopir) vs Gaji Manual (Admin/Staff)
     */
    public function create(Request $request)
    {
        $user_id = $request->query('user_id');
        if (!$user_id) return redirect()->route('salary.index');

        $user = User::findOrFail($user_id);

        // FITUR BARU: Ambil Data Gaji Terakhir
        $lastSalary = CashFlow::where('category', 'salary')
            ->where('reference_type', User::class)
            ->where('reference_id', $user->id)
            ->latest('date')
            ->first();

        // Cek Trip Belum Dibayar (Khusus Sopir)
        $unpaidTrips = collect();
        $problematicTrips = collect();

        if ($user->isSopir()) {
            $unpaidTrips = \App\Models\Delivery::where('driver_id', $user->id)
                ->where('status', 'completed')
                ->where('is_salary_paid', false)
                ->get();

            $problematicTrips = \App\Models\Delivery::where('driver_id', $user->id)
                ->where('status', 'otw')
                ->get();
        }

        return view('salary.create', compact('user', 'unpaidTrips', 'problematicTrips', 'lastSalary'));
    }

    /**
     * PROSES SIMPAN PEMBAYARAN & UPDATE CASHFLOW
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0', // Gaji Kotor
            'deduction' => 'nullable|numeric|min:0', // Potongan (Kasbon/Denda)
            'trip_ids' => 'nullable|array',
            'description' => 'nullable|string',
            'payment_proof' => 'required|image|max:2048' // Wajib bukti
        ]);

        // Hitung Gaji Bersih (Yang keluar dari Kas)
        $gajiKotor = $request->amount;
        $potongan = $request->deduction ?? 0;
        $gajiBersih = $gajiKotor - $potongan;

        if ($gajiBersih < 0) {
            return back()->withErrors("Potongan tidak boleh lebih besar dari Gaji!");
        }

        // 2. Cek Saldo Kas (Cukup bayar yg bersih saja)
        $saldo = CashFlow::getLatestBalance();
        if ($saldo < $gajiBersih) {
            return back()->withErrors("Saldo Kas Tidak Cukup! Sisa: Rp " . number_format($saldo));
        }

        // 3. Proses Upload Gambar
        $proofPath = $request->file('payment_proof')->store('salary_proofs', 'local'); // Simpan di local (Private)

        $user = User::findOrFail($request->user_id);
        $finalDescription = "";
        $prefix = "";

        // 4. Eksekusi Database (Transaction)
        DB::transaction(function () use ($request, $saldo, $user, $proofPath, $gajiBersih, $gajiKotor, $potongan, &$finalDescription, &$prefix) {

            // A. Tentukan Jenis Gaji
            // HANYA jika Sopir ASLI (Role 5 & Posisi Sopir) dan ada trip yang dipilih
            if ($user->isSopir() && $request->has('trip_ids') && count($request->trip_ids) > 0) {
                $countTrip = count($request->trip_ids);
                $prefix = "GAJI TRIP ({$countTrip} Trip)";

                // Update status trip jadi 'Sudah Dibayar'
                Delivery::whereIn('id', $request->trip_ids)->update(['is_salary_paid' => true]);
            } else {
                // Untuk Administrator, Admin Ops, Pemuat, atau Bonus Sopir
                $prefix = "GAJI / BONUS BULANAN";
            }

            // Gabungkan Deskripsi Lengkap
            $manualNote = $request->description ? " - " . $request->description : "";
            $potonganInfo = $potongan > 0 ? " [Pot: Rp " . number_format($potongan) . "]" : "";

            $finalDescription = $prefix . $manualNote . $potonganInfo;

            // B. Catat Pengeluaran Kas (CashFlow)
            CashFlow::create([
                'date' => now(),
                'type' => 'out',
                'amount' => $gajiBersih, // Catat Nominal Bersih yang keluar
                'description' => $finalDescription,
                'balance_snapshot' => $saldo - $gajiBersih, // Saldo berkurang
                'reference_type' => User::class,
                'reference_id' => $user->id,
                'created_by' => Auth::id(),
                'payment_proof' => $proofPath,
                'category' => 'salary' // Tagging kategori
            ]);

            // C. Kirim Notifikasi WA ke Penerima
            if ($user->phone) {
                $pesan = "💰 *INFO SLIP GAJI*\n\n" .
                    "Halo {$user->name},\n" .
                    "Pembayaran gaji telah ditransfer.\n\n" .
                    "Gaji Kotor: Rp " . number_format($gajiKotor) . "\n" .
                    "Potongan: -Rp " . number_format($potongan) . "\n" .
                    "--------------------------------\n" .
                    "*DITERIMA BERSIH: Rp " . number_format($gajiBersih) . "*\n\n" .
                    "Ket: {$finalDescription}\n" .
                    "Bukti transfer bisa dilihat di menu 'Gaji Saya'.";

                FonnteService::send($user->phone, $pesan);
            }
        });

        return redirect()->route('salary.index')
            ->with('success', "Gaji {$user->name} Berhasil Dibayar. Total Bersih: Rp " . number_format($gajiBersih));
    }
}
