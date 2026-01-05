<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-purple-600 bg-purple-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                    </div>
                    Analisa & Arsip Penggajian
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Laporan historis pembayaran gaji karyawan & sopir.</p>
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

            <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
                <form action="{{ url()->current() }}" method="GET">
                    <div class="grid items-end grid-cols-1 gap-4 md:grid-cols-12">

                        <div class="md:col-span-4">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Cari Karyawan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" name="search"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500/20 text-sm transition placeholder-gray-400"
                                    placeholder="Nama Karyawan..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Dari Tanggal</label>
                            <input type="date" name="start_date"
                                class="w-full text-sm text-gray-600 border-gray-300 rounded-xl focus:border-purple-500 focus:ring-purple-500/20"
                                value="{{ request('start_date') }}">
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Sampai Tanggal</label>
                            <input type="date" name="end_date"
                                class="w-full text-sm text-gray-600 border-gray-300 rounded-xl focus:border-purple-500 focus:ring-purple-500/20"
                                value="{{ request('end_date') }}">
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow transition flex justify-center items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                                    </path>
                                </svg>
                                Filter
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
                            <p class="mb-1 text-xs font-bold tracking-wider text-purple-100 uppercase">Total Gaji
                                Dibayarkan</p>
                            <h3 class="text-3xl font-black">Rp {{ number_format($totalGaji) }}</h3>
                            <p class="mt-2 text-xs text-purple-200 opacity-80">Sesuai filter tanggal terpilih.</p>
                        </div>
                        <svg class="absolute w-24 h-24 text-white -bottom-4 -right-4 opacity-10" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>

                    <div
                        class="flex items-center justify-between p-5 transition bg-white border border-gray-200 shadow-sm rounded-2xl hover:shadow-md">
                        <div>
                            <p class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase">Jumlah Transaksi
                            </p>
                            <h3 class="text-2xl font-black text-gray-800">{{ number_format($totalTransaksi) }} <span
                                    class="text-sm font-normal text-gray-500">Kali</span></h3>
                        </div>
                        <div class="p-2 text-blue-600 rounded-lg bg-blue-50">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between p-5 transition bg-white border border-gray-200 shadow-sm rounded-2xl hover:shadow-md">
                        <div>
                            <p class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase">Rata-rata Gaji</p>
                            <h3 class="text-xl font-black text-gray-800">Rp {{ number_format($rataRataGaji) }}</h3>
                        </div>
                        <div class="p-2 text-gray-600 bg-gray-100 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                                </path>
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
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                            Grafik Pengeluaran Gaji
                        </h4>
                    </div>

                    @if (count($chartData['labels']) > 0)
                        <div id="salaryChart" class="w-full h-[300px]"></div>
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
                    <h3 class="text-sm font-bold tracking-wider text-gray-700 uppercase">Rincian Pembayaran</h3>
                    <span
                        class="px-2 py-1 font-mono text-xs text-gray-400 bg-white border border-gray-200 rounded">Total:
                        {{ $salaries->total() }} Data</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="text-xs font-bold text-gray-500 uppercase bg-purple-50/50">
                            <tr>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Karyawan</th>
                                <th class="px-6 py-3 text-left">Keterangan</th>
                                <th class="px-6 py-3 text-right">Nominal</th>
                                <th class="px-6 py-3 text-center">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($salaries as $slip)
                                <tr class="transition duration-150 hover:bg-purple-50/20 group">
                                    <td class="px-6 py-3 text-xs text-gray-500 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($slip->date)->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-6 py-3 whitespace-nowrap">
                                        @if ($slip->reference)
                                            <div class="font-bold text-gray-800">{{ $slip->reference->name }}</div>
                                            <span
                                                class="text-[10px] text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded">{{ ucfirst($slip->reference->position ?? 'Staff') }}</span>
                                        @else
                                            <span class="text-xs italic text-red-400">User Terhapus</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3 text-xs text-gray-600">
                                        {{ $slip->description }}
                                    </td>

                                    <td
                                        class="px-6 py-3 font-mono font-bold text-right text-purple-700 border-l border-r whitespace-nowrap bg-purple-50/30 border-purple-50">
                                        Rp {{ number_format($slip->amount) }}
                                    </td>

                                    <td class="px-6 py-3 text-center whitespace-nowrap">
                                        @if ($slip->payment_proof)
                                            <a href="{{ route('private.file', ['path' => $slip->payment_proof]) }}"
                                                target="_blank"
                                                class="inline-flex items-center px-2 py-1 text-xs font-bold text-gray-600 transition bg-white border border-gray-200 rounded-md shadow-sm hover:text-purple-600 hover:border-purple-200">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                                Lihat
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-300">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($salaries->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $salaries->withQueryString()->links() }}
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
                    name: 'Total Gaji',
                    data: @json($chartData['data'])
                }],
                chart: {
                    type: 'bar',
                    height: 300,
                    fontFamily: 'Figtree, sans-serif',
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true
                    }
                },
                colors: ['#9333ea'], // Purple
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        columnWidth: '50%',
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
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
                            return "Rp " + new Intl.NumberFormat('id-ID').format(val)
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#salaryChart"), options);
            chart.render();
        });
    </script>
</x-app-layout>
