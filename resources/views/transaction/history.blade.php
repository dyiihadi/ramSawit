<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Riwayat Perubahan Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">

            <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
                <div>
                    <h3 class="flex items-center gap-2 text-lg font-bold text-gray-800">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        History Transaksi: #{{ $trx->transaction_code }}
                    </h3>
                    <p class="text-sm text-gray-500">Jejak audit perubahan data timbangan & pembayaran.</p>
                </div>
                <a href="{{ url()->previous() }}"
                    class="px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50">
                    &larr; Kembali
                </a>
            </div>

            <div class="overflow-hidden bg-white border border-blue-200 shadow-sm sm:rounded-xl">
                <div class="px-6 py-4 border-b border-blue-100 bg-blue-50">
                    <h4 class="font-bold text-blue-800">Status Data Saat Ini</h4>
                </div>
                <div class="grid grid-cols-1 gap-6 p-6 text-sm sm:grid-cols-2 md:grid-cols-4">

                    <div>
                        <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Status Pembayaran</p>
                        @if ($trx->status == 'paid')
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                LUNAS (PAID)
                            </span>
                        @elseif($trx->status == 'voided')
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                DIBATALKAN (VOID)
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-800">
                                {{ strtoupper($trx->status) }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Berat Netto</p>
                        <p class="text-lg font-bold text-gray-800">{{ number_format($trx->weight_netto) }} Kg</p>
                    </div>

                    <div>
                        <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Total Bayar</p>
                        <p class="text-lg font-bold text-green-600">Rp {{ number_format($trx->total_price) }}</p>
                    </div>

                    <div>
                        <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Update Terakhir</p>
                        <p class="font-mono text-gray-600">{{ $trx->updated_at->format('d M Y, H:i') }}</p>
                    </div>

                </div>
            </div>

            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm sm:rounded-xl">
                <div class="flex items-center gap-2 px-6 py-4 text-white bg-gray-800 border-b border-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h4 class="font-bold">Timeline Perubahan</h4>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="text-gray-500 bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 font-bold tracking-wider text-left uppercase">Waktu</th>
                                <th class="px-6 py-3 font-bold tracking-wider text-left uppercase">User (Pelaku)</th>
                                <th class="px-6 py-3 font-bold tracking-wider text-center uppercase">Aksi</th>
                                <th class="w-1/3 px-6 py-3 font-bold tracking-wider text-left uppercase">Detail
                                    Perubahan</th>
                                <th class="px-6 py-3 font-bold tracking-wider text-left uppercase">Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($trx->logs as $log)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-6 py-4 font-mono text-gray-500 whitespace-nowrap">
                                        {{ $log->created_at->format('d/m/y H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $log->user->name }}</div>
                                        <span
                                            class="text-[10px] uppercase font-bold px-2 py-0.5 rounded {{ $log->user->role_id == 2 ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                                            {{ $log->user->role_id == 2 ? 'IT Admin' : 'Ops Admin' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($log->action == 'UPDATE')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                                EDIT
                                            </span>
                                        @elseif($log->action == 'DELETE (SOFT)')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                                HAPUS
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-800">
                                                {{ $log->action }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($log->action == 'UPDATE')
                                            <ul class="space-y-1 text-gray-600 list-disc list-inside">
                                                @if ($log->old_data['weight_gross'] != $log->new_data['weight_gross'])
                                                    <li>Gross: <span
                                                            class="text-red-400 line-through">{{ $log->old_data['weight_gross'] }}</span>
                                                        &rarr; <span
                                                            class="font-bold text-green-600">{{ $log->new_data['weight_gross'] }}</span>
                                                    </li>
                                                @endif
                                                @if ($log->old_data['weight_tara'] != $log->new_data['weight_tara'])
                                                    <li>Tara: <span
                                                            class="text-red-400 line-through">{{ $log->old_data['weight_tara'] }}</span>
                                                        &rarr; <span
                                                            class="font-bold text-green-600">{{ $log->new_data['weight_tara'] }}</span>
                                                    </li>
                                                @endif
                                                @if ($log->old_data['total_price'] != $log->new_data['total_price'])
                                                    <li>Total: <span class="text-red-400 line-through">Rp
                                                            {{ number_format($log->old_data['total_price']) }}</span>
                                                        &rarr; <span class="font-bold text-green-600">Rp
                                                            {{ number_format($log->new_data['total_price']) }}</span>
                                                    </li>
                                                @endif
                                            </ul>
                                        @else
                                            <span class="italic text-gray-400">Data Transaksi dihapus/diarsipkan.</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 italic text-gray-600">
                                        "{{ $log->reason }}"
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 mb-3 text-gray-300" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <p class="font-medium">Belum ada riwayat perubahan (Data Orisinil).</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
