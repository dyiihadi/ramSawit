<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm sm:rounded-xl">

                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-yellow-50">
                    <h3 class="flex items-center gap-2 font-bold text-yellow-800">
                        <div class="p-2 bg-yellow-100 rounded-lg">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </div>
                        Edit Transaksi #{{ $trx->transaction_code }}
                    </h3>
                    <a href="{{ route('dashboard') }}"
                        class="px-3 py-1 text-xs font-bold text-gray-600 transition bg-white border border-gray-200 rounded hover:bg-gray-50">
                        Batal
                    </a>
                </div>

                <div class="p-6 md:p-8">

                    <div class="grid grid-cols-2 gap-4 p-4 mb-6 border border-gray-200 rounded-lg bg-gray-50">
                        <div>
                            <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Pemasok</p>
                            <p class="font-bold text-gray-800">{{ $trx->supplier->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Harga Deal</p>
                            <p class="font-bold text-gray-800">Rp {{ number_format($trx->price_per_kg) }} /Kg</p>
                        </div>
                    </div>

                    <form action="{{ route('transaction.update', $trx->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="pb-2 mb-4 border-b border-gray-100">
                            <h4 class="font-bold text-gray-700">Koreksi Data Timbangan</h4>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Berat Bruto (Kg)</label>
                                <input type="number" name="weight_gross"
                                    class="block w-full py-3 text-lg font-bold text-gray-800 transition border-gray-300 shadow-sm rounded-xl focus:border-yellow-500 focus:ring-yellow-500"
                                    value="{{ $trx->weight_gross }}" required>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Berat Tara (Kg)</label>
                                <input type="number" name="weight_tara"
                                    class="block w-full py-3 text-lg font-bold text-gray-800 transition border-gray-300 shadow-sm rounded-xl focus:border-yellow-500 focus:ring-yellow-500"
                                    value="{{ $trx->weight_tara }}" required>
                            </div>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-bold text-red-600">Alasan Perubahan <span
                                    class="text-red-500">*</span></label>
                            <textarea name="edit_reason" rows="3"
                                class="block w-full text-sm transition border-red-300 shadow-sm rounded-xl focus:border-red-500 focus:ring-red-500"
                                placeholder="Contoh: Salah ketik angka nol, Timbangan dikalibrasi ulang..." required></textarea>
                            <p class="flex items-center gap-1 mt-2 text-xs text-gray-500">
                                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Alasan ini akan tercatat permanen di Audit Log sistem.
                            </p>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full py-3.5 px-4 bg-yellow-500 hover:bg-yellow-600 text-white font-bold rounded-xl shadow-md hover:shadow-lg transition transform hover:scale-[1.01] flex justify-center items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                                    </path>
                                </svg>
                                SIMPAN PERUBAHAN
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
