<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-white shadow-sm bg-gradient-to-br from-sawit to-teal-600 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    Input Transaksi Baru
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Catat penimbangan buah masuk (Inbound) dari petani.</p>
            </div>

            <a href="{{ route('sawit-masuk.index') }}"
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
                price: {{ $todayPrice->buying_price ?? 0 }},
                bruto: {{ old('weight_gross', 0) }},
                tara: {{ old('weight_tara', 0) }},
                potonganPercent: {{ old('potongan_percent', 3) }},
                paymentMethod: 'cash',
                selectedSupplierId: '',

                // Data Supplier
                currentBalance: {{ $currentBalance ?? 0 }},

                suppliers: @js($suppliers->keyBy('id')),

                // Hitungan Real-time
                get netto() { return Math.max(0, this.bruto - this.tara); },
                get potonganKg() { return this.netto * (this.potonganPercent / 100); },
                get nettoBersih() { return this.netto - this.potonganKg; },
                get totalBayar() { return Math.floor(this.nettoBersih * this.price); },

                // PERUBAHAN 2: Logic Cek Saldo
                get isOverBudget() {
                    // Cek hanya jika metode bayar Cash/Tunai
                    if (this.paymentMethod === 'cash') {
                        return this.totalBayar > this.currentBalance;
                    }
                    return false;
                },

                // Logic Validasi & UI
                get isLowCut() { return this.potonganPercent >= 0 && this.potonganPercent < 3.0; },

                get currentSupplier() { return this.suppliers[this.selectedSupplierId] || {}; },
                get hasBankAccount() {
                    return this.currentSupplier.bank_name && this.currentSupplier.bank_account_number;
                }
            }" class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <div class="space-y-6 lg:col-span-2">

                    <div
                        class="flex items-center justify-between p-4 border bg-gradient-to-r from-sawit/10 to-teal-50 border-sawit/20 rounded-2xl">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white rounded-full shadow-sm text-sawit">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase">Harga Beli Hari Ini</p>
                                <p class="text-xl font-black text-gray-800">Rp
                                    {{ number_format($todayPrice->buying_price ?? 0, 0, ',', '.') }} <span
                                        class="text-sm font-medium text-gray-500">/Kg</span></p>
                            </div>
                        </div>
                        <div class="hidden text-xs text-right text-gray-500 sm:block">
                            <p>Update Terakhir:</p>
                            <p class="font-bold">
                                {{ \Carbon\Carbon::parse($todayPrice->updated_at ?? now())->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm sm:rounded-2xl">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="flex items-center gap-2 font-bold text-gray-700">
                                <span
                                    class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-gray-800 rounded-full">1</span>
                                Data Timbangan
                            </h3>
                        </div>

                        <div class="p-6 md:p-8">
                            <form action="{{ route('buy.store') }}" method="POST" enctype="multipart/form-data"
                                class="space-y-8">
                                @csrf

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="md:col-span-2" x-data="{
                                        open: false,
                                        search: '',
                                        get filteredSuppliers() {
                                            // Ubah object suppliers jadi array agar bisa difilter
                                            return Object.values(this.suppliers).filter(s =>
                                                s.name.toLowerCase().includes(this.search.toLowerCase())
                                            );
                                        },
                                        selectSupplier(id) {
                                            this.selectedSupplierId = id;
                                            this.open = false;
                                            this.search = '';
                                        }
                                    }" @click.away="open = false">

                                        <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Pilih Petani
                                            / Supplier</label>

                                        <div class="relative">
                                            <input type="hidden" name="supplier_id" x-model="selectedSupplierId"
                                                required>

                                            <button type="button" @click="open = !open"
                                                class="flex items-center justify-between w-full h-12 px-4 text-left transition bg-white border border-gray-300 shadow-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-sawit focus:border-sawit">

                                                <span class="block truncate"
                                                    x-text="selectedSupplierId ? suppliers[selectedSupplierId].name : '-- Cari Nama Petani --'"
                                                    :class="selectedSupplierId ? 'text-gray-800 font-bold' : 'text-gray-400'">
                                                </span>

                                                <span class="flex items-center pr-2 pointer-events-none">
                                                    <svg class="w-5 h-5 text-gray-400"
                                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            </button>

                                            <div x-show="open" x-transition:leave="transition ease-in duration-100"
                                                x-transition:leave-start="opacity-100"
                                                x-transition:leave-end="opacity-0"
                                                class="absolute z-50 flex flex-col w-full mt-1 overflow-hidden bg-white shadow-lg rounded-xl ring-1 ring-black ring-opacity-5 max-h-60 focus:outline-none">

                                                <div class="p-2 border-b border-gray-100 bg-gray-50">
                                                    <input type="text" x-model="search" x-ref="searchInput"
                                                        class="w-full px-3 py-2 text-sm border-gray-200 rounded-lg focus:ring-sawit focus:border-sawit"
                                                        placeholder="Ketik nama petani...">
                                                </div>

                                                <ul
                                                    class="flex-1 py-1 overflow-auto text-base max-h-48 sm:text-sm custom-scrollbar">

                                                    <li @click="selectSupplier('')"
                                                        class="relative py-2 pl-3 text-gray-400 cursor-pointer select-none hover:bg-gray-50 pr-9">
                                                        <span class="block font-normal truncate">-- Reset Pilihan
                                                            --</span>
                                                    </li>

                                                    <template x-for="s in filteredSuppliers" :key="s.id">
                                                        <li @click="selectSupplier(s.id)"
                                                            class="relative py-2 pl-3 cursor-pointer select-none pr-9 hover:bg-sawit/10 group">

                                                            <div class="flex items-center justify-between">
                                                                <span
                                                                    class="block font-normal text-gray-800 truncate group-hover:font-bold"
                                                                    x-text="s.name"></span>
                                                                <span
                                                                    class="mr-2 text-xs text-gray-400 group-hover:text-sawit"
                                                                    x-text="s.phone || '-'"></span>
                                                            </div>

                                                            <span x-show="selectedSupplierId == s.id"
                                                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-sawit">
                                                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 20 20" fill="currentColor">
                                                                    <path fill-rule="evenodd"
                                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                        clip-rule="evenodd" />
                                                                </svg>
                                                            </span>
                                                        </li>
                                                    </template>

                                                    <li x-show="filteredSuppliers.length === 0"
                                                        class="px-4 py-3 text-sm text-center text-gray-500">
                                                        Tidak ada nama yang cocok.
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Nama
                                            Sopir</label>
                                        <input type="text" name="driver_name"
                                            class="w-full h-12 placeholder-gray-400 border-gray-300 shadow-sm rounded-xl focus:border-sawit focus:ring-sawit"
                                            placeholder="Nama pengantar...">
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">No.
                                            Polisi</label>
                                        <input type="text" name="plate_number"
                                            class="w-full h-12 font-bold placeholder-gray-400 uppercase border-gray-300 shadow-sm rounded-xl focus:border-sawit focus:ring-sawit"
                                            placeholder="BM 1234 XX">
                                    </div>
                                </div>

                                <div class="border-t border-gray-200 border-dashed"></div>

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                                    <div
                                        class="p-4 transition border border-gray-200 bg-gray-50 rounded-2xl group focus-within:border-sawit focus-within:ring-1 focus-within:ring-sawit">
                                        <label
                                            class="block text-[10px] font-bold text-gray-400 uppercase mb-1 group-focus-within:text-sawit">Berat
                                            Bruto</label>
                                        <div class="flex items-baseline">
                                            <input type="number" name="weight_gross" x-model.number="bruto"
                                                class="w-full p-0 text-3xl font-black text-gray-800 placeholder-gray-300 bg-transparent border-none focus:ring-0"
                                                placeholder="0" required>
                                            <span class="ml-1 text-sm font-bold text-gray-500">Kg</span>
                                        </div>
                                    </div>

                                    <div
                                        class="p-4 transition border border-gray-200 bg-gray-50 rounded-2xl group focus-within:border-sawit focus-within:ring-1 focus-within:ring-sawit">
                                        <label
                                            class="block text-[10px] font-bold text-gray-400 uppercase mb-1 group-focus-within:text-sawit">Berat
                                            Tara</label>
                                        <div class="flex items-baseline">
                                            <input type="number" name="weight_tara" x-model.number="tara"
                                                class="w-full p-0 text-3xl font-black text-gray-800 placeholder-gray-300 bg-transparent border-none focus:ring-0"
                                                placeholder="0" required>
                                            <span class="ml-1 text-sm font-bold text-gray-500">Kg</span>
                                        </div>
                                    </div>

                                    <div
                                        class="relative p-4 transition bg-white border-2 border-red-100 rounded-2xl group focus-within:border-red-400">
                                        <label class="block text-[10px] font-bold text-red-400 uppercase mb-1">Potongan
                                            (%)</label>
                                        <div class="flex items-baseline">
                                            <input type="number" step="0.01" name="potongan_percent"
                                                x-model.number="potonganPercent"
                                                class="w-full p-0 text-3xl font-black text-red-500 placeholder-red-200 bg-transparent border-none focus:ring-0"
                                                placeholder="0" required>
                                            <span class="ml-1 text-sm font-bold text-red-400">%</span>
                                        </div>
                                        <div
                                            class="absolute px-2 py-1 text-xs font-bold text-red-600 rounded top-4 right-4 bg-red-50">
                                            - <span x-text="potonganKg.toFixed(0)">0</span> Kg
                                        </div>
                                    </div>
                                </div>

                                <div x-show="isLowCut" x-transition
                                    class="p-4 border-l-4 border-yellow-400 shadow-sm bg-yellow-50 rounded-r-xl">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <svg class="w-5 h-5 text-yellow-400" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="w-full ml-3">
                                            <h3 class="text-sm font-bold text-yellow-800">Potongan Istimewa (< 3%)</h3>
                                                    <div class="mt-2 text-sm text-yellow-700">
                                                        <p class="mb-2">Sistem mendeteksi potongan di bawah standar.
                                                            Wajib lampirkan bukti foto.</p>
                                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                                            <div>
                                                                <label
                                                                    class="block text-[10px] font-bold text-yellow-800 uppercase mb-1">Upload
                                                                    Bukti Foto</label>
                                                                <input type="file" name="grading_proof"
                                                                    class="block w-full text-xs text-yellow-700 bg-white border border-yellow-200 rounded-lg cursor-pointer file:mr-2 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-yellow-100 file:text-yellow-700 hover:file:bg-yellow-200">
                                                            </div>
                                                            <div>
                                                                <label
                                                                    class="block text-[10px] font-bold text-yellow-800 uppercase mb-1">Catatan
                                                                    Kondisi Buah</label>
                                                                <input type="text" name="grading_note"
                                                                    class="w-full text-sm bg-white border-yellow-300 rounded-lg focus:ring-yellow-500 focus:border-yellow-500"
                                                                    placeholder="Contoh: Buah Super, Langganan Lama...">
                                                            </div>
                                                        </div>
                                                    </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-gray-100">
                                    <div class="flex items-center gap-2 mb-4">
                                        <span
                                            class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-green-500 rounded-full">2</span>
                                        <h3 class="font-bold text-gray-700">Metode Pembayaran</h3>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <label class="relative cursor-pointer group">
                                            <input type="radio" name="payment_method" value="cash"
                                                x-model="paymentMethod" class="sr-only peer">
                                            <div
                                                class="flex items-center gap-3 p-4 transition bg-white border-2 border-gray-200 rounded-xl peer-checked:border-green-500 peer-checked:bg-green-50 group-hover:border-gray-300">
                                                <div
                                                    class="flex items-center justify-center w-10 h-10 text-green-600 transition bg-green-100 rounded-full peer-checked:bg-green-500 peer-checked:text-white">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <span class="font-bold text-gray-700">Tunai (Cash)</span>
                                            </div>
                                        </label>
                                        <label class="relative cursor-pointer group">
                                            <input type="radio" name="payment_method" value="transfer"
                                                x-model="paymentMethod" class="sr-only peer">
                                            <div
                                                class="flex items-center gap-3 p-4 transition bg-white border-2 border-gray-200 rounded-xl peer-checked:border-blue-500 peer-checked:bg-blue-50 group-hover:border-gray-300">
                                                <div
                                                    class="flex items-center justify-center w-10 h-10 text-blue-600 transition bg-blue-100 rounded-full peer-checked:bg-blue-500 peer-checked:text-white">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <span class="font-bold text-gray-700">Transfer Bank</span>
                                            </div>
                                        </label>
                                    </div>

                                    <div x-show="paymentMethod === 'transfer' && hasBankAccount" x-transition
                                        class="flex items-center gap-4 p-4 mt-4 border border-blue-100 bg-blue-50 rounded-xl">
                                        <div class="p-2 bg-white rounded-lg shadow-sm">
                                            <span class="text-xs font-bold text-gray-500 uppercase">Bank</span>
                                            <div class="font-black text-blue-600" x-text="currentSupplier.bank_name">
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-gray-500 uppercase">Nomor Rekening</p>
                                            <p class="font-mono text-lg font-bold tracking-wider text-gray-800"
                                                x-text="currentSupplier.bank_account_number"></p>
                                            <p class="text-xs text-gray-600">a.n <span
                                                    x-text="currentSupplier.name"></span></p>
                                        </div>
                                    </div>

                                    <div class="mt-6">
                                        <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">
                                            <span
                                                x-text="paymentMethod === 'cash' ? 'Foto Bukti (Nota/Uang)' : 'Bukti Transfer'"></span>
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <input type="file" name="transfer_proof"
                                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 cursor-pointer border border-gray-200 rounded-xl bg-gray-50"
                                            required>
                                    </div>
                                </div>

                                <div class="block pt-4 lg:hidden">
                                    <button type="submit" :disabled="isOverBudget"
                                        :class="isOverBudget ? 'bg-gray-400 cursor-not-allowed' :
                                            'bg-sawit hover:bg-teal-700 shadow-lg'"
                                        class="flex items-center justify-center w-full gap-2 px-6 py-4 text-lg font-bold text-white transition-all rounded-xl">
                                        <span x-text="isOverBudget ? 'SALDO TIDAK CUKUP' : 'PROSES TRANSAKSI'"></span>
                                    </button>
                                </div>

                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-1">

                    <div class="sticky top-6">
                        <div class="relative p-6 overflow-hidden text-white bg-gray-900 shadow-2xl rounded-2xl">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-sawit rounded-full blur-[60px] opacity-20">
                            </div>

                            <h4
                                class="pb-2 mb-6 text-xs font-bold tracking-widest text-gray-300 uppercase border-b border-gray-700">
                                Ringkasan Kalkulasi</h4>

                            <div class="space-y-4 font-mono text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Bruto</span>
                                    <span><span x-text="bruto">0</span> Kg</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Tara</span>
                                    <span><span x-text="tara">0</span> Kg</span>
                                </div>
                                <div class="my-2 border-t border-gray-700"></div>
                                <div class="flex justify-between text-lg font-bold text-gray-200">
                                    <span>Netto</span>
                                    <span><span x-text="netto">0</span> Kg</span>
                                </div>
                                <div class="flex justify-between text-red-400">
                                    <span>Potongan (<span x-text="potonganPercent">0</span>%)</span>
                                    <span>- <span x-text="potonganKg.toFixed(0)">0</span> Kg</span>
                                </div>
                            </div>

                            <div class="pt-6 mt-8 border-t border-gray-700">
                                <p class="mb-1 text-xs font-bold uppercase text-sawit">Total Yang Harus Dibayar</p>
                                <div class="text-3xl font-black tracking-tight text-white">
                                    Rp <span x-text="new Intl.NumberFormat('id-ID').format(totalBayar)">0</span>
                                </div>
                            </div>

                            <div x-show="isOverBudget" x-transition
                                class="p-3 mt-4 text-sm font-bold text-red-200 border border-red-500 rounded-lg bg-red-900/50 animate-pulse">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span>Saldo Kas Tidak Cukup!</span>
                                </div>
                                <div class="mt-1 text-xs text-gray-400">
                                    Sisa Saldo: Rp <span
                                        x-text="new Intl.NumberFormat('id-ID').format(currentBalance)"></span>
                                </div>
                            </div>

                            <div class="hidden mt-8 lg:block">
                                <button type="submit" :disabled="isOverBudget"
                                    :class="isOverBudget ? 'bg-gray-600 cursor-not-allowed opacity-70' :
                                        'bg-sawit hover:bg-teal-500 shadow-lg transform hover:scale-[1.02]'"
                                    class="flex items-center justify-center w-full gap-2 px-6 py-4 text-lg font-bold text-white transition rounded-xl">

                                    <svg x-show="!isOverBudget" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>

                                    <svg x-show="isOverBudget" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>

                                    <span x-text="isOverBudget ? 'SALDO KURANG' : 'PROSES SEKARANG'"></span>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 mt-6 border border-blue-100 bg-blue-50 rounded-xl">
                            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-xs leading-relaxed text-blue-700">
                                Pastikan data timbangan sesuai dengan struk fisik.
                            </p>
                        </div>
                    </div>

                </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
