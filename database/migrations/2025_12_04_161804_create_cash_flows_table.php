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
        Schema::create('cash_flows', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type', ['in', 'out']); // Masuk (Modal) atau Keluar (Beli/Biaya)
            $table->decimal('amount', 15, 2);
            $table->string('description');

            // Saldo snapshot setelah transaksi ini (Running Balance)
            $table->decimal('balance_snapshot', 15, 2);

            $table->nullableMorphs('reference'); // Bisa link ke id transaksi atau id gaji
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_flows');
    }
};
