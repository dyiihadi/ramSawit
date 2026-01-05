<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\DailyPrice;
use App\Models\CashFlow; // Untuk cek pembayaran
use Carbon\Carbon;

class SupplierController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // 1. Harga Hari Ini
        $todayPrice = DailyPrice::latest('date')->first();

        // 2. Statistik Bulan Ini
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $incomeThisMonth = Transaction::where('supplier_id', $user->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->where('status', 'paid')
            ->sum('total_price');

        // FITUR BARU: Total Berat Bulan Ini
        $weightThisMonth = Transaction::where('supplier_id', $user->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('weight_netto');

        // 3. Riwayat Transaksi (Pagination)
        $history = Transaction::where('supplier_id', $user->id)
            ->latest()
            ->paginate(10);

        // 4. FITUR BARU: Data Chart (Tren Suplai 7 Hari Terakhir)
        $chartData = [
            'labels' => [],
            'data' => []
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');

            $dailyWeight = Transaction::where('supplier_id', $user->id)
                ->whereDate('created_at', $date)
                ->sum('weight_netto');

            $chartData['labels'][] = Carbon::parse($date)->format('d M');
            $chartData['data'][] = $dailyWeight;
        }

        return view('portal.supplier.dashboard', compact(
            'todayPrice',
            'incomeThisMonth',
            'weightThisMonth',
            'history',
            'chartData'
        ));
    }
}
