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
        Schema::create('daily_prices', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique(); // Satu harga per hari
            $table->decimal('buying_price', 10, 2); // Harga Beli (Rp 2.250)

            // Status apakah sudah aktif/published ke petani
            $table->boolean('is_published')->default(true);

            $table->foreignId('created_by')->constrained('users'); // Siapa yang input
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_prices');
    }
};
