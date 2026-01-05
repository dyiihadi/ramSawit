<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\GlobalSetting;
use Symfony\Component\HttpFoundation\Response;

class CheckMarginRisk
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ambil input harga beli dari form
        $inputHargaBeli = $request->input('buying_price');

        // Ambil settingan Owner
        $setting = GlobalSetting::first();

        // Rumus: (Harga Pabrik - Harga Input) harus >= Minimal Margin
        $estimasiMargin = $setting->reference_price - $inputHargaBeli;

        // Validasi [cite: 17, 19]
        if ($estimasiMargin < $setting->min_margin) {
            // Jika margin tipis, tolak!
            return back()->withErrors([
                'buying_price' => "Margin Tidak Masuk! Batas Beli Maksimal: Rp " .
                    number_format($setting->reference_price - $setting->min_margin) .
                    ". Hubungi Owner."
            ])->withInput();
        }

        return $next($request);
    }
}
