<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - {{ config('app.name', 'Ram Sawit Jaya') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .bg-grid-pattern {
            background-size: 40px 40px;
            background-image: linear-gradient(to right, rgba(20, 167, 160, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(20, 167, 160, 0.05) 1px, transparent 1px);
        }

        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        /* Autofill Style Override */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px white inset !important;
            -webkit-text-fill-color: #333 !important;
        }
    </style>
</head>

<body
    class="relative flex items-center justify-center min-h-screen overflow-hidden font-sans antialiased text-gray-900 bg-gray-50">

    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div
            class="absolute bottom-0 rounded-full left-1/4 w-96 h-96 bg-sawit-100 mix-blend-multiply filter blur-3xl opacity-70 animate-blob">
        </div>
        <div
            class="absolute top-0 bg-green-200 rounded-full right-1/4 w-96 h-96 mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute bg-teal-100 rounded-full top-1/3 left-1/3 w-96 h-96 mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000">
        </div>
        <div class="absolute inset-0 bg-grid-pattern opacity-60"></div>
    </div>

    <div
        class="relative z-10 w-full max-w-5xl px-4 py-6 opacity-0 translate-y-4 animate-[fadeIn_0.8s_ease-out_forwards]">

        <div
            class="flex flex-col overflow-hidden border shadow-2xl bg-white/80 backdrop-blur-xl rounded-3xl md:flex-row border-white/50">

            <div
                class="relative flex flex-col justify-between w-full p-10 overflow-hidden text-white md:w-5/12 bg-gradient-to-br from-gray-900 to-sawit-900 group">
                <div
                    class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
                </div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-sawit rounded-full filter blur-[80px] opacity-40"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-6">
                        <div
                            class="flex items-center justify-center w-10 h-10 font-bold text-white rounded-lg shadow-lg bg-sawit shadow-sawit/50">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight">Buat Akun Baru</span>
                    </div>

                    <h2 class="mb-4 text-3xl font-extrabold leading-tight">
                        Tingkatkan Efisiensi <br> <span class="text-sawit">Ram Sawit Anda.</span>
                    </h2>
                    <p class="text-sm leading-relaxed text-gray-300">
                        Bergabunglah sekarang dan nikmati kemudahan manajemen stok, keuangan, dan laporan otomatis.
                    </p>
                </div>

                <div class="relative z-10 mt-8 space-y-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center justify-center w-6 h-6 border rounded-full bg-sawit/20 text-sawit border-sawit/50">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-200">Kalkulasi Otomatis & Akurat</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center justify-center w-6 h-6 border rounded-full bg-sawit/20 text-sawit border-sawit/50">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-200">Laporan Laba Rugi Real-time</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center justify-center w-6 h-6 border rounded-full bg-sawit/20 text-sawit border-sawit/50">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-200">Cetak Nota & Slip Gaji</span>
                    </div>
                </div>

                <div class="relative z-10 pt-6 mt-8 border-t border-white/10">
                    <p class="text-xs text-gray-400">© Ram Sawit Jaya System</p>
                </div>
            </div>

            <div class="flex flex-col justify-center w-full p-8 bg-white md:w-7/12 md:p-10">

                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Registrasi</h3>
                    <p class="text-sm text-gray-500">Lengkapi data di bawah untuk memulai.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block mb-1 text-xs font-bold text-gray-700 uppercase">Nama
                            Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input id="name" type="text" name="name" :value="old('name')" required
                                autofocus autocomplete="name"
                                class="w-full py-3 pl-10 pr-4 transition duration-200 border border-gray-200 outline-none rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 bg-gray-50/50 hover:bg-white"
                                placeholder="Nama Pemilik / Admin">
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <label for="email" class="block mb-1 text-xs font-bold text-gray-700 uppercase">Alamat
                            Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" :value="old('email')" required
                                autocomplete="username"
                                class="w-full py-3 pl-10 pr-4 transition duration-200 border border-gray-200 outline-none rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 bg-gray-50/50 hover:bg-white"
                                placeholder="admin@ramsawit.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="password"
                                class="block mb-1 text-xs font-bold text-gray-700 uppercase">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input id="password" type="password" name="password" required
                                    autocomplete="new-password"
                                    class="w-full py-3 pl-10 pr-4 transition duration-200 border border-gray-200 outline-none rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 bg-gray-50/50 hover:bg-white"
                                    placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
                        </div>

                        <div>
                            <label for="password_confirmation"
                                class="block mb-1 text-xs font-bold text-gray-700 uppercase">Ulangi Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                    required autocomplete="new-password"
                                    class="w-full py-3 pl-10 pr-4 transition duration-200 border border-gray-200 outline-none rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 bg-gray-50/50 hover:bg-white"
                                    placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full bg-sawit text-white font-bold py-3 px-4 rounded-xl hover:bg-teal-700 transition duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-sawit/40 flex justify-center items-center gap-2">
                            <span>Daftar Sekarang</span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </div>

                    <div class="pt-4 mt-6 text-center border-t border-gray-100">
                        <p class="text-sm text-gray-500">
                            Sudah memiliki akun?
                            <a href="{{ route('login') }}" class="font-bold text-sawit hover:underline">Login
                                disini</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</body>

</html>
