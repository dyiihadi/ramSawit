<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6 text-sawit">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    Data Sawit Masuk (Inbound)
                </h2>
                <p class="mt-1 ml-8 text-sm text-gray-500">Kelola riwayat pembelian TBS dari pemasok & petani.</p>
            </div>

            <a href="{{ route('buy.create') }}"
                class="bg-sawit hover:bg-teal-600 text-white font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-sawit/30 transition transform hover:-translate-y-0.5 flex items-center gap-2 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Input Transaksi Baru</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 space-y-6 animate-[fadeIn_0.5s_ease-out_forwards]">

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition
                class="flex items-center justify-between px-4 py-3 text-green-700 border border-green-200 shadow-sm bg-green-50 rounded-xl">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-green-400 hover:text-green-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        @endif

        <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
            <form method="GET" action="{{ route('sawit-masuk.index') }}">
                <div class="grid items-end grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Cari Pemasok / Kode</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 text-sm transition placeholder-gray-400"
                                placeholder="Ketik nama / kode trx...">
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 text-sm transition text-gray-600">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 text-sm transition text-gray-600">
                    </div>

                    <div class="flex gap-2 md:col-span-2">
                        <button type="submit"
                            class="flex-1 bg-gray-800 hover:bg-gray-700 text-white font-bold py-2.5 px-4 rounded-xl transition shadow-md flex justify-center items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="w-32 px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                Tanggal</th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                Pemasok</th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">
                                Bruto</th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">
                                Tara</th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase bg-gray-100/50">
                                Netto (Kg)</th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">
                                Harga</th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">
                                Total Bayar</th>
                            <th scope="col"
                                class="w-24 px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-500 uppercase">
                                Status</th>
                            <th scope="col"
                                class="w-32 px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-500 uppercase">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($transactions as $t)
                            <tr class="transition duration-150 hover:bg-gray-50 group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $t->created_at->format('d/m/Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ $t->created_at->format('H:i') }} WIB</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="flex items-center justify-center flex-shrink-0 text-xs font-bold text-white rounded-full shadow-sm h-9 w-9 bg-gradient-to-br from-sawit to-teal-400 ring-2 ring-white">
                                            {{ substr($t->supplier->name ?? '?', 0, 1) }}
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-bold text-gray-800">
                                                {{ $t->supplier->name ?? 'Tanpa Nama' }}</div>
                                            <div class="font-mono text-xs text-gray-400">#{{ $t->transaction_code }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 font-mono text-sm text-right text-gray-500 whitespace-nowrap">
                                    {{ number_format($t->weight_gross, 0) }}
                                </td>

                                <td class="px-6 py-4 font-mono text-sm text-right text-gray-500 whitespace-nowrap">
                                    {{ number_format($t->weight_tara, 0) }}
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap bg-gray-50/50">
                                    <div class="font-mono text-sm font-bold text-gray-900">
                                        {{ number_format($t->weight_netto, 0) }}</div>
                                    <div class="text-xs text-gray-400">Pot: {{ $t->potongan_percent }}%</div>
                                </td>

                                <td class="px-6 py-4 font-mono text-sm text-right text-gray-600 whitespace-nowrap">
                                    Rp {{ number_format($t->price_per_kg, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <span
                                        class="inline-flex px-3 py-1 font-mono text-sm font-bold leading-5 text-green-700 border border-green-100 rounded-lg bg-green-50">
                                        Rp {{ number_format($t->total_price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if ($t->status == 'paid')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Lunas
                                        </span>
                                    @elseif($t->status == 'voided')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Batal
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ ucfirst($t->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('transaction.print', $t->id) }}" target="_blank"
                                            class="p-2 text-gray-600 transition bg-gray-100 border border-transparent rounded-lg shadow-sm hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200"
                                            title="Cetak Nota">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                            </svg>
                                        </a>

                                        @if ($t->status == 'paid')
                                            <a href="{{ route('transaction.edit', $t->id) }}"
                                                class="p-2 text-gray-600 transition bg-gray-100 border border-transparent rounded-lg shadow-sm hover:bg-yellow-50 hover:text-yellow-600 hover:border-yellow-200"
                                                title="Edit Data">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                                </svg>
                                            </a>

                                            <form action="{{ route('transaction.destroy', $t->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus transaksi ini? Data akan diarsipkan dan saldo dikembalikan.');">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="reason"
                                                    value="Dihapus via Halaman Index">
                                                <button type="submit"
                                                    class="p-2 text-gray-600 transition bg-gray-100 border border-transparent rounded-lg shadow-sm hover:bg-red-50 hover:text-red-600 hover:border-red-200"
                                                    title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-4 h-4">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="flex items-center justify-center w-16 h-16 mb-4 bg-gray-100 border border-gray-100 rounded-full">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <p class="font-medium text-gray-500">Belum ada transaksi.</p>
                                        <p class="mt-1 text-sm text-gray-400">Gunakan tombol "Input Transaksi Baru"
                                            untuk memulai.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                    {{ $transactions->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
