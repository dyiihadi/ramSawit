<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan tabel dibuat baru dari nol
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->date('date');

            // Relasi ke Sopir
            $table->foreignId('driver_id')->constrained('users');
            $table->string('factory_name'); // Nama Pabrik

            // --- 1. DATA TIMBANGAN ASAL (RAM KITA) ---
            $table->decimal('bruto_origin', 10, 2);      // Berat Kotor Truk + Sawit
            $table->decimal('tara_origin', 10, 2);       // Berat Truk Kosong
            $table->decimal('gross_weight_origin', 10, 2); // Bruto - Tara (Gross Murni)
            $table->decimal('uang_jalan', 15, 2);        // Sangu Sopir

            // --- 2. DATA TIMBANGAN TUJUAN (PABRIK) ---
            // Nullable karena diisi nanti saat sopir pulang
            $table->decimal('bruto_factory', 10, 2)->nullable();
            $table->decimal('tara_factory', 10, 2)->nullable();
            $table->decimal('gross_weight_factory', 10, 2)->nullable(); // Bruto - Tara Pabrik

            $table->decimal('potongan_factory', 10, 2)->nullable();     // Kg Potongan (Sampah)
            $table->decimal('netto_weight_factory', 10, 2)->nullable(); // Gross - Potongan (YANG DIBAYAR)

            $table->decimal('price_factory', 10, 2)->nullable();        // Harga Deal

            // --- 3. ANALISA SUSUT ---
            $table->decimal('shrinkage_percent', 5, 2)->nullable();
            $table->text('anomaly_note')->nullable();

            // --- 4. STATUS & KEUANGAN ---
            $table->enum('status', ['otw', 'completed'])->default('otw');

            // INI KOLOM YANG TADI ERROR (Sekarang kita taruh di sini saja)
            $table->boolean('is_salary_paid')->default(false);

            // Pembayaran Pabrik
            $table->enum('payment_method', ['credit', 'cash'])->default('credit');
            $table->enum('payment_status', ['paid', 'unpaid'])->default('unpaid');
            $table->date('paid_at')->nullable();
            $table->string('payment_proof')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
