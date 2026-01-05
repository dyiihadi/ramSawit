<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-6 h-6 text-sawit">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
                Dashboard Utama
            </h2>

            <div class="flex gap-3">
                @if (Auth::user()->isAdministrasi())
                    <a href="{{ route('buy.create') }}"
                        class="bg-sawit hover:bg-teal-600 text-white text-sm font-bold px-4 py-2 rounded-lg shadow-lg shadow-sawit/30 transition transform hover:-translate-y-0.5 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Transaksi Baru
                    </a>
                @endif

                @if (Auth::user()->isAdministrator())
                    <a href="{{ route('super.users.index') }}"
                        class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-white transition bg-gray-800 rounded-lg shadow hover:bg-gray-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        Kelola User
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="space-y-8">
            <div>
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                        class="flex items-center justify-between px-4 py-3 mb-4 text-green-700 border border-green-200 shadow-sm bg-green-50 rounded-xl">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-green-400 transition hover:text-green-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('error') || $errors->any())
                    <div x-data="{ show: true }" x-show="show" x-transition
                        class="flex items-center justify-between px-4 py-3 mb-4 text-red-700 border border-red-200 shadow-sm bg-red-50 rounded-xl animate-pulse">
                        <div class="flex items-center gap-2">
                            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                            <div>
                                <span class="font-bold">Terjadi Kesalahan:</span>
                                <span class="block text-sm">{{ session('error') ?? $errors->first() }}</span>
                            </div>
                        </div>
                        <button @click="show = false" class="text-red-400 transition hover:text-red-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            @if (Auth::user()->isAdministrator() && isset($stats['pendingUsers']) && $stats['pendingUsers'] > 0)
                <div
                    class="flex items-center justify-between p-4 border-l-4 border-red-500 rounded-r-lg shadow-sm bg-red-50">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                        <strong class="text-red-700">PERHATIAN: Ada {{ $stats['pendingUsers'] }} akun baru menunggu
                            persetujuan.</strong>
                    </div>
                    <a href="{{ route('super.users.index') }}"
                        class="px-4 py-2 text-sm font-bold text-white bg-red-600 rounded shadow hover:bg-red-700">
                        Review Sekarang &rarr;
                    </a>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <div
                    class="relative p-8 overflow-hidden text-white shadow-xl lg:col-span-2 rounded-2xl bg-gradient-to-r from-gray-900 to-sawit-900">
                    <div class="absolute top-0 right-0 w-40 h-40 -mt-10 -mr-10 rounded-full bg-white/10 blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-40 h-40 -mb-10 -ml-10 rounded-full bg-sawit/30 blur-3xl">
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold">Halo, {{ Auth::user()->name }}! 👋</h3>
                        <p class="mt-1 text-gray-300">Aktivitas Ram Sawit hari ini, <span
                                class="font-semibold text-white">{{ date('d F Y') }}</span>.</p>
                        <div class="flex items-center gap-3 mt-4">
                            <span
                                class="px-3 py-1 text-xs font-bold border rounded-full bg-white/20 border-white/30 backdrop-blur-sm">
                                @if (Auth::user()->isAdministrator())
                                    SUPER ADMIN (IT)
                                @elseif(Auth::user()->isAdministrasi())
                                    ADMINISTRASI (OPS)
                                @else
                                    STAFF
                                @endif
                            </span>
                            <span
                                class="flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-500/20 text-green-300 border border-green-500/30">
                                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span> Online
                            </span>
                        </div>
                    </div>
                </div>

                @if (isset($stats))
                    <div class="grid grid-cols-1 gap-4">
                        <div
                            class="relative flex flex-col justify-center p-5 overflow-hidden text-white shadow-lg bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl">
                            <div class="relative z-10">
                                <p class="mb-1 text-xs font-bold tracking-wider text-green-100 uppercase">Sisa Saldo
                                    Kas
                                </p>
                                <h3 class="text-2xl font-extrabold">Rp {{ number_format($stats['saldoKas']) }}</h3>
                            </div>
                            <svg class="absolute w-16 h-16 text-white -bottom-4 -right-4 opacity-20" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>

                        <div
                            class="relative flex flex-col justify-center p-5 overflow-hidden text-white shadow-lg bg-gradient-to-br from-orange-400 to-amber-500 rounded-2xl">
                            <div class="relative z-10">
                                <p class="mb-1 text-xs font-bold tracking-wider text-orange-100 uppercase">Stok Fisik
                                    Sawit</p>
                                <h3 class="text-2xl font-extrabold">{{ number_format($stats['stokFisik']) }} Kg</h3>
                            </div>
                            <svg class="absolute w-16 h-16 text-white -bottom-4 -right-4 opacity-20" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                @endif
            </div>

            @if (Auth::user()->isAdministrasi())
                <div
                    class="flex flex-col items-center gap-4 p-5 bg-white border border-blue-100 shadow-sm rounded-2xl md:flex-row">
                    <div class="flex-1 w-full">
                        <form action="{{ route('price.store') }}" method="POST"
                            class="flex items-end w-full gap-3">
                            @csrf
                            <div class="flex-1">
                                <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Set Harga Beli Hari
                                    Ini</label>
                                <div class="relative rounded-lg shadow-sm">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <span class="font-bold text-gray-500 sm:text-sm">Rp</span>
                                    </div>
                                    <input type="number" name="buying_price"
                                        class="block w-full pl-10 border-gray-300 rounded-lg focus:border-sawit focus:ring-sawit"
                                        placeholder="0" required>
                                </div>
                            </div>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-lg shadow transition">
                                Publish
                            </button>
                        </form>
                    </div>
                    @if (isset($settings))
                        <div
                            class="flex items-center w-full gap-4 px-5 py-3 border border-blue-100 md:w-auto bg-blue-50 rounded-xl">
                            <div class="p-2 text-blue-500 bg-white rounded-lg shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex flex-col text-sm">
                                <div class="flex justify-between gap-4 mb-1">
                                    <span class="text-gray-500">Ref. Pabrik:</span>
                                    <span class="font-bold text-gray-800">Rp
                                        {{ number_format($settings->reference_price ?? 0) }}</span>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <span class="text-gray-500">Batas Max Beli:</span>
                                    <span class="font-bold text-red-600">Rp
                                        {{ number_format(($settings->reference_price ?? 0) - ($settings->min_margin ?? 0)) }}</span>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div
                    class="p-6 transition duration-300 bg-white border border-gray-100 shadow-sm group rounded-2xl hover:shadow-xl hover:shadow-sawit/10">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="flex items-center justify-center w-12 h-12 transition bg-sawit/10 text-sawit rounded-xl group-hover:bg-sawit group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                        </div>
                        <span
                            class="px-2 py-1 text-xs font-bold text-gray-400 uppercase rounded bg-gray-50">Harian</span>
                    </div>
                    <div class="text-sm font-medium text-gray-500">Sawit Masuk</div>
                    <div class="mt-1 text-2xl font-bold text-gray-800">
                        {{ number_format($daily['masuk_kg'], 0, ',', '.') }} <span
                            class="text-sm font-normal text-gray-500">Kg</span>
                    </div>
                </div>

                <div
                    class="p-6 transition duration-300 bg-white border border-gray-100 shadow-sm group rounded-2xl hover:shadow-xl hover:shadow-orange-500/10">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="flex items-center justify-center w-12 h-12 text-orange-500 transition bg-orange-50 rounded-xl group-hover:bg-orange-500 group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 18.75a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 18.75a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.75h1.5a2.25 2.25 0 002.25-2.25v-4.125c0-.621-.25-1.216-.69-1.655l-1.922-1.922A2.25 2.25 0 0017.55 8.25H16.5v4.5h-13.5v-3A2.25 2.25 0 015.25 7.5h8.25" />
                            </svg>
                        </div>
                        <span
                            class="px-2 py-1 text-xs font-bold text-gray-400 uppercase rounded bg-gray-50">Harian</span>
                    </div>
                    <div class="text-sm font-medium text-gray-500">Sawit Keluar (Jual)</div>
                    <div class="mt-1 text-2xl font-bold text-gray-800">
                        {{ number_format($daily['keluar_kg'], 0, ',', '.') }} <span
                            class="text-sm font-normal text-gray-500">Kg</span>
                    </div>
                </div>

                <div
                    class="p-6 transition duration-300 bg-white border border-gray-100 shadow-sm group rounded-2xl hover:shadow-xl hover:shadow-green-500/10">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="flex items-center justify-center w-12 h-12 text-green-600 transition bg-green-50 rounded-xl group-hover:bg-green-600 group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6M12 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l4 4v12a2 2 0 0 1-2 2h-4" />
                            </svg>
                        </div>
                        <span
                            class="px-2 py-1 text-xs font-bold text-gray-400 uppercase rounded bg-gray-50">Harian</span>
                    </div>
                    <div class="text-sm font-medium text-gray-500">Uang Masuk (Pendapatan)</div>
                    <div class="mt-1 text-xl font-bold text-green-600">Rp
                        {{ number_format($daily['uang_masuk'], 0, ',', '.') }}</div>
                </div>

                <div
                    class="p-6 transition duration-300 bg-white border border-gray-100 shadow-sm group rounded-2xl hover:shadow-xl hover:shadow-red-500/10">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="flex items-center justify-center w-12 h-12 text-red-500 transition bg-red-50 rounded-xl group-hover:bg-red-500 group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <span
                            class="px-2 py-1 text-xs font-bold text-gray-400 uppercase rounded bg-gray-50">Harian</span>
                    </div>
                    <div class="text-sm font-medium text-gray-500">Total Uang Keluar</div>
                    <div class="mt-1 text-xl font-bold text-red-500">Rp
                        {{ number_format($daily['uang_keluar'], 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <div class="p-6 bg-white border border-gray-100 shadow-sm lg:col-span-2 rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">Trend Sawit 7 Hari</h4>
                            <p class="text-sm text-gray-400">Perbandingan volume masuk vs keluar.</p>
                        </div>
                        <div class="flex gap-4 text-xs font-bold">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-sawit"></div> Masuk
                            </div>
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 bg-orange-500 rounded-full"></div> Keluar
                            </div>
                        </div>
                    </div>
                    <div id="chartSawit" class="w-full h-[300px]"></div>
                </div>

                <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <div class="p-6 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-800">Bulan Ini ({{ date('F') }})</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Total Masuk</span>
                            <span class="font-bold text-gray-800">{{ number_format($monthly['masuk_kg'], 0) }}
                                Kg</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Total Keluar</span>
                            <span class="font-bold text-gray-800">{{ number_format($monthly['keluar_kg'], 0) }}
                                Kg</span>
                        </div>
                        <hr>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Pendapatan</span>
                            <span class="font-bold text-green-600">+
                                {{ number_format($monthly['pendapatan'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Pengeluaran</span>
                            <span class="font-bold text-red-500">-
                                {{ number_format($monthly['beli_sawit'] + $monthly['operasional'] + $monthly['gaji'], 0, ',', '.') }}</span>
                        </div>

                        <div
                            class="p-4 mt-4 text-center rounded-xl {{ $monthly['laba_bersih'] >= 0 ? 'bg-sawit/10 text-sawit' : 'bg-red-50 text-red-600' }}">
                            <p class="text-xs font-bold tracking-wider uppercase">Estimasi Laba Bersih</p>
                            <p class="text-2xl font-black">Rp
                                {{ number_format($monthly['laba_bersih'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h4 class="flex items-center gap-2 text-lg font-bold text-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-500">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Riwayat Transaksi Hari Ini
                    </h4>
                    <a href="{{ route('sawit-masuk.index') }}"
                        class="text-xs font-bold text-sawit hover:underline">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="text-xs font-bold text-gray-500 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">Jam</th>
                                <th class="px-6 py-3 text-left">Kode</th>
                                <th class="px-6 py-3 text-left">Petani</th>
                                <th class="px-6 py-3 text-right">Netto (Kg)</th>
                                <th class="px-6 py-3 text-right">Total Bayar</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            @forelse($todaysTransactions as $trx)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-6 py-3 text-gray-500">{{ $trx->created_at->format('H:i') }}</td>
                                    <td class="px-6 py-3 font-mono font-bold text-gray-800">
                                        {{ $trx->transaction_code }}</td>
                                    <td class="px-6 py-3">{{ $trx->supplier->name }}</td>
                                    <td class="px-6 py-3 font-mono text-right">{{ number_format($trx->weight_netto) }}
                                    </td>
                                    <td class="px-6 py-3 font-bold text-right text-sawit">Rp
                                        {{ number_format($trx->total_price) }}</td>
                                    <td class="px-6 py-3 text-center">
                                        @if ($trx->status == 'paid')
                                            <span
                                                class="px-2 py-1 text-xs font-bold text-green-700 bg-green-100 rounded">Lunas</span>
                                        @else
                                            <span
                                                class="px-2 py-1 text-xs font-bold text-red-700 bg-red-100 rounded">Batal</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('transaction.print', $trx->id) }}" target="_blank"
                                                class="text-gray-400 hover:text-gray-600" title="Print"><svg
                                                    class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg></a>

                                            <a href="{{ route('transaction.history', $trx->id) }}"
                                                class="text-blue-400 hover:text-blue-600" title="History"><svg
                                                    class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg></a>

                                            @if ($trx->status == 'paid' && (Auth::user()->isAdministrator() || Auth::user()->isAdministrasi()))
                                                <a href="{{ route('transaction.edit', $trx->id) }}"
                                                    class="text-yellow-400 hover:text-yellow-600" title="Edit"><svg
                                                        class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                    </svg></a>

                                                <form action="{{ route('transaction.destroy', $trx->id) }}"
                                                    method="POST" class="inline"
                                                    onsubmit="return confirm('Hapus transaksi ini?')">
                                                    @csrf @method('DELETE')
                                                    <input type="hidden" name="reason" value="Hapus via Dashboard">
                                                    <button type="submit" class="text-red-400 hover:text-red-600"
                                                        title="Hapus"><svg class="w-4 h-4" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg></button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-400">Belum ada transaksi
                                        hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var options = {
                series: [{
                    name: 'Masuk',
                    data: @json($chartData['masuk'])
                }, {
                    name: 'Keluar',
                    data: @json($chartData['keluar'])
                }],
                chart: {
                    type: 'bar',
                    height: 300,
                    fontFamily: 'Figtree, sans-serif',
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800
                    }
                },
                colors: ['#14a7a0', '#F97316'],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '40%',
                        borderRadius: 4,
                        borderRadiusApplication: 'end',
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: @json($chartData['labels']),
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '12px'
                        }
                    }
                },
                grid: {
                    borderColor: '#f3f4f6',
                    strokeDashArray: 4
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val) + " Kg"
                        }
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right'
                }
            };

            var chart = new ApexCharts(document.querySelector("#chartSawit"), options);
            chart.render();
        });
    </script>
</x-app-layout>
