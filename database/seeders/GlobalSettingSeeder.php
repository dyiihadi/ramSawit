<?php

namespace Database\Seeders;

use App\Models\GlobalSetting;
use App\Models\CashFlow;
use Illuminate\Database\Seeder;

class GlobalSettingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Setting Parameter Owner
        GlobalSetting::create([
            'reference_price' => 2500, // Harga Pabrik
            'min_margin' => 200,       // Wajib Untung 200
        ]);

        // 2. Suntik Modal Awal (PENTING!)
        // Sesuai 'Validasi Kas'[cite: 30], Administrasi tidak bisa transaksi jika kas 0.
        // Kita beri modal awal Rp 100 Juta.
        CashFlow::create([
            'date' => now(),
            'type' => 'in',
            'amount' => 100000000,
            'description' => 'Suntikan Modal Awal Owner',
            'balance_snapshot' => 100000000,
            'created_by' => 3, // Owner yang input
        ]);
    }
}
