<x-guest-layout>
    <div class="mb-8 text-center">
        <div class="text-2xl font-black tracking-tighter text-gray-900">VERIFIKASI<span class="text-red-500">.</span>
        </div>
        <p class="text-gray-500 text-sm mt-2">Langkah terakhir untuk mengaktifkan akun</p>
    </div>

    <div class="mb-6 text-sm text-gray-600 text-center leading-relaxed">
        {{ __('Terima kasih telah mendaftar! Sebelum mulai, silakan verifikasi email Anda melalui link yang baru saja kami kirimkan. Jika Anda tidak menerima email tersebut, silakan klik tombol di bawah.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 font-medium text-sm text-green-600 text-center bg-green-50 p-3 rounded-xl">
            {{ __('Link verifikasi baru telah dikirim ke email Anda.') }}
        </div>
    @endif

    <div class="flex flex-col gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                class="w-full justify-center py-4 bg-black text-white rounded-full font-bold hover:bg-gray-800 transition">
                {{ __('Kirim Ulang Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm text-gray-400 hover:text-red-600 font-medium transition">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
