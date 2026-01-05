<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-white shadow-sm bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    Portal Karyawan
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Selamat datang, <strong>{{ Auth::user()->name }}</strong>.
                </p>
            </div>

            <div class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 shadow-sm rounded-xl">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-xs font-bold text-gray-600">Akun Aktif</span>
            </div>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{ activeTab: 'salary' }">
        <div class="max-w-4xl px-4 mx-auto space-y-6 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <div
                    class="relative p-6 overflow-hidden text-white shadow-xl rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600">
                    <div class="absolute top-0 right-0 w-32 h-32 -mt-8 -mr-8 rounded-full bg-white/20 blur-2xl"></div>
                    <div class="relative z-10">
                        <p class="mb-1 text-xs font-bold tracking-wider uppercase text-emerald-100">Total Gaji Diterima
                            ({{ date('F') }})</p>
                        <h3 class="text-3xl font-black tracking-tight">Rp
                            {{ number_format($salaryThisMonth, 0, ',', '.') }}</h3>

                        @if ($pendingSalaryTrips > 0)
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 mt-4 text-xs font-bold text-yellow-100 border rounded-lg bg-yellow-400/20 border-yellow-400/50">
                                <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $pendingSalaryTrips }} Trip Belum Dibayar</span>
                            </div>
                        @else
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 mt-4 text-xs rounded-lg bg-white/10 text-emerald-50">
                                <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Semua trip lunas.</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div
                    class="relative p-6 overflow-hidden transition bg-white border border-gray-200 shadow-sm rounded-2xl group hover:border-blue-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase">Aktivitas Bulan Ini
                            </p>
                            <h3 class="text-3xl font-black text-gray-800">{{ $trips->count() }} <span
                                    class="text-lg font-medium text-gray-400">Trip</span></h3>
                        </div>
                        <div class="p-3 text-blue-600 transition bg-blue-50 rounded-xl group-hover:bg-blue-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex justify-between mb-1 text-xs text-gray-500">
                            <span>Target Pribadi</span>
                            <span>{{ min(100, round(($trips->count() / 30) * 100)) }}%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-100 rounded-full">
                            <div class="h-2 bg-blue-500 rounded-full"
                                style="width: {{ min(100, round(($trips->count() / 30) * 100)) }}%"></div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="bg-white p-1.5 rounded-xl shadow-sm border border-gray-200 inline-flex w-full md:w-auto">
                <button @click="activeTab = 'salary'"
                    :class="activeTab === 'salary' ? 'bg-emerald-100 text-emerald-700 shadow-sm' :
                        'text-gray-500 hover:bg-gray-50'"
                    class="flex-1 md:flex-none px-6 py-2.5 rounded-lg text-sm font-bold transition flex justify-center items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    Riwayat Gaji
                </button>
                <button @click="activeTab = 'trip'"
                    :class="activeTab === 'trip' ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-500 hover:bg-gray-50'"
                    class="flex-1 md:flex-none px-6 py-2.5 rounded-lg text-sm font-bold transition flex justify-center items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-1.447-.894L15 7m0 13V7">
                        </path>
                    </svg>
                    Riwayat Jalan
                </button>
            </div>

            <div x-show="activeTab === 'salary'" x-transition>
                <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-bold text-gray-700">Log Pembayaran Gaji</h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($salaryHistory as $slip)
                            <div
                                class="flex flex-col justify-between gap-4 p-5 transition hover:bg-gray-50 md:flex-row md:items-center">
                                <div class="flex items-start gap-4">
                                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-800">{{ $slip->description }}</p>
                                        <p class="flex items-center gap-1 mt-1 text-xs text-gray-500">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($slip->date)->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between w-full gap-4 md:justify-end md:w-auto pl-14 md:pl-0">
                                    <span class="font-mono text-lg font-bold text-emerald-600">+ Rp
                                        {{ number_format($slip->amount) }}</span>

                                    @if ($slip->payment_proof)
                                        <a href="{{ route('private.file', ['path' => $slip->payment_proof]) }}"
                                            target="_blank"
                                            class="px-3 py-1.5 bg-white border border-gray-300 text-gray-600 text-xs font-bold rounded-lg hover:bg-gray-50 transition">
                                            Bukti
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 12H4"></path>
                                </svg>
                                <p>Belum ada riwayat pembayaran gaji.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'trip'" x-transition style="display: none;">
                <div class="space-y-4">
                    @forelse($trips as $trip)
                        <div
                            class="relative p-5 overflow-hidden transition bg-white border border-gray-200 shadow-sm rounded-2xl hover:border-blue-300 group">
                            <div
                                class="absolute left-0 top-0 bottom-0 w-1.5 {{ $trip->status == 'otw' ? 'bg-yellow-400' : 'bg-blue-500' }}">
                            </div>

                            <div class="flex items-start justify-between pl-3">
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $trip->factory_name }}</h4>
                                    <p class="flex items-center gap-1 mt-1 text-xs text-gray-500">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        {{ \Carbon\Carbon::parse($trip->date)->format('d M Y') }}
                                    </p>
                                </div>
                                <span
                                    class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $trip->status == 'otw' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $trip->status }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 pl-3 mt-4">
                                <div class="p-2 rounded-lg bg-gray-50">
                                    <p class="text-[10px] text-gray-400 uppercase font-bold">Muatan</p>
                                    <p class="text-sm font-bold text-gray-700">
                                        {{ number_format($trip->netto_weight_origin) }} Kg</p>
                                </div>
                                <div class="p-2 text-right rounded-lg bg-gray-50">
                                    <p class="text-[10px] text-gray-400 uppercase font-bold">Uang Jalan</p>
                                    <p class="text-sm font-bold text-gray-700">Rp
                                        {{ number_format($trip->uang_jalan) }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-3 pl-3 mt-4 border-t border-gray-100">
                                <span class="text-xs text-gray-400">Status Pembayaran:</span>
                                @if ($trip->is_salary_paid)
                                    <span class="flex items-center gap-1 text-xs font-bold text-green-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        SUDAH DIGAJI
                                    </span>
                                @else
                                    <span class="flex items-center gap-1 text-xs font-bold text-red-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        BELUM DIGAJI
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div
                            class="p-10 text-center text-gray-400 bg-white border-2 border-gray-200 border-dashed rounded-2xl">
                            <p>Belum ada riwayat perjalanan.</p>
                        </div>
                    @endforelse

                    <div class="pt-2">
                        {{ $trips->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
