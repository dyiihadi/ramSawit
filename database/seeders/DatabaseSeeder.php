<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GlobalSetting;
use App\Models\DailyPrice;
use App\Models\Transaction;
use App\Models\Delivery;
use App\Models\CashFlow;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    protected $faker;

    // Modal Awal: 1 Miliar
    protected $currentBalance = 1000000000;

    protected $users = [];

    public function run(): void
    {
        $this->faker = Faker::create('id_ID');

        $this->command->info('Memulai Simulasi RAM Sawit (Final Version: Data Lengkap & Profit Sehat)...');

        $this->setupGlobalSettings();
        // FIX 1: USER LENGKAP DETAIL
        $this->setupCompleteUsers();

        // Catat Modal Awal
        CashFlow::create([
            'date' => Carbon::now()->subDays(31),
            'type' => 'in',
            'amount' => $this->currentBalance,
            'description' => 'Setor Modal Awal (H. Bambang)',
            'balance_snapshot' => $this->currentBalance,
            'created_by' => $this->users['owner']->id,
        ]);

        $this->simulateOperations();
    }

    private function setupCompleteUsers()
    {
        $password = Hash::make('password');

        // --- ROLE 1: ADMIN (Kepala Operasional) ---
        $this->users['admin'] = User::create([
            'name' => 'Mbak Sari Admin',
            'username' => 'admin',
            'email' => 'admin@ram.com',
            'password' => $password,
            'role_id' => 1,
            'position' => 'Kepala Admin',
            // FIX: TAMBAH DATA LENGKAP
            'phone' => '0812' . rand(10000000, 99999999),
            'address' => 'Jl. Lintas Sumatera No. 10',
            'bank_name' => $this->faker->randomElement(['BCA', 'Mandiri']),
            'bank_account_number' => $this->faker->bankAccountNumber(),
            'account_status' => 'active',
        ]);

        // --- ROLE 2: SUPER ADMIN (IT) ---
        $this->users['super'] = User::create([
            'name' => 'Mas Dewa IT',
            'username' => 'developer',
            'email' => 'dev@ram.com',
            'password' => $password,
            'role_id' => 2,
            'position' => 'System Administrator',
            'phone' => '0899' . rand(10000000, 99999999),
            'address' => 'Jakarta (Remote)',
            'account_status' => 'active',
        ]);

        // --- ROLE 3: OWNER ---
        $this->users['owner'] = User::create([
            'name' => 'H. Bambang Juragan',
            'username' => 'owner',
            'email' => 'owner@ram.com',
            'password' => $password,
            'role_id' => 3,
            'position' => 'Pemilik',
            'phone' => '0811' . rand(10000000, 99999999),
            'address' => 'Komp. Citra Grand City',
            'bank_name' => 'BCA',
            'bank_account_number' => '8010' . rand(100000, 999999),
            'account_status' => 'active',
        ]);

        // --- ROLE 4: SUPPLIERS ---
        $this->users['suppliers_agen'] = collect();
        $namaAgen = ['Ko Ayung', 'Bang Jago', 'CV. Sawit Makmur'];
        foreach ($namaAgen as $nama) {
            $this->users['suppliers_agen']->push(User::create([
                'name' => $nama,
                'username' => strtolower(str_replace(['.', ' '], '', $nama)),
                'email' => 'agen.' . $this->faker->unique()->numberBetween(1, 999) . '@gmail.com',
                'password' => $password,
                'role_id' => 4,
                'position' => 'Pengepul',
                // FIX: TAMBAH DATA LENGKAP
                'phone' => '0813' . rand(10000000, 99999999),
                'address' => 'Simpang ' . rand(1, 5) . ', ' . $this->faker->city(),
                'bank_name' => $this->faker->randomElement(['Mandiri', 'BCA']),
                'bank_account_number' => $this->faker->bankAccountNumber(),
                'account_status' => 'active',
            ]));
        }

        $this->users['suppliers_petani'] = collect();
        $namaPetani = ['Pak Yanto', 'Bu Darmi', 'Mang Ujang', 'Pak RT', 'Lek Slamet', 'Kang Dedi', 'Mbah Suro'];
        foreach ($namaPetani as $nama) {
            $this->users['suppliers_petani']->push(User::create([
                'name' => $nama,
                'username' => strtolower(str_replace(' ', '', $nama)),
                'email' => 'petani.' . $this->faker->unique()->numberBetween(1000, 9999) . '@gmail.com',
                'password' => $password,
                'role_id' => 4,
                'position' => 'Petani Mitra',
                // FIX: TAMBAH DATA LENGKAP
                'phone' => '0852' . rand(10000000, 99999999),
                'address' => 'Dusun ' . rand(1, 10) . ', Desa ' . $this->faker->lastName(),
                'bank_name' => $this->faker->randomElement(['BRI', 'BPD', 'BNI']),
                'bank_account_number' => $this->faker->bankAccountNumber(),
                'account_status' => 'active',
            ]));
        }

        // --- ROLE 5: KARYAWAN ---
        $this->users['kerani'] = User::create([
            'name' => 'Rini Kerani',
            'username' => 'rinikerani',
            'email' => 'rini@ram.com',
            'password' => $password,
            'role_id' => 5,
            'position' => 'Kerani',
            'phone' => '0857' . rand(10000000, 99999999),
            'address' => 'Mess Karyawan',
            'account_status' => 'active',
        ]);

        $this->users['drivers'] = collect();
        $driversData = ['Bang Toyib', 'Mas Didi', 'Pak Kumis'];
        foreach ($driversData as $name) {
            $this->users['drivers']->push(User::create([
                'name' => $name,
                'username' => strtolower(str_replace(' ', '', $name)),
                'email' => 'driver.' . $this->faker->unique()->numberBetween(100, 999) . '@ram.com',
                'password' => $password,
                'role_id' => 5,
                'position' => 'Sopir',
                // FIX: TAMBAH DATA LENGKAP
                'phone' => '0812' . rand(10000000, 99999999),
                'address' => 'Mess Belakang Blok ' . rand(1, 5),
                'account_status' => 'active',
            ]));
        }
    }

    private function simulateOperations()
    {
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $isToday = ($i === 0);

            $this->command->info("Simulasi: " . $date->format('Y-m-d'));

            $dailyTrxSequence = 1;

            // 1. AUTO TOPUP MODAL
            if ($this->currentBalance < 100000000) {
                $topup = 500000000;
                $this->currentBalance += $topup;
                CashFlow::create([
                    'date' => $date->copy()->setTime(8, 0),
                    'type' => 'in',
                    'amount' => $topup,
                    'description' => 'Suntik Tambahan Modal (Auto-Topup)',
                    'balance_snapshot' => $this->currentBalance,
                    'created_by' => $this->users['owner']->id,
                ]);
            }

            // 2. HARGA HARIAN
            $basePrice = 2450 + (sin($i) * 100);
            $dailyPrice = DailyPrice::create([
                'date' => $date,
                'buying_price' => floor($basePrice / 10) * 10,
                'is_published' => true,
                'created_by' => $this->users['admin']->id,
            ]);

            // 3. TRANSAKSI MASUK
            $todaysVolume = 0;
            $multiplier = $isToday ? 3 : 1;

            // Agen (Truk Besar)
            if (!$date->isSunday() || $isToday) {
                $agenCount = rand(1, 2) * $multiplier;
                for ($a = 0; $a < $agenCount; $a++) {
                    $agen = $this->users['suppliers_agen']->random();
                    $bruto = rand(7000, 9500);

                    $trx = $this->createTransaction($date, $agen, $bruto, rand(2800, 3000), $dailyPrice->buying_price, 0, $dailyTrxSequence++);

                    $todaysVolume += $trx->weight_netto;
                }
            }

            // Petani (Pickup)
            $petaniCount = rand(5, 10) * $multiplier;
            for ($p = 0; $p < $petaniCount; $p++) {
                $petani = $this->users['suppliers_petani']->random();
                $bruto = rand(500, 2500);

                $trx = $this->createTransaction($date, $petani, $bruto, rand(50, 1000), $dailyPrice->buying_price, 0, $dailyTrxSequence++);

                $todaysVolume += $trx->weight_netto;
            }

            // 4. PENGIRIMAN KE PABRIK (Delivery)
            if ($todaysVolume > 5000 || ($todaysVolume > 2000 && $date->isSaturday()) || ($isToday && $todaysVolume > 3000)) {

                $trips = floor($todaysVolume / 7000) ?: 1;

                for ($t = 0; $t < $trips; $t++) {
                    $driver = $this->users['drivers']->random();

                    // FIX 2: MARGIN DITINGKATKAN MENJADI 400 IDR/kg
                    $sellingPrice = $basePrice + 400;

                    $this->createDelivery($date, $driver, $sellingPrice);
                }
            }
        }
    }

    private function createTransaction($date, $supplier, $bruto, $tara, $price, $potongan, $sequence)
    {
        $netto = $bruto - $tara;
        $total = $netto * $price;

        $code = 'TRX-' . $date->format('ymd') . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);

        $trx = Transaction::create([
            'transaction_code' => $code,
            'supplier_id' => $supplier->id,
            'driver_name' => $supplier->name,
            'plate_number' => 'BG ' . rand(1000, 9999) . ' AA',
            'weight_gross' => $bruto,
            'weight_tara' => $tara,
            'weight_netto' => $netto,
            'potongan_percent' => $potongan,
            'price_per_kg' => $price,
            'total_price' => $total,
            'status' => 'paid',
            'is_locked' => true,
            'created_by' => $this->users['kerani']->id,
            'created_at' => $date->copy()->addHours(rand(8, 16)),
        ]);

        $this->currentBalance -= $total;
        CashFlow::create([
            'date' => $date,
            'type' => 'out',
            'amount' => $total,
            'description' => "Beli Sawit $code ({$supplier->name})",
            'balance_snapshot' => $this->currentBalance,
            'reference_type' => Transaction::class,
            'reference_id' => $trx->id,
            'created_by' => $this->users['kerani']->id,
        ]);

        return $trx;
    }

    private function createDelivery($date, $driver, $sellingPrice)
    {
        $bruto = rand(10000, 12000);
        $tara = rand(3500, 4000);
        $netto = $bruto - $tara;
        $uangJalan = 250000;

        $this->recordCashOut($uangJalan, "Uang Jalan DO - {$driver->name}", $date, $this->users['admin']->id);

        $susutPercent = (rand(1, 100) < 90) ? rand(5, 12) / 10 : rand(20, 30) / 10;
        $nettoFactory = $netto - ($netto * ($susutPercent / 100));
        $totalBayar = $nettoFactory * $sellingPrice;

        // Credit Only
        $daysToPay = rand(3, 7);
        $paymentDate = $date->copy()->addDays($daysToPay);
        $isPaidNow = $paymentDate->lte(Carbon::now());

        $delivery = Delivery::create([
            'date' => $date,
            'driver_id' => $driver->id,
            'factory_name' => $this->faker->randomElement(['PT. Wilmar', 'PT. DAP', 'PT. Lonsum']),
            'bruto_origin' => $bruto,
            'tara_origin' => $tara,
            'gross_weight_origin' => $netto,
            'uang_jalan' => $uangJalan,
            'bruto_factory' => $bruto * 0.99,
            'tara_factory' => $tara,
            'gross_weight_factory' => $nettoFactory,
            'potongan_factory' => rand(20, 50),
            'netto_weight_factory' => $nettoFactory,
            'price_factory' => $sellingPrice,
            'shrinkage_percent' => $susutPercent,
            'status' => 'completed',
            'is_salary_paid' => true,
            'payment_method' => 'credit',
            'payment_status' => $isPaidNow ? 'paid' : 'unpaid',
            'paid_at' => $isPaidNow ? $paymentDate : null,
            'created_at' => $date->copy()->addHours(14),
        ]);

        if ($isPaidNow) {
            $this->currentBalance += $totalBayar;
            CashFlow::create([
                'date' => $paymentDate,
                'type' => 'in',
                'amount' => $totalBayar,
                'description' => "Pelunasan DO #{$delivery->id} ({$delivery->factory_name})",
                'balance_snapshot' => $this->currentBalance,
                'created_by' => $this->users['admin']->id,
            ]);
        }
    }

    private function recordCashOut($amount, $desc, $date, $userId)
    {
        $this->currentBalance -= $amount;
        CashFlow::create([
            'date' => $date,
            'type' => 'out',
            'amount' => $amount,
            'description' => $desc,
            'balance_snapshot' => $this->currentBalance,
            'created_by' => $userId,
        ]);
    }

    private function setupGlobalSettings()
    {
        if (GlobalSetting::count() == 0) {
            GlobalSetting::create(['reference_price' => 2600, 'min_margin' => 150]);
        }
    }
}
