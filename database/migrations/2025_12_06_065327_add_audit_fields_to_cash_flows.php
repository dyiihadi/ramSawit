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
        Schema::table('cash_flows', function (Blueprint $table) {
            $table->string('ip_address')->nullable()->after('created_by');
            $table->string('user_agent')->nullable()->after('ip_address'); // Info Browser/HP
            $table->string('category')->default('general')->after('type'); // Pengelompokan (Gaji, Sawit, Ops)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_flows', function (Blueprint $table) {
            $table->dropColumn(['ip_address', 'user_agent', 'category']);
        });
    }
};
