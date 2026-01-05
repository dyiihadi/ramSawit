<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-red-600 bg-red-100 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                        </svg>
                    </div>
                    Audit Trail & Keamanan
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Pusat pemantauan aktivitas sensitif dan deteksi kecurangan.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ Auth::user()->role_id == 3 ? route('owner.dashboard') : route('dashboard') }}"
                    class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{ activeTab: 'suspicious' }">
        <div class="mx-auto space-y-6">

            <div class="flex flex-col w-full p-1 bg-gray-100 sm:flex-row sm:space-y-0 sm:space-x-1 rounded-xl sm:w-fit">
                <button @click="activeTab = 'suspicious'"
                    :class="activeTab === 'suspicious' ? 'bg-white text-red-600 shadow' : 'text-gray-500 hover:text-gray-700'"
                    class="px-6 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    Deteksi Anomali
                </button>
                <button @click="activeTab = 'edits'"
                    :class="activeTab === 'edits' ? 'bg-white text-orange-600 shadow' : 'text-gray-500 hover:text-gray-700'"
                    class="px-6 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    Log Transaksi (Sawit)
                </button>

                <button @click="activeTab = 'expenses'"
                    :class="activeTab === 'expenses' ? 'bg-white text-purple-600 shadow' : 'text-gray-500 hover:text-gray-700'"
                    class="px-6 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    Audit Biaya Ops
                </button>

                <button @click="activeTab = 'users'"
                    :class="activeTab === 'users' ? 'bg-white text-blue-600 shadow' : 'text-gray-500 hover:text-gray-700'"
                    class="px-6 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    Aktivitas User
                </button>
            </div>

            <div x-show="activeTab === 'suspicious'" x-transition>
                <div class="p-4 mb-6 border-l-4 border-red-500 shadow-sm bg-red-50 rounded-r-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 mt-0.5 text-red-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-bold text-red-800">Monitor Kualitas (Anti-Fraud)</h4>
                            <p class="mt-1 text-sm text-red-700">
                                Daftar transaksi dengan <strong>Potongan < 3%</strong>. Periksa bukti foto untuk
                                        memastikan
                                        tidak ada permainan antara Staff dan Petani.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm divide-y divide-gray-200">
                            <thead class="text-xs font-bold text-gray-500 uppercase bg-red-50">
                                <tr>
                                    <th class="px-6 py-4 text-left">Waktu</th>
                                    <th class="px-6 py-4 text-left">Kode TRX</th>
                                    <th class="px-6 py-4 text-left">Petani</th>
                                    <th class="px-6 py-4 text-center">Potongan</th>
                                    <th class="px-6 py-4 text-left">Catatan Staff</th>
                                    <th class="px-6 py-4 text-center">Bukti Fisik</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($suspiciousGrading as $g)
                                    <tr class="transition hover:bg-red-50/30">
                                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                            {{ $g->created_at->format('d M, H:i') }}
                                        </td>
                                        <td class="px-6 py-4 font-mono font-bold text-gray-800">
                                            {{ $g->transaction_code }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $g->supplier->name }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                                {{ $g->potongan_percent }}%
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 italic text-gray-500">
                                            "{{ $g->grading_note }}"
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if ($g->grading_proof)
                                                <a href="{{ route('private.file', ['path' => $g->grading_proof]) }}"
                                                    target="_blank"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                    Cek Foto
                                                </a>
                                            @else
                                                <span class="text-xs font-bold text-red-400">Tidak ada bukti</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 mb-3 text-green-200" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <p class="font-medium text-green-600">Aman. Tidak ada anomali sortasi.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'edits'" x-transition style="display: none;">
                <div class="p-4 mb-6 border-l-4 border-orange-500 shadow-sm bg-orange-50 rounded-r-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-orange-500 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                            </path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-bold text-orange-800">Riwayat Modifikasi Transaksi</h4>
                            <p class="mt-1 text-sm text-orange-700">
                                Merekam semua tindakan <strong>Edit</strong> dan <strong>Hapus</strong> pada data
                                Timbangan Sawit (Inbound).
                            </p>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm divide-y divide-gray-200">
                            <thead class="text-xs font-bold text-gray-500 uppercase bg-orange-50">
                                <tr>
                                    <th class="px-6 py-4 text-left">Waktu</th>
                                    <th class="px-6 py-4 text-left">Pelaku</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                    <th class="px-6 py-4 text-left">Transaksi</th>
                                    <th class="px-6 py-4 text-left">Alasan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($processedRequests as $req)
                                    <tr class="transition hover:bg-orange-50/30">
                                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                            {{ $req->updated_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-6 py-4 font-bold text-gray-800 whitespace-nowrap">
                                            {{ $req->user->name ?? 'System' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if (str_contains(strtolower($req->action ?? ''), 'delete'))
                                                <span
                                                    class="px-2 py-1 text-[10px] font-bold bg-red-100 text-red-700 rounded border border-red-200 uppercase">HAPUS</span>
                                            @else
                                                <span
                                                    class="px-2 py-1 text-[10px] font-bold bg-yellow-100 text-yellow-700 rounded border border-yellow-200 uppercase">EDIT</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 font-mono text-gray-600">
                                            #{{ $req->transaction->transaction_code ?? 'Terhapus' }}
                                        </td>
                                        <td class="px-6 py-4 italic text-gray-500">
                                            "{{ $req->reason }}"
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                            Belum ada aktivitas edit/hapus data transaksi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                        {{ $processedRequests->links() }}
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'expenses'" x-transition style="display: none;">
                <div class="p-4 mb-6 border-l-4 border-purple-500 shadow-sm bg-purple-50 rounded-r-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-purple-500 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-bold text-purple-800">Audit Pengeluaran Kas</h4>
                            <p class="mt-1 text-sm text-purple-700">
                                Daftar Biaya Operasional yang telah <strong>Dihapus (Refund)</strong> atau
                                <strong>Diedit</strong>.
                                Data ini diambil dari log sistem keuangan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm divide-y divide-gray-200">
                            <thead class="text-xs font-bold text-gray-500 uppercase bg-purple-50">
                                <tr>
                                    <th class="px-6 py-4 text-left">Waktu Kejadian</th>
                                    <th class="px-6 py-4 text-left">Pelaku</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4 text-left">Keterangan Biaya</th>
                                    <th class="px-6 py-4 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($expenseLogs as $exp)
                                    <tr class="transition hover:bg-purple-50/30">
                                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                            {{ $exp->updated_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-6 py-4 font-bold text-gray-800">
                                            {{ $exp->creator->name ?? 'System' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if ($exp->deleted_at)
                                                <span
                                                    class="px-2 py-1 text-[10px] font-bold bg-red-100 text-red-700 rounded border border-red-200 uppercase">DIHAPUS
                                                    (REFUND)
                                                </span>
                                            @else
                                                <span
                                                    class="px-2 py-1 text-[10px] font-bold bg-yellow-100 text-yellow-700 rounded border border-yellow-200 uppercase">DIEDIT</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 italic text-gray-600">
                                            {{ str_replace('BIAYA OPS: ', '', $exp->description) }}
                                        </td>
                                        <td class="px-6 py-4 font-mono font-bold text-right text-gray-800">
                                            Rp {{ number_format($exp->amount) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                            Belum ada biaya operasional yang dihapus atau diedit.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'users'" x-transition style="display: none;">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div class="h-full overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 border-b border-blue-100 bg-blue-50">
                            <h3 class="flex items-center gap-2 font-bold text-blue-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                    </path>
                                </svg>
                                User Baru Ditambahkan
                            </h3>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @foreach ($approvedUsers as $u)
                                <li class="flex items-center justify-between p-4 hover:bg-gray-50">
                                    <div>
                                        <p class="text-sm font-bold text-gray-800">{{ $u->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $u->created_at->format('d M Y') }}</p>
                                    </div>
                                    <span
                                        class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded border border-blue-100">
                                        {{ $u->role_id == 4 ? 'Petani' : 'Karyawan' }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="h-full overflow-hidden bg-white border border-red-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 border-b border-red-100 bg-red-50">
                            <h3 class="flex items-center gap-2 font-bold text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6">
                                    </path>
                                </svg>
                                Resign / Dihapus / Diblokir
                            </h3>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @forelse($rejectedUsers as $u)
                                <li class="flex items-center justify-between p-4 hover:bg-red-50/50">
                                    <div>
                                        <p class="text-sm font-bold text-gray-500 line-through">{{ $u->name }}
                                        </p>
                                        <p class="text-xs text-red-400">Non-Aktif:
                                            {{ $u->deleted_at ? $u->deleted_at->format('d M Y') : 'N/A' }}</p>
                                    </div>
                                    <span
                                        class="text-[10px] font-bold text-red-600 bg-red-50 px-2 py-1 rounded border border-red-100">
                                        ARCHIVED
                                    </span>
                                </li>
                            @empty
                                <li class="p-6 text-sm italic text-center text-gray-400">Tidak ada data user non-aktif.
                                </li>
                            @endforelse
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
