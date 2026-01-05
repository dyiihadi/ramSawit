<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <div
                        class="flex items-center justify-center w-10 h-10 text-teal-600 bg-teal-100 shadow-sm rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </div>
                    Pengaturan Profil
                </h2>
                <p class="mt-1 ml-12 text-sm text-gray-500">Kelola informasi pribadi, keamanan, dan preferensi akun.</p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <div class="lg:col-span-1">
                    <div
                        class="sticky overflow-hidden bg-white border border-gray-200 shadow-lg rounded-2xl top-6">
                        <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-br from-sawit to-teal-600"></div>

                        <div class="relative px-6 pb-6 mt-16 text-center">
                            <div class="w-28 h-28 mx-auto bg-white p-1.5 rounded-full shadow-xl">
                                <div
                                    class="flex items-center justify-center w-full h-full text-4xl font-bold text-white uppercase bg-gray-800 rounded-full">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-gray-900">{{ $user->name }}</h3>
                            <p class="font-mono text-sm text-gray-500">@ {{ $user->username }}</p>

                            <div class="flex justify-center gap-2 mt-3">
                                <span
                                    class="px-3 py-1 text-xs font-bold text-teal-700 border border-teal-100 rounded-full bg-teal-50">
                                    @if ($user->role_id == 1)
                                        Administrasi
                                    @elseif($user->role_id == 2)
                                        IT Administrator
                                    @elseif($user->role_id == 3)
                                        Owner
                                    @elseif($user->role_id == 4)
                                        Petani
                                    @else
                                        Karyawan ({{ ucfirst($user->position) }})
                                    @endif
                                </span>
                                <span
                                    class="flex items-center gap-1 px-3 py-1 text-xs font-bold text-green-700 border border-green-100 rounded-full bg-green-50">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Aktif
                                </span>
                            </div>

                            <div class="pt-6 mt-6 text-left border-t border-gray-100">
                                <h4 class="mb-3 text-xs font-bold text-gray-400 uppercase">Informasi Rekening (Gaji)
                                </h4>
                                <div class="flex items-center gap-3 p-3 border border-gray-200 bg-gray-50 rounded-xl">
                                    <div class="p-2 text-blue-600 bg-white rounded-lg shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-500 uppercase">
                                            {{ $user->bank_name ?? 'BELUM DISET' }}</p>
                                        <p class="font-mono text-sm font-bold tracking-wider text-gray-800">
                                            {{ $user->bank_account_number ?? '---' }}</p>
                                    </div>
                                </div>
                                <p class="text-[10px] text-gray-400 mt-2 italic">* Hubungi Admin untuk ubah data bank.
                                </p>
                            </div>

                            <div class="pt-4 mt-4 text-left border-t border-gray-100">
                                <p class="text-xs text-gray-400">Bergabung sejak:</p>
                                <p class="text-sm font-bold text-gray-700">{{ $user->created_at->format('d F Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-2">

                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-800">Informasi Pribadi</h3>
                            <p class="text-xs text-gray-500">Perbarui informasi kontak dan alamat Anda.</p>
                        </div>
                        <div class="p-6">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-800">Keamanan Akun</h3>
                            <p class="text-xs text-gray-500">Pastikan menggunakan password yang kuat.</p>
                        </div>
                        <div class="p-6">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <div class="overflow-hidden border border-red-100 shadow-sm bg-red-50 rounded-2xl">
                        <div class="flex items-center gap-2 px-6 py-4 border-b border-red-200 bg-red-100/50">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                            <div>
                                <h3 class="font-bold text-red-800">Zona Bahaya</h3>
                                <p class="text-xs text-red-600">Hapus akun secara permanen.</p>
                            </div>
                        </div>
                        <div class="p-6">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
