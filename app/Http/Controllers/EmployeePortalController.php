<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\CashFlow; // Jangan lupa import ini
use App\Models\User;     // Dan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeePortalController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        // 1. Riwayat Perjalanan (DO)
        $trips = Delivery::where('driver_id', $userId)
            ->latest()
            ->paginate(5); // Kita limit 5 biar tidak kepanjangan di HP

        // 2. Info Trip Belum Dibayar
        $pendingSalaryTrips = Delivery::where('driver_id', $userId)
            ->where('status', 'completed')
            ->where('is_salary_paid', false)
            ->count();

        // --- FITUR BARU: DATA GAJI ---

        // Ambil semua data gaji (CashFlow keluar yg link ke User ini)
        $salaryHistory = CashFlow::where('reference_type', User::class)
            ->where('reference_id', $userId)
            ->where('type', 'out')
            ->latest()
            ->get();

        // Hitung Total Gaji Bulan Ini
        $salaryThisMonth = $salaryHistory->filter(function ($item) {
            return \Carbon\Carbon::parse($item->date)->isCurrentMonth();
        })->sum('amount');

        return view('portal.employee.dashboard', compact(
            'trips',
            'pendingSalaryTrips',
            'salaryHistory',
            'salaryThisMonth'
        ));
    }
}
