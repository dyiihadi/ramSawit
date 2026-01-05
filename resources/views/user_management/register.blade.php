<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-6 h-6 text-blue-600">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3.75 13.5v-2.812a3.375 3.375 0 0 0-3.375-3.375h-1.5M1.688 20.625h20.625M11.25 15.75h9.75" />
                </svg>
                Registrasi Pemasok / Karyawan
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm font-bold text-gray-500 transition hover:text-gray-900">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{
        role: '4',
        name: '',
        phone: '',
        email: '',

        // Fitur: Generate Email Dummy untuk Petani
        generateEmail() {
            if (this.phone) {
                this.email = this.phone + '@ramsawit.local';
            }
        }
    }">

        <div class="mx-auto">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <div class="lg:col-span-2">
                    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm sm:rounded-2xl">

                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="text-lg font-bold text-gray-700">Form Data Baru</h3>
                            <p class="mt-1 text-xs text-gray-500">Akun akan langsung aktif dan bisa digunakan transaksi.
                            </p>
                        </div>

                        <div class="p-6 md:p-8">
                            <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
                                @csrf

                                <div>
                                    <label class="block mb-3 text-xs font-bold text-gray-500 uppercase">Pilih Tipe
                                        Akun</label>
                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <label class="relative cursor-pointer group">
                                            <input type="radio" name="role_id" value="4" x-model="role"
                                                class="sr-only peer">
                                            <div
                                                class="flex items-center gap-3 p-4 transition bg-white border-2 border-gray-200 rounded-xl hover:border-green-400 peer-checked:border-green-500 peer-checked:bg-green-50">
                                                <div class="p-2 text-green-600 bg-green-100 rounded-lg">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-gray-800">Petani / Pemasok</h4>
                                                    <p class="text-xs text-gray-500">Menjual TBS ke Ram</p>
                                                </div>
                                            </div>
                                            <div
                                                class="absolute text-green-600 transition opacity-0 top-2 right-2 peer-checked:opacity-100">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </label>

                                        <label class="relative cursor-pointer group">
                                            <input type="radio" name="role_id" value="5" x-model="role"
                                                class="sr-only peer">
                                            <div
                                                class="flex items-center gap-3 p-4 transition bg-white border-2 border-gray-200 rounded-xl hover:border-blue-400 peer-checked:border-blue-500 peer-checked:bg-blue-50">
                                                <div class="p-2 text-blue-600 bg-blue-100 rounded-lg">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-gray-800">Karyawan Internal</h4>
                                                    <p class="text-xs text-gray-500">Sopir, Pemuat, Staff</p>
                                                </div>
                                            </div>
                                            <div
                                                class="absolute text-blue-600 transition opacity-0 top-2 right-2 peer-checked:opacity-100">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div x-show="role == '5'" x-transition>
                                    <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Posisi
                                        Pekerjaan</label>
                                    <select name="position"
                                        class="w-full border-gray-300 shadow-sm rounded-xl focus:border-blue-500 focus:ring-blue-500 bg-gray-50"
                                        :required="role == '5'">
                                        <option value="sopir">Sopir / Driver</option>
                                        <option value="pemuat">Pemuat Sawit</option>
                                        <option value="penimbang">Petugas Timbang</option>
                                        <option value="staff_lain">Staff Lainnya</option>
                                    </select>
                                </div>

                                <hr class="border-gray-100 border-dashed">

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="md:col-span-2">
                                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Nama Lengkap
                                            <span class="text-red-500">*</span></label>
                                        <input type="text" name="name" x-model="name"
                                            class="w-full border-gray-300 shadow-sm rounded-xl focus:border-blue-500 focus:ring-blue-500"
                                            placeholder="Sesuai KTP" required>
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-xs font-bold text-green-600 uppercase">WhatsApp
                                            (Aktif) <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <svg class="w-4 h-4 text-green-500" fill="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                                </svg>
                                            </div>
                                            <input type="number" name="phone" x-model="phone"
                                                class="w-full border-gray-300 shadow-sm pl-9 rounded-xl focus:border-green-500 focus:ring-green-500"
                                                placeholder="08xxxxxxxx" required>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex items-center justify-between mb-1">
                                            <label class="text-xs font-bold text-gray-500 uppercase">Email Login <span
                                                    class="text-red-500">*</span></label>
                                            <button type="button" @click="generateEmail()"
                                                class="text-[10px] text-blue-600 hover:underline cursor-pointer"
                                                x-show="phone">
                                                Generate Otomatis
                                            </button>
                                        </div>
                                        <input type="email" name="email" x-model="email"
                                            class="w-full border-gray-300 shadow-sm rounded-xl focus:border-blue-500 focus:ring-blue-500 bg-gray-50"
                                            placeholder="user@ramsawit.com" required>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Alamat
                                            Domisili</label>
                                        <textarea name="address" rows="2"
                                            class="w-full border-gray-300 shadow-sm rounded-xl focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    </div>
                                </div>

                                <div class="p-5 border border-gray-200 bg-gray-50 rounded-xl">
                                    <h4 class="flex items-center gap-2 mb-3 text-xs font-bold text-gray-500 uppercase">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                            </path>
                                        </svg>
                                        Rekening Pembayaran (Opsional)
                                    </h4>
                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <input type="text" name="bank_name"
                                                class="w-full text-sm border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Nama Bank (BCA/BRI)">
                                        </div>
                                        <div>
                                            <input type="number" name="account_number"
                                                class="w-full text-sm border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Nomor Rekening">
                                        </div>
                                    </div>
                                </div>

                                <button type="submit"
                                    class="w-full py-4 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition transform hover:scale-[1.01] flex justify-center items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                        </path>
                                    </svg>
                                    SIMPAN & AKTIFKAN
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div
                        class="sticky p-6 text-white shadow-xl bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl top-6">
                        <h4 class="flex items-center gap-2 mb-4 text-lg font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 19l-1 1-1 1-2-2-1.15-1.15a5.982 5.982 0 01-5.74-5.74m3.646-3.646l.708.709a2 2 0 010 2.83M15 7a2 2 0 00-2-2 2 2 0 00-2 2m0 0a2 2 0 012 2m4 0a2 2 0 00-2 2 2 2 0 002 2m0 0a2 2 0 012 2">
                                </path>
                            </svg>
                            Kredensial Login
                        </h4>

                        <div class="space-y-4">
                            <div class="p-4 border bg-white/10 rounded-xl border-white/20">
                                <p class="mb-1 text-xs font-bold text-blue-200 uppercase">Username / Email</p>
                                <p class="font-mono text-lg truncate" x-text="email || '...'">...</p>
                            </div>

                            <div class="p-4 border bg-white/10 rounded-xl border-white/20">
                                <p class="mb-1 text-xs font-bold text-blue-200 uppercase">Password Default</p>
                                <div class="flex items-center justify-between">
                                    <p class="font-mono text-2xl font-bold tracking-widest">123456</p>
                                    <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded">Auto</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 text-xs leading-relaxed text-blue-200">
                            <p class="mb-2">ℹ️ <strong>Info Admin:</strong></p>
                            <ul class="pl-4 space-y-1 list-disc">
                                <li>Password otomatis diset <strong>123456</strong>.</li>
                                <li>Minta user segera ganti password setelah login.</li>
                                <li>Screenshot info ini dan kirim ke WhatsApp user.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
