<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl tracking-tighter text-gray-900">
            {{ __('Akses Video Saya') }}
        </h2>
    </x-slot>

    <div x-data="{ tab: 'tersedia' }" class="py-6 sm:py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        {{-- PANEL RINGKASAN (STATS) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 mb-8 sm:mb-12">
            <div @click="tab = 'tersedia'"
                :class="tab === 'tersedia' ? 'ring-2 ring-black shadow-md' : 'border border-gray-100 shadow-sm'"
                class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 cursor-pointer hover:shadow-md transition-all duration-300 group">
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-green-50 flex items-center justify-center text-green-500 mb-2 sm:mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest">Video Aktif</p>
                <h4 class="font-black text-xl sm:text-2xl text-gray-900 leading-none mt-1">{{ $stats['active'] ?? 0 }}
                </h4>
            </div>

            <div @click="tab = 'menunggu'"
                :class="tab === 'menunggu' ? 'ring-2 ring-black shadow-md' : 'border border-gray-100 shadow-sm'"
                class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 cursor-pointer hover:shadow-md transition-all duration-300 group">
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 mb-2 sm:mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest">Diproses</p>
                <h4 class="font-black text-xl sm:text-2xl text-gray-900 leading-none mt-1">{{ $stats['pending'] ?? 0 }}
                </h4>
            </div>

            <div @click="tab = 'kadaluarsa'"
                :class="tab === 'kadaluarsa' ? 'ring-2 ring-black shadow-md' : 'border border-gray-100 shadow-sm'"
                class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 cursor-pointer hover:shadow-md transition-all duration-300 group">
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-red-50 flex items-center justify-center text-red-500 mb-2 sm:mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest">Waktu Habis</p>
                <h4 class="font-black text-xl sm:text-2xl text-gray-900 leading-none mt-1">{{ $stats['expired'] ?? 0 }}
                </h4>
            </div>

            <a href="{{ route('catalog.index') }}"
                class="bg-black rounded-2xl sm:rounded-3xl p-4 sm:p-5 shadow-lg shadow-black/20 flex flex-col justify-center items-center text-center hover:bg-gray-800 transition-all duration-300 group hover:-translate-y-1">
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/10 flex items-center justify-center mb-2 sm:mb-3">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <span class="text-white font-black text-[10px] sm:text-xs tracking-widest uppercase">Cari Video</span>
            </a>
        </div>

        {{-- NAVIGASI TAB --}}
        <div class="relative mb-6 sm:mb-8">
            <div
                class="flex space-x-2 sm:space-x-3 overflow-x-auto pb-3 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                <button @click="tab = 'tersedia'"
                    :class="tab === 'tersedia' ? 'bg-black text-white shadow-md' :
                        'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50'"
                    class="px-5 sm:px-6 py-2.5 sm:py-3 rounded-full font-bold text-xs sm:text-sm transition-all whitespace-nowrap flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-500" x-show="tab !== 'tersedia'"></span> Tersedia
                    Ditonton
                </button>
                <button @click="tab = 'menunggu'"
                    :class="tab === 'menunggu' ? 'bg-orange-500 text-white shadow-md shadow-orange-500/20' :
                        'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50'"
                    class="px-5 sm:px-6 py-2.5 sm:py-3 rounded-full font-bold text-xs sm:text-sm transition-all whitespace-nowrap">
                    Sedang Diproses
                </button>
                <button @click="tab = 'kadaluarsa'"
                    :class="tab === 'kadaluarsa' ? 'bg-red-500 text-white shadow-md shadow-red-500/20' :
                        'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50'"
                    class="px-5 sm:px-6 py-2.5 sm:py-3 rounded-full font-bold text-xs sm:text-sm transition-all whitespace-nowrap">
                    Waktu Habis
                </button>

                {{-- TAB DITOLAK (Dengan Indikator Notifikasi) --}}
                <button @click="tab = 'ditolak'"
                    :class="tab === 'ditolak' ? 'bg-gray-800 text-white shadow-md' :
                        'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50'"
                    class="px-5 sm:px-6 py-2.5 sm:py-3 rounded-full font-bold text-xs sm:text-sm transition-all whitespace-nowrap flex items-center gap-2 relative">
                    Ditolak
                    @if (count($rejectedVideos ?? []) > 0)
                        <span class="flex h-2.5 w-2.5 relative">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                        </span>
                    @endif
                </button>
            </div>
            <div
                class="absolute right-0 top-0 bottom-3 w-12 bg-gradient-to-l from-gray-50 to-transparent pointer-events-none md:hidden">
            </div>
        </div>

        {{-- AREA KONTEN --}}
        <div class="min-h-[400px]">

            {{-- TAB 1: TERSEDIA (AKTIF) --}}
            <div x-show="tab === 'tersedia'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-cloak class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @forelse($activeVideos ?? [] as $request)
                    <div
                        class="bg-white rounded-2xl sm:rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col group transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="aspect-video bg-gray-900 relative overflow-hidden">
                            <img src="{{ asset('storage/' . $request->video->thumbnail_path) }}"
                                class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-500">

                            <a href="{{ route('catalog.show', $request->video->id) }}"
                                class="absolute inset-0 flex items-center justify-center bg-black/10 group-hover:bg-black/40 transition-colors duration-300">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg scale-90 group-hover:scale-100 transition-transform duration-300">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black ml-1" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                </div>
                            </a>

                            <div
                                class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-white/90 backdrop-blur text-black text-[8px] sm:text-[10px] font-black px-2 sm:px-2.5 py-1 rounded-md tracking-wider shadow-sm flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                AKTIF
                            </div>
                        </div>
                        <div class="p-3 sm:p-5 flex-1 flex flex-col">
                            <span
                                class="text-[8px] sm:text-[10px] font-bold text-blue-500 uppercase tracking-widest line-clamp-1">{{ $request->video->category->name }}</span>
                            <h3
                                class="font-black text-xs sm:text-base mt-1 mb-2 line-clamp-2 leading-tight text-gray-900 group-hover:text-blue-600 transition-colors">
                                {{ $request->video->title }}</h3>
                            <a href="{{ route('catalog.show', $request->video->id) }}"
                                class="mt-auto pt-2 text-[10px] sm:text-xs font-bold text-gray-400 hover:text-black transition flex items-center gap-1">
                                Tonton Sekarang <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full py-16 sm:py-24 flex flex-col items-center justify-center bg-white rounded-3xl border border-dashed border-gray-200 text-center px-4">
                        <div
                            class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <p class="text-gray-900 font-black text-lg mb-1">Belum Ada Video Aktif</p>
                        <p class="text-gray-500 text-sm max-w-sm">Video yang sudah disetujui oleh Admin akan muncul di
                            sini.</p>
                    </div>
                @endforelse
            </div>

            {{-- TAB 2: MENUNGGU --}}
            <div x-show="tab === 'menunggu'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-cloak class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @forelse($pendingVideos ?? [] as $request)
                    <div
                        class="bg-white rounded-2xl sm:rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col relative">
                        <div class="absolute inset-0 bg-white/40 z-10 pointer-events-none"></div>
                        <div class="aspect-video bg-gray-100 relative">
                            <img src="{{ asset('storage/' . $request->video->thumbnail_path) }}"
                                class="w-full h-full object-cover opacity-30 blur-sm">
                            <div class="absolute inset-0 flex flex-col items-center justify-center z-20">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-orange-400 mb-2" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span
                                    class="bg-orange-100 text-orange-600 text-[9px] sm:text-[10px] font-black px-2 py-1 rounded-full uppercase">Meminta
                                    Akses</span>
                            </div>
                        </div>
                        <div class="p-3 sm:p-5 flex-1 opacity-70">
                            <h3 class="font-black text-xs sm:text-sm line-clamp-2 leading-tight text-gray-500">
                                {{ $request->video->title }}</h3>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <p class="text-gray-400 font-bold">Tidak ada pengajuan yang sedang diproses.</p>
                    </div>
                @endforelse
            </div>

            {{-- TAB 3: KADALUARSA --}}
            <div x-show="tab === 'kadaluarsa'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-cloak class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @forelse($expiredVideos ?? [] as $request)
                    <div
                        class="bg-white rounded-2xl sm:rounded-3xl border border-gray-200 overflow-hidden flex flex-col group relative">
                        <div class="aspect-video bg-gray-900 relative">
                            <img src="{{ asset('storage/' . $request->video->thumbnail_path) }}"
                                class="w-full h-full object-cover opacity-40 grayscale group-hover:grayscale-0 transition-all duration-500">
                            <div
                                class="absolute top-2 sm:top-3 left-2 sm:left-3 bg-red-600 text-white text-[8px] sm:text-[10px] font-black px-2 py-1 rounded-md">
                                WAKTU HABIS
                            </div>
                        </div>
                        <div class="p-3 sm:p-5 flex-1 flex flex-col bg-gray-50/50">
                            <h3
                                class="font-black text-xs sm:text-sm line-clamp-2 leading-tight text-gray-600 group-hover:text-gray-900">
                                {{ $request->video->title }}</h3>

                            <form action="{{ route('access.request') }}" method="POST"
                                class="mt-auto pt-3 sm:pt-4">
                                @csrf
                                <input type="hidden" name="video_id" value="{{ $request->video->id }}">
                                <button type="submit"
                                    class="w-full py-2 bg-black text-white font-bold rounded-xl text-[10px] sm:text-xs hover:bg-gray-800 hover:shadow-lg transition flex items-center justify-center gap-1.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    Ajukan Ulang
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <p class="text-gray-400 font-bold">Belum ada video yang kadaluarsa.</p>
                    </div>
                @endforelse
            </div>

            {{-- TAB 4: DITOLAK --}}
            <div x-show="tab === 'ditolak'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-cloak class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @forelse($rejectedVideos ?? [] as $request)
                    <div
                        class="bg-red-50/30 rounded-2xl sm:rounded-3xl border border-red-100 overflow-hidden flex flex-col">
                        <div class="p-4 flex-1 flex flex-col">
                            <span
                                class="text-[9px] sm:text-[10px] font-black text-red-500 uppercase tracking-widest flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Ditolak Admin
                            </span>
                            <h3 class="font-bold text-xs sm:text-sm mt-2 line-clamp-2 text-gray-800">
                                {{ $request->video->title }}</h3>
                            @if ($request->rejection_reason)
                                <p class="text-[10px] text-red-600 mt-2 bg-red-50 p-2 rounded">
                                    Alasan: {{ $request->rejection_reason }}
                                </p>
                            @endif

                            <form action="{{ route('access.request') }}" method="POST" class="mt-auto pt-4">
                                @csrf
                                <input type="hidden" name="video_id" value="{{ $request->video->id }}">
                                <button type="submit"
                                    class="w-full py-2 bg-white border border-red-200 text-red-600 font-bold rounded-xl text-[10px] sm:text-xs hover:bg-red-50 transition">
                                    Ajukan Kembali
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <p class="text-gray-400 font-bold">Tidak ada pengajuan yang ditolak.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
