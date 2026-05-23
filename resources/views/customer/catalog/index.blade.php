<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl tracking-tighter text-gray-900">Katalog Video</h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <form method="GET" action="{{ route('catalog.index') }}" class="mb-8">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari video..."
                class="w-full rounded-2xl border-gray-200">
        </form>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($videos as $video)
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col group">
                    <div class="aspect-video bg-gray-100 flex items-center justify-center overflow-hidden relative">

                        @if ($video->thumbnail_path)
                            <img src="{{ asset('storage/' . $video->thumbnail_path) }}" alt="{{ $video->title }}"
                                class="w-full h-full object-cover sm:group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div
                                class="text-gray-400 font-black text-3xl sm:text-4xl uppercase p-4 text-center transition-opacity sm:group-hover:opacity-30">
                                {{ substr($video->title, 0, 2) }}
                            </div>
                        @endif

                        <a href="{{ route('catalog.show', $video->id) }}"
                            class="hidden sm:flex absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity items-center justify-center backdrop-blur-sm z-10">
                            <div
                                class="bg-white/20 backdrop-blur-sm p-3 rounded-full border border-white/20 shadow-lg scale-90 group-hover:scale-100 transition-transform duration-300">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                        </a>

                        <a href="{{ route('catalog.show', $video->id) }}" class="sm:hidden absolute inset-0 z-10"></a>

                        <div
                            class="sm:hidden absolute bottom-2 right-2 bg-black/70 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1.5 rounded-lg flex items-center gap-1.5 pointer-events-none z-20">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="p-3 sm:p-5 flex-1 flex flex-col">
                        <span
                            class="text-[9px] sm:text-[10px] font-bold text-blue-500 uppercase">{{ $video->category->name }}</span>

                        <h3 class="font-black text-sm sm:text-lg mt-1 mb-1 sm:mb-2 line-clamp-2 leading-tight">
                            {{ $video->title }}</h3>

                        <p class="text-sm text-gray-500 line-clamp-2">
                            {{ $video->description ?: 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="p-3 sm:p-5 border-t border-gray-50 mt-auto">
                        <form action="{{ route('access.request') }}" method="POST">
                            @csrf
                            <input type="hidden" name="video_id" value="{{ $video->id }}">
                            <button type="submit"
                                class="w-full py-1.5 sm:py-2 bg-black text-white font-bold rounded-xl text-xs sm:text-sm hover:bg-gray-800 transition">
                                AJUKAN AKSES
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-400 font-bold py-10">Belum ada video tersedia.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $videos->links() }}
        </div>
    </div>
</x-app-layout>
