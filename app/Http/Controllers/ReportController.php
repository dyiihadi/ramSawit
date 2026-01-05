<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Delivery;
use App\Models\User;
use App\Models\CashFlow;
use Illuminate\Http\Request;
use App\Models\TransactionLog;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * 1. Riwayat Lengkap Pembelian (Sawit Masuk) + SEARCH
     */
    public function inbound(Request $request)
    {
        $query = Transaction::with('supplier')->latest();

        // 1. Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // 2. Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // --- FITUR BARU: RINGKASAN STATISTIK ---
        $statsQuery = $query->clone();
        $totalBerat = $statsQuery->sum('weight_netto');
        $totalUang = $statsQuery->sum('total_price');
        $totalTransaksi = $statsQuery->count();

        // --- FITUR BARU: DATA CHART ---
        // Grouping data harian untuk grafik
        $chartData = [
            'labels' => [],
            'data' => []
        ];

        $dailyStats = $query->clone()
            ->reorder() // <--- PENTING: Hapus 'order by created_at' bawaan latest()
            ->selectRaw('DATE(created_at) as date, SUM(weight_netto) as total_berat')
            ->groupBy('date')
            ->orderBy('date', 'asc') // Urutkan grafik dari tanggal terlama ke terbaru
            ->get();

        foreach ($dailyStats as $stat) {
            $chartData['labels'][] = \Carbon\Carbon::parse($stat->date)->format('d M');
            $chartData['data'][] = $stat->total_berat;
        }

        // 3. Data Tabel (Pagination)
        // Kita biarkan query utama tetap pakai latest() untuk tabel
        $transactions = $query->paginate(20);

        return view('report.inbound', compact('transactions', 'totalBerat', 'totalUang', 'totalTransaksi', 'chartData'));
    }

    /**
     * 2. Riwayat Penjualan (Outbound) + SEARCH
     */
    public function outbound(Request $request)
    {
        $query = Delivery::with('driver')->latest();

        // 1. Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('factory_name', 'like', "%{$search}%")
                    ->orWhereHas('driver', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // 2. Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // --- FITUR BARU: RINGKASAN STATISTIK ---
        $statsQuery = $query->clone();

        $totalKirim = $statsQuery->sum('gross_weight_origin'); // Total yang kita kirim
        $totalTerima = $statsQuery->sum('netto_weight_factory'); // Total yang dibayar pabrik
        $totalTrip = $statsQuery->count();

        // Hitung Rata-rata Susut (Hanya untuk yang sudah selesai)
        $completedTrips = $statsQuery->where('status', 'completed')->get();
        $avgSusut = $completedTrips->count() > 0 ? $completedTrips->avg('shrinkage_percent') : 0;

        // --- FITUR BARU: DATA CHART ---
        // Grafik Perbandingan Kirim vs Terima
        $chartData = [
            'labels' => [],
            'kirim' => [],
            'terima' => []
        ];

        $dailyStats = $query->clone()
            ->reorder()
            ->selectRaw('date, SUM(gross_weight_origin) as total_kirim, SUM(netto_weight_factory) as total_terima')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        foreach ($dailyStats as $stat) {
            $chartData['labels'][] = \Carbon\Carbon::parse($stat->date)->format('d M');
            $chartData['kirim'][] = $stat->total_kirim;
            $chartData['terima'][] = $stat->total_terima;
        }

        // 3. Data Tabel (Pagination)
        $deliveries = $query->paginate(20);

        return view('report.outbound', compact('deliveries', 'totalKirim', 'totalTerima', 'totalTrip', 'avgSusut', 'chartData'));
    }

    /**
     * 3. Database User (Pencarian User)
     */
    public function users(Request $request)
    {
        // Ambil semua user termasuk yang dihapus
        $query = User::withTrashed();

        // 1. LOGIKA PENCARIAN
        if ($request->has('search') && $request->search != '') {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%");
            });
        }

        // 2. LOGIKA PENGURUTAN (SORTING)
        // Prioritas 0: User Aktif & Pending (Paling Atas)
        // Prioritas 1: User Blocked/Resign (Tengah)
        // Prioritas 2: User Terhapus/Arsip (Paling Bawah)
        $query->orderByRaw("
            CASE
                WHEN deleted_at IS NOT NULL THEN 2
                WHEN account_status = 'blocked' THEN 1
                ELSE 0
            END ASC
        ");

        // Prioritas kedua: Urutkan nama A-Z
        $query->orderBy('name', 'asc');

        $users = $query->paginate(20);

        return view('report.user_list', compact('users'));
    }

    /**
     * 4. Riwayat Gaji + SEARCH
     */
    public function salary(Request $request)
    {
        $query = CashFlow::where('category', 'salary')->with('reference')->latest('date');

        // 1. Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHasMorph('reference', [User::class], function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // 2. Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // --- FITUR BARU: RINGKASAN STATISTIK ---
        // Clone query agar tidak mengganggu pagination
        $statsQuery = $query->clone();

        $totalGaji = $statsQuery->sum('amount');
        $totalTransaksi = $statsQuery->count();
        $rataRataGaji = $totalTransaksi > 0 ? $totalGaji / $totalTransaksi : 0;

        // --- FITUR BARU: DATA CHART (Tren Gaji per Bulan/Hari) ---
        $chartData = [
            'labels' => [],
            'data' => []
        ];

        // Group by Date untuk grafik
        $dailyStats = $query->clone()
            ->reorder() // Hapus order by bawaan
            ->selectRaw('DATE(date) as tgl, SUM(amount) as total')
            ->groupBy('tgl')
            ->orderBy('tgl', 'asc')
            ->get();

        foreach ($dailyStats as $stat) {
            $chartData['labels'][] = \Carbon\Carbon::parse($stat->tgl)->format('d M');
            $chartData['data'][] = $stat->total;
        }

        // 3. Data Tabel
        $salaries = $query->paginate(20);

        return view('report.salary', compact('salaries', 'totalGaji', 'totalTransaksi', 'rataRataGaji', 'chartData'));
    }

    /**
     * 5. Pusat Riwayat Approval (Audit Log Akun & Edit)
     */
    public function approvalHistory(Request $request)
    {
        // 1. Tab Transaksi (Log Perubahan Data Timbangan)
        $processedRequests = \App\Models\TransactionLog::with(['transaction', 'user'])
            ->latest()
            ->paginate(15);

        // 2. Tab User (Log Akun)
        $approvedUsers = User::where('account_status', 'active')->orderBy('created_at', 'desc')->take(20)->get();
        $rejectedUsers = User::onlyTrashed()->orWhere('account_status', 'blocked')->orderBy('deleted_at', 'desc')->take(20)->get();

        // 3. Tab Audit Sortasi (Potongan Mencurigakan)
        $suspiciousGrading = Transaction::with('supplier')->where('is_grading_anomaly', true)->latest()->take(20)->get();

        // 4. [BARU] Tab Audit Biaya (Expense Logs)
        // Mengambil biaya yang DIHAPUS (Trashed) atau DIEDIT (Description updated)
        $expenseLogs = CashFlow::withTrashed()
            ->with('creator')
            ->where('category', 'operational')
            ->where(function ($q) {
                $q->whereNotNull('deleted_at') // Log Hapus
                    ->orWhere('description', 'LIKE', '%(Edited by%'); // Log Edit
            })
            ->latest('updated_at')
            ->take(30)
            ->get();

        return view('report.approval_history', compact(
            'processedRequests',
            'approvedUsers',
            'rejectedUsers',
            'suspiciousGrading',
            'expenseLogs' // <--- Kirim variabel baru ini
        ));
    }

    /**
     * 6. LOG AUDIT KEUANGAN (FORENSIK) - INI YANG KITA UPDATE
     */
    public function cashflow(Request $request)
    {
        $query = \App\Models\CashFlow::with('creator');

        // Filter User Biasa (Hanya lihat log sendiri)
        if (Auth::user()->role_id == 1) { // Admin Ops
            $query->where('created_by', Auth::id());
        }

        // Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // Filter Tipe
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter Pencarian
        if ($request->filled('search')) {
            $query->where('description', 'like', "%{$request->search}%");
        }

        // --- FITUR BARU: RINGKASAN & CHART ---

        // 1. Hitung Ringkasan
        $summaryQuery = $query->clone();
        $totalMasuk = $summaryQuery->where('type', 'in')->sum('amount');

        $summaryQuery = $query->clone(); // Reset query
        $totalKeluar = $summaryQuery->where('type', 'out')->sum('amount');

        $netCashflow = $totalMasuk - $totalKeluar;

        // 2. Data Chart (Harian)
        $chartData = [
            'labels' => [],
            'masuk' => [],
            'keluar' => []
        ];

        // Ambil data harian untuk grafik (Group by Date)
        $dailyStats = $query->clone()
            ->selectRaw('DATE(date) as date, type, SUM(amount) as total')
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get();

        // Mapping data ke format Chart
        $groupedStats = $dailyStats->groupBy('date');

        foreach ($groupedStats as $date => $items) {
            $chartData['labels'][] = \Carbon\Carbon::parse($date)->format('d M');
            $chartData['masuk'][] = $items->where('type', 'in')->sum('total');
            $chartData['keluar'][] = $items->where('type', 'out')->sum('total');
        }

        // 3. Data Tabel (Pagination)
        $logs = $query->latest('created_at')->paginate(20);

        return view('report.cashflow', compact('logs', 'totalMasuk', 'totalKeluar', 'netCashflow', 'chartData'));
    }
}
