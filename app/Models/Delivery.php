<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     * Menggunakan $fillable agar aman (Mass Assignment Protection).
     */
    protected $fillable = [
        'date',
        'driver_id',
        'factory_name',

        // ASAL (RAM)
        'bruto_origin',
        'tara_origin',
        'gross_weight_origin', // Bruto - Tara
        'uang_jalan',

        // TUJUAN (PABRIK)
        'bruto_factory',
        'tara_factory',
        'gross_weight_factory', // Bruto - Tara
        'potongan_factory',     // Sampah/Air
        'netto_weight_factory', // Gross - Potongan (Dasar Bayar)
        'price_factory',

        // ANALISA & STATUS
        'shrinkage_percent',
        'anomaly_note',
        'status',
        'is_salary_paid',

        // KEUANGAN
        'payment_method',
        'payment_status',
        'paid_at',
        'payment_proof',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'date' => 'date',
        'paid_at' => 'date',
        'is_salary_paid' => 'boolean',
    ];

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    /**
     * Relasi ke User (Sopir)
     * Menggunakan withTrashed() agar jika akun sopir dihapus, data sejarah tetap ada namanya.
     */
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id')->withTrashed();
    }

    // ==========================================
    // ACCESSORS (Kalkulasi Otomatis)
    // ==========================================

    /**
     * 1. Hitung Persentase Susut secara Dinamis
     * Diakses via: $delivery->shrinkage
     */
    public function getShrinkageAttribute()
    {
        // Jika data pabrik belum diinput, return 0
        if (!$this->netto_weight_origin || !$this->netto_weight_factory) {
            return 0;
        }

        if ($this->netto_weight_origin > 0) {
            $diff = $this->netto_weight_origin - $this->netto_weight_factory;
            return ($diff / $this->netto_weight_origin) * 100;
        }

        return 0;
    }

    /**
     * 2. Hitung Total Tagihan (Invoice Value)
     * Diakses via: $delivery->total_value
     * Rumus: Berat Pabrik x Harga Pabrik
     */
    public function getTotalValueAttribute()
    {
        return $this->netto_weight_factory * $this->price_factory;
    }

    // ==========================================
    // HELPER FUNCTIONS
    // ==========================================

    /**
     * Cek apakah susut melebihi batas wajar (2%)
     * Digunakan untuk memberi warna merah di laporan Owner.
     */
    public function isAnomaly()
    {
        return $this->shrinkage > 2.0;
    }
}
