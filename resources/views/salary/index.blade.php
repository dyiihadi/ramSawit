<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-emerald-600 bg-emerald-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    Manajemen Penggajian (Payroll)
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Kelola pembayaran gaji karyawan, sopir, dan staff.</p>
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

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{ activeTab: 'employees' }">
        <div class="mx-auto space-y-6">

            <div
                class="relative p-6 overflow-hidden text-white shadow-xl rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600">
                <div class="absolute top-0 right-0 w-32 h-32 -mt-8 -mr-8 rounded-full bg-white/20 blur-2xl"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-xs font-bold tracking-wider uppercase text-emerald-100">Total Gaji
                            Dibayarkan (Filter)</p>
                        <h3 class="text-3xl font-black tracking-tight">Rp
                            {{ number_format($totalSalaryPaid, 0, ',', '.') }}</h3>
                    </div>
                    <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="flex p-1 space-x-1 bg-gray-100 rounded-xl w-fit">
                <button @click="activeTab = 'employees'"
                    :class="activeTab === 'employees' ? 'bg-white text-blue-700 shadow' : 'text-gray-500 hover:text-gray-700'"
                    class="px-6 py-2.5 rounded-lg text-sm font-bold transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    Kelola Karyawan
                </button>

                <button @click="activeTab = 'history'"
                    :class="activeTab === 'history' ? 'bg-white text-emerald-700 shadow' : 'text-gray-500 hover:text-gray-700'"
                    class="px-6 py-2.5 rounded-lg text-sm font-bold transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    Riwayat Pembayaran
                </button>
            </div>

            <div x-show="activeTab === 'employees'" x-transition>
                <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-blue-50/50">
                        <h3 class="font-bold text-blue-800">Daftar Karyawan Aktif</h3>
                        <span
                            class="px-2 py-1 text-xs font-bold text-blue-600 bg-blue-100 rounded-full">{{ $employees->count() }}
                            Orang</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm divide-y divide-gray-100">
                            <thead class="font-bold text-gray-500 uppercase bg-gray-50">
                                <tr>
                                    <th class="w-12 px-6 py-3 text-left">No</th>
                                    <th class="px-6 py-3 text-left">Nama Karyawan</th>
                                    <th class="px-6 py-3 text-left">Jabatan</th>
                                    <th class="px-6 py-3 text-center">Status</th>
                                    <th class="w-48 px-6 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($employees as $index => $emp)
                                    <tr class="transition duration-150 hover:bg-gray-50">
                                        <td class="px-6 py-4 font-bold text-center text-gray-400">{{ $index + 1 }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-900">{{ $emp->name }}</div>
                                            <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-green-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                    </path>
                                                </svg>
                                                {{ $emp->phone ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($emp->isAdministrator())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">IT
                                                    Admin</span>
                                            @elseif($emp->isAdministrasi())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">Ops
                                                    Admin</span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                                    {{ ucfirst($emp->position ?? 'Staff') }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            @if ($emp->account_status == 'active')
                                                <span
                                                    class="px-2 py-1 text-xs font-bold text-green-600 border border-green-100 rounded bg-green-50">Aktif</span>
                                            @else
                                                <span
                                                    class="px-2 py-1 text-xs font-bold text-red-500 border border-red-100 rounded bg-red-50">Non-Aktif</span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($emp->account_status == 'active')
                                                <div class="grid grid-cols-2 gap-2 w-full max-w-[220px] mx-auto">

                                                    <a href="{{ route('salary.create', ['user_id' => $emp->id]) }}"
                                                        class="flex items-center justify-center px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition gap-1 w-full"
                                                        title="Bayar Gaji">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                        Bayar
                                                    </a>

                                                    @if ($emp->isKaryawan() && !$emp->isAdministrator())
                                                        <a href="{{ route('resign.create', $emp->id) }}"
                                                            class="flex items-center justify-center px-3 py-1.5 bg-white border border-red-200 text-red-600 hover:bg-red-50 text-xs font-bold rounded-lg shadow-sm transition gap-1 w-full"
                                                            title="Proses Resign">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6">
                                                                </path>
                                                            </svg>
                                                            Resign
                                                        </a>
                                                    @else
                                                        <div></div>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">Belum ada
                                            karyawan aktif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div
                        class="flex items-center gap-2 px-6 py-4 text-xs text-gray-500 border-t border-gray-100 bg-gray-50">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Tombol <span class="font-bold text-red-500">Resign</span> hanya muncul untuk karyawan level
                        staff biasa/sopir.
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'history'" x-transition style="display: none;">

                <div class="p-6 mb-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <form method="GET" action="{{ route('salary.index') }}">
                        <input type="hidden" name="tab" value="history">

                        <div class="grid items-end grid-cols-1 gap-4 md:grid-cols-12">
                            <div class="md:col-span-4">
                                <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Cari
                                    Karyawan</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring focus:ring-emerald-500/20 text-sm transition placeholder-gray-400"
                                        placeholder="Nama Karyawan...">
                                </div>
                            </div>
                            <div class="md:col-span-3">
                                <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Dari
                                    Tanggal</label>
                                <input type="date" name="start_date" value="{{ request('start_date') }}"
                                    class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring focus:ring-emerald-500/20 text-sm transition text-gray-600">
                            </div>
                            <div class="md:col-span-3">
                                <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Sampai
                                    Tanggal</label>
                                <input type="date" name="end_date" value="{{ request('end_date') }}"
                                    class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring focus:ring-emerald-500/20 text-sm transition text-gray-600">
                            </div>
                            <div class="md:col-span-2">
                                <button type="submit"
                                    class="w-full bg-gray-800 hover:bg-gray-700 text-white font-bold py-2.5 px-4 rounded-xl transition shadow-md flex justify-center items-center gap-2">
                                    Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm divide-y divide-gray-100">
                            <thead class="bg-emerald-50/50">
                                <tr>
                                    <th class="px-6 py-4 font-bold text-left text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-4 font-bold text-left text-gray-500 uppercase">Penerima</th>
                                    <th class="px-6 py-4 font-bold text-left text-gray-500 uppercase">Keterangan</th>
                                    <th class="px-6 py-4 font-bold text-right text-gray-500 uppercase">Nominal</th>
                                    <th class="px-6 py-4 font-bold text-center text-gray-500 uppercase">Bukti</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($salaryHistory as $slip)
                                    <tr class="transition duration-150 hover:bg-gray-50">
                                        <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($slip->date)->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($slip->reference)
                                                <div class="font-bold text-gray-800">{{ $slip->reference->name }}
                                                </div>
                                                <span
                                                    class="text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-500">{{ ucfirst($slip->reference->position ?? 'Staff') }}</span>
                                            @else
                                                <span class="italic text-red-400">User Terhapus</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $slip->description }}
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <span
                                                class="px-3 py-1 font-mono font-bold border rounded-lg text-emerald-600 bg-emerald-50 border-emerald-100">
                                                Rp {{ number_format($slip->amount, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            @if ($slip->payment_proof)
                                                <a href="{{ route('private.file', ['path' => $slip->payment_proof]) }}"
                                                    target="_blank"
                                                    class="inline-flex items-center text-xs font-bold text-blue-600 hover:text-blue-800">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                    Lihat
                                                </a>
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 mb-3 text-gray-200" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01 2-2h7l4 4v12a2 2 0 01-2 2h-4">
                                                    </path>
                                                </svg>
                                                <p>Belum ada data penggajian sesuai filter.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($salaryHistory->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                            {{ $salaryHistory->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
