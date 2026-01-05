<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6 text-purple-600">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 3v11.25A2.25 2.25 0 0 0 6 14.25h13.5M3.75 3H15m-11.25 0h11.25m-13.5 0L3 16.5m0 0h11.25M3 16.5v2.25a2.25 2.25 0 0 0 2.25 2.25h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 9m-4.5-9L19.5 12m-13.5 0L9 21" />
                    </svg>
                    @if (Auth::user()->role_id === 1)
                        Riwayat Input Saya
                    @else
                        Audit Arus Kas (Cashflow)
                    @endif
                </h2>
                <p class="mt-1 ml-8 text-sm text-gray-500">Laporan detil pergerakan uang masuk dan keluar.</p>
            </div>

            <div class="flex gap-2">
                <button onclick="window.print()"
                    class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                    </svg>
                    Print
                </button>
                <a href="{{ Auth::user()->role_id == 3 ? route('owner.dashboard') : route('dashboard') }}"
                    class="px-4 py-2 font-bold text-white transition bg-gray-800 shadow-sm rounded-xl hover:bg-gray-900">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto space-y-6">

            <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
                <form action="{{ url()->current() }}" method="GET">
                    <div class="grid items-end grid-cols-1 gap-4 md:grid-cols-12">

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Dari Tanggal</label>
                            <input type="date" name="start_date"
                                class="w-full text-sm border-gray-300 rounded-xl focus:border-purple-500 focus:ring-purple-500/20"
                                value="{{ request('start_date') }}">
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Sampai Tanggal</label>
                            <input type="date" name="end_date"
                                class="w-full text-sm border-gray-300 rounded-xl focus:border-purple-500 focus:ring-purple-500/20"
                                value="{{ request('end_date') }}">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Tipe Transaksi</label>
                            <select name="type"
                                class="w-full text-sm border-gray-300 rounded-xl focus:border-purple-500 focus:ring-purple-500/20">
                                <option value="">Semua Tipe</option>
                                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Uang Masuk (+)
                                </option>
                                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Uang Keluar (-)
                                </option>
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Cari Keterangan</label>
                            <input type="text" name="search"
                                class="w-full text-sm border-gray-300 rounded-xl focus:border-purple-500 focus:ring-purple-500/20"
                                placeholder="Contoh: REFUND, Beli Solar..." value="{{ request('search') }}">
                        </div>

                        <div class="md:col-span-1">
                            <button type="submit"
                                class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow transition flex justify-center items-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <div class="space-y-4">
                    <div
                        class="flex items-center justify-between p-5 transition border border-green-100 shadow-sm bg-green-50 rounded-2xl hover:shadow-md">
                        <div>
                            <p class="text-xs font-bold tracking-wider text-green-600 uppercase">Total Masuk</p>
                            <h3 class="mt-1 text-2xl font-black text-gray-800">+ {{ number_format($totalMasuk) }}</h3>
                        </div>
                        <div class="p-3 text-green-600 bg-green-100 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                            </svg>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between p-5 transition border border-red-100 shadow-sm bg-red-50 rounded-2xl hover:shadow-md">
                        <div>
                            <p class="text-xs font-bold tracking-wider text-red-600 uppercase">Total Keluar</p>
                            <h3 class="mt-1 text-2xl font-black text-gray-800">- {{ number_format($totalKeluar) }}</h3>
                        </div>
                        <div class="p-3 text-red-600 bg-red-100 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="p-5 transition bg-white border border-gray-200 shadow-sm rounded-2xl hover:shadow-md">
                        <p class="mb-2 text-xs font-bold tracking-wider text-gray-500 uppercase">Net Cashflow (Selisih)
                        </p>
                        <div class="flex items-baseline gap-2">
                            <h3
                                class="text-3xl font-black {{ $netCashflow >= 0 ? 'text-blue-600' : 'text-orange-500' }}">
                                {{ $netCashflow >= 0 ? '+' : '' }} {{ number_format($netCashflow) }}
                            </h3>
                            <span
                                class="text-xs font-bold px-2 py-0.5 rounded {{ $netCashflow >= 0 ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                {{ $netCashflow >= 0 ? 'SURPLUS' : 'DEFISIT' }}
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">Berdasarkan filter tanggal yang dipilih.</p>
                    </div>
                </div>

                <div class="p-6 bg-white border border-gray-100 shadow-sm lg:col-span-2 rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="text-lg font-bold text-gray-800">Grafik Arus Kas</h4>
                        <div class="flex gap-3 text-xs font-bold">
                            <span class="flex items-center gap-1"><span
                                    class="w-2 h-2 bg-green-500 rounded-full"></span> Masuk</span>
                            <span class="flex items-center gap-1"><span
                                    class="w-2 h-2 bg-red-500 rounded-full"></span> Keluar</span>
                        </div>
                    </div>
                    @if (count($chartData['labels']) > 0)
                        <div id="cashflowChart" class="w-full h-[250px]"></div>
                    @else
                        <div
                            class="h-[250px] flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-100 rounded-xl">
                            <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                            <p class="text-sm">Tidak ada data grafik untuk periode ini.</p>
                        </div>
                    @endif
                </div>

            </div>

            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-bold text-gray-700">Rincian Transaksi</h3>
                    <span class="font-mono text-xs text-gray-400">Total: {{ $logs->total() }} Data</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-100">
                        <thead class="text-xs font-bold text-gray-500 uppercase bg-gray-100">
                            <tr>
                                <th class="w-32 px-6 py-3 text-left whitespace-nowrap">Waktu</th>
                                <th class="w-40 px-6 py-3 text-left whitespace-nowrap">Pelaku</th>
                                <th class="px-6 py-3 text-left">Keterangan</th>
                                <th class="w-32 px-6 py-3 text-right whitespace-nowrap">Masuk</th>
                                <th class="w-32 px-6 py-3 text-right whitespace-nowrap">Keluar</th>
                                <th class="w-40 px-6 py-3 text-right whitespace-nowrap">Saldo Akhir</th>
                                @if (Auth::user()->isAdministrator())
                                    <th class="w-24 px-6 py-3 text-center whitespace-nowrap">IP</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($logs as $log)
                                @php
                                    $isRefund =
                                        str_contains(strtoupper($log->description), 'REFUND') ||
                                        str_contains(strtoupper($log->description), 'VOID') ||
                                        str_contains(strtoupper($log->description), 'BATAL');
                                @endphp
                                <tr class="hover:bg-gray-50 transition {{ $isRefund ? 'bg-yellow-50' : '' }}">
                                    <td class="px-6 py-3 font-mono text-xs text-gray-500 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/y H:i') }}
                                    </td>

                                    <td class="px-6 py-3 whitespace-nowrap">
                                        @if ($log->creator)
                                            <div class="text-xs font-bold text-gray-800">{{ $log->creator->name }}
                                            </div>
                                            @if ($log->creator->role_id == 2)
                                                <span
                                                    class="text-[10px] text-red-600 bg-red-50 px-1.5 rounded border border-red-100">IT</span>
                                            @elseif($log->creator->role_id == 1)
                                                <span
                                                    class="text-[10px] text-blue-600 bg-blue-50 px-1.5 rounded border border-blue-100">OPS</span>
                                            @elseif($log->creator->role_id == 3)
                                                <span
                                                    class="text-[10px] text-purple-600 bg-purple-50 px-1.5 rounded border border-purple-100">BOSS</span>
                                            @endif
                                        @else
                                            <span class="text-xs italic text-gray-400">System</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3 text-gray-700">
                                        @if ($isRefund)
                                            <span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-yellow-200 text-yellow-800 mr-1">BATAL/REFUND</span>
                                        @endif

                                        {{ $log->description }}

                                        @if ($log->payment_proof)
                                            <a href="{{ route('private.file', ['path' => $log->payment_proof]) }}"
                                                target="_blank"
                                                class="inline-flex items-center ml-2 text-blue-600 hover:text-blue-800 text-xs font-bold bg-blue-50 px-2 py-0.5 rounded border border-blue-100 transition">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                                    </path>
                                                </svg>
                                                Bukti
                                            </a>
                                        @endif
                                    </td>

                                    <td
                                        class="px-6 py-3 text-right font-mono font-bold text-sm whitespace-nowrap {{ $log->type == 'in' ? 'text-green-600' : 'text-gray-200' }}">
                                        {{ $log->type == 'in' ? '+ ' . number_format($log->amount) : '-' }}
                                    </td>

                                    <td
                                        class="px-6 py-3 text-right font-mono font-bold text-sm whitespace-nowrap {{ $log->type == 'out' ? 'text-red-600' : 'text-gray-200' }}">
                                        {{ $log->type == 'out' ? '- ' . number_format($log->amount) : '-' }}
                                    </td>

                                    <td
                                        class="px-6 py-3 font-mono text-sm font-bold text-right text-gray-800 border-l border-gray-100 whitespace-nowrap bg-gray-50">
                                        {{ number_format($log->balance_snapshot) }}
                                    </td>

                                    @if (Auth::user()->isAdministrator())
                                        <td
                                            class="px-6 py-3 text-center text-[10px] text-gray-400 font-mono whitespace-nowrap">
                                            {{ $log->ip_address ?? '-' }}
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $logs->withQueryString()->links() }}
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Data dari Controller
            const labels = @json($chartData['labels']);
            const dataIn = @json($chartData['masuk']);
            const dataOut = @json($chartData['keluar']);

            if (labels.length === 0) return; // Stop jika tidak ada data

            var options = {
                series: [{
                    name: 'Uang Masuk',
                    data: dataIn
                }, {
                    name: 'Uang Keluar',
                    data: dataOut
                }],
                chart: {
                    type: 'area',
                    height: 250,
                    fontFamily: 'Figtree, sans-serif',
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true
                    }
                },
                colors: ['#10b981', '#ef4444'], // Green, Red
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.7,
                        opacityTo: 0.2,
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
                    categories: labels,
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '10px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '10px'
                        },
                        formatter: (val) => {
                            return (val / 1000000).toFixed(1) + 'M'
                        } // Format Juta
                    }
                },
                grid: {
                    borderColor: '#f3f4f6',
                    strokeDashArray: 4,
                    yaxis: {
                        lines: {
                            show: true
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return "Rp " + new Intl.NumberFormat('id-ID').format(val)
                        }
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right'
                }
            };

            var chart = new ApexCharts(document.querySelector("#cashflowChart"), options);
            chart.render();
        });
    </script>
</x-app-layout>
