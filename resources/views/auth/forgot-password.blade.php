<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-xl font-bold text-gray-800 mb-2">Lupa Password?</h2>
        <p class="text-sm text-gray-500">
            {{ __('Masukkan email Anda dan kami akan mengirimkan link untuk mereset password Anda.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4 text-center font-medium text-sm text-green-600" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-6">
            <x-input-label for="email" :value="__('Email')" class="mb-2" />
            <x-text-input id="email" class="block w-full p-3" type="email" name="email" :value="old('email')"
                required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-4">
            {{ __('Kirim Link Reset') }}
        </x-primary-button>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-black font-medium transition">
                Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
