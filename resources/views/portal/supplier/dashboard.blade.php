<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-white shadow-sm bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                    </div>
                    Portal Petani
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Halo, <strong>{{ Auth::user()->name }}</strong>. Pantau
                    hasil panen Anda di sini.</p>
            </div>

            <a href="https://wa.me/{{ $todayPrice->creator->phone ?? '' }}?text=Halo%20Admin,%20saya%20mau%20tanya%20soal%20timbangan..."
                target="_blank"
                class="flex items-center gap-2 px-4 py-2 font-bold text-green-600 transition bg-white border border-green-500 shadow-sm rounded-xl hover:bg-green-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-whatsapp" viewBox="0 0 16 16">
                    <path
                        d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592z" />
                </svg>
                Hubungi Admin
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="px-4 mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <div
                    class="lg:col-span-1 bg-gradient-to-br from-green-600 to-teal-700 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden group hover:scale-[1.02] transition duration-300">
                    <div class="relative z-10">
                        <p class="mb-2 text-xs font-bold tracking-wider text-green-100 uppercase">Harga Sawit Hari Ini
                        </p>
                        <h1 class="text-5xl font-black tracking-tight">
                            {{ $todayPrice ? 'Rp ' . number_format($todayPrice->buying_price, 0, ',', '.') : '-' }}
                        </h1>
                        <p class="inline-block px-2 py-1 mt-2 text-xs rounded text-white/80 bg-white/20">
                            Update:
                            {{ $todayPrice ? \Carbon\Carbon::parse($todayPrice->date)->format('d M Y') : 'Belum ada' }}
                        </p>
                    </div>
                    <svg class="absolute w-32 h-32 text-white transition -bottom-6 -right-6 opacity-10 group-hover:opacity-20"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>

                <div class="grid grid-cols-1 gap-4 lg:col-span-2 sm:grid-cols-2">
                    <div
                        class="flex items-center justify-between p-6 bg-white border border-green-100 shadow-sm rounded-2xl">
                        <div>
                            <p class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase">Pendapatan Bulan
                                Ini</p>
                            <h3 class="text-2xl font-black text-gray-800">Rp
                                {{ number_format($incomeThisMonth, 0, ',', '.') }}</h3>
                        </div>
                        <div class="p-3 text-green-600 bg-green-50 rounded-xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between p-6 bg-white border border-blue-100 shadow-sm rounded-2xl">
                        <div>
                            <p class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase">Total Suplai
                                (Netto)</p>
                            <h3 class="text-2xl font-black text-gray-800">
                                {{ number_format($weightThisMonth, 0, ',', '.') }} <span
                                    class="text-lg font-medium text-gray-400">Kg</span></h3>
                        </div>
                        <div class="p-3 text-blue-600 bg-blue-50 rounded-xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <h4 class="flex items-center gap-2 mb-4 text-sm font-bold text-gray-700 uppercase">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                            </path>
                        </svg>
                        Tren Suplai (7 Hari)
                    </h4>
                    @if (array_sum($chartData['data']) > 0)
                        <div id="supplyChart" class="w-full h-[250px]"></div>
                    @else
                        <div
                            class="h-[250px] flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-100 rounded-xl">
                            <p class="text-sm">Belum ada data minggu ini.</p>
                        </div>
                    @endif
                </div>

                <div class="overflow-hidden bg-white border border-gray-100 shadow-sm lg:col-span-2 rounded-2xl">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-sm font-bold text-gray-700 uppercase">Riwayat Timbangan Terakhir</h3>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse($history as $trx)
                            <div
                                class="flex flex-col justify-between gap-4 p-4 transition hover:bg-gray-50 sm:flex-row sm:items-center">

                                <div class="flex items-start gap-3">
                                    <div
                                        class="p-2 {{ $trx->status == 'paid' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} rounded-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01 2-2h7l4 4v12a2 2 0 01-2 2h-4">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-800">#{{ $trx->transaction_code }}</span>
                                            <span
                                                class="text-xs px-2 py-0.5 rounded-full {{ $trx->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ $trx->status == 'paid' ? 'Lunas' : 'Batal' }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $trx->created_at->format('d M Y, H:i') }} WIB</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between w-full gap-6 pl-10 sm:justify-end sm:w-auto sm:pl-0">
                                    <div class="text-right">
                                        <p class="text-xs font-bold text-gray-400 uppercase">Berat Bersih</p>
                                        <p class="font-mono font-bold text-gray-700">
                                            {{ number_format($trx->weight_netto) }} Kg</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs font-bold text-gray-400 uppercase">Total</p>
                                        <p class="font-mono font-bold text-green-600">Rp
                                            {{ number_format($trx->total_price) }}</p>
                                    </div>

                                    <div class="flex gap-1">
                                        <a href="{{ route('transaction.print', $trx->id) }}" target="_blank"
                                            class="p-2 text-gray-500 transition bg-gray-100 rounded-lg hover:text-blue-600"
                                            title="Lihat Struk">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                                </path>
                                            </svg>
                                        </a>
                                        @if ($trx->transfer_proof)
                                            <a href="{{ route('private.file', ['path' => $trx->transfer_proof]) }}"
                                                target="_blank"
                                                class="p-2 text-gray-500 transition bg-gray-100 rounded-lg hover:text-green-600"
                                                title="Bukti Bayar">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-400">
                                <p class="text-sm">Belum ada riwayat transaksi.</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($history->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                            {{ $history->links() }}
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var options = {
                series: [{
                    name: 'Berat (Kg)',
                    data: @json($chartData['data'])
                }],
                chart: {
                    type: 'bar',
                    height: 250,
                    fontFamily: 'Figtree, sans-serif',
                    toolbar: {
                        show: false
                    }
                },
                colors: ['#10b981'], // Emerald
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        columnWidth: '50%',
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
                            fontSize: '10px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '10px'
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

            var chart = new ApexCharts(document.querySelector("#supplyChart"), options);
            chart.render();
        });
    </script>
</x-app-layout>
