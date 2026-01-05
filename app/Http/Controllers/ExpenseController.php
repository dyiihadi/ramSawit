<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    /**
     * DAFTAR PENGELUARAN (List Biaya Ops)
     * Menampilkan semua biaya dengan fitur pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        // 1. Mulai Query (Hanya kategori operational)
        $query = CashFlow::where('category', 'operational')->latest();

        // 2. Filter Pencarian
        if ($request->filled('search')) {
            $query->where('description', 'like', "%{$request->search}%");
        }

        // 3. Filter Tanggal (Start & End)
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // 4. Hitung Total Sesuai Filter (Sebelum Paginasi)
        // Kita clone query agar tidak mengganggu proses pagination
        $totalExpense = $query->clone()->sum('amount');

        // 5. Ambil Data (Pagination)
        $expenses = $query->paginate(20);

        return view('expense.index', compact('expenses', 'totalExpense'));
    }

    /**
     * FORM INPUT PENGELUARAN BARU
     */
    public function create()
    {
        // Tampilkan 10 pengeluaran terakhir di sidebar sebagai referensi
        $recentExpenses = CashFlow::where('category', 'operational')
            ->latest()
            ->take(10)
            ->get();

        return view('expense.create', compact('recentExpenses'));
    }

    /**
     * PROSES SIMPAN PENGELUARAN BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1000',
        ]);

        $saldo = CashFlow::getLatestBalance();

        if ($saldo < $request->amount) {
            return back()->withErrors("Saldo Kas Tidak Cukup! Sisa: Rp " . number_format($saldo));
        }

        // Simpan ke CashFlow
        CashFlow::create([
            'date' => now(),
            'type' => 'out', // Uang Keluar
            'amount' => $request->amount,
            'description' => 'BIAYA OPS: ' . $request->description,
            'balance_snapshot' => $saldo - $request->amount, // Saldo Berkurang
            'created_by' => Auth::id(),
            'category' => 'operational', // Penting agar muncul di list index
        ]);

        return redirect()->route('expense.index')->with('success', 'Biaya Operasional berhasil dicatat.');
    }

    /**
     * FORM EDIT PENGELUARAN
     */
    public function edit($id)
    {
        $expense = CashFlow::findOrFail($id);
        return view('expense.edit', compact('expense'));
    }

    /**
     * PROSES UPDATE PENGELUARAN
     * Hanya update nominal dan deskripsi, tidak mengubah saldo historis (hanya record).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string',
        ]);

        $expense = CashFlow::findOrFail($id);

        // Update Data
        $expense->update([
            'amount' => $request->amount,
            'description' => $request->description . " (Edited by " . Auth::user()->name . ")",
        ]);

        return redirect()->route('expense.index')->with('success', 'Pengeluaran Berhasil Diupdate.');
    }

    /**
     * PROSES HAPUS PENGELUARAN (REFUND OTOMATIS)
     * Menghapus biaya berarti uang dikembalikan ke Kas.
     */
    public function destroy($id)
    {
        return DB::transaction(function () use ($id) {
            $expense = CashFlow::findOrFail($id);

            // 1. Buat Refund (Uang Masuk Kembali)
            // Karena biaya dihapus, berarti uangnya dianggap "tidak jadi keluar"
            $saldo = CashFlow::getLatestBalance();

            CashFlow::create([
                'date' => now(),
                'type' => 'in', // Uang Masuk (Refund)
                'amount' => $expense->amount,
                'description' => "BATAL BIAYA: " . $expense->description,
                'balance_snapshot' => $saldo + $expense->amount, // Saldo Bertambah Kembali
                'created_by' => Auth::id(),
                'category' => 'correction' // Kategori Koreksi
            ]);

            // 2. Hapus Data Asli (Soft Delete)
            $expense->delete();

            return redirect()->route('expense.index')->with('success', 'Biaya dihapus. Saldo kas telah dikembalikan (Refunded).');
        });
    }
}
