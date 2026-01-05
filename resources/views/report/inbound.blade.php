<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-blue-600 bg-blue-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    Analisa & Laporan Pembelian
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Pusat data historis dan analisa tren pasokan sawit.</p>
            </div>

            <div class="flex gap-2">
                <button type="button"
                    class="flex items-center gap-2 px-4 py-2 font-bold text-white transition bg-green-600 shadow-sm hover:bg-green-700 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.375 19.5h17.25m-9-15v9m0 0-3.75-3.75m3.75 3.75 3.75-3.75" />
                    </svg>
                    Export Excel
                </button>
                <button onclick="window.print()"
                    class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                    </svg>
                    Print
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto space-y-6">

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <div class="space-y-6">

                    <div class="p-5 bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <h4 class="mb-4 text-sm font-bold tracking-wider text-gray-700 uppercase">Filter Periode</h4>
                        <form action="{{ url()->current() }}" method="GET" class="space-y-4">

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ request()->fullUrlWithQuery(['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d')]) }}"
                                    class="px-3 py-2 text-xs font-bold text-center border rounded-lg hover:bg-blue-50 hover:text-blue-600 {{ request('start_date') == now()->startOfMonth()->format('Y-m-d') ? 'bg-blue-100 text-blue-700 border-blue-200' : 'text-gray-600 border-gray-200' }}">
                                    Bulan Ini
                                </a>
                                <a href="{{ request()->fullUrlWithQuery(['start_date' => now()->subDays(7)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}"
                                    class="px-3 py-2 text-xs font-bold text-center border rounded-lg hover:bg-blue-50 hover:text-blue-600 {{ request('start_date') == now()->subDays(7)->format('Y-m-d') ? 'bg-blue-100 text-blue-700 border-blue-200' : 'text-gray-600 border-gray-200' }}">
                                    7 Hari Terakhir
                                </a>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="text-[10px] uppercase font-bold text-gray-400">Dari</label>
                                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                                        class="w-full text-xs border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="text-[10px] uppercase font-bold text-gray-400">Sampai</label>
                                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                                        class="w-full text-xs border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            <div>
                                <label class="text-[10px] uppercase font-bold text-gray-400">Cari Data</label>
                                <div class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="Kode / Pemasok..."
                                        class="w-full pl-8 text-xs border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full py-2 text-xs font-bold text-white transition bg-gray-800 rounded-lg hover:bg-gray-900">Terapkan
                                Filter</button>
                        </form>
                    </div>

                    <div class="p-5 text-white bg-blue-600 shadow-lg rounded-2xl">
                        <p class="mb-1 text-xs font-bold text-blue-200 uppercase">Total Volume Masuk</p>
                        <h3 class="text-3xl font-black">{{ number_format($totalBerat) }} <span
                                class="text-lg font-medium opacity-80">Kg</span></h3>
                    </div>

                    <div class="p-5 bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Total Pembelian</p>
                        <h3 class="text-2xl font-black text-gray-800">Rp {{ number_format($totalUang) }}</h3>
                    </div>

                </div>

                <div class="h-full p-6 bg-white border border-gray-200 shadow-sm lg:col-span-2 rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="flex items-center gap-2 font-bold text-gray-800">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                                </path>
                            </svg>
                            Grafik Tren Pasokan Sawit
                        </h4>
                        <span class="px-2 py-1 text-xs text-gray-500 bg-gray-100 rounded-md">Satuan: Kilogram
                            (Kg)</span>
                    </div>

                    @if (count($chartData['labels']) > 0)
                        <div id="inboundChart" class="w-full h-[350px]"></div>
                    @else
                        <div
                            class="h-[300px] flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-100 rounded-xl bg-gray-50">
                            <p class="text-sm">Tidak ada data untuk ditampilkan pada periode ini.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-sm font-bold tracking-wider text-gray-700 uppercase">Arsip Data Transaksi</h3>
                    <span
                        class="px-2 py-1 font-mono text-xs text-gray-500 bg-white border border-gray-200 rounded">Total:
                        {{ $transactions->total() }} Baris</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="text-xs font-bold tracking-wider text-gray-500 uppercase bg-gray-100">
                            <tr>
                                <th class="w-32 px-6 py-3 text-left">Waktu</th>
                                <th class="w-32 px-6 py-3 text-left">Kode TRX</th>
                                <th class="px-6 py-3 text-left">Pemasok</th>
                                <th class="px-6 py-3 text-right">Bruto</th>
                                <th class="px-6 py-3 text-right">Tara</th>
                                <th class="px-6 py-3 text-right text-blue-800 bg-blue-50/50">Netto</th>
                                <th class="px-6 py-3 text-right">Total (Rp)</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="w-24 px-6 py-3 text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($transactions as $trx)
                                <tr class="transition duration-150 hover:bg-blue-50/30 group">
                                    <td class="px-6 py-3 text-xs text-gray-500 whitespace-nowrap">
                                        {{ $trx->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-3 font-mono text-xs font-bold text-gray-700 whitespace-nowrap">
                                        {{ $trx->transaction_code }}
                                    </td>
                                    <td class="px-6 py-3 font-medium text-gray-800 whitespace-nowrap">
                                        {{ $trx->supplier->name }}
                                    </td>
                                    <td class="px-6 py-3 font-mono text-xs text-right text-gray-500">
                                        {{ number_format($trx->weight_gross) }}</td>
                                    <td class="px-6 py-3 font-mono text-xs text-right text-gray-500">
                                        {{ number_format($trx->weight_tara) }}</td>
                                    <td
                                        class="px-6 py-3 font-mono font-bold text-right text-blue-700 border-l border-r bg-blue-50/30 border-blue-50">
                                        {{ number_format($trx->weight_netto) }}
                                    </td>
                                    <td class="px-6 py-3 font-mono text-right text-gray-700">
                                        {{ number_format($trx->total_price) }}
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if ($trx->status == 'paid')
                                            <span
                                                class="px-2 py-0.5 bg-green-100 text-green-700 rounded text-[10px] font-bold uppercase border border-green-200">Lunas</span>
                                        @else
                                            <span
                                                class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-[10px] font-bold uppercase border border-red-200">Batal</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <a href="{{ route('transaction.print', $trx->id) }}" target="_blank"
                                            class="text-gray-400 transition hover:text-blue-600" title="Lihat Struk">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01 2-2h7l4 4v12a2 2 0 01-2 2h-4">
                                                </path>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-12 italic text-center text-gray-400">
                                        Tidak ada data transaksi yang sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($transactions->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $transactions->withQueryString()->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var options = {
                series: [{
                    name: 'Berat Bersih (Kg)',
                    data: @json($chartData['data'])
                }],
                chart: {
                    type: 'area',
                    height: 350,
                    fontFamily: 'Figtree, sans-serif',
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true
                    }
                },
                colors: ['#2563eb'], // Blue Color (Pembeda dengan Dashboard Sawit)
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.7,
                        opacityTo: 0.1,
                        stops: [0, 90, 100]
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                xaxis: {
                    categories: @json($chartData['labels']),
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '11px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '11px'
                        }
                    }
                },
                grid: {
                    borderColor: '#f3f4f6',
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val) + " Kg"
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#inboundChart"), options);
            chart.render();
        });
    </script>
</x-app-layout>
