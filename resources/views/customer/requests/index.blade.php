<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl tracking-tighter text-gray-900">Riwayat Pengajuan</h2>
    </x-slot>

    @php
        $firstId = $requests->first() ? $requests->first()->id : 'null';
    @endphp

    {{-- Tambahkan isMobileOpen untuk mengatur tampilan di HP --}}
    <div x-data="{ activeId: {{ $firstId }}, isMobileOpen: false }" class="py-6 sm:py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        @if ($requests->isEmpty())
            {{-- TAMPILAN KOSONG --}}
            <div
                class="py-20 flex flex-col items-center justify-center bg-white rounded-3xl border border-dashed border-gray-200 text-center px-4 shadow-sm">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-5">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <p class="text-gray-900 font-black text-xl mb-2">Belum Ada Riwayat</p>
                <p class="text-gray-500 text-sm max-w-md mx-auto mb-6">Anda belum memiliki riwayat pengajuan akses
                    video.</p>
                <a href="{{ route('catalog.index') }}"
                    class="px-6 py-3 bg-black text-white font-black text-sm rounded-xl hover:bg-gray-800 transition">
                    Jelajahi Video
                </a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-6 relative">

                {{-- SISI KIRI: DAFTAR LIST (Sembunyi di HP kalau isMobileOpen = true) --}}
                <div class="lg:w-1/3 flex-col gap-3" :class="isMobileOpen ? 'hidden lg:flex' : 'flex'">

                    <div
                        class="bg-gray-50/50 p-4 border border-gray-100 rounded-2xl mb-2 flex justify-between items-center shadow-sm">
                        <h3 class="font-black text-gray-800">Daftar Pengajuan</h3>
                        <span
                            class="text-[10px] font-bold bg-white px-2 py-1 border border-gray-200 rounded-md text-gray-500">
                            {{ $requests->total() }} Data
                        </span>
                    </div>

                    {{-- Scrollable List --}}
                    <div
                        class="flex flex-col gap-3 overflow-y-auto max-h-[75vh] lg:max-h-[70vh] pr-1 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:bg-gray-200 [&::-webkit-scrollbar-thumb]:rounded-full">
                        @foreach ($requests as $req)
                            {{-- Saat klik, aktifkan mobile view dan reset scroll layar ke atas --}}
                            <div @click="activeId = {{ $req->id }}; isMobileOpen = true; window.scrollTo({top: 0, behavior: 'smooth'})"
                                :class="activeId === {{ $req->id }} ?
                                    'bg-black text-white shadow-lg lg:scale-[1.02] border-transparent' :
                                    'bg-white hover:bg-gray-50 hover:border-gray-300 border-gray-100 text-gray-900'"
                                class="cursor-pointer border p-4 rounded-2xl transition-all duration-300 group flex flex-col">

                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-[9px] font-black uppercase tracking-widest"
                                        :class="activeId === {{ $req->id }} ? 'text-gray-400' : 'text-blue-500'">
                                        {{ $req->video->category->name ?? 'Kategori' }}
                                    </span>

                                    {{-- Badge Status Terakhir --}}
                                    @if ($req->status === 'pending')
                                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500 shadow-sm"
                                            title="Menunggu"></span>
                                    @elseif($req->status === 'approved')
                                        <span class="w-2.5 h-2.5 rounded-full bg-green-500 shadow-sm"
                                            title="Disetujui"></span>
                                    @elseif($req->status === 'rejected')
                                        <span class="w-2.5 h-2.5 rounded-full bg-red-500 shadow-sm"
                                            title="Ditolak"></span>
                                    @elseif($req->status === 'expired')
                                        <span class="w-2.5 h-2.5 rounded-full bg-gray-400 shadow-sm"
                                            title="Kadaluarsa"></span>
                                    @endif
                                </div>

                                <h4 class="font-bold text-sm leading-snug line-clamp-2"
                                    :class="activeId === {{ $req->id }} ? 'text-white' : 'text-gray-800'">
                                    {{ $req->video->title }}
                                </h4>

                                <span class="text-[10px] font-medium mt-3"
                                    :class="activeId === {{ $req->id }} ? 'text-gray-400' : 'text-gray-400'">
                                    {{ $req->updated_at->diffForHumans() }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination (Hanya di bawah list) --}}
                    @if ($requests->hasPages())
                        <div class="mt-4 border-t border-gray-100 pt-4">
                            {{ $requests->links() }}
                        </div>
                    @endif
                </div>


                {{-- SISI KANAN: TIMELINE DINAMIS (Sembunyi di HP kalau isMobileOpen = false) --}}
                <div class="lg:w-2/3 bg-white lg:border border-gray-100 lg:shadow-sm rounded-3xl lg:p-8 relative min-h-[60vh] lg:min-h-[70vh] flex-col"
                    :class="isMobileOpen ? 'flex' : 'hidden lg:flex'">

                    {{-- TOMBOL KEMBALI DI MOBILE --}}
                    <button @click="isMobileOpen = false"
                        class="lg:hidden flex items-center mt-4 w-fit text-xs font-black text-gray-500 hover:text-black px-4 py-2 rounded-xl transition mb-6 gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                        Kembali ke Daftar
                    </button>

                    {{-- Loop data untuk Panel Detail --}}
                    @foreach ($requests as $req)
                        @php
                            $histories = $req->activity_history
                                ? array_reverse($req->activity_history)
                                : [
                                    [
                                        'status' => $req->status,
                                        'date' => $req->updated_at->toDateTimeString(),
                                        'note' => $req->rejection_reason ?? 'Pembuatan awal pengajuan.',
                                    ],
                                ];
                        @endphp

                        <div x-show="activeId === {{ $req->id }}" x-cloak
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-4"
                            x-transition:enter-end="opacity-100 translate-y-0">

                            {{-- Header Detail --}}
                            <div
                                class="pb-6 mb-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div>
                                    <h2 class="font-black text-xl lg:text-2xl text-gray-900 leading-tight pr-4">
                                        {{ $req->video->title }}</h2>
                                </div>
                                <a href="{{ route('catalog.show', $req->video->id) }}"
                                    class="shrink-0 inline-flex items-center justify-center py-2 px-4 bg-gray-50 border border-gray-200 rounded-xl text-[10px] font-black text-gray-700 hover:bg-black hover:text-white hover:border-black transition gap-2 uppercase tracking-widest w-full sm:w-auto">
                                    Tonton Video
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </a>
                            </div>

                            {{-- Timeline Body --}}
                            <div>
                                <h4
                                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Riwayat Pemrosesan
                                </h4>

                                <div class="relative border-l-2 border-gray-100 ml-2 space-y-8">
                                    @foreach ($histories as $index => $history)
                                        <div class="ml-6 relative">
                                            {{-- Titik Timeline (Dynamic Color) --}}
                                            <div
                                                class="absolute -left-[31px] mt-1 w-3.5 h-3.5 rounded-full ring-4 ring-white flex items-center justify-center
                                                {{ $history['status'] === 'approved' ? 'bg-green-500' : '' }}
                                                {{ $history['status'] === 'rejected' ? 'bg-red-500' : '' }}
                                                {{ $history['status'] === 'expired' ? 'bg-gray-400' : '' }}
                                                {{ $history['status'] === 'pending' ? 'bg-orange-500' : '' }}">
                                                @if ($index === 0)
                                                    <div class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></div>
                                                @endif
                                            </div>

                                            <div
                                                class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                                {{-- Label Status --}}
                                                @if ($history['status'] === 'pending')
                                                    <span
                                                        class="text-[11px] font-black uppercase text-orange-600 tracking-wider">Sedang
                                                        Diproses</span>
                                                @elseif($history['status'] === 'approved')
                                                    <span
                                                        class="text-[11px] font-black uppercase text-green-600 tracking-wider">Akses
                                                        Disetujui</span>
                                                @elseif($history['status'] === 'rejected')
                                                    <span
                                                        class="text-[11px] font-black uppercase text-red-600 tracking-wider">Pengajuan
                                                        Ditolak</span>
                                                @elseif($history['status'] === 'expired')
                                                    <span
                                                        class="text-[11px] font-black uppercase text-gray-500 tracking-wider">Waktu
                                                        Habis</span>
                                                @else
                                                    <span
                                                        class="text-[11px] font-black uppercase text-gray-600 tracking-wider">{{ $history['status'] }}</span>
                                                @endif

                                                {{-- Waktu --}}
                                                <span
                                                    class="text-[10px] font-bold text-gray-400 bg-gray-50 border border-gray-100 px-2 py-1 rounded-md w-fit">
                                                    {{ \Carbon\Carbon::parse($history['date'])->format('d M Y, H:i') }}
                                                </span>
                                            </div>

                                            {{-- Catatan --}}
                                            <div
                                                class="bg-gray-50/50 border border-gray-100 rounded-xl p-4 mt-2 hover:bg-gray-50 transition">
                                                <p class="text-xs text-gray-600 font-medium leading-relaxed">
                                                    {{ $history['note'] ?? 'Tidak ada catatan khusus.' }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    @endforeach

                </div>
            </div>

        @endif

    </div>
</x-app-layout>
