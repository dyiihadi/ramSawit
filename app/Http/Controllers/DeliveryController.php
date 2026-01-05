<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\User;
use App\Models\CashFlow;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        // 1. Mulai Query
        $query = Delivery::with('driver');

        // 2. Filter Pencarian (Pabrik / Sopir)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('factory_name', 'like', "%{$search}%")
                    ->orWhereHas('driver', function ($d) use ($search) {
                        $d->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // 3. Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // 4. LOGIKA PENGURUTAN (FIXED)
        // Prioritas: 'otw' (0) paling atas, sisanya (1) di bawah
        $query->orderByRaw("CASE WHEN status = 'otw' THEN 0 ELSE 1 END ASC")
            ->latest(); // Di dalam grup yang sama, urutkan tanggal terbaru

        // 4. Eksekusi dengan Pagination (Bukan get())
        // Mengambil 10 data per halaman
        $deliveries = $query->paginate(10);

        return view('delivery.index', compact('deliveries'));
    }

    public function create()
    {
        // Filter Sopir Aktif
        $drivers = User::where('role_id', 5)
            ->where('position', 'sopir')
            ->where('account_status', 'active')
            ->get();

        return view('delivery.create', compact('drivers'));
    }

    // 1. SIMPAN SURAT JALAN (BERANGKAT)
    public function store(Request $request)
    {
        $request->validate([
            'driver_id' => 'required|exists:users,id',
            'factory_name' => 'required|string',
            'bruto_origin' => 'required|numeric|min:0',
            'tara_origin' => 'required|numeric|min:0|lt:bruto_origin',
            'uang_jalan' => 'required|numeric|min:0',
        ]);

        $saldo = CashFlow::getLatestBalance();
        if ($saldo < $request->uang_jalan) {
            return back()->withErrors("Saldo Kas Tidak Cukup untuk Uang Jalan!");
        }

        // HITUNG GROSS KITA
        $grossOrigin = $request->bruto_origin - $request->tara_origin;

        $delivery = DB::transaction(function () use ($request, $saldo, $grossOrigin) {

            $delivery = Delivery::create([
                'date' => now(),
                'driver_id' => $request->driver_id,
                'factory_name' => $request->factory_name,

                // Data Timbangan Kita
                'bruto_origin' => $request->bruto_origin,
                'tara_origin' => $request->tara_origin,
                'gross_weight_origin' => $grossOrigin,

                'uang_jalan' => $request->uang_jalan,
                'status' => 'otw',
                'payment_method' => 'credit',
                'payment_status' => 'unpaid'
            ]);

            // Catat Uang Keluar (Sangu Sopir)
            if ($request->uang_jalan > 0) {
                CashFlow::create([
                    'date' => now(),
                    'type' => 'out',
                    'amount' => $request->uang_jalan,
                    'description' => 'Uang Jalan DO #' . $delivery->id . ' (' . $request->factory_name . ')',
                    'balance_snapshot' => $saldo - $request->uang_jalan,
                    'reference_type' => Delivery::class,
                    'reference_id' => $delivery->id,
                    'created_by' => Auth::id(),
                ]);
            }

            // Notif WA Sopir (Opsional jika FonnteService aktif)
            /*
            $sopir = User::find($request->driver_id);
            if ($sopir && $sopir->phone) {
                $pesan = "🚛 SURAT JALAN TERBIT\n\nTujuan: {$request->factory_name}\nGross Bawaan: " . number_format($grossOrigin) . " Kg\nUang Jalan: Rp " . number_format($request->uang_jalan);
                FonnteService::send($sopir->phone, $pesan);
            }
            */

            return $delivery;
        });

        return redirect()->route('delivery.print', $delivery->id);
    }

    public function printDO($id)
    {
        $delivery = Delivery::with('driver')->findOrFail($id);
        return view('delivery.print_do', compact('delivery'));
    }

    public function edit(Delivery $delivery)
    {
        if ($delivery->status == 'completed') {
            return back()->withErrors('Data ini sudah selesai diproses.');
        }
        return view('delivery.edit', compact('delivery'));
    }

    // 2. UPDATE DATA BALIKAN (SOPIR PULANG)
    public function update(Request $request, Delivery $delivery)
    {
        $request->validate([
            'bruto_factory' => 'required|numeric|min:0',
            'tara_factory' => 'required|numeric|min:0|lt:bruto_factory',
            'potongan_factory' => 'required|numeric|min:0',
            'price_factory' => 'required|numeric|min:0',
            'anomaly_note' => 'nullable|string',
        ]);

        // A. HITUNG GROSS PABRIK (Bruto - Tara)
        $grossFactory = $request->bruto_factory - $request->tara_factory;

        // B. HITUNG NETTO BERSIH (Gross - Potongan) -> Dasar Pembayaran
        $nettoFactory = $grossFactory - $request->potongan_factory;

        // C. HITUNG SUSUT FISIK (Gross Kita vs Gross Pabrik)
        $susutKg = $delivery->gross_weight_origin - $grossFactory;
        $persenSusut = 0;

        if ($delivery->gross_weight_origin > 0) {
            $persenSusut = ($susutKg / $delivery->gross_weight_origin) * 100;
        }

        if ($persenSusut > 2.0 && empty($request->anomaly_note)) {
            return back()->withErrors('SUSUT FISIK TINGGI (' . number_format($persenSusut, 2) . '%). Wajib isi Berita Acara!');
        }

        DB::transaction(function () use ($request, $delivery, $grossFactory, $nettoFactory, $persenSusut) {

            $delivery->update([
                'bruto_factory' => $request->bruto_factory,
                'tara_factory' => $request->tara_factory,
                'gross_weight_factory' => $grossFactory, // Simpan Gross Pabrik

                'potongan_factory' => $request->potongan_factory,
                'netto_weight_factory' => $nettoFactory, // Simpan Netto (Yg Dibayar)

                'price_factory' => $request->price_factory,
                'shrinkage_percent' => $persenSusut,
                'anomaly_note' => $request->anomaly_note,
                'status' => 'completed',

                // Otomatis Piutang
                'payment_method' => 'credit',
                'payment_status' => 'unpaid',
            ]);
        });

        return redirect()->route('delivery.index')->with('success', 'Data Pabrik Diupdate. Menunggu Pembayaran (Piutang).');
    }
}
