<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-red-600 bg-red-100 shadow-sm rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    Catat Biaya Operasional
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Input pengeluaran harian seperti solar, makan, ATK, dll.</p>
            </div>

            <a href="{{ route('expense.index') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Lihat Riwayat
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{
        amount: '',
        description: '',
        quickAmounts: [50000, 100000, 200000, 500000],
        quickTags: ['Beli Solar Genset', 'Uang Makan Sopir', 'Perbaikan Alat', 'Beli Pulsa Listrik', 'ATK Kantor', 'Konsumsi Tamu']
    }">

        <div class="mx-auto">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <div class="space-y-6 lg:col-span-2">

                    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm sm:rounded-2xl">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="flex items-center gap-2 font-bold text-gray-700">
                                <span
                                    class="flex items-center justify-center w-8 h-8 text-xs font-bold text-white bg-red-600 rounded-lg">1</span>
                                Form Pengeluaran
                            </h3>
                            <span class="font-mono text-xs tracking-wider text-gray-400 uppercase">Expense Out</span>
                        </div>

                        <div class="p-6 md:p-8">
                            <form action="{{ route('expense.store') }}" method="POST" class="space-y-8">
                                @csrf

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Nominal
                                        Pengeluaran</label>

                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <template x-for="val in quickAmounts">
                                            <button type="button" @click="amount = val"
                                                class="px-3 py-1 text-xs font-bold text-red-600 transition border border-red-200 rounded-full bg-red-50 hover:bg-red-100">
                                                + <span x-text="(val/1000) + 'k'"></span>
                                            </button>
                                        </template>
                                    </div>

                                    <div class="relative shadow-sm rounded-xl group">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <span
                                                class="text-xl font-bold text-gray-400 group-focus-within:text-red-500">Rp</span>
                                        </div>
                                        <input type="number" name="amount" x-model="amount"
                                            class="block w-full py-4 pl-12 text-3xl font-black text-gray-800 placeholder-gray-300 transition border-gray-300 rounded-xl focus:border-red-500 focus:ring-red-500"
                                            placeholder="0" required autofocus>
                                    </div>
                                    <p class="mt-2 text-xs italic text-red-400">* Pastikan saldo kas mencukupi sebelum
                                        input.</p>
                                </div>

                                <div class="border-t border-gray-200 border-dashed"></div>

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Keperluan /
                                        Keterangan</label>

                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <template x-for="tag in quickTags">
                                            <button type="button" @click="description = tag"
                                                class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 border border-transparent rounded-lg hover:bg-white hover:border-gray-300 hover:shadow-sm transition">
                                                <span x-text="tag"></span>
                                            </button>
                                        </template>
                                    </div>

                                    <input type="text" name="description" x-model="description"
                                        class="block w-full py-3 text-base text-gray-800 placeholder-gray-400 border-gray-300 shadow-sm rounded-xl focus:border-red-500 focus:ring-red-500"
                                        placeholder="Ketik keterangan detail..." required>
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-red-500/30 transition transform hover:scale-[1.01] flex justify-center items-center gap-3 text-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        SIMPAN PENGELUARAN
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-1">

                    <div class="sticky overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl top-6">
                        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-gray-50">
                            <h4 class="flex items-center gap-2 text-sm font-bold text-gray-700 uppercase">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                10 Transaksi Terakhir
                            </h4>
                        </div>

                        <div class="max-h-[500px] overflow-y-auto custom-scrollbar">
                            <ul class="divide-y divide-gray-100">
                                @forelse($recentExpenses as $exp)
                                    <li class="p-4 transition hover:bg-red-50/50 group">
                                        <div class="flex items-start justify-between mb-1">
                                            <span
                                                class="text-[10px] font-mono text-gray-400 uppercase">{{ \Carbon\Carbon::parse($exp->created_at)->format('d M H:i') }}</span>
                                            <span class="text-sm font-bold text-red-600">- Rp
                                                {{ number_format($exp->amount / 1000, 0) }}k</span>
                                        </div>
                                        <p
                                            class="text-xs font-medium leading-relaxed text-gray-700 transition line-clamp-2 group-hover:text-red-800">
                                            {{ str_replace('BIAYA OPS: ', '', $exp->description) }}
                                        </p>
                                    </li>
                                @empty
                                    <li class="p-8 text-sm italic text-center text-gray-400">
                                        Belum ada data pengeluaran.
                                    </li>
                                @endforelse
                            </ul>
                        </div>

                        <div class="p-3 text-center border-t border-gray-200 bg-gray-50">
                            <a href="{{ route('expense.index') }}"
                                class="text-xs font-bold text-red-600 hover:underline">Lihat Semua Data &rarr;</a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
