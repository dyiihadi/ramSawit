<section>
    <header>
        <h2 class="text-lg font-bold text-gray-900">
            {{ __('Perbarui Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="current_password" class="block mb-1 text-sm font-bold text-gray-700">Password Saat Ini</label>
            <input id="current_password" name="current_password" type="password"
                class="w-full border-gray-300 shadow-sm rounded-xl focus:border-sawit focus:ring-sawit"
                autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block mb-1 text-sm font-bold text-gray-700">Password Baru</label>
            <input id="password" name="password" type="password"
                class="w-full border-gray-300 shadow-sm rounded-xl focus:border-sawit focus:ring-sawit"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="block mb-1 text-sm font-bold text-gray-700">Konfirmasi
                Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                class="w-full border-gray-300 shadow-sm rounded-xl focus:border-sawit focus:ring-sawit"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="px-4 py-2 text-xs font-bold tracking-widest text-white uppercase transition duration-150 ease-in-out bg-gray-800 border border-transparent rounded-lg hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                {{ __('Simpan') }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="flex items-center gap-1 text-sm font-medium text-green-600"><svg class="w-4 h-4"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg> {{ __('Tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>
