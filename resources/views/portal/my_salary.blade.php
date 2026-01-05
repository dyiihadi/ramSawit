<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-white shadow-sm bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                    </div>
                    Arsip Gaji & Pendapatan
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Laporan keuangan pribadi dan riwayat slip gaji tahunan.</p>
            </div>

            <form action="{{ route('my.salary') }}" method="GET" class="flex items-center gap-2">
                <select name="year" onchange="this.form.submit()"
                    class="py-2 pl-4 pr-8 text-sm font-bold border-gray-300 shadow-sm rounded-xl focus:border-indigo-500 focus:ring-indigo-500">
                    @for ($y = date('Y'); $y >= 2023; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>Tahun
                            {{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="max-w-5xl px-4 mx-auto space-y-6 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div
                    class="relative p-6 overflow-hidden text-white shadow-lg rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="absolute top-0 right-0 w-32 h-32 -mt-8 -mr-8 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="relative z-10">
                        <p class="mb-1 text-xs font-bold tracking-wider text-indigo-100 uppercase">Total Pendapatan
                            ({{ $year }})</p>
                        <h3 class="text-3xl font-black tracking-tight">Rp
                            {{ number_format($totalTahunIni, 0, ',', '.') }}</h3>
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 mt-4 text-xs font-medium border rounded-lg bg-white/20 border-white/10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            Akumulasi Gaji + Bonus
                        </div>
                    </div>
                </div>

                <div class="flex flex-col justify-center p-6 bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <p class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase">Rata-rata Penghasilan /
                        Bulan</p>
                    <h3 class="text-3xl font-black text-gray-800">Rp {{ number_format($rataRataBulanan, 0, ',', '.') }}
                    </h3>
                    <p class="mt-2 text-xs text-gray-400">Berdasarkan data {{ $year }} yang berjalan.</p>
                </div>
            </div>

            <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-2xl">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="flex items-center gap-2 font-bold text-gray-800">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                            </path>
                        </svg>
                        Tren Pendapatan Bulanan
                    </h4>
                </div>

                @if (array_sum($chartData['data']) > 0)
                    <div id="salaryChart" class="w-full h-[300px]"></div>
                @else
                    <div
                        class="h-[250px] flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-100 rounded-xl bg-gray-50">
                        <p class="text-sm">Belum ada data pendapatan tahun {{ $year }}.</p>
                    </div>
                @endif
            </div>

            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-sm font-bold tracking-wider text-gray-700 uppercase">Arsip Slip Gaji</h3>

                    <form action="{{ route('my.salary') }}" method="GET">
                        <input type="hidden" name="year" value="{{ $year }}">
                        <select name="month" onchange="this.form.submit()"
                            class="py-1 pl-2 pr-6 text-xs border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Semua Bulan</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                            @endfor
                        </select>
                    </form>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($salaries as $slip)
                        <div
                            class="flex flex-col justify-between gap-4 p-5 transition hover:bg-gray-50 md:flex-row md:items-center group">

                            <div class="flex items-start gap-4">
                                <div
                                    class="p-3 text-indigo-600 transition bg-indigo-50 rounded-xl group-hover:bg-indigo-600 group-hover:text-white">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01 2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold uppercase mb-0.5">
                                        {{ \Carbon\Carbon::parse($slip->date)->translatedFormat('d F Y') }}</p>
                                    <h4 class="text-sm font-bold text-gray-800">{{ $slip->description }}</h4>
                                    <p class="mt-1 text-xs text-gray-500">ID Transaksi:
                                        #{{ str_pad($slip->id, 5, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-between w-full gap-6 pl-16 md:justify-end md:w-auto md:pl-0">
                                <div class="text-right">
                                    <p class="text-xs text-gray-400">Total Bersih</p>
                                    <p class="font-mono text-lg font-bold text-indigo-600">Rp
                                        {{ number_format($slip->amount, 0, ',', '.') }}</p>
                                </div>

                                @if ($slip->payment_proof)
                                    <a href="{{ route('private.file', ['path' => $slip->payment_proof]) }}"
                                        target="_blank"
                                        class="p-2 text-gray-400 transition border border-gray-200 rounded-lg hover:text-indigo-600 hover:border-indigo-300"
                                        title="Lihat Bukti Transfer">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                    </a>
                                @endif
                            </div>

                        </div>
                    @empty
                        <div class="p-10 text-center text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                </path>
                            </svg>
                            <p>Tidak ada data gaji pada periode ini.</p>
                        </div>
                    @endforelse
                </div>

                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $salaries->appends(request()->query())->links() }}
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var options = {
                series: [{
                    name: 'Gaji Diterima',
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
                colors: ['#6366f1'], // Indigo
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '40%',
                        distributed: false,
                    }
                },
                dataLabels: {
                    enabled: false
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
                        },
                        formatter: (val) => {
                            return (val / 1000).toFixed(0) + 'K'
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
