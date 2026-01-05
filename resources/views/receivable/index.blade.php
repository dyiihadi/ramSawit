<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6 text-yellow-600">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Piutang Pabrik (Receivables)
                </h2>
                <p class="mt-1 ml-8 text-sm text-gray-500">Daftar tagihan penjualan (DO) yang belum dibayarkan oleh
                    Pabrik.</p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{
        modalOpen: false,
        targetUrl: '',
        targetAmount: '',
        targetId: '',
        targetFactory: '',
        openPayModal(url, amount, id, factory) {
            this.targetUrl = url;
            this.targetAmount = amount;
            this.targetId = id;
            this.targetFactory = factory;
            this.modalOpen = true;
        }
    }">

        <div class="mx-auto space-y-6 ">

            <div
                class="relative p-6 overflow-hidden text-white shadow-xl rounded-2xl bg-gradient-to-r from-yellow-500 to-orange-600">
                <div class="absolute top-0 right-0 w-32 h-32 -mt-8 -mr-8 rounded-full bg-white/20 blur-2xl"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-xs font-bold tracking-wider text-yellow-100 uppercase">Total Uang Tertahan
                            di Pabrik</p>
                        <h3 class="text-3xl font-black tracking-tight">Rp
                            {{ number_format($totalPiutang, 0, ',', '.') }}</h3>
                    </div>
                    <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="flex items-center gap-2 font-bold text-gray-700">
                        <span
                            class="flex items-center justify-center w-6 h-6 text-xs text-gray-600 bg-gray-200 rounded-full">#</span>
                        Daftar Invoice Pending
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-100">
                        <thead class="text-xs font-bold text-gray-500 uppercase bg-gray-50">
                            <tr>
                                <th class="w-32 px-6 py-3 text-left">Tanggal DO</th>
                                <th class="px-6 py-3 text-left">Pabrik & Sopir</th>
                                <th class="px-6 py-3 text-right">Berat Pabrik</th>
                                <th class="px-6 py-3 text-right">Harga Deal</th>
                                <th class="px-6 py-3 text-right">Total Tagihan</th>
                                <th class="w-40 px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($invoices as $inv)
                                <tr class="transition duration-150 hover:bg-gray-50 group">
                                    <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($inv->date)->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $inv->factory_name }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                fill="currentColor" class="w-3 h-3">
                                                <path
                                                    d="M10 8a3 3 0 100-6 3 3 0 000 6zM3.465 14.493a1.23 1.23 0 00.41 1.412A9.957 9.957 0 0010 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 00-13.074.003z" />
                                            </svg>
                                            {{ $inv->driver->name ?? 'User Hapus' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 font-mono text-right text-gray-600 whitespace-nowrap">
                                        {{ number_format($inv->netto_weight_factory) }} Kg
                                    </td>

                                    <td class="px-6 py-4 font-mono text-right text-gray-600 whitespace-nowrap">
                                        Rp {{ number_format($inv->price_factory) }}
                                    </td>

                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <span
                                            class="inline-flex px-3 py-1 font-mono font-bold text-orange-700 border border-orange-100 rounded-lg bg-orange-50">
                                            Rp
                                            {{ number_format($inv->netto_weight_factory * $inv->price_factory, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center whitespace-nowrap">

                                        {{-- LOGIKA HAK AKSES --}}
                                        @if (Auth::user()->role_id == 1)
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-gray-100 text-gray-500 border border-gray-200 cursor-not-allowed">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor" class="w-3 h-3">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Menunggu Owner
                                            </span>
                                        @else
                                            <button
                                                @click="openPayModal('{{ route('receivable.store', $inv->id) }}', '{{ number_format($inv->netto_weight_factory * $inv->price_factory, 0, ',', '.') }}', '{{ $inv->id }}', '{{ $inv->factory_name }}')"
                                                class="inline-flex items-center justify-center w-full px-3 py-2 text-xs font-bold text-white transition transform bg-green-600 rounded-lg shadow hover:bg-green-700 hover:scale-105">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                                    </path>
                                                </svg>
                                                Terima Dana
                                            </button>
                                        @endif

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-green-600">
                                            <div
                                                class="flex items-center justify-center w-16 h-16 mb-4 rounded-full bg-green-50">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-gray-900">Tidak ada tagihan tertunggak
                                            </h3>
                                            <p class="mt-1 text-sm text-gray-500">Semua pembayaran dari pabrik sudah
                                                lunas. Cashflow sehat!</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">

            <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 transition-opacity bg-gray-900/50 backdrop-blur-sm"></div>

            <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
                <div x-show="modalOpen" @click.away="modalOpen = false" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative overflow-hidden text-left transition-all transform bg-white shadow-2xl rounded-2xl sm:my-8 sm:max-w-lg sm:w-full">

                    <div
                        class="flex items-center justify-between px-6 py-4 text-white bg-gradient-to-r from-green-600 to-teal-600">
                        <h3 class="flex items-center gap-2 text-lg font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Konfirmasi Pelunasan
                        </h3>
                        <button @click="modalOpen = false" class="text-white/80 hover:text-white focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form :action="targetUrl" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="px-6 py-6">

                            <div class="mb-6 text-center">
                                <p class="mb-1 text-sm text-gray-500">Dana yang akan diterima dari <span
                                        x-text="targetFactory" class="font-bold"></span></p>
                                <div class="text-4xl font-black tracking-tight text-green-600">
                                    Rp <span x-text="targetAmount"></span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-4 mb-6 border border-blue-100 bg-blue-50 rounded-xl">
                                <svg class="h-5 w-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-sm leading-relaxed text-blue-700">
                                    Pastikan dana sudah benar-benar masuk ke <strong>Mutasi Bank</strong> Anda sebelum
                                    menekan tombol konfirmasi.
                                </p>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Upload Bukti Transfer <span
                                        class="text-red-500">*</span></label>
                                <div
                                    class="relative p-6 text-center transition border-2 border-gray-300 border-dashed cursor-pointer rounded-xl hover:bg-gray-50 group">
                                    <input type="file" name="payment_proof"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                        accept="image/*" required>
                                    <div class="space-y-1">
                                        <svg class="w-8 h-8 mx-auto text-gray-400 transition group-hover:text-green-500"
                                            stroke="currentColor" fill="none" viewBox="0 0 48 48"
                                            aria-hidden="true">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium text-green-600 hover:text-green-500">Klik
                                                upload</span> atau drag file
                                        </div>
                                        <p class="text-xs text-gray-500">Bukti tersimpan di Audit Log</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="flex flex-col-reverse gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50 sm:flex-row sm:justify-end">
                            <button type="button" @click="modalOpen = false"
                                class="w-full sm:w-auto px-5 py-2.5 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition shadow-sm">
                                Batal
                            </button>
                            <button type="submit"
                                class="w-full sm:w-auto px-5 py-2.5 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 transition shadow-lg flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Konfirmasi Masuk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
