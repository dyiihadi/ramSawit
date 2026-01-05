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
        Schema::table('transactions', function (Blueprint $table) {
            // Bukti Foto jika potongan rendah (Evidence)
            $table->string('grading_proof')->nullable()->after('transfer_proof');

            // Alasan kenapa kasih potongan rendah
            $table->text('grading_note')->nullable()->after('grading_proof');

            // Flag otomatis sistem: Apakah ini mencurigakan? (True jika potongan < rata-rata)
            $table->boolean('is_grading_anomaly')->default(false)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['grading_proof', 'grading_note', 'is_grading_anomaly']);
        });
    }
};
