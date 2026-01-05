<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalSetting extends Model
{
    protected $fillable = ['reference_price', 'min_margin'];

    // Kita tidak butuh relationship di sini karena ini tabel setting tunggal
}
