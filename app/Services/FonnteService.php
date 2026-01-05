<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public static function send($target, $message)
    {
        // ==========================================
        // MODE SIMULASI (AKTIFKAN SAAT DEV/TESTING)
        // ==========================================
        $simulationMode = true; // Ubah ke 'false' nanti saat sudah siap live production

        if ($simulationMode) {
            // Kita catat saja di Log, seolah-olah terkirim
            Log::info("e-WA SIMULATION to [{$target}]:\n{$message}");

            // Return respons palsu (Success) agar Controller tidak error
            return [
                'status' => true,
                'detail' => 'Pesan tercatat di Log (Mode Simulasi)'
            ];
        }

        // ==========================================
        // KODE ASLI (DI BAWAH INI TIDAK AKAN DIJALANKAN DI MODE SIMULASI)
        // ==========================================
        $token = env('FONNTE_TOKEN');

        if (empty($token)) {
            Log::warning('Fonnte Token belum diisi.');
            return false;
        }

        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Authorization' => $token,
                ])->post('https://api.fonnte.com/send', [
                    'target' => $target,
                    'message' => $message,
                ]);

            if ($response->failed()) {
                Log::error('Fonnte Error: ' . $response->body());
                return false;
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Fonnte Exception: ' . $e->getMessage());
            return false;
        }
    }
}
