<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 shadow-sm text-emerald-600 bg-emerald-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    Proses Pembayaran Gaji
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Formulir pembayaran gaji & bonus untuk:
                    <strong>{{ $user->name }}</strong>
                </p>
            </div>

            <a href="{{ route('salary.index') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Batal
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="salaryCalculator({{ $user->isSopir() ? 'true' : 'false' }}, {{ $user->isSopir() ? $unpaidTrips->pluck('id') : '[]' }})">

        <div class="mx-auto">

            <form action="{{ route('salary.store') }}" method="POST" enctype="multipart/form-data"
                class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">

                <div class="space-y-6 lg:col-span-2">

                    <div
                        class="flex flex-col items-center justify-between gap-4 p-5 bg-white border border-gray-200 shadow-sm rounded-2xl sm:flex-row">
                        <div class="flex items-center gap-4">
                            <div
                                class="flex items-center justify-center w-12 h-12 text-xl font-bold text-white rounded-full shadow-md bg-gradient-to-br from-gray-700 to-gray-900">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">{{ $user->name }}</h3>
                                <p class="font-mono text-xs text-gray-500">{{ $user->phone ?? 'No Phone' }}</p>
                            </div>
                        </div>
                        <span
                            class="px-3 py-1 text-xs font-bold tracking-wide text-gray-600 uppercase bg-gray-100 border border-gray-200 rounded-lg">
                            {{ $user->isSopir() ? 'Driver / Logistik' : 'Staff / Admin' }}
                        </span>
                    </div>

                    @if ($user->isSopir() && isset($problematicTrips) && $problematicTrips->count() > 0)
                        <div class="p-5 border-l-4 border-red-500 bg-red-50 rounded-r-xl">
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-red-500 mt-0.5 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                                <div class="w-full">
                                    <h4 class="text-sm font-bold text-red-800">PERINGATAN: Trip Belum Selesai (OTW)</h4>
                                    <p class="mt-1 text-sm text-red-700">
                                        Ada <strong>{{ $problematicTrips->count() }} perjalanan</strong> yang statusnya
                                        masih 'Jalan' tapi sopir sudah minta gaji. Cek apakah ini valid.
                                    </p>
                                    <div class="p-2 mt-3 font-mono text-xs text-red-800 rounded bg-white/50">
                                        @foreach ($problematicTrips as $prob)
                                            <div>• {{ $prob->factory_name }}
                                                ({{ \Carbon\Carbon::parse($prob->date)->format('d/m') }})
                                                - Uang Jalan:
                                                Rp {{ number_format($prob->uang_jalan) }}</div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <h4 class="flex items-center gap-2 text-sm font-bold text-gray-700 uppercase">
                                <span
                                    class="flex items-center justify-center w-5 h-5 bg-gray-800 text-white rounded-full text-[10px]">1</span>
                                Komponen Gaji
                            </h4>
                        </div>

                        <div class="p-6 space-y-6">
                            @if ($user->isSopir())
                                <div class="p-4 border border-blue-100 bg-blue-50/50 rounded-xl">
                                    <div class="flex flex-col items-end gap-4 mb-4 md:flex-row">
                                        <div class="flex-1 w-full">
                                            <label class="block mb-1 text-xs font-bold text-blue-800 uppercase">Tarif
                                                Borongan Per Trip</label>
                                            <div class="relative rounded-lg shadow-sm">
                                                <div
                                                    class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                    <span class="font-bold text-gray-500 sm:text-sm">Rp</span>
                                                </div>
                                                <input type="number" x-model="rate"
                                                    class="block w-full pl-10 font-bold text-blue-700 border-blue-200 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                                    placeholder="Contoh: 150000">
                                            </div>
                                        </div>
                                        <div class="w-full md:w-auto">
                                            <div class="text-right">
                                                <span class="text-xs text-gray-500">Trip Dipilih:</span>
                                                <span class="ml-1 text-2xl font-black text-gray-800"><span
                                                        x-text="selectedTrips.length">0</span></span>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($unpaidTrips->count() > 0)
                                        <div class="overflow-hidden bg-white border border-gray-300 rounded-lg">
                                            <div class="overflow-y-auto max-h-48 custom-scrollbar">
                                                <table class="min-w-full text-xs text-left">
                                                    <thead class="sticky top-0 font-bold text-gray-600 bg-gray-100">
                                                        <tr>
                                                            <th class="w-10 px-3 py-2 text-center">
                                                                <input type="checkbox" x-model="checkAll"
                                                                    class="text-blue-600 border-gray-400 rounded focus:ring-blue-500">
                                                            </th>
                                                            <th class="px-3 py-2">Tanggal</th>
                                                            <th class="px-3 py-2">Tujuan</th>
                                                            <th class="px-3 py-2 text-right">Uang Jalan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-gray-100">
                                                        @foreach ($unpaidTrips as $trip)
                                                            <tr class="transition cursor-pointer hover:bg-blue-50"
                                                                @click="toggleTrip({{ $trip->id }})">
                                                                <td class="px-3 py-2 text-center" @click.stop>
                                                                    <input type="checkbox" value="{{ $trip->id }}"
                                                                        x-model="selectedTrips"
                                                                        class="text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                                </td>
                                                                <td class="px-3 py-2 font-mono text-gray-500">
                                                                    {{ \Carbon\Carbon::parse($trip->date)->format('d/m') }}
                                                                </td>
                                                                <td class="px-3 py-2 font-medium text-gray-800">
                                                                    {{ $trip->factory_name }}</td>
                                                                <td class="px-3 py-2 text-right text-gray-400">Rp
                                                                    {{ number_format($trip->uang_jalan) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <div
                                            class="py-6 text-center text-gray-400 border-2 border-gray-200 border-dashed rounded-lg">
                                            <p class="text-sm">Tidak ada trip yang belum dibayar.</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">
                                    {{ $user->isSopir() ? 'Total Gaji Kotor (Otomatis)' : 'Gaji Pokok / Nominal' }}
                                </label>
                                <div class="relative shadow-sm rounded-xl">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                        <span class="text-lg font-bold text-gray-400">Rp</span>
                                    </div>
                                    <input type="number" name="amount" x-model="amount"
                                        class="block w-full pl-12 py-3 rounded-xl border-gray-300 focus:ring-emerald-500 focus:border-emerald-500 text-xl font-bold text-gray-800 {{ $user->isSopir() ? 'bg-gray-50' : '' }}"
                                        placeholder="0" required {{ $user->isSopir() ? 'readonly' : '' }}>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div
                            class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="flex items-center gap-2 font-bold text-gray-700">
                                <span
                                    class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-gray-800 rounded-full">2</span>
                                Adjustment (Opsional)
                            </h3>
                        </div>

                        <div class="p-6 space-y-6 md:p-8">

                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="adj_type" value="bonus" x-model="adjType"
                                        class="text-green-600 focus:ring-green-500">
                                    <span class="text-sm font-bold text-gray-700">Bonus / THR</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="adj_type" value="deduction" x-model="adjType"
                                        class="text-red-600 focus:ring-red-500">
                                    <span class="text-sm font-bold text-gray-700">Potongan / Kasbon</span>
                                </label>
                            </div>

                            <div x-show="adjType === 'deduction'" x-transition>
                                <label class="block mb-2 text-xs font-bold text-red-500 uppercase">Nominal
                                    Potongan</label>
                                <div class="relative shadow-sm rounded-xl">
                                    <span
                                        class="absolute inset-y-0 left-0 flex items-center pl-4 font-bold text-red-500">-
                                        Rp</span>
                                    <input type="number" name="deduction" x-model="deduction"
                                        class="block w-full pl-14 py-2.5 rounded-xl border-red-200 text-red-600 font-bold focus:ring-red-500 focus:border-red-500"
                                        placeholder="0">
                                </div>
                            </div>

                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Keterangan / Berita
                                    Acara <span class="text-red-500">*</span></label>
                                <input type="text" name="description"
                                    class="block w-full border-gray-300 shadow-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="{{ $user->isSopir() ? 'Gaji Trip + Bonus Kerajinan' : 'Gaji Bulan Oktober' }}"
                                    required>
                            </div>

                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Bukti Transfer /
                                    Tanda Terima <span class="text-red-500">*</span></label>
                                <div
                                    class="relative p-4 text-center transition border-2 border-gray-300 border-dashed cursor-pointer rounded-xl hover:bg-gray-50">
                                    <input type="file" name="payment_proof"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                        accept="image/*" required>
                                    <span class="text-sm font-medium text-gray-500">Klik untuk upload foto bukti</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg transition transform hover:scale-[1.01] flex justify-center items-center gap-2 text-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        KONFIRMASI BAYAR
                    </button>

                </div>

                <div class="space-y-6 lg:col-span-1">

                    <div class="sticky overflow-hidden bg-white border border-gray-200 shadow-lg rounded-2xl top-6">
                        <div class="w-full h-2 bg-gradient-to-r from-emerald-500 to-teal-400"></div>
                        <div class="p-6">
                            <h4 class="mb-6 font-bold text-center text-gray-800">PREVIEW SLIP GAJI</h4>

                            <div class="space-y-4 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Nama</span>
                                    <span class="font-bold text-right text-gray-800">{{ $user->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Jabatan</span>
                                    <span
                                        class="font-medium text-right text-gray-800">{{ ucfirst($user->position ?? 'Staff') }}</span>
                                </div>
                                <div class="my-2 border-t border-gray-200 border-dashed"></div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Gaji Kotor</span>
                                    <span class="font-mono font-bold">Rp <span
                                            x-text="formatRupiah(amount)">0</span></span>
                                </div>
                                <div class="flex justify-between text-red-500" x-show="deduction > 0">
                                    <span>Potongan</span>
                                    <span class="font-mono font-bold">- Rp <span
                                            x-text="formatRupiah(deduction)">0</span></span>
                                </div>
                                <div class="my-4 border-t border-gray-800"></div>
                                <div class="text-center">
                                    <p class="mb-1 text-xs font-bold text-gray-400 uppercase">Total Diterima (Netto)
                                    </p>
                                    <p class="text-3xl font-black tracking-tight text-emerald-600">
                                        Rp <span x-text="formatRupiah(netAmount)">0</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-3 text-center text-[10px] text-gray-400 border-t border-gray-100">
                            *Pastikan nominal sesuai sebelum simpan.
                        </div>
                    </div>

                    @if ($lastSalary)
                        <div class="p-4 border border-blue-100 bg-blue-50 rounded-xl">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-xs font-bold text-blue-600 uppercase">Pembayaran Terakhir</p>
                                    <p class="text-lg font-bold text-gray-800">Rp
                                        {{ number_format($lastSalary->amount) }}</p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Tanggal: {{ \Carbon\Carbon::parse($lastSalary->date)->format('d M Y') }} <br>
                                        Ket: {{ $lastSalary->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

            </form>

        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('salaryCalculator', (isDriver, allTripIds) => ({
                isDriver: isDriver,
                rate: 0,
                selectedTrips: [],
                deduction: 0,
                amount: 0,
                adjType: 'deduction', // Default potongan

                get checkAll() {
                    return this.selectedTrips.length === allTripIds.length && allTripIds.length > 0;
                },
                set checkAll(value) {
                    this.selectedTrips = value ? allTripIds : [];
                },

                init() {
                    if (this.isDriver) {
                        this.$watch('rate', () => this.calculateDriverGross());
                        this.$watch('selectedTrips', () => this.calculateDriverGross());
                    }
                },

                calculateDriverGross() {
                    this.amount = this.selectedTrips.length * this.rate;
                },

                toggleTrip(id) {
                    if (this.selectedTrips.includes(id)) {
                        this.selectedTrips = this.selectedTrips.filter(t => t !== id);
                    } else {
                        this.selectedTrips.push(id);
                    }
                },

                get netAmount() {
                    let gross = parseFloat(this.amount) || 0;
                    let ded = parseFloat(this.deduction) || 0;
                    return Math.max(0, gross - ded);
                },

                formatRupiah(val) {
                    return new Intl.NumberFormat('id-ID').format(val);
                }
            }))
        })
    </script>
</x-app-layout>
