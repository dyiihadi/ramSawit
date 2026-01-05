<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Delivery;
use App\Models\CashFlow;
use App\Models\GlobalSetting; // Import Model Ini
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function dashboard()
    {
        // 1. Ambil Settingan Saat Ini (Untuk ditampilkan di Form)
        $settings = GlobalSetting::first();

        // (Jika database kosong/belum di-seed, buat default dummy agar tidak error)
        if (!$settings) {
            $settings = GlobalSetting::create(['reference_price' => 2500, 'min_margin' => 200]);
        }

        // 2. Ringkasan Stok
        $totalMasuk = Transaction::where('status', 'paid')->sum('weight_netto');
        $totalKeluar = Delivery::where('status', 'completed')->sum('gross_weight_origin');
        $stokFisik = $totalMasuk - $totalKeluar;

        // 3. Keuangan
        $saldoKas = CashFlow::getLatestBalance();

        // 4. Anomali
        $anomaliSusut = Delivery::where('shrinkage_percent', '>', 2.0)->latest()->take(5)->get();

        // 5. TAMBAHAN BARU: Anomali Sortasi (Transaction)
        // Ambil transaksi yang potongannya mencurigakan (rendah) dan ada buktinya
        $suspiciousGrading = Transaction::where('is_grading_anomaly', true)
            ->with('supplier')
            ->latest()
            ->take(5)
            ->get();

        // 5. Laba Rugi Bulan Ini
        $bulanIni = now()->month;
        $income = CashFlow::whereMonth('date', $bulanIni)->where('type', 'in')->sum('amount');
        $expense = CashFlow::whereMonth('date', $bulanIni)->where('type', 'out')->sum('amount');
        $profit = $income - $expense;

        // Kirim variabel $settings ke View
        return view('owner.dashboard', compact(
            'settings',
            'stokFisik',
            'saldoKas',
            'anomaliSusut',
            'suspiciousGrading',
            'profit',
            'income',
            'expense'
        ));
    }

    /**
     * FITUR BARU: Update Parameter Bisnis (Harga Pabrik & Margin)
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'reference_price' => 'required|numeric|min:0',
            'min_margin' => 'required|numeric|min:0',
        ]);

        $settings = GlobalSetting::first();

        $settings->update([
            'reference_price' => $request->reference_price,
            'min_margin' => $request->min_margin,
        ]);

        return back()->with('success', 'Parameter Bisnis Berhasil Diupdate! Sistem akan membatasi harga beli Admin berdasarkan margin baru.');
    }
}
