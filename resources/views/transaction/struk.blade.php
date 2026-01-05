<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk #{{ $trx->transaction_code }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=VT323&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Space Grotesk', monospace;
            /* Font modern tapi teknis */
            background-color: #f3f4f6;
            /* Abu-abu muda di layar */
        }

        .receipt-container {
            width: 100%;
            max-width: 80mm;
            /* Standar lebar kertas thermal 80mm */
            margin: 20px auto;
            background: white;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Tampilan khusus saat Print */
        @media print {
            @page {
                margin: 0;
                size: auto;
            }

            body {
                background-color: white;
            }

            .receipt-container {
                width: 100%;
                max-width: 100%;
                box-shadow: none;
                margin: 0;
                padding: 10px;
                border: none;
            }

            .no-print {
                display: none !important;
            }

            .print-break {
                page-break-after: always;
            }
        }

        /* Garis Putus-putus ala Struk */
        .dashed-line {
            border-top: 2px dashed #d1d5db;
            margin: 12px 0;
        }
    </style>
</head>

<body>

    <div class="receipt-container">

        <div class="mb-4 text-center">
            <h1 class="text-2xl font-bold tracking-tight uppercase">RAM SAWIT JAYA</h1>
            <p class="text-xs text-gray-500">Jl. Lintas Sumatera Km. 45, Riau</p>
            <p class="text-xs text-gray-500">WA: 0812-3456-7890</p>
        </div>

        <div class="dashed-line"></div>

        <div class="flex justify-between mb-1 text-xs">
            <span class="text-gray-500">Tanggal:</span>
            <span class="font-bold">{{ $trx->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="flex justify-between mb-1 text-xs">
            <span class="text-gray-500">No. Tiket:</span>
            <span class="font-mono font-bold">{{ $trx->transaction_code }}</span>
        </div>
        <div class="flex justify-between mb-1 text-xs">
            <span class="text-gray-500">Petani:</span>
            <span class="font-bold uppercase truncate max-w-[150px]">{{ $trx->supplier->name }}</span>
        </div>
        <div class="flex justify-between mb-3 text-xs">
            <span class="text-gray-500">Kasir:</span>
            <span class="font-bold uppercase">{{ Auth::user()->name }}</span>
        </div>

        <div class="dashed-line"></div>

        <div class="space-y-1 text-sm">
            <div class="flex justify-between">
                <span>Bruto</span>
                <span class="font-mono">{{ number_format($trx->weight_gross) }} Kg</span>
            </div>
            <div class="flex justify-between">
                <span>Tara (Kendaraan)</span>
                <span class="font-mono">- {{ number_format($trx->weight_tara) }} Kg</span>
            </div>

            <div class="flex justify-between pt-1 font-bold text-gray-800">
                <span>Netto Fisik</span>
                <span>{{ number_format($trx->weight_gross - $trx->weight_tara) }} Kg</span>
            </div>

            <div class="flex justify-between pt-1 text-xs italic text-red-600">
                <span>Potongan ({{ $trx->potongan_percent }}%)</span>
                <span>- {{ number_format(($trx->weight_gross - $trx->weight_tara) * ($trx->potongan_percent / 100)) }}
                    Kg</span>
            </div>
        </div>

        <div class="dashed-line"></div>

        <div class="space-y-2">
            <div class="flex items-center justify-between text-sm">
                <span class="font-bold text-gray-700 uppercase">Netto Bayar</span>
                <span class="font-mono text-lg font-bold">{{ number_format($trx->weight_netto) }} Kg</span>
            </div>

            <div class="flex items-center justify-between text-xs text-gray-500">
                <span>Harga Satuan</span>
                <span>@ Rp {{ number_format($trx->price_per_kg) }} /Kg</span>
            </div>

            <div
                class="flex items-center justify-between p-2 mt-2 text-white bg-gray-800 rounded-lg print:bg-black print:text-white">
                <span class="text-xs font-bold tracking-wider uppercase">Total Terima</span>
                <span class="font-mono text-xl font-bold">Rp {{ number_format($trx->total_price) }}</span>
            </div>
        </div>

        <div class="mt-6 text-center">

            <div class="flex justify-center mb-2 opacity-80">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ $trx->transaction_code }}"
                    alt="QR Validation" class="w-16 h-16 mix-blend-multiply">
            </div>
            <p class="text-[10px] text-gray-400 mb-4">Scan untuk validasi keaslian tiket</p>

            <p class="mb-8 text-xs font-bold">TERIMA KASIH</p>

            <div class="text-[10px] text-gray-500 leading-tight">
                <p>Harap periksa uang & barang sebelum meninggalkan kasir.</p>
                <p>Komplain maksimal 1x24 jam.</p>
            </div>
        </div>

        <div class="flex flex-col gap-2 mt-8 no-print">
            <button onclick="window.print()"
                class="flex items-center justify-center w-full gap-2 py-3 font-bold text-white transition bg-gray-900 shadow-lg hover:bg-gray-800 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                Cetak Struk (Enter)
            </button>
            <a href="{{ route('buy.create') }}"
                class="flex items-center justify-center w-full gap-2 py-3 font-bold text-center text-gray-700 transition bg-white border border-gray-300 rounded-xl hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Transaksi Baru
            </a>
            <a href="{{ route('sawit-masuk.index') }}"
                class="mt-2 text-sm text-center text-gray-500 hover:underline">Kembali ke Daftar</a>
        </div>

    </div>

    <script>
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                window.print();
            }
        });
    </script>
</body>

</html>
