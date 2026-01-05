<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6 text-orange-600">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125v-3.75m16.5 4.875H6m16.5 0H6m16.5 0v-3.75a1.125 1.125 0 0 0-1.125-1.125H6.375a1.125 1.125 0 0 0-1.125 1.125v3.75m16.5 0v3.75a1.125 1.125 0 0 1-1.125 1.125H6.375a1.125 1.125 0 0 1-1.125-1.125v-3.75m16.5 0H6" />
                    </svg>
                    Finalisasi Pengiriman (Balikan)
                </h2>
                <p class="mt-1 ml-8 text-sm text-gray-500">Input data timbangan pabrik untuk menyelesaikan DO
                    #{{ str_pad($delivery->id, 5, '0', STR_PAD_LEFT) }}.</p>
            </div>

            <a href="{{ route('delivery.index') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Batal
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{
        bruto: {{ old('bruto_factory', $delivery->bruto_factory ?? 0) }},
        tara: {{ old('tara_factory', $delivery->tara_factory ?? 0) }},
        potongan: {{ old('potongan_factory', $delivery->potongan_factory ?? 0) }},
        harga: {{ old('price_factory', $delivery->price_factory ?? 0) }},
        grossKirim: {{ $delivery->gross_weight_origin }},

        // Computed
        get grossPabrik() { return Math.max(0, this.bruto - this.tara); },
        get nettoBersih() { return Math.max(0, this.grossPabrik - this.potongan); },
        get totalBayar() { return Math.floor(this.nettoBersih * this.harga); },
        get susutKg() { return this.grossKirim - this.grossPabrik; },
        get susutPersen() {
            return this.grossKirim > 0 ? ((this.susutKg / this.grossKirim) * 100).toFixed(2) : 0;
        },
        get isHighShrinkage() { return this.susutPersen > 2.0; }
    }">

        <div class="mx-auto space-y-6">

            <div class="relative p-6 overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                <div class="absolute top-0 left-0 w-2 h-full bg-orange-500"></div>
                <div class="grid items-center grid-cols-1 gap-6 md:grid-cols-4">

                    <div>
                        <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Driver & Armada</p>
                        <h4 class="text-lg font-bold text-gray-800">{{ $delivery->driver->name ?? 'User Dihapus' }}</h4>
                        <p class="text-xs text-gray-500">{{ $delivery->driver->phone ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Tujuan Pabrik</p>
                        <h4 class="font-bold text-gray-800">{{ $delivery->factory_name }}</h4>
                        <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($delivery->date)->format('d M Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Berat Kirim (RAM)</p>
                        <div class="flex items-baseline gap-1">
                            <span
                                class="font-mono text-2xl font-black text-orange-600">{{ number_format($delivery->gross_weight_origin) }}</span>
                            <span class="text-xs font-bold text-gray-500">Kg</span>
                        </div>
                    </div>

                    <div class="p-3 border border-orange-100 bg-orange-50 rounded-xl">
                        <p class="text-[10px] font-bold text-orange-700 uppercase mb-1">Uang Jalan (Sangu)</p>
                        <p class="font-bold text-gray-800">Rp {{ number_format($delivery->uang_jalan) }}</p>
                    </div>

                </div>
            </div>

            <form action="{{ route('delivery.update', $delivery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                    <div class="space-y-6 lg:col-span-2">
                        <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                            <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <span
                                    class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-gray-800 rounded-full">1</span>
                                <h3 class="font-bold text-gray-700">Data Timbangan Pabrik</h3>
                            </div>

                            <div class="p-6 space-y-6 md:p-8">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div>
                                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Bruto
                                            Pabrik</label>
                                        <div class="relative shadow-sm rounded-xl">
                                            <input type="number" name="bruto_factory" x-model.number="bruto"
                                                class="block w-full text-lg font-bold border-gray-300 rounded-xl focus:border-orange-500 focus:ring-orange-500"
                                                placeholder="0" required>
                                            <div
                                                class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                                <span class="text-xs font-bold text-gray-400">KG</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Tara
                                            Pabrik</label>
                                        <div class="relative shadow-sm rounded-xl">
                                            <input type="number" name="tara_factory" x-model.number="tara"
                                                class="block w-full text-lg font-bold border-gray-300 rounded-xl focus:border-orange-500 focus:ring-orange-500"
                                                placeholder="0" required>
                                            <div
                                                class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                                <span class="text-xs font-bold text-gray-400">KG</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-gray-200 border-dashed"></div>

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div>
                                        <label class="block mb-1 text-xs font-bold text-red-500 uppercase">Potongan
                                            Pabrik (Kg)</label>
                                        <input type="number" name="potongan_factory" x-model.number="potongan"
                                            class="block w-full text-lg font-bold text-red-600 border-red-200 rounded-xl focus:border-red-500 focus:ring-red-500"
                                            placeholder="0" required>
                                        <p class="text-[10px] text-gray-400 mt-1">Sampah / Air / Janjang Kosong</p>
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Harga Pabrik
                                            / Kg</label>
                                        <div class="relative shadow-sm rounded-xl">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <span class="font-bold text-gray-500 sm:text-sm">Rp</span>
                                            </div>
                                            <input type="number" name="price_factory" x-model.number="harga"
                                                class="block w-full pl-10 text-lg font-bold text-green-700 border-gray-300 rounded-xl focus:border-green-500 focus:ring-green-500"
                                                placeholder="0" required>
                                        </div>
                                    </div>
                                </div>

                                <div x-show="isHighShrinkage" x-transition
                                    class="p-4 border-l-4 border-red-500 shadow-sm bg-red-50 rounded-r-xl">
                                    <div class="flex gap-3">
                                        <svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <div class="w-full">
                                            <h4 class="text-sm font-bold text-red-800 uppercase">Peringatan: Susut
                                                Tinggi (>2%)</h4>
                                            <p class="mt-1 mb-2 text-sm text-red-700">Selisih timbangan terlalu jauh.
                                                Wajib isi Berita Acara di bawah.</p>
                                            <textarea name="anomaly_note" rows="2"
                                                class="w-full text-sm placeholder-red-300 border-red-300 rounded-lg focus:border-red-500 focus:ring-red-500"
                                                placeholder="Jelaskan penyebab susut (Hujan, Buah Basah, dll)..." :required="isHighShrinkage"></textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 lg:col-span-1">

                        <div class="relative p-6 overflow-hidden text-white bg-gray-900 shadow-xl rounded-2xl">
                            <div
                                class="absolute top-0 right-0 w-32 h-32 bg-orange-500 rounded-full blur-[60px] opacity-20">
                            </div>

                            <h4
                                class="pb-2 mb-6 text-xs font-bold tracking-widest text-gray-300 uppercase border-b border-gray-700">
                                Analisa Hasil</h4>

                            <div class="space-y-4 font-mono text-sm">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-400">Gross Pabrik</span>
                                    <span class="text-xl font-bold"><span x-text="grossPabrik">0</span> Kg</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-400">Susut Fisik</span>
                                    <span class="text-xl font-bold"
                                        :class="isHighShrinkage ? 'text-red-400' : 'text-green-400'">
                                        <span x-text="susutKg">0</span> Kg (<span x-text="susutPersen">0</span>%)
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-orange-300">
                                    <span>Netto Bayar</span>
                                    <span class="text-xl font-bold"><span x-text="nettoBersih">0</span> Kg</span>
                                </div>
                            </div>

                            <div class="pt-6 mt-6 border-t border-gray-700">
                                <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Total Tagihan (Invoice)</p>
                                <div class="text-3xl font-black tracking-tight text-white">
                                    Rp <span x-text="new Intl.NumberFormat('id-ID').format(totalBayar)">0</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-5 bg-white border border-gray-200 shadow-sm rounded-2xl">
                            <label class="block mb-3 text-xs font-bold text-gray-500 uppercase">Foto Tiket Timbangan
                                Pabrik</label>

                            <div
                                class="relative p-6 text-center transition border-2 border-gray-300 border-dashed cursor-pointer rounded-xl hover:bg-gray-50 group">
                                <input type="file" name="factory_ticket_proof"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                                <div class="space-y-1">
                                    <svg class="w-8 h-8 mx-auto text-gray-400 transition group-hover:text-orange-500"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <div class="text-xs text-gray-500">
                                        <span class="font-bold text-orange-600">Upload Foto</span> (Opsional)
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg transition transform hover:scale-[1.02] flex justify-center items-center gap-2 text-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            SIMPAN & SELESAI
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>
