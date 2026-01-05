<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div class="flex items-center justify-center w-10 h-10 text-red-600 bg-red-100 shadow-sm rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M22 10.5h-6m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                        </svg>
                    </div>
                    Proses Resign Karyawan
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Non-aktifkan akun dan arsipkan data pegawai secara permanen.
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

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{ checklistComplete: false, reason: '' }">
        <div class="mx-auto">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <div class="space-y-6 lg:col-span-1">

                    <div class="overflow-hidden text-center bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="w-full h-24 bg-gradient-to-r from-gray-800 to-gray-700"></div>

                        <div class="relative px-6 pb-6">
                            <div class="mb-4 -mt-12">
                                <div class="w-24 h-24 p-1 mx-auto bg-white rounded-full shadow-lg">
                                    <div
                                        class="flex items-center justify-center w-full h-full overflow-hidden text-2xl font-bold text-gray-500 bg-gray-200 border-4 border-white rounded-full">
                                        {{ substr($employee->name, 0, 1) }}
                                    </div>
                                </div>
                            </div>

                            <h3 class="text-xl font-bold text-gray-900">{{ $employee->name }}</h3>
                            <p class="mb-4 text-sm text-gray-500">{{ ucfirst($employee->position) }}</p>

                            <div class="pt-4 space-y-3 text-sm text-left border-t border-gray-100">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Bergabung</span>
                                    <span class="font-medium">{{ $employee->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">No. HP</span>
                                    <span class="font-medium">{{ $employee->phone ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Status Saat Ini</span>
                                    <span
                                        class="text-green-600 font-bold bg-green-50 px-2 py-0.5 rounded text-xs">Active</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 border border-yellow-200 shadow-sm bg-yellow-50 rounded-2xl">
                        <h4 class="flex items-center gap-2 mb-3 text-sm font-bold text-yellow-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                            Penyelesaian Keuangan
                        </h4>
                        <p class="mb-3 text-xs text-yellow-700">Pastikan semua kewajiban lunas.</p>

                        <div class="space-y-2">
                            <label
                                class="flex items-center gap-2 p-2 bg-white border border-yellow-100 rounded-lg cursor-pointer">
                                <input type="checkbox"
                                    class="text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                                <span class="text-xs font-medium text-gray-700">Tidak ada kasbon tertunggak</span>
                            </label>
                            <label
                                class="flex items-center gap-2 p-2 bg-white border border-yellow-100 rounded-lg cursor-pointer">
                                <input type="checkbox"
                                    class="text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                                <span class="text-xs font-medium text-gray-700">Gaji terakhir sudah dibayar</span>
                            </label>
                        </div>
                    </div>

                </div>

                <div class="space-y-6 lg:col-span-2">

                    <div class="flex items-start gap-4 p-5 border-l-4 border-red-500 shadow-sm bg-red-50 rounded-r-xl">
                        <div class="p-2 mt-1 text-red-600 bg-red-100 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-red-800">Peringatan Keras</h4>
                            <p class="mt-1 text-sm leading-relaxed text-red-700">
                                Tindakan ini akan <strong>menonaktifkan akun</strong> secara permanen. User tidak akan
                                bisa login lagi. Data historis (Slip Gaji & Riwayat Trip) akan tetap tersimpan sebagai
                                arsip.
                            </p>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                            <h3 class="font-bold text-gray-800">Form Eksekusi Resign</h3>
                        </div>

                        <div class="p-6 md:p-8">
                            <form action="{{ route('resign.store', $employee->id) }}" method="POST"
                                enctype="multipart/form-data" class="space-y-6">
                                @csrf

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Tanggal Efektif
                                        Berhenti</label>
                                    <input type="date" name="date"
                                        class="block w-full border-gray-300 shadow-sm rounded-xl focus:border-red-500 focus:ring-red-500"
                                        value="{{ date('Y-m-d') }}" required>
                                </div>

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Alasan Berhenti
                                        / Keterangan Audit <span class="text-red-500">*</span></label>
                                    <textarea name="reason" rows="3" x-model="reason"
                                        class="block w-full placeholder-gray-400 border-gray-300 shadow-sm rounded-xl focus:border-red-500 focus:ring-red-500"
                                        placeholder="Contoh: Mengundurkan diri karena pindah kota, atau Diberhentikan karena indisipliner..." required></textarea>
                                </div>

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Upload Surat
                                        Pengunduran Diri (Opsional)</label>
                                    <input type="file" name="resign_letter"
                                        class="block w-full text-sm text-gray-500 border border-gray-300 rounded-lg cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                                </div>

                                <div class="my-4 border-t border-gray-200 border-dashed"></div>

                                <div>
                                    <label class="block mb-3 text-xs font-bold text-gray-700 uppercase">Checklist
                                        Pengembalian Aset</label>
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" x-data="{ items: ['ID Card / Name Tag', 'Seragam Kerja', 'Kunci Kendaraan / Loker', 'Surat Jalan / Dokumen'] }">
                                        <template x-for="item in items">
                                            <label
                                                class="flex items-center p-3 transition border border-gray-200 cursor-pointer rounded-xl bg-gray-50 hover:bg-white">
                                                <input type="checkbox"
                                                    class="w-5 h-5 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                                <span class="ml-3 text-sm font-medium text-gray-700"
                                                    x-text="item"></span>
                                            </label>
                                        </template>
                                    </div>
                                    <p class="mt-2 text-xs text-gray-400">* Pastikan semua aset perusahaan telah
                                        dikembalikan.</p>
                                </div>

                                <div class="flex items-center gap-3 p-4 border border-red-100 bg-red-50 rounded-xl">
                                    <input type="checkbox" name="is_blacklist" id="blacklist"
                                        class="w-5 h-5 text-red-600 border-red-300 rounded focus:ring-red-500">
                                    <label for="blacklist" class="text-sm font-bold text-red-800 cursor-pointer">
                                        Tandai sebagai "Blacklist" (Tidak direkomendasikan rekrut kembali)
                                    </label>
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        onclick="return confirm('⚠️ KONFIRMASI TERAKHIR:\n\nApakah Anda yakin ingin menonaktifkan karyawan ini?\nAkses login akan segera dicabut.')"
                                        class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-red-500/30 transition transform hover:scale-[1.01] flex justify-center items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                                        </svg>
                                        PROSES ARSIP & NON-AKTIFKAN
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
