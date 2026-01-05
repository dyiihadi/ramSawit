<?php

namespace App\Http\Controllers;

use App\Models\DailyPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DailyPriceController extends Controller
{
    /**
     * Alur 1: Update Harga Harian (Oleh Administrasi) [cite: 13]
     * Validasi Margin sudah dilakukan oleh Middleware 'check.margin' [cite: 71, 72]
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Dasar
        $request->validate([
            'buying_price' => 'required|numeric|min:1',
        ]);

        // 2. Simpan Harga
        // Kita gunakan updateOrCreate agar jika diinput 2x di hari yang sama, data lama ter-update
        DailyPrice::updateOrCreate(
            ['date' => now()->format('Y-m-d')], // Kunci pencarian: Hari ini
            [
                'buying_price' => $request->buying_price,
                'is_published' => true, // Otomatis publish ke portal [cite: 18]
                'created_by' => Auth::id()
            ]
        );

        return redirect()->back()->with('success', 'Harga berhasil dipublish! Margin aman.');
    }
}
