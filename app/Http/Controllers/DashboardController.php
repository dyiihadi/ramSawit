<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Transaction;
use App\Models\Delivery;
use App\Models\CashFlow;
use App\Models\User;
use App\Models\DailyPrice;
use App\Models\GlobalSetting;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // 1. LOGIC REDIRECT ROLE
        // Arahkan user ke dashboard khusus mereka jika bukan Admin/Ops
        if ($user->role_id === 3) return redirect()->route('owner.dashboard');
        if ($user->isPemasok()) return redirect()->route('supplier.dashboard');
        if ($user->isKaryawan() && !$user->isAdministrator()) {
            if ($user->role_id === 5) return redirect()->route('driver.dashboard');
        }

        // 2. INITIAL DATA
        $today = now()->format('Y-m-d');
        $thisMonth = now()->month;
        $thisYear = now()->year;

        // 3. AMBIL SETTING GLOBAL (Untuk Info Harga Referensi Owner)
        $settings = GlobalSetting::first();

        // 4. DATA TRANSAKSI HARI INI
        $todaysTransactions = Transaction::with('supplier')
            ->whereDate('created_at', $today)
            ->latest()
            ->get();

        // 5. DATA STATISTIK HARIAN
        $daily = [
            'masuk_kg' => Transaction::whereDate('created_at', $today)->where('status', 'paid')->sum('weight_netto'),
            'keluar_kg' => Delivery::whereDate('date', $today)->sum('gross_weight_origin'),
            'uang_masuk' => CashFlow::whereDate('date', $today)->where('type', 'in')->sum('amount'),
            'uang_keluar' => CashFlow::whereDate('date', $today)->where('type', 'out')->sum('amount'),
        ];

        // 6. DATA PERFORMA BULANAN (UPDATED LOGIC)
        // Menghitung total income & expense secara global (type based) agar sama dengan Owner
        $incomeThisMonth = CashFlow::whereMonth('date', $thisMonth)
            ->whereYear('date', $thisYear)
            ->where('type', 'in')
            ->sum('amount');

        $expenseThisMonth = CashFlow::whereMonth('date', $thisMonth)
            ->whereYear('date', $thisYear)
            ->where('type', 'out') // Hitung SEMUA pengeluaran (termasuk yang tidak terkategori rutin)
            ->sum('amount');

        $monthly = [
            'masuk_kg' => Transaction::whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear)->where('status', 'paid')->sum('weight_netto'),
            'keluar_kg' => Delivery::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->sum('gross_weight_origin'),

            // Pendapatan Total
            'pendapatan' => $incomeThisMonth,

            // Rincian Pengeluaran (Hanya untuk display breakdown, tidak untuk rumus laba)
            'beli_sawit' => CashFlow::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->where('category', 'purchase')->sum('amount'),
            'operasional' => CashFlow::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->where('category', 'operational')->sum('amount'),
            'gaji' => CashFlow::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->where('category', 'salary')->sum('amount'),

            // Laba Bersih yang DISAMAKAN dengan Dashboard Owner (Net Cashflow)
            'laba_bersih' => $incomeThisMonth - $expenseThisMonth,
        ];

        // 7. CHART DATA (7 HARI TERAKHIR)
        $chartData = [
            'labels' => [],
            'masuk' => [],
            'keluar' => []
        ];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $chartData['labels'][] = $date->format('d/m');
            $chartData['masuk'][] = Transaction::whereDate('created_at', $dateStr)->where('status', 'paid')->sum('weight_netto');
            $chartData['keluar'][] = Delivery::whereDate('date', $dateStr)->sum('gross_weight_origin');
        }

        // 8. AKTIVITAS TERBARU (Gabungan Transaksi & Delivery)
        $recentTrx = Transaction::with('supplier')->latest()->take(5)->get()->map(function ($item) {
            $item->type = 'masuk';
            $item->berat_bersih = $item->weight_netto;
            return $item;
        });

        $recentDel = Delivery::with('driver')->latest()->take(5)->get()->map(function ($item) {
            $item->type = 'keluar';
            $item->berat_bersih = $item->gross_weight_origin;
            $item->tujuan = $item->factory_name;
            return $item;
        });

        $recentActivity = $recentTrx->merge($recentDel)->sortByDesc('created_at')->take(6);

        // 9. DATA SALDO & STOK (Untuk Admin)
        $stats = [];
        if ($user->isAdministrator() || $user->isAdministrasi()) {
            $masukTotal = Transaction::where('status', 'paid')->sum('weight_netto');
            $keluarTotal = Delivery::where('status', 'completed')->sum('gross_weight_origin');

            $stats = [
                'saldoKas' => CashFlow::getLatestBalance(),
                'stokFisik' => $masukTotal - $keluarTotal,
                'pendingUsers' => $user->isAdministrator() ? User::where('account_status', 'pending')->count() : 0,
            ];
        }

        return view('dashboard.index', compact(
            'daily',
            'monthly',
            'chartData',
            'recentActivity',
            'stats',
            'todaysTransactions',
            'settings'
        ));
    }
}
