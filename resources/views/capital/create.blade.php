<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-blue-600 bg-blue-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    Input Modal & Deposit
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Tambah saldo kas untuk operasional harian Ram Sawit.</p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{ amount: '' }">
        <div class="mx-auto space-y-6">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <div class="space-y-6 lg:col-span-2">

                    <div class="flex items-start gap-3 p-5 border-l-4 border-blue-500 bg-blue-50 rounded-r-xl">
                        <svg class="w-6 h-6 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-bold text-blue-800">Fungsi Halaman Ini</h4>
                            <p class="mt-1 text-sm leading-relaxed text-blue-700">
                                Gunakan fitur ini ketika Owner memberikan suntikan dana (Tunai/Transfer) kepada
                                Admin/Kasir. Dana akan otomatis menambah <strong>Saldo Kas Aktif</strong>.
                            </p>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm sm:rounded-2xl">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="flex items-center gap-2 font-bold text-gray-700">
                                <span
                                    class="flex items-center justify-center w-8 h-8 text-xs font-bold text-white bg-blue-600 rounded-lg">1</span>
                                Form Penambahan
                            </h3>
                            <span class="font-mono text-xs tracking-wider text-gray-400 uppercase">Finance In</span>
                        </div>

                        <div class="p-6 md:p-8">
                            <form action="{{ route('capital.store') }}" method="POST" enctype="multipart/form-data"
                                class="space-y-6">
                                @csrf

                                <div>
                                    <label class="block mb-2 text-sm font-bold text-gray-700">Nominal Masuk</label>

                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <button type="button" @click="amount = 10000000"
                                            class="px-3 py-1 text-xs font-bold text-blue-600 transition border border-blue-200 rounded-full bg-blue-50 hover:bg-blue-100">+10
                                            Juta</button>
                                        <button type="button" @click="amount = 50000000"
                                            class="px-3 py-1 text-xs font-bold text-blue-600 transition border border-blue-200 rounded-full bg-blue-50 hover:bg-blue-100">+50
                                            Juta</button>
                                        <button type="button" @click="amount = 100000000"
                                            class="px-3 py-1 text-xs font-bold text-blue-600 transition border border-blue-200 rounded-full bg-blue-50 hover:bg-blue-100">+100
                                            Juta</button>
                                        <button type="button" @click="amount = 250000000"
                                            class="px-3 py-1 text-xs font-bold text-blue-600 transition border border-blue-200 rounded-full bg-blue-50 hover:bg-blue-100">+250
                                            Juta</button>
                                    </div>

                                    <div class="flex shadow-sm rounded-xl">
                                        <span
                                            class="inline-flex items-center px-6 text-xl font-bold text-gray-500 bg-gray-100 border border-r-0 border-gray-300 rounded-l-xl">
                                            Rp
                                        </span>
                                        <input type="number" name="amount" x-model="amount"
                                            class="flex-1 block w-full py-4 text-2xl font-bold text-blue-600 placeholder-gray-300 transition border-gray-300 rounded-none rounded-r-xl focus:border-blue-500 focus:ring-blue-500"
                                            placeholder="0" required autofocus>
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-2 text-sm font-bold text-gray-700">Sumber Dana /
                                        Keterangan</label>
                                    <input type="text" name="description"
                                        class="block w-full py-3 text-gray-700 border-gray-300 shadow-sm rounded-xl focus:border-blue-500 focus:ring-blue-500"
                                        placeholder="Contoh: Transfer dari Boss BCA, atau Setoran Tunai Tambahan"
                                        required>
                                </div>

                                <div>
                                    <label class="block mb-2 text-sm font-bold text-gray-700">Bukti Penerimaan <span
                                            class="text-red-500">*</span></label>
                                    <div
                                        class="relative p-6 text-center transition duration-200 border-2 border-gray-300 border-dashed cursor-pointer bg-gray-50 rounded-xl hover:border-blue-400 hover:bg-blue-50 group">
                                        <input type="file" name="proof"
                                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required
                                            accept="image/*">
                                        <div class="space-y-1">
                                            <svg class="w-10 h-10 mx-auto text-gray-400 transition group-hover:text-blue-500"
                                                stroke="currentColor" fill="none" viewBox="0 0 48 48"
                                                aria-hidden="true">
                                                <path
                                                    d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="text-sm text-gray-600">
                                                <span class="font-bold text-blue-600">Upload Foto</span> uang tunai atau
                                                bukti transfer
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="border-gray-100">

                                <button type="submit"
                                    class="w-full py-4 px-6 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition transform hover:scale-[1.01] flex justify-center items-center gap-2 text-lg">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    TAMBAH KE SALDO KAS
                                </button>

                            </form>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-1">

                    <div
                        class="relative p-6 overflow-hidden text-white shadow-xl bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl">
                        <div class="relative z-10">
                            <p class="mb-1 text-xs font-bold tracking-wider text-green-100 uppercase">Saldo Kas Saat
                                Ini</p>
                            <h3 class="text-3xl font-black tracking-tight">Rp
                                {{ number_format(\App\Models\CashFlow::getLatestBalance(), 0, ',', '.') }}</h3>
                        </div>
                        <svg class="absolute w-24 h-24 text-white -bottom-4 -right-4 opacity-20" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>

                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-gray-50">
                            <h4 class="text-sm font-bold text-gray-700 uppercase">Riwayat Modal Masuk</h4>
                            <span
                                class="px-2 py-1 text-xs font-bold text-blue-600 bg-blue-100 rounded-full">Terbaru</span>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @forelse($recentCapitals as $cap)
                                <li class="p-4 transition hover:bg-gray-50">
                                    <div class="flex items-start justify-between mb-1">
                                        <span
                                            class="font-mono text-xs text-gray-500">{{ \Carbon\Carbon::parse($cap->date)->format('d M Y') }}</span>
                                        <span class="text-sm font-bold text-blue-600">+
                                            {{ number_format($cap->amount / 1000000, 1) }} Jt</span>
                                    </div>
                                    <p class="text-sm font-medium text-gray-800 line-clamp-1"
                                        title="{{ $cap->description }}">{{ $cap->description }}</p>
                                    <div class="flex items-center gap-2 mt-2 text-xs text-gray-400">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        {{ $cap->creator->name ?? 'System' }}
                                    </div>
                                </li>
                            @empty
                                <li class="p-6 text-sm italic text-center text-gray-400">Belum ada riwayat input.</li>
                            @endforelse
                        </ul>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
