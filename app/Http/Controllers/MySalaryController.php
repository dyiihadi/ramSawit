<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashFlow;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MySalaryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Query Dasar (Hanya Gaji Milik User Login)
        $query = CashFlow::where('category', 'salary')
            ->where('reference_type', User::class)
            ->where('reference_id', $user->id)
            ->latest('date');

        // 2. Filter Tahun (Default Tahun Ini)
        $year = $request->input('year', date('Y'));

        // 3. Statistik Tahunan (Untuk Kartu Atas)
        $totalTahunIni = CashFlow::where('category', 'salary')
            ->where('reference_type', User::class)
            ->where('reference_id', $user->id)
            ->whereYear('date', $year)
            ->sum('amount');

        $rataRataBulanan = $totalTahunIni / (date('n')); // Dibagi bulan berjalan

        // 4. Data Grafik (Pendapatan per Bulan di Tahun Terpilih)
        $monthlyStats = CashFlow::where('category', 'salary')
            ->where('reference_type', User::class)
            ->where('reference_id', $user->id)
            ->whereYear('date', $year)
            ->select(
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Format Data Chart (12 Bulan)
        $chartData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'data' => []
        ];

        for ($m = 1; $m <= 12; $m++) {
            $chartData['data'][] = $monthlyStats[$m] ?? 0;
        }

        // 5. Filter List Bawah (Bisa filter bulan spesifik)
        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }
        $query->whereYear('date', $year);

        $salaries = $query->paginate(12);

        return view('portal.my_salary', compact(
            'salaries',
            'totalTahunIni',
            'rataRataBulanan',
            'chartData',
            'year'
        ));
    }
}
