<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique(); // Kode Unik Transaksi

            // Data Pemasok & Timbangan
            $table->foreignId('supplier_id')->constrained('users');
            $table->string('driver_name')->nullable();
            $table->string('plate_number')->nullable();

            $table->decimal('weight_gross', 10, 2); // Berat Kotor
            $table->decimal('weight_tara', 10, 2);  // Berat Kendaraan
            $table->decimal('weight_netto', 10, 2); // Berat Bersih Sawit
            $table->decimal('potongan_percent', 5, 2)->default(0); // Potongan %

            // Keuangan
            $table->decimal('price_per_kg', 10, 2); // Harga saat itu (Terkunci) [cite: 25]
            $table->decimal('total_price', 15, 2);  // Total yang harus dibayar

            // Status & Keamanan
            $table->enum('status', ['paid', 'void_request', 'voided'])->default('paid');
            $table->boolean('is_locked')->default(false); // TRUE jika butuh revisi admin
            $table->text('void_reason')->nullable(); // Alasan hapus/edit

            $table->foreignId('created_by')->constrained('users'); // Kasir/Admin yg input
            $table->timestamps();
            $table->softDeletes(); // Wajib Soft Deletes [cite: 74]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
