<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\DailyPrice;
use App\Models\CashFlow;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\FonnteService;
use Illuminate\Validation\Rule;
use App\Models\TransactionLog;

class TransactionController extends Controller
{

    public function index(Request $request)
    {
        $query = Transaction::with('supplier')->latest();

        // Filter Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter Tanggal
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $transactions = $query->paginate(10);

        return view('transaction.index', compact('transactions'));
    }
    // ... (Method create() dan store() BIARKAN SAMA, TIDAK BERUBAH) ...
    // Copy method create() dan store() dari kode sebelumnya ke sini.

    public function create()
    {
        $todayPrice = DailyPrice::today()->first();
        if (!$todayPrice) {
            return redirect()->route('dashboard')->with('error', 'HARGA HARI INI BELUM DI-SETTING!');
        }
        $suppliers = User::where('role_id', 4)->get();
        $currentBalance = \App\Models\CashFlow::latest()->value('balance_snapshot') ?? 0;
        return view('transaction.create', compact('todayPrice', 'suppliers', 'currentBalance'));
    }

    public function store(Request $request)
    {
        // ... (Isi method store SAMA PERSIS dengan sebelumnya, validasi, simpan, cashflow, wa) ...
        // Agar kode tidak kepanjangan di chat, silakan pakai method store yang sudah Anda miliki.
        // Intinya: Validasi -> DB Transaction -> Simpan TRX -> Simpan CashFlow -> Kirim WA.

        // (Jika butuh saya tulis ulang method store-nya, beritahu saya).

        // ... (Code Store Placeholder) ...
        $request->validate([
            'supplier_id' => 'required|exists:users,id',
            'weight_gross' => 'required|numeric|min:0',
            'weight_tara' => 'required|numeric|min:0|lt:weight_gross',
            'potongan_percent' => 'numeric|min:0|max:50',
            'payment_method' => 'required|in:cash,transfer',
            'transfer_proof' => 'required|image|max:2048',
            'grading_proof' => function ($attribute, $value, $fail) use ($request) {
                if ($request->potongan_percent < 3.0 && !$request->hasFile('grading_proof')) {
                    $fail('Untuk potongan di bawah 3% (Istimewa), Anda WAJIB upload foto bukti buah!');
                }
            },
            'grading_note' => Rule::requiredIf(fn() => $request->potongan_percent < 3.0),
        ]);

        $dailyPrice = DailyPrice::today()->first();
        $netto = $request->weight_gross - $request->weight_tara;
        $potonganKg = $netto * ($request->potongan_percent / 100);
        $nettoBersih = $netto - $potonganKg;
        $totalBayar = $nettoBersih * $dailyPrice->buying_price;

        $saldoTerakhir = CashFlow::getLatestBalance();
        if ($saldoTerakhir < $totalBayar) return back()->withErrors("SALDO TIDAK CUKUP.");

        return DB::transaction(function () use ($request, $dailyPrice, $netto, $totalBayar, $saldoTerakhir) {
            $proofPath = $request->file('transfer_proof')->store('proofs');
            $gradingPath = ($request->potongan_percent < 3.0 && $request->hasFile('grading_proof'))
                ? $request->file('grading_proof')->store('grading_evidence') : null;

            $trx = Transaction::create([
                'transaction_code' => 'TRX-' . time(),
                'supplier_id' => $request->supplier_id,
                'driver_name' => $request->driver_name,
                'plate_number' => $request->plate_number,
                'weight_gross' => $request->weight_gross,
                'weight_tara' => $request->weight_tara,
                'weight_netto' => $netto,
                'potongan_percent' => $request->potongan_percent ?? 0,
                'price_per_kg' => $dailyPrice->buying_price,
                'total_price' => $totalBayar,
                'status' => 'paid',
                'is_locked' => false,
                'created_by' => Auth::id(),
                'payment_method' => $request->payment_method,
                'transfer_proof' => $proofPath,
                'grading_proof' => $gradingPath,
                'grading_note' => $request->grading_note,
                'is_grading_anomaly' => ($request->potongan_percent < 3.0),
            ]);

            CashFlow::create([
                'date' => now(),
                'type' => 'out',
                'amount' => $totalBayar,
                'description' => 'Pembelian Sawit ' . $trx->transaction_code . ' (' . strtoupper($request->payment_method) . ')',
                'balance_snapshot' => $saldoTerakhir - $totalBayar,
                'reference_type' => Transaction::class,
                'reference_id' => $trx->id,
                'created_by' => Auth::id(),
            ]);

            return redirect()->route('transaction.print', $trx->id);
        });
    }

    // =========================================================
    // FITUR EDIT & DELETE LANGSUNG (CLEAN VERSION)
    // =========================================================

    /**
     * 1. FORM EDIT (Bisa diakses Administrasi)
     */
    public function edit($id)
    {
        $trx = Transaction::findOrFail($id);

        // Opsional: Batasi hanya bisa edit transaksi yang statusnya 'paid'
        // Jika sudah 'voided', tidak bisa diedit lagi
        if ($trx->status == 'voided') {
            return back()->withErrors('Transaksi yang sudah dihapus tidak bisa diedit.');
        }

        return view('transaction.edit', compact('trx'));
    }

    /**
     * 2. UPDATE DATA (Langsung ubah DB & CashFlow)
     */
    public function update(Request $request, $id)
    {
        $trx = Transaction::findOrFail($id);

        $request->validate([
            'weight_gross' => 'required|numeric',
            'weight_tara' => 'required|numeric',
            'edit_reason' => 'required|string|min:5',
        ]);

        return DB::transaction(function () use ($request, $trx) {

            // A. SIMPAN DATA LAMA (SNAPSHOT SEBELUM BERUBAH)
            // Kita ambil hanya field yang krusial untuk dicatat
            $oldData = [
                'weight_gross' => $trx->weight_gross,
                'weight_tara' => $trx->weight_tara,
                'weight_netto' => $trx->weight_netto,
                'total_price' => $trx->total_price,
                'status' => $trx->status
            ];

            // B. HITUNG DATA BARU
            $nettoBaru = $request->weight_gross - $request->weight_tara;
            $potonganKg = $nettoBaru * ($trx->potongan_percent / 100);
            $nettoBersihBaru = $nettoBaru - $potonganKg;
            $totalBayarBaru = $nettoBersihBaru * $trx->price_per_kg;

            // C. LAKUKAN UPDATE KE TRANSAKSI
            $trx->update([
                'weight_gross' => $request->weight_gross,
                'weight_tara' => $request->weight_tara,
                'weight_netto' => $nettoBersihBaru,
                'total_price' => $totalBayarBaru,
                'status' => 'paid', // Pastikan status aktif
                // 'void_reason' tidak perlu dipakai lagi karena sudah ada tabel logs
            ]);

            // D. SIMPAN LOG PERUBAHAN (AUDIT TRAIL)
            // Kita catat data baru untuk perbandingan
            $newData = [
                'weight_gross' => $request->weight_gross,
                'weight_tara' => $request->weight_tara,
                'weight_netto' => $nettoBersihBaru,
                'total_price' => $totalBayarBaru,
                'status' => 'paid'
            ];

            // Cek apakah ada perubahan nilai? Jika sama persis, jangan catat log.
            if ($oldData != $newData) {
                TransactionLog::create([
                    'transaction_id' => $trx->id,
                    'user_id' => Auth::id(),
                    'action' => 'UPDATE',
                    'old_data' => $oldData, // Simpan array lama (otomatis jadi JSON)
                    'new_data' => $newData, // Simpan array baru
                    'reason' => $request->edit_reason,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->header('User-Agent'),
                ]);
            }

            // E. UPDATE CASH FLOW (Sinkronisasi Uang)
            $cashFlow = CashFlow::where('reference_type', Transaction::class)
                ->where('reference_id', $trx->id)
                ->first();

            if ($cashFlow) {
                $cashFlow->update([
                    'amount' => $totalBayarBaru,
                    'description' => $cashFlow->description . ' [Edited]'
                ]);
            }

            return redirect()->route('dashboard')->with('success', 'Transaksi berhasil diedit & Perubahan tercatat di Log.');
        });
    }

    /**
     * 3. HAPUS DATA (Void & Refund)
     */
    public function destroy(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string']);

        return DB::transaction(function () use ($request, $id) {
            $trx = Transaction::findOrFail($id);

            // A. CATAT LOG SEBELUM HAPUS
            TransactionLog::create([
                'transaction_id' => $trx->id,
                'user_id' => Auth::id(),
                'action' => 'DELETE (SOFT)',
                'old_data' => $trx->toArray(), // Simpan semua data terakhir
                'new_data' => null, // Tidak ada data baru karena dihapus
                'reason' => $request->reason,
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
            ]);

            // B. REFUND CASH FLOW
            $saldo = CashFlow::getLatestBalance();
            CashFlow::create([
                'date' => now(),
                'type' => 'in',
                'amount' => $trx->total_price,
                'description' => "REFUND DELETE: {$trx->transaction_code}",
                'balance_snapshot' => $saldo + $trx->total_price,
                'reference_type' => Transaction::class,
                'reference_id' => $trx->id,
                'created_by' => Auth::id(),
                'category' => 'correction'
            ]);

            // C. UPDATE STATUS & DELETE
            $trx->update(['status' => 'voided']);
            $trx->delete();

            return redirect()->route('dashboard')->with('success', 'Transaksi Dihapus. Log tercatat & Saldo dikembalikan.');
        });
    }

    // Method Cetak
    public function printStruk($id)
    {
        $trx = Transaction::with('supplier')->findOrFail($id);
        $user = Auth::user();

        // Logika akses struk (Internal atau Pemilik)
        $isInternal = in_array($user->role_id, [1, 2, 3]);
        $isMyStruk  = ($user->role_id == 4 && $trx->supplier_id == $user->id);

        if (!$isInternal && !$isMyStruk) abort(403);

        return view('transaction.struk', compact('trx'));
    }

    public function history($id)
    {
        // Ambil transaksi (termasuk yang dihapus) beserta log-nya
        $trx = Transaction::withTrashed()->with(['logs.user', 'supplier'])->findOrFail($id);
        return view('transaction.history', compact('trx'));
    }
}
