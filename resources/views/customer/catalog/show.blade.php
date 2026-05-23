<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('catalog.index') }}"
                class="text-gray-400 hover:text-black transition bg-white p-2 rounded-full border border-gray-100 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
            </a>
            <h2 class="font-black text-xl sm:text-2xl tracking-tighter text-gray-900">Detail Materi Video</h2>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">

            <div class="aspect-video bg-black relative flex items-center justify-center overflow-hidden w-full">

                @if ($status === 'active')
                    @if ($video->file_path)
                        <video controls controlsList="nodownload"
                            class="w-full h-full object-contain outline-none bg-black"
                            poster="{{ $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : '' }}">
                            <source src="{{ route('video.stream', $video->id) }}" type="video/mp4">
                            Maaf, browser Anda tidak mendukung pemutar video.
                        </video>
                    @else
                        <div class="text-white flex flex-col items-center justify-center p-10 text-center h-full">
                            <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                            </div>
                            <p class="font-bold tracking-widest text-sm uppercase text-gray-400">FILE VIDEO TIDAK
                                DITEMUKAN</p>
                            <p class="text-xs text-gray-500 mt-2 max-w-xs">Admin belum mengunggah file materi untuk
                                video ini.</p>
                        </div>
                    @endif
                @else
                    @if ($video->thumbnail_path)
                        <img src="{{ asset('storage/' . $video->thumbnail_path) }}" alt="{{ $video->title }}"
                            class="w-full h-full object-cover opacity-40 {{ $status === 'expired' ? 'grayscale' : '' }}">
                    @else
                        <div class="text-white font-black opacity-10 text-6xl uppercase p-4 text-center">
                            {{ substr($video->title, 0, 2) }}
                        </div>
                    @endif

                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
                        @if ($status === 'none')
                            <div class="bg-black/50 backdrop-blur-md p-4 rounded-full mb-3 border border-white/10">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <p class="font-bold tracking-widest text-sm uppercase">Video Terkunci</p>
                        @elseif($status === 'pending')
                            <div
                                class="bg-orange-500/50 backdrop-blur-md p-4 rounded-full mb-3 border border-orange-200/20 animate-pulse">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="font-bold tracking-widest text-sm uppercase text-orange-100">Sedang Diproses Admin
                            </p>
                        @elseif($status === 'expired')
                            <div class="bg-red-600/50 backdrop-blur-md p-4 rounded-full mb-3 border border-red-200/20">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="font-bold tracking-widest text-sm uppercase text-red-100">Waktu Akses Habis</p>
                        @elseif($status === 'rejected')
                            <div class="bg-gray-800/80 backdrop-blur-md p-4 rounded-full mb-3 border border-gray-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="font-bold tracking-widest text-sm uppercase text-gray-300">Akses Ditolak</p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="p-6 sm:p-8 flex flex-col lg:flex-row gap-8 lg:gap-12">

                <div class="flex-1">
                    <span
                        class="inline-block text-[10px] sm:text-xs font-black text-blue-600 uppercase tracking-widest bg-blue-50 px-3 py-1.5 rounded-full border border-blue-100">
                        {{ $video->category->name }}
                    </span>
                    <h1 class="font-black text-2xl sm:text-3xl mt-4 mb-4 text-gray-900 leading-tight">
                        {{ $video->title }}</h1>

                    <div class="mt-8">
                        <h3
                            class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            Deskripsi Materi
                        </h3>
                        <div class="prose prose-sm sm:prose-base max-w-none text-gray-600">
                            <p class="leading-relaxed">
                                {{ $video->description ?: 'Tidak ada deskripsi rinci untuk video ini.' }}</p>
                        </div>
                    </div>
                </div>

                <div class="lg:w-80 shrink-0">
                    <div class="bg-gray-50 border border-gray-100 rounded-[2rem] p-6 lg:sticky lg:top-6">

                        @if ($status === 'none')
                            {{-- TAMPILAN BELUM PENGAJUAN --}}
                            <div class="w-12 h-12 bg-black rounded-full flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="font-black text-lg text-gray-900 mb-2">Akses Terbatas</h3>
                            <p class="text-sm text-gray-500 mb-6 leading-relaxed">Anda memerlukan persetujuan dari Admin
                                untuk dapat memutar materi video ini.</p>

                            <form action="{{ route('access.request') }}" method="POST">
                                @csrf
                                <input type="hidden" name="video_id" value="{{ $video->id }}">
                                <button type="submit"
                                    class="w-full py-3.5 bg-black text-white font-black rounded-xl text-sm hover:bg-gray-800 transition shadow-lg shadow-black/20 flex items-center justify-center gap-2">
                                    AJUKAN AKSES
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </button>
                            </form>
                        @elseif($status === 'pending')
                            {{-- TAMPILAN PENDING --}}
                            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="font-black text-lg text-gray-900 mb-2">Sedang Diproses</h3>
                            <p class="text-sm text-gray-500 mb-6 leading-relaxed">Pengajuan akses Anda telah diterima
                                dan sedang menunggu konfirmasi dari Admin.</p>
                            <div
                                class="w-full py-3.5 bg-orange-50 text-orange-600 font-bold rounded-xl text-sm border border-orange-200 text-center flex items-center justify-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                                Menunggu Persetujuan
                            </div>
                        @elseif($status === 'active')
                            {{-- TAMPILAN AKTIF --}}
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="font-black text-lg text-gray-900 mb-2">Akses Terbuka</h3>
                            <p class="text-sm text-gray-500 mb-6 leading-relaxed">Selamat belajar! Akses video ini
                                telah disetujui dan siap ditonton.</p>

                            <div class="bg-white border border-gray-100 rounded-xl p-4">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Berakhir
                                    Pada</p>
                                <p class="font-black text-red-600">
                                    {{ $access->videoAccess->end_time->format('d M Y, H:i') }}</p>
                                <p class="text-xs text-gray-500 mt-1">Sisa waktu: <span
                                        class="font-bold text-gray-700">{{ $access->videoAccess->end_time->diffForHumans() }}</span>
                                </p>
                            </div>
                        @elseif($status === 'expired')
                            {{-- TAMPILAN KADALUARSA --}}
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="font-black text-lg text-gray-900 mb-2">Waktu Habis</h3>
                            <p class="text-sm text-gray-500 mb-6 leading-relaxed">Batas waktu akses Anda untuk materi
                                ini telah berakhir pada <span
                                    class="font-bold text-gray-700">{{ $access->videoAccess->end_time->format('d M Y') }}</span>.
                            </p>

                            <form action="{{ route('access.request') }}" method="POST">
                                @csrf
                                <input type="hidden" name="video_id" value="{{ $video->id }}">
                                <button type="submit"
                                    class="w-full py-3.5 bg-black text-white font-black rounded-xl text-sm hover:bg-gray-800 transition shadow-lg shadow-black/20 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    AJUKAN ULANG AKSES
                                </button>
                            </form>
                        @elseif($status === 'rejected')
                            {{-- TAMPILAN DITOLAK --}}
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                            <h3 class="font-black text-lg text-gray-900 mb-2">Akses Ditolak</h3>
                            <p class="text-sm text-gray-500 mb-6 leading-relaxed">Mohon maaf, permintaan akses Anda
                                sebelumnya ditolak oleh Admin.</p>

                            <form action="{{ route('access.request') }}" method="POST">
                                @csrf
                                <input type="hidden" name="video_id" value="{{ $video->id }}">
                                <button type="submit"
                                    class="w-full py-3.5 bg-white border-2 border-gray-200 text-gray-700 font-black rounded-xl text-sm hover:bg-gray-50 hover:border-gray-300 transition flex items-center justify-center gap-2">
                                    AJUKAN KEMBALI
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
