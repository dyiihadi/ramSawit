<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-red-600 bg-red-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    Biaya Operasional (Expenses)
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Catatan pengeluaran harian, gaji, solar, dan biaya
                    lain-lain.</p>
            </div>

            <a href="{{ route('expense.create') }}"
                class="bg-red-600 hover:bg-red-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-red-500/30 transition transform hover:-translate-y-0.5 flex items-center gap-2 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Catat Pengeluaran</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto space-y-6 ">

            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                    class="flex items-center justify-between px-4 py-3 text-green-700 border border-green-200 shadow-sm bg-green-50 rounded-xl">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-green-400 hover:text-green-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            @endif

            <div
                class="flex items-center justify-between p-6 border-l-4 border-red-500 shadow-sm bg-red-50 rounded-r-xl">
                <div class="flex items-center gap-4">
                    <div class="p-3 text-red-600 bg-red-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold tracking-wider text-red-800 uppercase">Total Pengeluaran (Sesuai
                            Filter)</p>
                        <h3 class="text-3xl font-black text-gray-800">Rp {{ number_format($totalExpense, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
                @if (request('search') || request('start_date') || request('end_date'))
                    <a href="{{ route('expense.index') }}" class="text-sm font-bold text-red-600 hover:underline">
                        Reset Filter
                    </a>
                @endif
            </div>

            <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
                <form method="GET" action="{{ route('expense.index') }}">
                    <div class="grid items-end grid-cols-1 gap-4 md:grid-cols-12">

                        <div class="md:col-span-4">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Cari Keterangan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-red-500 focus:ring focus:ring-red-500/20 text-sm transition placeholder-gray-400"
                                    placeholder="Contoh: Solar, Makan siang...">
                            </div>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Dari Tanggal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-red-500 focus:ring focus:ring-red-500/20 text-sm transition text-gray-600">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Sampai Tanggal</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-red-500 focus:ring focus:ring-red-500/20 text-sm transition text-gray-600">
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                class="w-full bg-gray-800 hover:bg-gray-700 text-white font-bold py-2.5 px-4 rounded-xl transition shadow-md flex justify-center items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                                Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-red-50/50">
                            <tr>
                                <th scope="col"
                                    class="w-40 px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                    Tanggal</th>
                                <th scope="col"
                                    class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                    Keterangan Biaya</th>
                                <th scope="col"
                                    class="w-48 px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">
                                    Nominal (Rp)</th>
                                <th scope="col"
                                    class="w-48 px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                    Diinput Oleh</th>
                                <th scope="col"
                                    class="w-32 px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-500 uppercase">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($expenses as $exp)
                                <tr class="transition duration-150 hover:bg-gray-50 group">

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ \Carbon\Carbon::parse($exp->date)->format('d M Y') }}</div>
                                        <div class="text-xs text-gray-400">
                                            {{ \Carbon\Carbon::parse($exp->created_at)->format('H:i') }} WIB</div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-gray-800 break-words">
                                            {{ str_replace('BIAYA OPS: ', '', $exp->description) }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-400">ID: #EXP-{{ $exp->id }}</div>
                                    </td>

                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <span
                                            class="inline-flex px-3 py-1 font-mono text-sm font-bold text-red-700 border border-red-100 rounded-lg bg-red-50">
                                            - Rp {{ number_format($exp->amount, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="flex items-center justify-center w-6 h-6 text-xs font-bold text-gray-600 bg-gray-200 rounded-full">
                                                {{ substr($exp->creator->name ?? 'S', 0, 1) }}
                                            </div>
                                            <div class="text-sm text-gray-600">{{ $exp->creator->name ?? 'System' }}
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm font-medium text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('expense.edit', $exp->id) }}"
                                                class="p-2 text-gray-600 transition bg-gray-100 border border-transparent rounded-lg shadow-sm hover:bg-yellow-50 hover:text-yellow-600 hover:border-yellow-200"
                                                title="Edit Data">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                                </svg>
                                            </a>

                                            <form action="{{ route('expense.destroy', $exp->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus pengeluaran ini? Saldo kas akan dikembalikan (Refund).');">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 text-gray-600 transition bg-gray-100 border border-transparent rounded-lg shadow-sm hover:bg-red-50 hover:text-red-600 hover:border-red-200"
                                                    title="Hapus / Batalkan">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-4 h-4">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div
                                                class="flex items-center justify-center w-16 h-16 mb-4 bg-gray-100 border border-gray-100 rounded-full">
                                                <svg class="w-8 h-8 text-gray-300" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <p class="font-medium text-gray-500">Belum ada data pengeluaran.</p>
                                            <p class="mt-1 text-sm text-gray-400">Gunakan tombol "Catat Pengeluaran"
                                                untuk menambah data.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($expenses->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                        {{ $expenses->withQueryString()->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
