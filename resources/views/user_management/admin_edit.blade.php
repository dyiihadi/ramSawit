<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-yellow-600 bg-yellow-100 shadow-sm rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </div>
                    Edit User: {{ $user->name }}
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Perbarui data dan hak akses pengguna.</p>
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

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto">

            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm sm:rounded-2xl"
                x-data="{ role: '{{ $user->role_id }}' }">

                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-yellow-50/50">
                    <h3 class="flex items-center gap-2 font-bold text-yellow-800">
                        <span
                            class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-yellow-500 rounded-full">1</span>
                        Form Edit Data
                    </h3>
                    <span class="font-mono text-xs tracking-wider text-gray-400 uppercase">User ID:
                        #{{ $user->id }}</span>
                </div>

                <div class="p-6 md:p-8">
                    <form action="{{ route('super.users.update', $user->id) }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <div>
                            <h4
                                class="pb-2 mb-4 text-sm font-bold tracking-wider text-gray-500 uppercase border-b border-gray-100">
                                1. Peran & Akses</h4>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Role /
                                        Peran</label>
                                    <div class="relative">
                                        <select name="role_id" x-model="role"
                                            class="block w-full py-3 pl-10 pr-4 transition bg-white border-gray-300 shadow-sm appearance-none rounded-xl focus:ring-yellow-500 focus:border-yellow-500">
                                            <option value="1">Administrasi (Kasir/Ops)</option>
                                            <option value="2">Administrator (IT)</option>
                                            <option value="3">Owner (Pemilik)</option>
                                            <option value="4">Pemasok (Petani)</option>
                                            <option value="5">Karyawan (Sopir/Staf)</option>
                                        </select>
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <div x-show="role == '5'" x-transition class="md:col-span-1">
                                    <label class="block mb-2 text-xs font-bold text-blue-600 uppercase">Posisi Spesifik
                                        <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <select name="position"
                                            class="block w-full py-3 pl-10 pr-4 text-blue-900 transition border-blue-200 shadow-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-blue-50"
                                            :required="role == '5'">
                                            <option value="">-- Pilih Posisi --</option>
                                            <option value="sopir" {{ $user->position == 'sopir' ? 'selected' : '' }}>
                                                Sopir / Driver</option>
                                            <option value="pemuat" {{ $user->position == 'pemuat' ? 'selected' : '' }}>
                                                Pemuat Sawit</option>
                                            <option value="penimbang"
                                                {{ $user->position == 'penimbang' ? 'selected' : '' }}>Penimbang
                                            </option>
                                            <option value="staff_lain"
                                                {{ $user->position == 'staff_lain' ? 'selected' : '' }}>Staff Lainnya
                                            </option>
                                        </select>
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4
                                class="pb-2 mb-4 text-sm font-bold tracking-wider text-gray-500 uppercase border-b border-gray-100">
                                2. Identitas Akun</h4>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Nama
                                        Lengkap</label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                        </div>
                                        <input type="text" name="name" value="{{ $user->name }}"
                                            class="block w-full pl-10 border-gray-300 shadow-sm rounded-xl focus:ring-yellow-500 focus:border-yellow-500"
                                            required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Username
                                        Login</label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <span class="font-bold text-gray-500">@</span>
                                        </div>
                                        <input type="text" value="{{ $user->username }}"
                                            class="block w-full pl-8 font-mono text-gray-500 border-gray-200 shadow-inner cursor-not-allowed rounded-xl bg-gray-50"
                                            readonly title="Username tidak bisa diubah">
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1">Username bersifat permanen.</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Email</label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                                </path>
                                            </svg>
                                        </div>
                                        <input type="email" name="email" value="{{ $user->email }}"
                                            class="block w-full pl-10 border-gray-300 shadow-sm rounded-xl focus:ring-yellow-500 focus:border-yellow-500"
                                            required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4
                                class="pb-2 mb-4 text-sm font-bold tracking-wider text-gray-500 uppercase border-b border-gray-100">
                                3. Data Pembayaran & Kontak</h4>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-xs font-bold text-green-600 uppercase">Nomor
                                        WhatsApp</label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-green-500" fill="currentColor"
                                                viewBox="0 0 24 24">
                                                <path
                                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                            </svg>
                                        </div>
                                        <input type="text" name="phone" value="{{ $user->phone }}"
                                            class="block w-full pl-10 border-gray-300 shadow-sm rounded-xl focus:ring-green-500 focus:border-green-500"
                                            required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Nama
                                        Bank</label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                                </path>
                                            </svg>
                                        </div>
                                        <input type="text" name="bank_name" value="{{ $user->bank_name }}"
                                            class="block w-full pl-10 border-gray-300 shadow-sm rounded-xl focus:ring-yellow-500 focus:border-yellow-500">
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase">Nomor
                                        Rekening</label>
                                    <input type="text" name="bank_account_number"
                                        value="{{ $user->bank_account_number }}"
                                        class="block w-full font-mono border-gray-300 shadow-sm rounded-xl focus:ring-yellow-500 focus:border-yellow-500">
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 border-dashed"></div>

                        <div class="p-5 border border-red-100 shadow-sm bg-red-50 rounded-xl">
                            <div class="flex items-center gap-2 mb-3 text-red-800">
                                <div class="p-1.5 bg-red-200 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 19l-1 1-1 1-2-2-1.15-1.15a5.982 5.982 0 01-5.74-5.74m3.646-3.646l.708.709a2 2 0 010 2.83M15 7a2 2 0 00-2-2 2 2 0 00-2 2m0 0a2 2 0 012 2m4 0a2 2 0 00-2 2 2 2 0 002 2m0 0a2 2 0 012 2">
                                        </path>
                                    </svg>
                                </div>
                                <h4 class="text-sm font-bold uppercase">Reset Password User</h4>
                            </div>

                            <p class="p-2 mb-4 text-xs text-red-600 border border-red-100 rounded-lg bg-white/50">
                                Isi kolom ini <strong>HANYA JIKA</strong> ingin mengganti password user. Jika tidak,
                                biarkan kosong.
                            </p>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="password" name="new_password"
                                    class="block w-full pl-10 text-red-800 placeholder-red-300 bg-white border-red-200 shadow-sm rounded-xl focus:border-red-500 focus:ring-red-500"
                                    placeholder="Password Baru (Minimal 6 karakter)">
                            </div>
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="submit"
                                class="flex-1 py-4 bg-yellow-500 hover:bg-yellow-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition transform hover:scale-[1.01] flex justify-center items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                                    </path>
                                </svg>
                                SIMPAN PERUBAHAN
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
