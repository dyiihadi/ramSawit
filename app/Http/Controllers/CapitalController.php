<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CapitalController extends Controller
{
    // Form Input Modal
    public function create()
    {
        // Ambil 5 riwayat penambahan modal terakhir
        // Pastikan di model CashFlow sudah ada relasi 'creator' ke User
        $recentCapitals = \App\Models\CashFlow::where('category', 'capital')
            ->with('creator') // Load relasi user yang input
            ->latest()
            ->take(5)
            ->get();

        return view('capital.create', compact('recentCapitals'));
    }

    // Simpan Modal Masuk
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'description' => 'required|string|max:255',
            // Wajib bukti (misal foto struk transfer dari Owner ke Admin)
            'proof' => 'required|image|max:2048'
        ]);

        $saldo = CashFlow::getLatestBalance();

        $proofPath = $request->file('proof')->store('capital_proofs'); // Simpan di local (private)

        CashFlow::create([
            'date' => now(),
            'type' => 'in', // UANG MASUK
            'amount' => $request->amount,
            'description' => "MODAL MASUK: " . $request->description,
            'balance_snapshot' => $saldo + $request->amount, // Saldo Bertambah
            'created_by' => Auth::id(),
            'payment_proof' => $proofPath,
            'category' => 'capital' // Kategori Modal
        ]);

        return redirect()->route('dashboard')->with('success', 'Saldo Kas Berhasil Ditambahkan!');
    }
}
