<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-orange-600 bg-orange-100 shadow-sm rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125v-3.75m16.5 4.875H6m16.5 0H6m16.5 0v-3.75a1.125 1.125 0 0 0-1.125-1.125H6.375a1.125 1.125 0 0 0-1.125 1.125v3.75m16.5 0v3.75a1.125 1.125 0 0 1-1.125 1.125H6.375a1.125 1.125 0 0 1-1.125-1.125v-3.75m16.5 0H6" />
                        </svg>
                    </div>
                    Buat Surat Jalan (DO)
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Terbitkan dokumen pengiriman untuk sopir.</p>
            </div>

            <a href="{{ route('delivery.index') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto">

            <div x-data="{
                bruto: {{ old('bruto_origin', 0) }},
                tara: {{ old('tara_origin', 0) }},
                drivers: @js($drivers),
                selectedDriverId: '{{ old('driver_id') }}',
                searchDriver: '',

                // Computed
                get gross() {
                    return Math.max(0, this.bruto - this.tara);
                },
                get isInvalidWeight() {
                    return this.tara > 0 && this.tara >= this.bruto;
                },
                get currentDriver() {
                    return this.drivers.find(d => d.id == this.selectedDriverId) || { name: 'Pilih Sopir' };
                },
                get filteredDrivers() {
                    if (this.searchDriver === '') return this.drivers;
                    return this.drivers.filter(d => d.name.toLowerCase().includes(this.searchDriver.toLowerCase()));
                }
            }" class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <div class="space-y-6 lg:col-span-2">

                    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm sm:rounded-2xl">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="flex items-center gap-2 font-bold text-gray-700">
                                <span
                                    class="flex items-center justify-center w-8 h-8 text-xs font-bold text-white bg-orange-500 rounded-lg">1</span>
                                Data Pengiriman
                            </h3>
                            <span class="font-mono text-xs tracking-wider text-gray-400 uppercase">Outbound</span>
                        </div>

                        <div class="p-6 md:p-8">
                            <form action="{{ route('delivery.store') }}" method="POST" class="space-y-8">
                                @csrf

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                        <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Pilih Sopir
                                            <span class="text-red-500">*</span></label>

                                        <input type="hidden" name="driver_id" x-model="selectedDriverId" required>

                                        <button type="button" @click="open = !open"
                                            class="flex items-center justify-between w-full h-12 px-4 text-left transition bg-white border border-gray-300 shadow-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500">
                                            <span x-text="currentDriver.name"
                                                :class="selectedDriverId ? 'text-gray-800 font-bold' : 'text-gray-400'"></span>
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </button>

                                        <div x-show="open" x-transition
                                            class="absolute z-10 flex flex-col w-full mt-1 overflow-hidden bg-white border border-gray-100 shadow-xl rounded-xl max-h-60">
                                            <div class="p-2 border-b border-gray-100 bg-gray-50">
                                                <input type="text" x-model="searchDriver"
                                                    class="w-full text-sm border-gray-200 rounded-lg focus:border-orange-500 focus:ring-orange-500"
                                                    placeholder="Cari nama sopir...">
                                            </div>
                                            <ul class="flex-1 p-1 overflow-y-auto">
                                                <template x-for="driver in filteredDrivers" :key="driver.id">
                                                    <li @click="selectedDriverId = driver.id; open = false"
                                                        class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 rounded-lg cursor-pointer hover:bg-orange-50 hover:text-orange-700 group">
                                                        <span x-text="driver.name" class="font-medium"></span>
                                                        <span x-show="selectedDriverId == driver.id"
                                                            class="text-orange-500">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                            </svg>
                                                        </span>
                                                    </li>
                                                </template>
                                                <li x-show="filteredDrivers.length === 0"
                                                    class="px-4 py-3 text-sm text-center text-gray-400">
                                                    Tidak ditemukan.
                                                </li>
                                            </ul>
                                        </div>
                                        @if ($drivers->isEmpty())
                                            <p class="mt-1 text-xs text-red-500">* Belum ada data sopir. Tambahkan user
                                                sopir dulu.</p>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Tujuan
                                            Pabrik <span class="text-red-500">*</span></label>
                                        <input type="text" name="factory_name"
                                            class="w-full h-12 placeholder-gray-400 border-gray-300 shadow-sm rounded-xl focus:border-orange-500 focus:ring-orange-500"
                                            placeholder="Contoh: PT. Sawit Makmur" required>
                                    </div>
                                </div>

                                <div class="border-t border-gray-200 border-dashed"></div>

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                                    <div
                                        class="p-4 transition border border-gray-200 bg-gray-50 rounded-2xl group focus-within:border-orange-500 focus-within:ring-1 focus-within:ring-orange-500">
                                        <label
                                            class="block text-[10px] font-bold text-gray-400 uppercase mb-1 group-focus-within:text-orange-500">Bruto
                                            RAM</label>
                                        <div class="flex items-baseline">
                                            <input type="number" name="bruto_origin" x-model.number="bruto"
                                                class="w-full p-0 text-2xl font-black text-gray-800 placeholder-gray-300 bg-transparent border-none focus:ring-0"
                                                placeholder="0" required>
                                            <span class="ml-1 text-sm font-bold text-gray-500">Kg</span>
                                        </div>
                                    </div>

                                    <div
                                        class="p-4 transition border border-gray-200 bg-gray-50 rounded-2xl group focus-within:border-orange-500 focus-within:ring-1 focus-within:ring-orange-500">
                                        <label
                                            class="block text-[10px] font-bold text-gray-400 uppercase mb-1 group-focus-within:text-orange-500">Tara
                                            RAM</label>
                                        <div class="flex items-baseline">
                                            <input type="number" name="tara_origin" x-model.number="tara"
                                                class="w-full p-0 text-2xl font-black text-gray-800 placeholder-gray-300 bg-transparent border-none focus:ring-0"
                                                placeholder="0" required>
                                            <span class="ml-1 text-sm font-bold text-gray-500">Kg</span>
                                        </div>
                                    </div>

                                    <div
                                        class="relative p-4 overflow-hidden border border-orange-200 bg-orange-50 rounded-2xl">
                                        <label class="block text-[10px] font-bold text-orange-600 uppercase mb-1">Gross
                                            Kirim</label>
                                        <div class="relative z-10 flex items-baseline">
                                            <span class="text-3xl font-black text-orange-700" x-text="gross">0</span>
                                            <span class="ml-1 text-sm font-bold text-orange-600">Kg</span>
                                        </div>
                                        <div x-show="isInvalidWeight"
                                            class="absolute inset-0 z-20 flex items-center justify-center text-xs font-bold text-red-600 bg-red-100 animate-pulse">
                                            Tara > Bruto!
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Uang Jalan /
                                        Sangu (Opsional)</label>
                                    <div class="flex shadow-sm rounded-xl">
                                        <span
                                            class="inline-flex items-center px-4 font-bold text-gray-500 border border-r-0 border-gray-300 rounded-l-xl bg-gray-50">
                                            Rp
                                        </span>
                                        <input type="number" name="uang_jalan"
                                            class="flex-1 block w-full py-3 text-lg font-bold text-gray-800 placeholder-gray-300 transition border-gray-300 rounded-none rounded-r-xl focus:border-orange-500 focus:ring-orange-500"
                                            placeholder="0" required>
                                    </div>
                                    <p class="mt-2 text-xs text-gray-400">Uang jalan akan memotong Saldo Kas.</p>
                                </div>

                                <div class="pt-4 border-t border-gray-100">
                                    <button type="submit"
                                        class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 px-6 rounded-xl shadow-lg transition transform hover:scale-[1.01] flex justify-center items-center gap-3 text-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                        </svg>
                                        TERBITKAN SURAT JALAN
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-1">

                    <div class="sticky p-6 bg-white border border-gray-200 shadow-lg rounded-2xl top-6">
                        <div
                            class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-400 to-red-500 rounded-t-2xl">
                        </div>

                        <h4 class="flex items-center gap-2 mb-4 font-bold text-gray-800">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01 2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Preview DO
                        </h4>

                        <div
                            class="py-4 mb-4 space-y-4 font-mono text-sm border-t border-b border-gray-200 border-dashed">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tanggal:</span>
                                <span class="font-bold text-gray-800">{{ date('d/m/Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Sopir:</span>
                                <span class="font-bold text-gray-800" x-text="currentDriver.name">...</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Bruto:</span>
                                <span class="font-bold text-gray-800"><span x-text="bruto">0</span> Kg</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tara:</span>
                                <span class="font-bold text-gray-800"><span x-text="tara">0</span> Kg</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="mb-1 text-xs font-bold text-orange-500 uppercase">Total Muatan (Gross)</p>
                            <h3 class="text-3xl font-black text-gray-900"><span x-text="gross">0</span> Kg</h3>
                        </div>

                        <div class="flex items-start gap-2 p-3 mt-6 border border-yellow-100 rounded-lg bg-yellow-50">
                            <svg class="w-4 h-4 text-yellow-600 mt-0.5 flex-shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-[10px] text-yellow-800 leading-tight">
                                Pastikan sopir membawa lembar Surat Jalan fisik saat berangkat untuk diserahkan ke
                                pabrik.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
