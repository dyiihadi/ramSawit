<?php

use App\Models\User;
use App\Models\DailyPrice;
use App\Models\CashFlow;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// --- 1. TEST HALAMAN BISA DIBUKA ---
test('halaman transaksi bisa dibuka oleh admin', function () {
    /** @var \Tests\TestCase $this */

    $user = User::factory()->create(['role_id' => 1]);

    DailyPrice::updateOrCreate(
        ['date' => now()->toDateString()],
        [
            'buying_price' => 2500,
            'created_by' => $user->id
        ]
    );

    $response = $this->actingAs($user)->get(route('buy.create'));
    $response->assertStatus(200);
});

// --- 2. TEST LOGIKA SIMPAN TRANSAKSI ---
test('admin bisa menyimpan transaksi pembelian sawit normal', function () {
    /** @var \Tests\TestCase $this */
    Storage::fake('public');

    // A. SETUP AWAL
    $admin = User::factory()->create(['role_id' => 1]);
    $supplier = User::factory()->create(['role_id' => 4, 'name' => 'Pak Tani']);

    DailyPrice::updateOrCreate(
        ['date' => now()->toDateString()],
        [
            'buying_price' => 2500,
            'created_by' => $admin->id
        ]
    );

    // Setup Modal Awal
    CashFlow::create([
        'date' => now(),
        'type' => 'in',
        'amount' => 10000000,
        'description' => 'Modal Awal Test',
        'balance_snapshot' => 10000000,
        'created_by' => $admin->id
    ]);

    // B. DATA INPUT FORM
    // Gross 1200 - Tara 200 = Netto Fisik 1000
    // Potongan 5% = 50kg. Netto Bayar = 950kg.
    $formData = [
        'supplier_id' => $supplier->id,
        'driver_name' => 'Budi Sopir',
        'plate_number' => 'BM 1234 XX',
        'weight_gross' => 1200,
        'weight_tara' => 200,
        'potongan_percent' => 5,
        'payment_method' => 'transfer',
        'transfer_proof' => UploadedFile::fake()->image('bukti_tf.jpg'),
    ];

    // C. EKSEKUSI
    $response = $this->actingAs($admin)
        ->post(route('buy.store'), $formData);

    // D. ASSERTIONS
    $response->assertRedirect();

    $this->assertDatabaseHas('transactions', [
        'supplier_id' => $supplier->id,
        'weight_netto' => 1000,
        'total_price' => 2375000,
        'status' => 'paid',
    ]);

    // PERBAIKAN DI SINI:
    $latestSaldo = CashFlow::getLatestBalance();
    expect((float) $latestSaldo)->toEqual(7625000);
});
