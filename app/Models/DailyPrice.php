<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyPrice extends Model
{
    protected $guarded = ['id'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scope untuk mengambil harga hari ini
    public function scopeToday($query)
    {
        return $query->where('date', now()->format('Y-m-d'));
    }
}
