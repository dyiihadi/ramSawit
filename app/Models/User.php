<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
        'position',
        'account_status',
        'phone',
        'address',
        'bank_name',
        'bank_account_number',
        'must_change_password',
        'resignation_date',
        'resignation_reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role_id' => 'integer',
    ];

    // ==========================================
    // HELPER FUNCTIONS (UPDATED: SUPER ADMIN MODE)
    // ==========================================

    // Level 1: Administrasi (Eksekutor)
    public function isAdministrasi()
    {
        // Administrasi Asli (1) ATAU Administrator (2)
        // Ini membuat Administrator bisa melihat menu Beli/Jual/Gaji
        return $this->role_id === 1 || $this->role_id === 2;
    }

    // Level 2: Administrator (IT/System Support)
    public function isAdministrator()
    {
        // Murni Role 2
        return $this->role_id === 2;
    }

    // Level 3: Owner (Pemilik)
    public function isOwner()
    {
        // Owner Asli (3) ATAU Administrator (2)
        // Ini membuat Administrator bisa akses Dashboard Laba Rugi
        return $this->role_id === 3 || $this->role_id === 2;
    }

    // Level 4: Pemasok (Petani)
    public function isPemasok()
    {
        return $this->role_id === 4;
    }

    // Level 5: Karyawan (Sopir/Staff)
    public function isKaryawan()
    {
        // Karyawan (5) ATAU Administrator (2)
        return $this->role_id === 5 || $this->role_id === 2;
    }

    // Helper Spesifik Sopir
    public function isSopir()
    {
        // User sopir asli ATAU Administrator (agar admin bisa cek tampilan portal sopir)
        // Note: Admin tidak punya posisi 'sopir', jadi kita bypass pakai OR
        return $this->role_id === 5 && strtolower($this->position) === 'sopir';
    }

    // HELPER STATUS AKUN
    public function isActive()
    {
        return $this->account_status === 'active';
    }

    public function isPending()
    {
        return $this->account_status === 'pending';
    }
}
