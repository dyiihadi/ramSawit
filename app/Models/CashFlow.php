<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashFlow extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'date',
        'type',
        'amount',
        'description',
        'balance_snapshot',
        'reference_type',
        'reference_id',
        'created_by',
        'payment_proof',
        // Kolom Audit (Pastikan migration audit sudah dijalankan)
        'category',
        'ip_address',
        'user_agent'
    ];

    // --- MAGIC METHOD: OTOMATIS ISI IP & USER AGENT SAAT CREATE ---
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->ip_address = request()->ip();
            $model->user_agent = request()->header('User-Agent');
        });
    }

    // --- RELATIONSHIPS ---

    public function reference()
    {
        return $this->morphTo();
    }

    // INI YANG HILANG SEBELUMNYA (Penyebab Error)
    // Menghubungkan CashFlow ke User pembuatnya (created_by)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // --- HELPER ---

    public static function getLatestBalance()
    {
        return self::latest('id')->value('balance_snapshot') ?? 0;
    }
}
