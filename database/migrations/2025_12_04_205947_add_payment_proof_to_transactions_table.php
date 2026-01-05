<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Metode Pembayaran
            $table->enum('payment_method', ['cash', 'transfer'])->default('cash')->after('total_price');

            // Bukti Transfer (Path Gambar)
            $table->string('transfer_proof')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'transfer_proof']);
        });
    }
};
