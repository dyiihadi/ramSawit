<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReceivableController extends Controller
{
    /**
     * Daftar Piutang (Invoice Belum Lunas)
     */
    public function index()
    {
        // Ambil Delivery yang statusnya 'completed' TAPI payment_status 'unpaid'
        $invoices = Delivery::with('driver')
            ->where('status', 'completed')
            ->where('payment_status', 'unpaid')
            ->orderBy('date', 'asc') // Yang terlama di atas (agar segera ditagih)
            ->get();

        // Hitung Total Piutang Tertahan
        $totalPiutang = 0;
        foreach ($invoices as $inv) {
            $totalPiutang += ($inv->netto_weight_factory * $inv->price_factory);
        }

        return view('receivable.index', compact('invoices', 'totalPiutang'));
    }

    /**
     * Proses Pelunasan (Saat Transfer Pabrik Masuk)
     */
    public function store(Request $request, $id)
    {
        // 1. SECURITY CHECK (SATPAM)
        // Jika yang login adalah Administrasi (Role 1), TOLAK.
        if (Auth::user()->role_id == 1) {
            abort(403, 'AKSES DITOLAK: Pelunasan Pabrik hanya boleh dilakukan oleh Owner.');
        }

        $delivery = Delivery::findOrFail($id);

        $request->validate([
            'payment_proof' => 'required|image|max:2048',
        ]);

        $totalTagihan = $delivery->netto_weight_factory * $delivery->price_factory;
        $saldo = CashFlow::getLatestBalance();

        DB::transaction(function () use ($request, $delivery, $totalTagihan, $saldo) {

            // Simpan Bukti di Local (Private)
            $path = $request->file('payment_proof')->store('factory_payments');

            // Update Delivery jadi PAID
            $delivery->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'payment_proof' => $path
            ]);

            // Catat Uang Masuk
            CashFlow::create([
                'date' => now(),
                'type' => 'in',
                'amount' => $totalTagihan,
                'description' => 'Pelunasan Invoice DO #' . $delivery->id . ' - ' . $delivery->factory_name,
                'balance_snapshot' => $saldo + $totalTagihan,
                'reference_type' => Delivery::class,
                'reference_id' => $delivery->id,
                'created_by' => Auth::id(),
                'payment_proof' => $path
            ]);
        });

        return back()->with('success', 'Pembayaran Pabrik Diterima! Saldo Kas Bertambah.');
    }
}
