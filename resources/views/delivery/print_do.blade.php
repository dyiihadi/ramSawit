<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Jalan #{{ $delivery->id }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=JetBrains+Mono:wght@400;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        orange: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#f97316',
                            600: '#ea580c',
                            900: '#7c2d12'
                        },
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #f3f4f6;
        }

        .print-container {
            width: 100%;
            max-width: 210mm;
            /* A5 Landscape width or A4 Portrait Width */
            min-height: 148mm;
            /* A5 Height */
            margin: 20px auto;
            background: white;
            padding: 30px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* Watermark Background */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 8rem;
            font-weight: 800;
            color: rgba(249, 115, 22, 0.03);
            /* Orange transparan */
            pointer-events: none;
            white-space: nowrap;
            z-index: 0;
        }

        /* Mode Cetak */
        @media print {
            @page {
                size: A5 landscape;
                margin: 0;
            }

            /* Otomatis set kertas A5 Landscape */
            body {
                background-color: white;
                -webkit-print-color-adjust: exact;
            }

            .print-container {
                box-shadow: none;
                margin: 0;
                width: 100%;
                max-width: 100%;
                height: 100vh;
                padding: 20px;
                border: none;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="text-slate-800">

    <div class="print-container">

        <div class="watermark">ORIGINAL</div>

        <header class="relative z-10 flex items-start justify-between pb-4 mb-6 border-b-2 border-slate-800">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-12 h-12 text-white bg-orange-600 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">RAM SAWIT JAYA</h1>
                    <p class="text-xs font-medium text-slate-500">Jl. Lintas Sumatera Km. 45, Riau | Telp:
                        0812-3456-7890</p>
                </div>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-black tracking-widest text-orange-600 uppercase">SURAT JALAN</h2>
                <p class="font-mono text-sm text-slate-600">NO. DO:
                    <strong>#{{ str_pad($delivery->id, 5, '0', STR_PAD_LEFT) }}</strong>
                </p>
            </div>
        </header>

        <div class="relative z-10 grid grid-cols-2 gap-8 mb-6">

            <div class="p-4 border border-orange-100 bg-orange-50/50 rounded-xl">
                <p class="text-[10px] font-bold text-orange-600 uppercase tracking-wider mb-1">Tujuan Pengiriman
                    (Pabrik)</p>
                <div class="text-lg font-bold leading-tight text-slate-800">
                    {{ $delivery->factory_name }}
                </div>
                <div class="mt-1 text-xs text-slate-500">
                    Tanggal: {{ \Carbon\Carbon::parse($delivery->date)->format('d F Y') }} <br>
                    Jam Keluar: {{ $delivery->created_at->format('H:i') }} WIB
                </div>
            </div>

            <div class="p-4 border bg-slate-50 rounded-xl border-slate-100">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Armada / Transportir</p>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-lg font-bold text-slate-800">
                            {{ $delivery->driver->name ?? 'Armada Umum' }}
                        </div>
                        <div class="text-xs text-slate-500">
                            No. HP: {{ $delivery->driver->phone ?? '-' }}
                        </div>
                    </div>
                    <div class="px-2 py-1 text-right bg-white border rounded border-slate-200">
                        <span class="block text-[10px] text-slate-400">PLAT NO</span>
                        <span class="font-mono font-bold text-slate-700">BM ... XX</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="relative z-10 mb-6">
            <table class="w-full border border-collapse border-slate-200">
                <thead>
                    <tr class="text-xs uppercase bg-slate-100 text-slate-600">
                        <th class="px-4 py-2 text-left border border-slate-200">Deskripsi Barang</th>
                        <th class="px-4 py-2 text-right border border-slate-200">Bruto (Kg)</th>
                        <th class="px-4 py-2 text-right border border-slate-200">Tara (Kg)</th>
                        <th class="px-4 py-2 text-right text-orange-800 bg-orange-100 border border-slate-200">Netto
                            Muat (Kg)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="text-sm font-medium">
                        <td class="px-4 py-6 border border-slate-200">
                            Tandan Buah Segar (TBS) Kelapa Sawit
                            <br>
                            <span class="text-xs italic font-normal text-slate-400">*Kualitas Sortasi Grade A/B</span>
                        </td>
                        <td class="px-4 py-6 font-mono text-right border border-slate-200">
                            {{ number_format($delivery->bruto_origin) }}
                        </td>
                        <td class="px-4 py-6 font-mono text-right border border-slate-200">
                            {{ number_format($delivery->tara_origin) }}
                        </td>
                        <td
                            class="px-4 py-6 font-mono text-lg font-bold text-right border border-slate-200 bg-orange-50/30">
                            {{ number_format($delivery->gross_weight_origin) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="relative z-10 flex items-end justify-between mt-auto">

            <div class="flex gap-12 text-xs text-center">
                <div>
                    <p class="mb-12 text-slate-500">Penerima (Pabrik)</p>
                    <p class="w-32 pt-1 mx-auto font-bold border-t border-slate-300">....................</p>
                </div>
                <div>
                    <p class="mb-12 text-slate-500">Sopir / Driver</p>
                    <p class="w-32 pt-1 mx-auto font-bold border-t border-slate-300">
                        {{ $delivery->driver->name ?? '....................' }}</p>
                </div>
                <div>
                    <p class="mb-12 text-slate-500">Petugas Timbang (Admin)</p>
                    <p class="w-32 pt-1 mx-auto font-bold border-t border-slate-300">{{ Auth::user()->name }}</p>
                </div>
            </div>

            <div class="text-right">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=DO-{{ $delivery->id }}-{{ $delivery->gross_weight_origin }}KG"
                    class="w-20 h-20 mb-2 ml-auto mix-blend-multiply opacity-80" alt="QR Validation">

                <p class="text-[10px] text-slate-400 font-mono">
                    Security ID: {{ md5($delivery->id . $delivery->created_at) }} <br>
                    Dicetak pada: {{ now()->format('d/m/Y H:i') }}
                </p>
            </div>

        </div>

        <div
            class="mt-8 pt-2 border-t border-slate-200 text-[9px] text-slate-400 text-center uppercase tracking-wider relative z-10">
            Dokumen ini sah dan diterbitkan secara komputerisasi oleh Sistem Ram Sawit Jaya. <br>
            Barang yang sudah keluar menjadi tanggung jawab pembawa.
        </div>

        <div class="fixed flex gap-3 bottom-8 right-8 no-print">
            <a href="{{ route('delivery.index') }}"
                class="flex items-center gap-2 px-5 py-3 font-bold transition bg-white border rounded-full shadow-lg text-slate-700 border-slate-200 hover:bg-slate-50">
                &larr; Kembali
            </a>
            <button onclick="window.print()"
                class="flex items-center gap-2 px-6 py-3 font-bold text-white transition bg-orange-600 rounded-full shadow-lg hover:bg-orange-700 animate-bounce">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak DO (A5)
            </button>
        </div>

    </div>

    <script>
        // Auto print jika dibuka, tapi beri jeda sedikit agar CSS load
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                // window.print(); // Uncomment jika ingin auto print
            }, 500);
        });

        // Shortcut Ctrl+P
        document.addEventListener('keydown', function(event) {
            if ((event.ctrlKey || event.metaKey) && event.key === 'p') {
                event.preventDefault();
                window.print();
            }
        });
    </script>
</body>

</html>
