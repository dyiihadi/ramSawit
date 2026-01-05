<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - {{ config('app.name', 'Ram Sawit Jaya') }}</title>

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
                class="relative flex flex-col justify-between w-full p-10 overflow-hidden text-white md:w-1/2 bg-gradient-to-br from-gray-800 to-gray-900 group">
                <div
                    class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]">
                </div>

                <div class="relative z-10">
                    <div
                        class="flex items-center justify-center mb-6 border shadow-inner w-14 h-14 bg-white/10 backdrop-blur-md rounded-2xl border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-8 h-8 text-sawit-100">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                    </div>

                    <h2 class="mb-3 text-3xl font-bold">Pemulihan Akun</h2>
                    <p class="text-sm leading-relaxed text-gray-400">
                        Keamanan data Ram Sawit Anda adalah prioritas kami. Ikuti langkah mudah untuk mengatur ulang
                        kata sandi.
                    </p>
                </div>

                <div class="relative z-10 mt-10">
                    <div class="flex items-center gap-4">
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-3 h-3 bg-sawit rounded-full shadow-[0_0_10px_rgba(20,167,160,0.8)]"></div>
                            <div class="h-8 w-0.5 bg-gray-700"></div>
                            <div class="w-3 h-3 bg-gray-600 rounded-full"></div>
                        </div>
                        <div class="flex flex-col justify-between text-xs font-medium h-14">
                            <span class="text-sawit">Verifikasi Email</span>
                            <span class="text-gray-500">Buat Password Baru</span>
                        </div>
                    </div>
                </div>

                <div
                    class="absolute bottom-0 left-0 w-64 h-64 bg-sawit rounded-full mix-blend-overlay filter blur-[100px] opacity-20">
                </div>
            </div>

            <div class="flex flex-col justify-center w-full p-10 bg-white md:w-1/2">

                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Lupa Password?</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-500">
                        Jangan khawatir. Cukup beritahu kami alamat email Anda dan kami akan mengirimkan tautan reset
                        password.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block mb-1 text-xs font-bold text-gray-700 uppercase">Email
                            Terdaftar</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" :value="old('email')" required
                                autofocus
                                class="w-full py-3 pl-10 pr-4 transition duration-200 border border-gray-200 outline-none rounded-xl focus:border-sawit focus:ring focus:ring-sawit/20 bg-gray-50/50 hover:bg-white"
                                placeholder="admin@ramsawit.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <button type="submit"
                        class="w-full bg-gray-900 text-white font-bold py-3 px-4 rounded-xl hover:bg-sawit transition duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-sawit/40 flex justify-center items-center gap-2">
                        <span>Kirim Link Reset</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </button>

                    <div class="pt-6 text-center border-t border-gray-100">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 text-sm font-bold text-gray-500 transition hover:text-sawit">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                            </svg>
                            Kembali ke Login
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-8 text-xs text-center text-gray-500">
            &copy; {{ date('Y') }} Ram Sawit Jaya System. Password Recovery.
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
