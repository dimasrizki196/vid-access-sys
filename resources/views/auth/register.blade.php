<x-guest-layout>
    <div class="mb-8 text-center">
        <p class="text-gray-500 text-sm mt-2">Buat akun baru untuk mulai mengakses</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-5">
            <label class="block text-sm font-semibold mb-2 text-gray-700">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                class="border-gray-200 focus:border-black focus:ring-black rounded-xl shadow-sm block w-full p-3">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold mb-2 text-gray-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="border-gray-200 focus:border-black focus:ring-black rounded-xl shadow-sm block w-full p-3">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5" x-data="{ show: false }">
            <label class="block text-sm font-semibold mb-2 text-gray-700">Password</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" name="password" required
                    class="border-gray-200 focus:border-black focus:ring-black rounded-xl shadow-sm block w-full p-3 pr-10">
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.96 9.96 0 012.31-3.69m3.69-3.69A10.05 10.05 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.96 9.96 0 01-2.31 3.69m-3.69 3.69L12 15m0 0l-3.69-3.69M12 15l3.69-3.69" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6" x-data="{ show: false }">
            <label class="block text-sm font-semibold mb-2 text-gray-700">Konfirmasi Password</label>
            <div class="relative">
                <input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation"
                    required
                    class="border-gray-200 focus:border-black focus:ring-black rounded-xl shadow-sm block w-full p-3 pr-10">
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.96 9.96 0 012.31-3.69m3.69-3.69A10.05 10.05 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.96 9.96 0 01-2.31 3.69m-3.69 3.69L12 15m0 0l-3.69-3.69M12 15l3.69-3.69" />
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit"
            class="w-full justify-center py-4 mb-4 bg-black text-white rounded-full font-bold hover:bg-gray-800 transition">
            {{ __('Daftar Sekarang') }}
        </button>

        <div class="text-center text-sm text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-red-600 font-bold hover:underline">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
