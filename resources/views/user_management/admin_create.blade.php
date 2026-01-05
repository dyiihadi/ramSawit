<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-blue-600 bg-blue-100 shadow-sm rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3.75 13.5v-2.812a3.375 3.375 0 0 0-3.375-3.375h-1.5M1.688 20.625h20.625M11.25 15.75h9.75" />
                        </svg>
                    </div>
                    Buat User Baru
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Tambahkan pengguna sistem dengan hak akses spesifik.</p>
            </div>

            <a href="{{ route('super.users.index') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]" x-data="{
        role: '',
        name: '',
        username: '',

        // Fitur Auto Username
        generateUsername() {
            // Ubah Nama ke lowercase, hapus spasi, ambil 15 karakter
            let cleanName = this.name.toLowerCase().replace(/[^a-z0-9]/g, '');
            let randomSuffix = Math.floor(Math.random() * 100); // Tambah angka acak biar unik
            this.username = cleanName + randomSuffix;
        },

        // Fitur Copy Password
        copyPassword() {
            navigator.clipboard.writeText('123456');
            alert('Password default (123456) disalin!');
        }
    }">

        <div class="mx-auto ">

            <form action="{{ route('super.users.store') }}" method="POST"
                class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                @csrf

                <div class="space-y-6 lg:col-span-2">

                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <h3 class="text-sm font-bold text-gray-700 uppercase">1. Pilih Hak Akses</h3>
                        </div>
                        <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">

                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role_id" value="1" x-model="role" class="sr-only peer">
                                <div
                                    class="h-full p-4 transition border-2 border-gray-100 rounded-xl hover:border-blue-400 peer-checked:border-blue-600 peer-checked:bg-blue-50">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="p-2 text-blue-600 bg-blue-100 rounded-lg"><svg class="w-5 h-5"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                </path>
                                            </svg></div>
                                        <span class="font-bold text-gray-800">Administrasi (Ops)</span>
                                    </div>
                                    <p class="text-xs leading-snug text-gray-500">Kasir lapangan. Bisa input timbangan,
                                        biaya, dan gaji.</p>
                                </div>
                                <div
                                    class="absolute text-blue-600 transition opacity-0 top-4 right-4 peer-checked:opacity-100">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </label>

                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role_id" value="2" x-model="role" class="sr-only peer">
                                <div
                                    class="h-full p-4 transition border-2 border-gray-100 rounded-xl hover:border-red-400 peer-checked:border-red-600 peer-checked:bg-red-50">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="p-2 text-red-600 bg-red-100 rounded-lg"><svg class="w-5 h-5"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                                </path>
                                            </svg></div>
                                        <span class="font-bold text-gray-800">Administrator (IT)</span>
                                    </div>
                                    <p class="text-xs leading-snug text-gray-500">Super Admin. Akses penuh ke sistem dan
                                        pengaturan user.</p>
                                </div>
                                <div
                                    class="absolute text-red-600 transition opacity-0 top-4 right-4 peer-checked:opacity-100">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </label>

                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role_id" value="5" x-model="role" class="sr-only peer">
                                <div
                                    class="h-full p-4 transition border-2 border-gray-100 rounded-xl hover:border-gray-400 peer-checked:border-gray-600 peer-checked:bg-gray-100">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="p-2 text-gray-700 bg-gray-200 rounded-lg"><svg class="w-5 h-5"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                </path>
                                            </svg></div>
                                        <span class="font-bold text-gray-800">Karyawan</span>
                                    </div>
                                    <p class="text-xs leading-snug text-gray-500">Sopir, Pemuat, atau Staff lain. Akses
                                        Portal Karyawan.</p>
                                </div>
                                <div
                                    class="absolute text-gray-600 transition opacity-0 top-4 right-4 peer-checked:opacity-100">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </label>

                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role_id" value="4" x-model="role"
                                    class="sr-only peer">
                                <div
                                    class="h-full p-4 transition border-2 border-gray-100 rounded-xl hover:border-green-400 peer-checked:border-green-600 peer-checked:bg-green-50">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="p-2 text-green-600 bg-green-100 rounded-lg"><svg class="w-5 h-5"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                                                </path>
                                            </svg></div>
                                        <span class="font-bold text-gray-800">Petani / Supplier</span>
                                    </div>
                                    <p class="text-xs leading-snug text-gray-500">Penyuplai sawit. Akses Portal Petani
                                        untuk cek riwayat.</p>
                                </div>
                                <div
                                    class="absolute text-green-600 transition opacity-0 top-4 right-4 peer-checked:opacity-100">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <h3 class="text-sm font-bold text-gray-700 uppercase">2. Identitas Lengkap</h3>
                        </div>
                        <div class="p-6 space-y-5">

                            <div x-show="role == '5'" x-transition
                                class="p-4 border border-blue-100 bg-blue-50 rounded-xl">
                                <label class="block mb-2 text-xs font-bold text-blue-700 uppercase">Posisi Pekerjaan
                                    <span class="text-red-500">*</span></label>
                                <select name="position"
                                    class="w-full text-sm text-blue-900 border-blue-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    :required="role == '5'">
                                    <option value="">-- Pilih Posisi --</option>
                                    <option value="sopir">Sopir / Driver</option>
                                    <option value="pemuat">Pemuat Sawit</option>
                                    <option value="penimbang">Penimbang / Checker</option>
                                    <option value="staff_lain">Staff Umum</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Nama Lengkap
                                        <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" x-model="name" @input="generateUsername()"
                                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Sesuai KTP" required>
                                </div>
                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Email (Login)
                                        <span class="text-red-500">*</span></label>
                                    <input type="email" name="email"
                                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="user@ramsawit.com" required>
                                </div>
                            </div>

                            <div>
                                <label class="block mb-2 text-xs font-bold text-green-600 uppercase">Nomor WhatsApp
                                    <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                        </svg>
                                    </div>
                                    <input type="number" name="phone"
                                        class="w-full border-gray-300 rounded-lg shadow-sm pl-9 focus:ring-green-500 focus:border-green-500"
                                        placeholder="08xxxxxxxx" required>
                                </div>
                            </div>

                            <div
                                class="grid grid-cols-1 gap-4 pt-2 border-t border-gray-200 border-dashed md:grid-cols-2">
                                <div>
                                    <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Nama
                                        Bank</label>
                                    <input type="text" name="bank_name"
                                        class="w-full text-sm border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="BCA / BRI / DANA">
                                </div>
                                <div>
                                    <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Nomor
                                        Rekening</label>
                                    <input type="number" name="account_number"
                                        class="w-full text-sm border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Nomor Rekening">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-4 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-2xl shadow-xl transition transform hover:scale-[1.01] flex justify-center items-center gap-2 text-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                            </path>
                        </svg>
                        BUAT USER BARU
                    </button>
                </div>

                <div class="space-y-6 lg:col-span-1">

                    <div
                        class="sticky p-6 overflow-hidden text-white shadow-xl bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl top-6">

                        <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full blur-[60px] opacity-10">
                        </div>

                        <h4 class="relative z-10 flex items-center gap-2 mb-6 text-lg font-bold">
                            <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 19l-1 1-1 1-2-2-1.15-1.15a5.982 5.982 0 01-5.74-5.74m3.646-3.646l.708.709a2 2 0 010 2.83M15 7a2 2 0 00-2-2 2 2 0 00-2 2m0 0a2 2 0 012 2m4 0a2 2 0 00-2 2 2 2 0 002 2m0 0a2 2 0 012 2">
                                </path>
                            </svg>
                            Preview Login
                        </h4>

                        <div class="relative z-10 space-y-4">
                            <div class="p-4 border bg-white/10 rounded-xl border-white/10 backdrop-blur-sm">
                                <p class="mb-1 text-xs font-bold text-indigo-200 uppercase">Username (Otomatis)</p>
                                <div class="flex items-center justify-between">
                                    <input type="text" name="username" x-model="username"
                                        class="w-full p-0 font-mono text-lg font-bold text-white bg-transparent border-none focus:ring-0"
                                        readonly>
                                    <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </div>
                            </div>

                            <div class="p-4 border bg-white/10 rounded-xl border-white/10 backdrop-blur-sm">
                                <p class="mb-1 text-xs font-bold text-indigo-200 uppercase">Password Default</p>
                                <div class="flex items-center justify-between">
                                    <p class="font-mono text-2xl font-black tracking-widest text-white">123456</p>
                                    <button type="button" @click="copyPassword()"
                                        class="px-2 py-1 text-xs text-white transition rounded bg-white/20 hover:bg-white/30">Copy</button>
                                </div>
                            </div>
                        </div>

                        <div
                            class="relative z-10 p-3 mt-6 text-xs text-indigo-200 border rounded-lg bg-black/20 border-white/5">
                            <p class="mb-1 font-bold">💡 Petunjuk:</p>
                            <ul class="pl-4 space-y-1 list-disc">
                                <li>Username dibuat otomatis dari nama.</li>
                                <li>Password selalu <strong>123456</strong>.</li>
                                <li>Minta user ganti password setelah login.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
