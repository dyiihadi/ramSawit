<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-yellow-600 bg-yellow-100 shadow-sm rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </div>
                    Koreksi Biaya Operasional
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Revisi data pengeluaran ID: #EXP-{{ $expense->id }}</p>
            </div>

            <a href="{{ route('expense.index') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Batal & Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <div class="space-y-6 lg:col-span-2">

                    <div class="flex gap-3 p-4 border-l-4 border-yellow-400 shadow-sm bg-yellow-50 rounded-r-xl">
                        <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-bold text-yellow-800 uppercase">Mode Koreksi Data</h4>
                            <p class="mt-1 text-sm text-yellow-700">
                                Perubahan nominal akan <strong>otomatis menghitung ulang</strong> Saldo Kas saat ini.
                                Pastikan revisi sesuai dengan fisik uang.
                            </p>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm sm:rounded-2xl">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-700">Form Perubahan Data</h3>
                        </div>

                        <div class="p-6 md:p-8">
                            <form action="{{ route('expense.update', $expense->id) }}" method="POST" class="space-y-6">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Nominal
                                        Baru</label>
                                    <div class="relative shadow-sm rounded-xl group">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <span
                                                class="text-xl font-bold text-gray-400 group-focus-within:text-yellow-500">Rp</span>
                                        </div>
                                        <input type="number" name="amount"
                                            value="{{ old('amount', $expense->amount) }}"
                                            class="block w-full py-3 pl-12 text-2xl font-black text-gray-800 placeholder-gray-300 transition border-gray-300 rounded-xl focus:border-yellow-500 focus:ring-yellow-500"
                                            placeholder="0" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Keterangan /
                                        Alasan Revisi</label>
                                    <textarea name="description" rows="3"
                                        class="block w-full py-3 text-base text-gray-800 placeholder-gray-400 border-gray-300 shadow-sm rounded-xl focus:border-yellow-500 focus:ring-yellow-500"
                                        required>{{ old('description', $expense->description) }}</textarea>
                                    <p class="text-[10px] text-gray-400 mt-2 italic">* Sistem akan otomatis menambahkan
                                        "Edited by {{ Auth::user()->name }}" di belakang keterangan.</p>
                                </div>

                                <hr class="border-gray-100 border-dashed">

                                <div class="flex gap-3">
                                    <button type="submit"
                                        class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-yellow-500/30 transition transform hover:scale-[1.01] flex justify-center items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                        </svg>
                                        SIMPAN PERUBAHAN
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-1">

                    <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <h4
                            class="pb-2 mb-4 text-xs font-bold tracking-wider text-gray-700 uppercase border-b border-gray-100">
                            Informasi Audit</h4>

                        <div class="space-y-4">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-bold">Tanggal Input</p>
                                <p class="flex items-center gap-2 text-sm font-medium text-gray-800">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($expense->date)->format('d F Y, H:i') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-bold">Diinput Oleh</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <div
                                        class="flex items-center justify-center w-6 h-6 text-xs font-bold text-gray-600 bg-gray-200 rounded-full">
                                        {{ substr($expense->creator->name ?? 'S', 0, 1) }}
                                    </div>
                                    <span
                                        class="text-sm font-medium text-gray-800">{{ $expense->creator->name ?? 'System' }}</span>
                                </div>
                            </div>
                        </div>

                        @if ($expense->payment_proof)
                            <div class="pt-4 mt-6 border-t border-gray-100">
                                <p class="text-[10px] text-gray-400 uppercase font-bold mb-2">Bukti Fisik</p>
                                <a href="{{ route('private.file', ['path' => $expense->payment_proof]) }}"
                                    target="_blank"
                                    class="block w-full py-2 text-xs font-bold text-center text-blue-600 transition border border-gray-200 rounded-lg bg-gray-50 hover:bg-blue-50 hover:border-blue-200">
                                    Lihat Foto Bukti
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 border border-red-100 bg-red-50 rounded-2xl">
                        <h4 class="mb-2 text-xs font-bold tracking-wider text-red-800 uppercase">Zona Bahaya</h4>
                        <p class="mb-4 text-xs text-red-600">
                            Menghapus data akan mengembalikan saldo kas (Refund).
                        </p>

                        <form action="{{ route('expense.destroy', $expense->id) }}" method="POST"
                            onsubmit="return confirm('⚠️ PERINGATAN: Hapus pengeluaran ini?\n\nSaldo kas akan otomatis BERTAMBAH kembali (Refund).');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full py-2.5 bg-white border border-red-200 text-red-600 font-bold text-sm rounded-lg hover:bg-red-600 hover:text-white transition shadow-sm flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                                Hapus Permanen
                            </button>
                        </form>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
