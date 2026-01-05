<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    /**
     * Daftar kolom yang boleh diisi (Mass Assignment)
     * Sudah mencakup fitur: Pembayaran, Bukti, dan Audit Sortasi.
     */
    protected $fillable = [
        'transaction_code',
        'supplier_id',
        'driver_name',
        'plate_number',

        // Data Timbangan
        'weight_gross',
        'weight_tara',
        'weight_netto',
        'potongan_percent',

        // Data Harga
        'price_per_kg',
        'total_price',

        // Status & Keamanan
        'status',
        'is_locked',
        'void_reason', // Alasan hapus/edit (Audit Sederhana)
        'created_by',

        // FITUR BARU: Pembayaran
        'payment_method',
        'transfer_proof',

        // FITUR BARU: Audit Sortasi
        'grading_proof',
        'grading_note',
        'is_grading_anomaly',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
        'is_grading_anomaly' => 'boolean',
        'date' => 'date',
    ];

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * INI YANG KEMARIN HILANG / BELUM ADA
     * Relasi ke Tabel Log Perubahan (Audit Trail)
     */
    public function logs()
    {
        // One Transaction has Many Logs
        // Urutkan dari yang paling baru (latest)
        return $this->hasMany(TransactionLog::class)->latest();
    }

    // ==========================================
    // SCOPES (Opsional / Helper Query)
    // ==========================================

    public function scopeValid($query)
    {
        return $query->where('status', 'paid');
    }
}
