<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-purple-600 bg-purple-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                        </svg>
                    </div>
                    Analisa Penjualan & Susut
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Laporan statistik pengiriman, selisih timbangan, dan arsip
                    DO.</p>
            </div>

            <div class="flex gap-2">
                <button onclick="window.print()"
                    class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                    </svg>
                    Print Laporan
                </button>
                <a href="{{ route('dashboard') }}"
                    class="px-4 py-2 font-bold text-white transition bg-gray-800 shadow-sm rounded-xl hover:bg-gray-900">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto space-y-6">

            <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-2xl">
                <h4 class="mb-4 text-sm font-bold tracking-wider text-gray-700 uppercase">Filter Data Arsip</h4>
                <form action="{{ url()->current() }}" method="GET">
                    <div class="grid items-end grid-cols-1 gap-4 md:grid-cols-12">

                        <div class="md:col-span-4">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Cari Surat Jalan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500/20 text-sm transition placeholder-gray-400"
                                    placeholder="Nama Pabrik / Sopir...">
                            </div>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Dari Tanggal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="w-full text-sm text-gray-600 border-gray-300 rounded-xl focus:border-purple-500 focus:ring-purple-500/20">
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Sampai Tanggal</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                class="w-full text-sm text-gray-600 border-gray-300 rounded-xl focus:border-purple-500 focus:ring-purple-500/20">
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow transition flex justify-center items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                                    </path>
                                </svg>
                                Terapkan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="space-y-4">

                    <div
                        class="relative p-5 overflow-hidden text-white shadow-lg bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl">
                        <div class="relative z-10">
                            <p class="mb-1 text-xs font-bold tracking-wider text-purple-100 uppercase">Total Berat Kirim
                                (RAM)</p>
                            <h3 class="text-3xl font-black">{{ number_format($totalKirim) }} <span
                                    class="text-lg font-medium opacity-80">Kg</span></h3>
                        </div>
                        <svg class="absolute w-20 h-20 text-white -bottom-4 -right-4 opacity-20" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m2 2a2 2 0 104 0m-4 0a2 2 0 114 0">
                            </path>
                        </svg>
                    </div>

                    <div
                        class="flex items-start justify-between p-5 transition bg-white border border-gray-200 shadow-sm rounded-2xl hover:shadow-md">
                        <div>
                            <p class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase">Total Diterima
                                (Pabrik)</p>
                            <h3 class="text-2xl font-black text-gray-800">{{ number_format($totalTerima) }} Kg</h3>
                        </div>
                        <div class="p-2 text-green-600 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between p-5 transition bg-white border border-gray-200 shadow-sm rounded-2xl hover:shadow-md">
                        <div>
                            <p class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase">Rata-rata Susut</p>
                            <div class="flex items-end gap-2">
                                <h3
                                    class="text-2xl font-black {{ $avgSusut > 2 ? 'text-red-500' : 'text-green-500' }}">
                                    {{ number_format($avgSusut, 2) }}%
                                </h3>
                                <span class="mb-1 text-xs text-gray-400">Target: < 2%</span>
                            </div>
                        </div>
                        <div
                            class="p-2 {{ $avgSusut > 2 ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }} rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>

                </div>

                <div class="h-full p-6 bg-white border border-gray-200 shadow-sm lg:col-span-2 rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="flex items-center gap-2 font-bold text-gray-800">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                                </path>
                            </svg>
                            Grafik Selisih Berat (Kirim vs Terima)
                        </h4>
                    </div>

                    @if (count($chartData['labels']) > 0)
                        <div id="outboundChart" class="w-full h-[350px]"></div>
                    @else
                        <div
                            class="h-[300px] flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-100 rounded-xl bg-gray-50">
                            <p class="text-sm">Tidak ada data grafik untuk periode ini.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-sm font-bold tracking-wider text-gray-700 uppercase">Rincian Surat Jalan</h3>
                    <span
                        class="px-2 py-1 font-mono text-xs text-gray-400 bg-white border border-gray-200 rounded">Total:
                        {{ $deliveries->total() }} Data</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="text-xs font-bold text-gray-500 uppercase bg-indigo-50/50">
                            <tr>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Pabrik Tujuan</th>
                                <th class="px-6 py-3 text-left">Sopir</th>
                                <th class="px-6 py-3 text-right">Berat Kirim</th>
                                <th class="px-6 py-3 text-right">Berat Pabrik</th>
                                <th class="px-6 py-3 text-center">Susut</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="w-24 px-6 py-3 text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($deliveries as $item)
                                <tr class="transition duration-150 hover:bg-purple-50/30 group">
                                    <td class="px-6 py-3 text-xs text-gray-500 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-3 text-xs font-bold text-gray-800 uppercase whitespace-nowrap">
                                        {{ $item->factory_name }}
                                    </td>

                                    <td class="px-6 py-3 text-xs text-gray-600 whitespace-nowrap">
                                        {{ $item->driver->name ?? 'User Dihapus' }}
                                    </td>

                                    <td class="px-6 py-3 font-mono text-xs text-right text-gray-600 whitespace-nowrap">
                                        {{ number_format($item->gross_weight_origin) }}
                                    </td>

                                    <td
                                        class="px-6 py-3 font-mono text-xs font-bold text-right text-gray-900 border-l border-r whitespace-nowrap bg-indigo-50/30 border-indigo-50">
                                        @if ($item->netto_weight_factory)
                                            {{ number_format($item->netto_weight_factory) }}
                                        @else
                                            <span class="text-gray-300">-</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3 text-center whitespace-nowrap">
                                        @if ($item->status == 'completed')
                                            <span
                                                class="font-bold text-xs {{ $item->shrinkage_percent > 2 ? 'text-red-600' : 'text-green-600' }}">
                                                {{ number_format($item->shrinkage_percent, 2) }}%
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-300">-</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3 text-center whitespace-nowrap">
                                        @if ($item->status == 'otw')
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                OTW
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                                SELESAI
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3 text-center whitespace-nowrap">
                                        <a href="{{ route('delivery.print', $item->id) }}" target="_blank"
                                            class="text-gray-400 transition hover:text-purple-600"
                                            title="Lihat Surat Jalan">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01 2-2h7l4 4v12a2 2 0 0 1-2 2h-4">
                                                </path>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($deliveries->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $deliveries->withQueryString()->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Data Grafik
            var options = {
                series: [{
                    name: 'Berat Kirim (RAM)',
                    data: @json($chartData['kirim'])
                }, {
                    name: 'Berat Terima (Pabrik)',
                    data: @json($chartData['terima'])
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
                colors: ['#f59e0b', '#7c3aed'], // Amber & Violet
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

            var chart = new ApexCharts(document.querySelector("#outboundChart"), options);
            chart.render();
        });
    </script>
</x-app-layout>
