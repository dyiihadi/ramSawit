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
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->id();
            // Relasi ke Transaksi Utama
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');

            // Siapa yang mengubah?
            $table->foreignId('user_id')->constrained('users');

            // Jenis Aksi: 'update', 'delete', 'restore'
            $table->string('action');

            // Data Sebelum Berubah (Disimpan dalam format JSON agar fleksibel)
            $table->json('old_data')->nullable();

            // Data Sesudah Berubah
            $table->json('new_data')->nullable();

            // Alasan Perubahan
            $table->text('reason')->nullable();

            // Jejak Digital
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_logs');
    }
};
