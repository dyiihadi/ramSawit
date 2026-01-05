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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Standar Laravel Breeze (WAJIB ADA)
            $table->string('name');
            $table->string('email')->unique(); // Breeze butuh ini untuk login/test
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

            // Kolom Tambahan RAM Sawit (Penting untuk Logic Lama)
            $table->string('username')->unique()->nullable(); // Backup jika login pakai username
            $table->integer('role_id')->default(5); // 1:Admin, 2:Super, 3:Owner, 4:Supplier, 5:Karyawan
            $table->string('phone')->nullable();
            $table->string('position')->nullable(); // 'sopir', 'kerani', dll
            $table->string('account_status')->default('active'); // active, inactive
            $table->text('address')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();

            // Kolom Resign (Tambahan agar file migrasi lain bisa dihapus)
            $table->date('resignation_date')->nullable();
            $table->string('resignation_reason')->nullable();
            $table->string('resignation_letter')->nullable();

            // Audit & Soft Delete
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
