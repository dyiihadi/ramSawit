<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-2xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-orange-600 bg-orange-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 18.75a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 18.75a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18 18.75h1.5a2.25 2.25 0 002.25-2.25v-4.125c0-.621-.25-1.216-.69-1.655l-1.922-1.922A2.25 2.25 0 0017.55 8.25H16.5v4.5h-13.5v-3A2.25 2.25 0 015.25 7.5h8.25" />
                        </svg>
                    </div>
                    Riwayat Penjualan (DO)
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Kelola pengiriman sawit ke pabrik dan pendapatan.</p>
            </div>

            <a href="{{ route('delivery.create') }}"
                class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-orange-500/30 transition transform hover:-translate-y-0.5 flex items-center gap-2 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Buat Surat Jalan (DO)</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition
                class="flex items-center justify-between px-4 py-3 mb-6 text-green-700 border border-green-200 shadow-sm bg-green-50 rounded-xl">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-green-400 hover:text-green-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        @endif

        <div class="p-6 mb-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
            <form method="GET" action="{{ route('delivery.index') }}">
                <div class="grid items-end grid-cols-1 gap-4 md:grid-cols-12">

                    <div class="md:col-span-4">
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Cari Pabrik / Sopir</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-orange-500 focus:ring focus:ring-orange-500/20 text-sm transition placeholder-gray-400"
                                placeholder="Nama tujuan atau sopir...">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Dari</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-orange-500 focus:ring focus:ring-orange-500/20 text-sm transition text-gray-600">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Sampai</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-orange-500 focus:ring focus:ring-orange-500/20 text-sm transition text-gray-600">
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                            class="w-full bg-gray-800 hover:bg-gray-700 text-white font-bold py-2.5 px-4 rounded-xl transition shadow-md flex justify-center items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Filter
                        </button>
                    </div>

                    {{--
                    <div class="md:col-span-2">
                        <a href="{{ route('delivery.export', request()->query()) }}"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-4 rounded-xl transition shadow-md flex justify-center items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Excel
                        </a>
                    </div>
                    --}}
                </div>
            </form>
        </div>

        <div
            class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden animate-[fadeIn_0.7s_ease-out_forwards]">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-orange-50/50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                Waktu & Tujuan
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                Armada (Sopir)
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">
                                Berat Kirim
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">
                                Berat Pabrik
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-500 uppercase">
                                Susut (%)
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-500 uppercase">
                                Status
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-500 uppercase">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($deliveries as $item)
                            <tr class="transition duration-150 hover:bg-gray-50/80 group">

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $item->factory_name }}</div>
                                    <div class="text-xs text-gray-400 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        {{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="flex items-center justify-center flex-shrink-0 w-8 h-8 text-xs text-gray-500 bg-gray-100 border border-gray-200 rounded-lg">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-800">
                                                {{ $item->driver->name ?? 'Umum' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="font-mono text-sm font-bold text-gray-900">
                                        {{ number_format($item->gross_weight_origin, 0) }}
                                    </div>
                                    <div class="text-xs text-gray-400">Kg</div>
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @if ($item->netto_weight_factory)
                                        <div class="font-mono text-sm font-bold text-gray-900">
                                            {{ number_format($item->netto_weight_factory, 0) }}
                                        </div>
                                        <div class="text-xs text-gray-400">Kg</div>
                                    @else
                                        <span class="text-xs italic text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if ($item->status == 'completed')
                                        <span
                                            class="px-2 py-1 text-xs font-bold rounded {{ $item->shrinkage_percent > 2 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                            {{ number_format($item->shrinkage_percent, 2) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if ($item->status == 'otw')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 animate-pulse">
                                            OTW
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('delivery.print', $item->id) }}" target="_blank"
                                            class="p-1.5 rounded-lg bg-gray-100 text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition border border-transparent hover:border-blue-200"
                                            title="Cetak Surat Jalan">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-5 h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                            </svg>
                                        </a>

                                        @if ($item->status == 'otw')
                                            <a href="{{ route('delivery.edit', $item->id) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg shadow-sm transition gap-1"
                                                title="Input Balikan Pabrik">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                </svg>
                                                Balikan
                                            </a>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2 py-1 text-xs font-bold text-gray-400 border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50">
                                                Final
                                            </span>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="flex items-center justify-center w-16 h-16 mb-4 text-gray-400 bg-gray-100 rounded-full">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                </path>
                                            </svg>
                                        </div>
                                        <p class="font-medium text-gray-500">Belum ada riwayat penjualan.</p>
                                        <p class="mt-1 text-sm text-gray-400">Data akan muncul setelah Anda melakukan
                                            penjualan ke pabrik.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($deliveries->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                    {{ $deliveries->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
