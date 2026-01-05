<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name', 'Ram Sawit Jaya') }}</title>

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

        /* Custom Input Autofill Style */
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
    class="relative flex items-center justify-center h-screen overflow-hidden font-sans antialiased text-gray-900 bg-gray-50">

    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div
            class="absolute top-0 rounded-full left-1/4 w-96 h-96 bg-sawit-100 mix-blend-multiply filter blur-3xl opacity-70 animate-blob">
        </div>
        <div
            class="absolute top-0 bg-green-200 rounded-full right-1/4 w-96 h-96 mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute bg-teal-100 rounded-full -bottom-32 left-1/3 w-96 h-96 mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000">
        </div>
        <div class="absolute inset-0 bg-grid-pattern opacity-60"></div>
    </div>

    <div class="relative z-10 w-full max-w-4xl px-4 opacity-0 translate-y-4 animate-[fadeIn_0.8s_ease-out_forwards]">

        <div
            class="flex flex-col overflow-hidden border shadow-2xl bg-white/80 backdrop-blur-xl rounded-3xl md:flex-row border-white/50">

            <div
                class="relative flex flex-col justify-between w-full p-10 overflow-hidden text-white md:w-1/2 bg-gradient-to-br from-sawit to-teal-600 group">
                <div
                    class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9IiNmZmYiLz48L3N2Zz4=')]">
                </div>

                <div>
                    <div
                        class="flex items-center justify-center w-12 h-12 mb-6 border shadow-inner bg-white/20 backdrop-blur-sm rounded-xl border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="text-white w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                    </div>
                    <h2 class="mb-2 text-3xl font-bold tracking-tight">Akses Sistem</h2>
                    <p class="text-sm leading-relaxed text-teal-100">Masuk untuk mengelola transaksi Ram Sawit,
                        keuangan, dan laporan operasional.</p>
                </div>

                <div class="mt-12 md:mt-0">
                    <div class="flex items-center gap-3">
                        <div class="flex -space-x-2 overflow-hidden">
                            <div
                                class="flex items-center justify-center w-8 h-8 text-xs font-bold text-gray-500 bg-gray-200 rounded-full ring-2 ring-teal-600">
                                A</div>
                            <div
                                class="flex items-center justify-center w-8 h-8 text-xs font-bold text-gray-500 bg-gray-300 rounded-full ring-2 ring-teal-600">
                                B</div>
                            <div
                                class="flex items-center justify-center w-8 h-8 text-xs font-bold text-gray-500 bg-gray-400 rounded-full ring-2 ring-teal-600">
                                C</div>
                        </div>
                        <p class="text-xs font-medium text-teal-100">Bergabung dengan tim profesional.</p>
                    </div>
                </div>

                <div
                    class="absolute w-40 h-40 transition duration-1000 rounded-full -bottom-10 -right-10 bg-white/10 blur-2xl group-hover:scale-150">
                </div>
            </div>

            <div class="w-full p-10 bg-white md:w-1/2">

                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Selamat Datang! 👋</h3>
                    <p class="text-sm text-gray-500">Silakan masukkan kredensial Anda.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block mb-1 text-sm font-bold text-gray-700">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" :value="old('email')" required
                                autofocus autocomplete="username"
                                class="w-full py-3 pl-10 pr-4 transition duration-200 border border-gray-200 outline-none rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 bg-gray-50/50 hover:bg-white"
                                placeholder="admin@ramsawit.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="block mb-1 text-sm font-bold text-gray-700">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password"
                                class="w-full py-3 pl-10 pr-4 transition duration-200 border border-gray-200 outline-none rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 bg-gray-50/50 hover:bg-white"
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox"
                                class="border-gray-300 rounded shadow-sm text-sawit focus:ring-sawit" name="remember">
                            <span class="ml-2 text-sm text-gray-600">Ingat Saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm font-semibold underline rounded-md text-sawit hover:text-teal-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sawit"
                                href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                        class="w-full bg-gray-900 text-white font-bold py-3 px-4 rounded-xl hover:bg-sawit transition duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-sawit/40">
                        Log in
                    </button>

                    {{-- Opsional: Jika ingin membuka registrasi publik --}}
                    {{--
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-500">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-bold text-sawit hover:underline">Daftar disini</a>
                        </p>
                    </div>
                    --}}
                </form>
            </div>
        </div>

        <div class="mt-8 text-xs text-center text-gray-500">
            &copy; {{ date('Y') }} Ram Sawit Jaya System. Secure Login.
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
