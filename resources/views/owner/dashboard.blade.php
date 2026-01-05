<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Executive Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto space-y-8">

            <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-center">
                <div>
                    <h2 class="flex items-center gap-2 text-2xl font-bold text-gray-800">
                        <svg class="w-8 h-8 text-ram-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                        Executive Dashboard
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">Pantauan Real-time & Kontrol Strategis Bisnis</p>
                </div>

            </div>

            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm sm:rounded-xl">
                <div class="flex items-center justify-between px-6 py-4 text-white border-b border-gray-100 bg-ram-600">
                    <h3 class="flex items-center gap-2 font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                            </path>
                        </svg>
                        Kontrol Parameter Bisnis
                    </h3>
                    <span class="px-2 py-1 font-mono text-xs rounded bg-white/20">
                        Updated: {{ $settings->updated_at->format('d M H:i') }}
                    </span>
                </div>

                <div class="p-6 bg-gray-50">
                    <form action="{{ route('owner.updateSettings') }}" method="POST">
                        @csrf
                        <div class="grid items-end grid-cols-1 gap-6 md:grid-cols-3">

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Harga Referensi Pabrik</label>
                                <div class="flex rounded-lg shadow-sm">
                                    <span
                                        class="inline-flex items-center px-3 text-sm font-bold text-gray-500 bg-white border border-r-0 border-gray-300 rounded-l-lg">Rp</span>
                                    <input type="number" name="reference_price"
                                        value="{{ $settings->reference_price }}"
                                        class="flex-1 block w-full text-lg font-bold border-gray-300 rounded-none rounded-r-lg text-ram-600 focus:border-ram-500 focus:ring-ram-500"
                                        required>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Harga jual kontrak ke Pabrik.</p>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Minimal Margin (Wajib
                                    Untung)</label>
                                <div class="flex rounded-lg shadow-sm">
                                    <span
                                        class="inline-flex items-center px-3 text-sm font-bold text-gray-500 bg-white border border-r-0 border-gray-300 rounded-l-lg">Rp</span>
                                    <input type="number" name="min_margin" value="{{ $settings->min_margin }}"
                                        class="flex-1 block w-full text-lg font-bold text-green-600 border-gray-300 rounded-none rounded-r-lg focus:border-green-500 focus:ring-green-500"
                                        required>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Sistem memblokir jika margin tipis.</p>
                            </div>

                            <div
                                class="flex items-center justify-between p-3 border border-blue-200 rounded-lg shadow-sm bg-blue-50">
                                <div>
                                    <p class="text-xs font-bold text-blue-600 uppercase">Batas Beli Admin</p>
                                    <p class="text-xl font-bold text-blue-800">Rp
                                        {{ number_format($settings->reference_price - $settings->min_margin) }}</p>
                                </div>
                                <button type="submit"
                                    class="px-4 py-2 text-sm font-bold text-white transition rounded shadow bg-ram-600 hover:bg-ram-700">
                                    SIMPAN
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @if (Auth::user()->role_id === 3)
                    <div
                        class="relative p-6 overflow-hidden text-white shadow-lg bg-gradient-to-br from-green-500 to-green-600 rounded-xl">
                        <div class="relative z-10 text-center">
                            <p class="text-sm font-medium tracking-wider text-green-100 uppercase">Saldo Kas Aktif</p>
                            <h3 class="mt-1 mb-1 text-3xl font-extrabold">Rp {{ number_format($saldoKas) }}</h3>
                            <span class="text-xs bg-white/20 px-2 py-0.5 rounded">Siap digunakan</span>
                        </div>
                        <svg class="absolute w-24 h-24 text-white -bottom-6 -right-6 opacity-10" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>

                    <div
                        class="relative p-6 overflow-hidden text-white shadow-lg bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-xl">
                        <div class="relative z-10 text-center">
                            <p class="text-sm font-medium tracking-wider text-yellow-100 uppercase">Stok Sawit di RAM
                            </p>
                            <h3 class="mt-1 mb-1 text-3xl font-extrabold">{{ number_format($stokFisik) }} Kg</h3>
                            <span class="text-xs bg-white/20 px-2 py-0.5 rounded">Total Masuk - Keluar</span>
                        </div>
                        <svg class="absolute w-24 h-24 text-white -bottom-6 -right-6 opacity-10" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>

                    <div
                        class="bg-gradient-to-br {{ $profit >= 0 ? 'from-blue-500 to-blue-600' : 'from-red-500 to-red-600' }} rounded-xl p-6 text-white shadow-lg relative overflow-hidden">
                        <div class="relative z-10 text-center">
                            <p class="text-sm font-medium tracking-wider text-blue-100 uppercase">Estimasi Laba (Bulan
                                Ini)</p>
                            <h3 class="mt-1 mb-1 text-3xl font-extrabold">Rp {{ number_format($profit) }}</h3>
                            <div class="flex justify-center gap-2 mt-2 text-xs opacity-90">
                                <span>In: {{ number_format($income) }}</span> | <span>Out:
                                    {{ number_format($expense) }}</span>
                            </div>
                        </div>
                        <svg class="absolute w-24 h-24 text-white -bottom-6 -right-6 opacity-10" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                @else
                    <div class="col-span-3 p-8 text-center text-gray-400 bg-gray-800 border border-gray-700 rounded-xl">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                        <h3 class="text-xl font-bold text-gray-200">DATA SENSOR</h3>
                        <p class="text-sm">Anda tidak memiliki akses untuk melihat data keuangan sensitif.</p>
                    </div>
                @endif
            </div>

            <div class="overflow-hidden bg-white border border-red-200 shadow-sm sm:rounded-xl">
                <div class="flex items-center gap-2 px-6 py-4 border-b border-red-100 bg-red-50">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    <h3 class="font-bold text-red-800">Peringatan Dini: Susut Tinggi (>2%)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-red-100">
                        <thead class="bg-red-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-bold text-left text-red-800 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-xs font-bold text-left text-red-800 uppercase">Tujuan</th>
                                <th class="px-6 py-3 text-xs font-bold text-right text-red-800 uppercase">Kirim (Kg)
                                </th>
                                <th class="px-6 py-3 text-xs font-bold text-right text-red-800 uppercase">Pabrik (Kg)
                                </th>
                                <th class="px-6 py-3 text-xs font-bold text-center text-red-800 uppercase">Susut</th>
                                <th class="px-6 py-3 text-xs font-bold text-left text-red-800 uppercase">Alasan (BA)
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-red-50">
                            @forelse($anomaliSusut as $item)
                                <tr class="transition hover:bg-red-50">
                                    <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm font-bold text-gray-800 whitespace-nowrap">
                                        {{ $item->factory_name }}</td>
                                    <td class="px-6 py-4 font-mono text-sm text-right whitespace-nowrap">
                                        {{ number_format($item->gross_weight_origin) }}</td>
                                    <td class="px-6 py-4 font-mono text-sm text-right whitespace-nowrap">
                                        {{ number_format($item->netto_weight_factory) }}</td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <span
                                            class="px-2 py-1 text-xs font-bold text-red-800 bg-red-100 rounded">{{ number_format($item->shrinkage_percent, 2) }}%</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm italic text-red-600">"{{ $item->anomaly_note }}"</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 font-medium text-center text-green-600">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-8 h-8 mb-2 text-green-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Aman. Tidak ada anomali susut belakangan ini.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden bg-white border border-yellow-200 shadow-sm sm:rounded-xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-yellow-100 bg-yellow-50">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <h3 class="font-bold text-yellow-800">Audit Sortasi (Potongan Mencurigakan < 3%)</h3>
                    </div>
                    <span class="px-2 py-1 text-xs font-bold text-yellow-800 bg-yellow-100 rounded">Wajib Cek Bukti
                        Foto</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-yellow-100">
                        <thead class="bg-yellow-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-bold text-left text-yellow-800 uppercase">Tgl & Jam
                                </th>
                                <th class="px-6 py-3 text-xs font-bold text-left text-yellow-800 uppercase">Kode TRX
                                </th>
                                <th class="px-6 py-3 text-xs font-bold text-left text-yellow-800 uppercase">Petani</th>
                                <th class="px-6 py-3 text-xs font-bold text-center text-yellow-800 uppercase">Potongan
                                </th>
                                <th class="px-6 py-3 text-xs font-bold text-left text-yellow-800 uppercase">Alasan
                                    Kasir</th>
                                <th class="px-6 py-3 text-xs font-bold text-center text-yellow-800 uppercase">Bukti
                                    Fisik</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-yellow-50">
                            @forelse($suspiciousGrading as $g)
                                <tr class="transition hover:bg-yellow-50">
                                    <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">
                                        {{ $g->created_at->format('d M H:i') }}</td>
                                    <td class="px-6 py-4 text-sm font-bold whitespace-nowrap">
                                        {{ $g->transaction_code }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-800 whitespace-nowrap">
                                        {{ $g->supplier->name }}</td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <span
                                            class="px-2 py-1 text-xs font-bold text-yellow-800 bg-yellow-100 rounded">{{ $g->potongan_percent }}%</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm italic text-gray-500">"{{ $g->grading_note }}"</td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        @if ($g->grading_proof)
                                            <a href="{{ route('private.file', ['path' => $g->grading_proof]) }}"
                                                target="_blank"
                                                class="inline-flex items-center px-3 py-1 text-xs font-bold text-white transition bg-gray-800 rounded shadow hover:bg-gray-900">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                                Cek Foto
                                            </a>
                                        @else
                                            <span class="text-xs text-red-400">Tidak ada bukti</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 font-medium text-center text-green-600">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-8 h-8 mb-2 text-green-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Aman. Tidak ada transaksi dengan potongan mencurigakan.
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
