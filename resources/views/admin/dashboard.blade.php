<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl tracking-tighter text-gray-900">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        {{-- UCAPAN SELAMAT DATANG --}}
        <div class="mb-8 sm:mb-10">
            <h3 class="text-xl sm:text-2xl font-black text-gray-900">Halo, {{ auth()->user()->name }}! 👋</h3>
            <p class="text-sm text-gray-500 font-medium mt-1">Berikut adalah ringkasan sistem manajemen akses video hari
                ini.</p>
        </div>

        {{-- PANEL RINGKASAN (STATS) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 mb-8 sm:mb-10">

            {{-- Stat 1: Menunggu Persetujuan --}}
            <div
                class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-sm flex flex-col group relative overflow-hidden">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full opacity-50 pointer-events-none group-hover:scale-110 transition-transform">
                </div>
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 mb-3 relative z-10">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest relative z-10">
                    Menunggu</p>
                <h4 class="font-black text-2xl sm:text-3xl text-gray-900 leading-none mt-1 relative z-10">
                    {{ $stats['pending'] ?? 0 }}</h4>
            </div>

            {{-- Stat 2: Akses Aktif --}}
            <div
                class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-sm flex flex-col group relative overflow-hidden">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full opacity-50 pointer-events-none group-hover:scale-110 transition-transform">
                </div>
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 mb-3 relative z-10">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest relative z-10">
                    Akses Aktif</p>
                <h4 class="font-black text-2xl sm:text-3xl text-gray-900 leading-none mt-1 relative z-10">
                    {{ $stats['active'] ?? 0 }}</h4>
            </div>

            {{-- Stat 3: Total Video --}}
            <div
                class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-sm flex flex-col group relative overflow-hidden">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full opacity-50 pointer-events-none group-hover:scale-110 transition-transform">
                </div>
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mb-3 relative z-10">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest relative z-10">
                    Total Video</p>
                <h4 class="font-black text-2xl sm:text-3xl text-gray-900 leading-none mt-1 relative z-10">
                    {{ $stats['videos'] ?? 0 }}</h4>
            </div>

            {{-- Stat 4: Total Pengguna --}}
            <div
                class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-sm flex flex-col group relative overflow-hidden">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full opacity-50 pointer-events-none group-hover:scale-110 transition-transform">
                </div>
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mb-3 relative z-10">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest relative z-10">
                    Total Customer</p>
                <h4 class="font-black text-2xl sm:text-3xl text-gray-900 leading-none mt-1 relative z-10">
                    {{ $stats['users'] ?? 0 }}</h4>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">

            {{-- BAGIAN KIRI: PENGAJUAN TERBARU (MENDESAK) --}}
            <div
                class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 sm:p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></div>
                        <h3 class="font-black text-lg text-gray-900">Perlu Diproses</h3>
                    </div>
                    {{-- TAUTAN SINKRON KE HALAMAN REQUEST --}}
                    <a href="{{ route('admin.requests.index', ['tab' => 'pending']) }}"
                        class="text-[10px] sm:text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">
                        Lihat Semua
                    </a>
                </div>

                <div class="flex-1 p-0 sm:p-2">
                    <div class="divide-y divide-gray-50">
                        @forelse($recentPending ?? [] as $req)
                            <div
                                class="p-4 sm:p-5 flex flex-col sm:flex-row gap-4 items-start sm:items-center hover:bg-gray-50/50 transition">
                                {{-- Avatar Initial --}}
                                <div
                                    class="hidden sm:flex shrink-0 w-10 h-10 rounded-full bg-gray-100 text-gray-600 font-black items-center justify-center uppercase text-sm border border-gray-200">
                                    {{ substr($req->user->name ?? 'U', 0, 1) }}
                                </div>

                                <div class="flex-1 w-full">
                                    <div class="flex justify-between items-start mb-1">
                                        <p class="font-bold text-sm text-gray-900">
                                            {{ $req->user->name ?? 'User Tidak Diketahui' }}</p>
                                        <span
                                            class="text-[10px] font-bold text-gray-400 whitespace-nowrap bg-gray-50 px-2 py-0.5 rounded border border-gray-100">
                                            {{ $req->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-600 font-medium line-clamp-1 mb-2">Meminta akses untuk:
                                        <span class="font-bold text-gray-800">{{ $req->video->title }}</span>
                                    </p>

                                    <div class="flex items-center gap-2">
                                        <span
                                            class="text-[9px] font-black uppercase tracking-widest text-orange-600 bg-orange-50 px-2 py-1 rounded">Menunggu</span>
                                    </div>
                                </div>

                                {{-- TAUTAN SINKRON KE HALAMAN PROSES --}}
                                <a href="{{ route('admin.requests.index', ['tab' => 'pending']) }}"
                                    class="w-full sm:w-auto text-center shrink-0 px-4 py-2 bg-black text-white text-xs font-bold rounded-xl hover:bg-gray-800 transition shadow-sm">
                                    PROSES
                                </a>
                            </div>
                        @empty
                            <div class="py-12 flex flex-col items-center justify-center text-center px-4">
                                <div
                                    class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center text-green-400 mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-900 font-black text-sm">Semua Beres!</p>
                                <p class="text-gray-500 text-xs mt-1">Tidak ada pengajuan yang menunggu persetujuan saat
                                    ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN: JALAN PINTAS (AKSI CEPAT) --}}
            <div class="flex flex-col gap-4">
                <h3 class="font-black text-sm text-gray-400 uppercase tracking-widest mb-1 px-2">Aksi Cepat</h3>

                {{-- TAUTAN SINKRON KE UPLOAD VIDEO --}}
                <a href="{{ route('admin.videos.index') }}"
                    class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition group flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900">Upload Video Baru</h4>
                        <p class="text-[10px] sm:text-xs font-bold text-gray-400 mt-0.5">Tambah materi video ke katalog
                        </p>
                    </div>
                </a>

                {{-- TAUTAN SINKRON KE KELOLA PENGAJUAN --}}
                <a href="{{ route('admin.requests.index') }}"
                    class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition group flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900">Kelola Pengajuan</h4>
                        <p class="text-[10px] sm:text-xs font-bold text-gray-400 mt-0.5">Terima atau tolak akses
                            pelanggan</p>
                    </div>
                </a>

                {{-- MENGGANTI KATALOG MENJADI MANAJEMEN CUSTOMER (SINKRON) --}}
                <a href="{{ route('admin.users.index') }}"
                    class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition group flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900">Manajemen Customer</h4>
                        <p class="text-[10px] sm:text-xs font-bold text-gray-400 mt-0.5">Tambah, edit, dan hapus
                            pelanggan</p>
                    </div>
                </a>

            </div>
        </div>

    </div>
</x-app-layout>
