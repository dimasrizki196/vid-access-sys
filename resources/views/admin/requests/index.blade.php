<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl tracking-tighter text-gray-900">Kelola Persetujuan<span
                class="text-red-500">.</span></h2>
    </x-slot>

    <div x-data="{
        showModal: false,
        showRejectModal: false,
        showHistoryModal: false,
        historyData: [],
        reqId: '',
        userName: '',
        videoTitle: '',
        filterType: '{{ request('filter_type', '') }}',
        openModal(id, user, video) {
            this.reqId = id;
            this.userName = user;
            this.videoTitle = video;
            this.showModal = true;
        },
        openRejectModal(id, user) {
            this.reqId = id;
            this.userName = user;
            this.showRejectModal = true;
        },
        openHistory(history) {
            this.historyData = history;
            this.showHistoryModal = true;
        }
    }" class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        {{-- MENU NAVIGASI TAB --}}
        <div class="flex space-x-2 sm:space-x-4 mb-6 overflow-x-auto pb-2 [&::-webkit-scrollbar]:hidden">
            @foreach (['pending' => 'Menunggu Persetujuan', 'aktif' => 'Sedang Aktif', 'kadaluarsa' => 'Kadaluarsa', 'ditolak' => 'Ditolak'] as $slug => $label)
                <a href="{{ route('admin.requests.index', array_merge(request()->query(), ['tab' => $slug])) }}"
                    class="{{ $tab === $slug ? ($slug === 'pending' ? 'bg-black text-white shadow-md' : ($slug === 'aktif' ? 'bg-green-500 text-white shadow-md shadow-green-500/20' : ($slug === 'kadaluarsa' ? 'bg-red-500 text-white shadow-md shadow-red-500/20' : 'bg-gray-800 text-white shadow-md'))) : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50' }} px-5 py-2.5 rounded-full font-bold text-xs sm:text-sm transition-all whitespace-nowrap flex items-center gap-2">
                    {{ $label }}
                    <span
                        class="{{ $tab === $slug ? 'bg-white/90 text-black' : 'bg-gray-100 text-gray-500' }} px-2 py-0.5 rounded-full text-[10px]">{{ $counts[$slug] }}</span>
                </a>
            @endforeach
        </div>

        {{-- BAR PENCARIAN & FILTER DINAMIS --}}
        <form method="GET" action="{{ route('admin.requests.index') }}"
            class="mb-6 bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-3 items-end">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="flex-1 w-full">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama, email, judul video..."
                    class="w-full text-sm rounded-xl border-gray-200 focus:border-black focus:ring-black">
            </div>

            <div class="w-full md:w-48">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Kategori
                    Video</label>
                <select name="category_id"
                    class="w-full text-sm rounded-xl border-gray-200 focus:border-black focus:ring-black">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="w-full md:w-36">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Tipe
                    Waktu</label>
                <select name="filter_type" x-model="filterType"
                    class="w-full text-sm rounded-xl border-gray-200 focus:border-black focus:ring-black">
                    <option value="">Semua Waktu</option>
                    <option value="harian">Pilih Tanggal</option>
                    <option value="bulanan">Pilih Bulan</option>
                    <option value="tahunan">Pilih Tahun</option>
                </select>
            </div>

            {{-- INPUT DINAMIS BERDASARKAN TIPE WAKTU --}}
            <div class="w-full md:w-48" x-show="filterType !== ''" x-cloak>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nilai
                    Waktu</label>

                <input x-show="filterType === 'harian'" type="date" name="filter_date"
                    value="{{ request('filter_date') }}"
                    class="w-full text-sm rounded-xl border-gray-200 focus:border-black focus:ring-black"
                    :disabled="filterType !== 'harian'">

                <input x-show="filterType === 'bulanan'" type="month" name="filter_month"
                    value="{{ request('filter_month') }}"
                    class="w-full text-sm rounded-xl border-gray-200 focus:border-black focus:ring-black"
                    :disabled="filterType !== 'bulanan'">

                <input x-show="filterType === 'tahunan'" type="number" name="filter_year"
                    value="{{ request('filter_year', date('Y')) }}" min="2020" max="2099"
                    class="w-full text-sm rounded-xl border-gray-200 focus:border-black focus:ring-black"
                    :disabled="filterType !== 'tahunan'">
            </div>

            <div class="flex gap-2 w-full md:w-auto mt-2 md:mt-0">
                <button type="submit"
                    class="flex-1 md:flex-none px-6 py-2.5 bg-black text-white text-sm font-bold rounded-xl hover:bg-gray-800 transition whitespace-nowrap">
                    TERAPKAN
                </button>

                @if (request('search') || request('category_id') || request('filter_type'))
                    <a href="{{ route('admin.requests.index', ['tab' => $tab]) }}"
                        class="flex-1 md:flex-none px-4 py-2.5 bg-gray-100 text-gray-600 text-sm font-bold rounded-xl hover:bg-gray-200 transition text-center whitespace-nowrap">
                        RESET
                    </a>
                @endif
            </div>
        </form>

        {{-- TABEL DATA --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead
                        class="bg-gray-50 border-b border-gray-100 text-[10px] sm:text-xs uppercase text-gray-400 font-bold">
                        <tr>
                            <th class="px-4 sm:px-6 py-4">Informasi Customer</th>
                            <th class="px-4 sm:px-6 py-4">Video</th>

                            @if ($tab === 'pending')
                                <th class="px-6 py-4 hidden md:table-cell">Waktu Pengajuan</th>
                                <th class="px-4 sm:px-6 py-4 text-right">Aksi</th>
                            @elseif($tab === 'aktif')
                                <th class="px-6 py-4">Batas Waktu</th>
                                <th class="px-6 py-4 text-right">Sisa Waktu</th>
                            @elseif($tab === 'kadaluarsa')
                                <th class="px-6 py-4">Berakhir Pada</th>
                                <th class="px-6 py-4 text-right">Riwayat</th>
                            @elseif($tab === 'ditolak')
                                <th class="px-6 py-4">Ditolak Pada</th>
                                <th class="px-6 py-4 text-right">Riwayat</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($requests as $req)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-4 sm:px-6 py-4">
                                    <p class="font-black text-sm sm:text-base text-gray-900">{{ $req->user->name }}</p>
                                    <p class="text-[10px] sm:text-xs text-gray-500">{{ $req->user->email }}</p>
                                </td>
                                <td class="px-4 sm:px-6 py-4 max-w-[150px] sm:max-w-xs">
                                    <p class="font-bold text-xs sm:text-sm text-gray-800 line-clamp-2 leading-tight">
                                        {{ $req->video->title }}
                                    </p>
                                    <p class="text-[9px] sm:text-[10px] font-bold text-blue-500 uppercase mt-1">
                                        {{ $req->video->category->name ?? 'Kategori' }}
                                    </p>
                                </td>

                                {{-- KONTEN DINAMIS BERDASARKAN TAB --}}
                                @if ($tab === 'pending')
                                    <td
                                        class="px-6 py-4 text-xs text-gray-500 font-medium whitespace-nowrap hidden md:table-cell">
                                        {{ $req->created_at->diffForHumans() }}

                                        @if ($req->activity_history)
                                            <div class="mt-2">
                                                <button type="button"
                                                    @click="openHistory({{ json_encode($req->activity_history) }})"
                                                    class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg hover:bg-gray-200 transition">
                                                    Lihat Riwayat ({{ count($req->activity_history) }})
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 sm:px-6 py-4">
                                        <div class="flex items-center justify-end gap-1.5 sm:gap-2">
                                            <button type="button"
                                                @click="openModal('{{ $req->id }}', '{{ addslashes($req->user->name) }}', '{{ addslashes($req->video->title) }}')"
                                                class="px-3 sm:px-4 py-2 bg-black text-white text-[10px] sm:text-xs font-bold rounded-xl hover:bg-gray-800 transition">
                                                SETUJUI
                                            </button>
                                            <button type="button"
                                                @click="openRejectModal('{{ $req->id }}', '{{ addslashes($req->user->name) }}')"
                                                class="px-3 sm:px-4 py-2 bg-white text-red-600 text-[10px] sm:text-xs font-bold rounded-xl hover:bg-red-50 transition border border-red-200">
                                                TOLAK
                                            </button>
                                        </div>
                                    </td>
                                @elseif($tab === 'aktif')
                                    <td class="px-6 py-4 text-xs text-gray-900 font-bold whitespace-nowrap">
                                        {{ $req->videoAccess->end_time->format('d M Y, H:i') }}
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right text-xs font-black text-green-600 whitespace-nowrap">
                                        {{ $req->videoAccess->end_time->diffForHumans() }}
                                        @if ($req->activity_history)
                                            <div class="mt-2 flex justify-end">
                                                <button type="button"
                                                    @click="openHistory({{ json_encode($req->activity_history) }})"
                                                    class="inline-flex items-center gap-1 px-3 py-1 bg-green-50 text-green-700 text-[10px] font-bold rounded-lg hover:bg-green-100 transition">
                                                    Lihat Riwayat ({{ count($req->activity_history) }})
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                @elseif($tab === 'kadaluarsa')
                                    <td class="px-6 py-4 text-xs text-red-500 font-bold whitespace-nowrap">
                                        {{ $req->videoAccess->end_time->format('d M Y, H:i') }}
                                        <p class="text-[10px] font-medium text-gray-400 mt-1">
                                            (Telah berlalu
                                            {{ $req->videoAccess->end_time->diffForHumans(null, true) }})
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($req->activity_history)
                                            <button type="button"
                                                @click="openHistory({{ json_encode($req->activity_history) }})"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 text-gray-700 text-[10px] sm:text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Lihat Riwayat
                                            </button>
                                        @endif
                                    </td>
                                @elseif($tab === 'ditolak')
                                    <td class="px-6 py-4">
                                        <p class="text-xs font-bold text-gray-900">
                                            {{ $req->updated_at->format('d M Y, H:i') }}
                                        </p>
                                        <p
                                            class="text-[10px] text-red-600 bg-red-50 px-2 py-1 rounded mt-1 inline-block font-medium">
                                            Alasan: {{ $req->rejection_reason ?? 'Tidak ada alasan' }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($req->activity_history)
                                            <button type="button"
                                                @click="openHistory({{ json_encode($req->activity_history) }})"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 text-gray-700 text-[10px] sm:text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Lihat Riwayat
                                            </button>
                                        @endif
                                    </td>
                                @endif

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 sm:px-6 py-16 text-center">
                                    <div
                                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-400 font-bold">Tidak ada data ditemukan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if (method_exists($requests, 'links') && $requests->hasPages())
                <div class="p-4 border-t border-gray-50 bg-gray-50/50">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>

        {{-- MODAL PERSETUJUAN --}}
        <div x-show="showModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0 bg-black/60 backdrop-blur-sm"
            x-transition.opacity>
            <div @click.away="showModal = false"
                class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
                <div class="p-5 sm:p-6 border-b border-gray-100">
                    <h3 class="font-black text-xl text-gray-900">Beri Akses Video</h3>
                    <p class="text-xs text-gray-500 mt-1">Tentukan batas waktu tonton untuk customer ini.</p>
                </div>
                <form :action="'/admin/requests/' + reqId + '/approve'" method="POST" class="p-5 sm:p-6 space-y-4">
                    @csrf @method('PATCH')
                    <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Customer</p>
                        <p class="font-black text-sm text-gray-900 mb-3 line-clamp-1" x-text="userName"></p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Video</p>
                        <p class="font-bold text-sm text-blue-600 line-clamp-2 leading-tight" x-text="videoTitle"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">Batas Waktu Akses <span
                                class="text-red-500">*</span></label>
                        <input type="datetime-local" name="end_time" required
                            class="w-full rounded-xl border-gray-200 focus:ring-black focus:border-black text-sm bg-white"
                            min="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                    <div class="flex gap-2 pt-4">
                        <button type="button" @click="showModal = false"
                            class="flex-1 px-4 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition text-xs sm:text-sm">BATAL</button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-black text-white font-black rounded-xl hover:bg-gray-800 transition shadow-lg shadow-black/20 text-xs sm:text-sm">BERIKAN
                            AKSES</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL PENOLAKAN --}}
        <div x-show="showRejectModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0 bg-black/60 backdrop-blur-sm"
            x-transition.opacity>
            <div @click.away="showRejectModal = false"
                class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
                <form :action="'/admin/requests/' + reqId + '/reject'" method="POST" class="p-6 space-y-5">
                    @csrf @method('PATCH')
                    <div class="space-y-2">
                        <h3 class="font-black text-lg text-red-600">Tolak Akses</h3>
                        <p class="text-sm text-gray-500">Berikan alasan penolakan untuk <span class="font-bold"
                                x-text="userName"></span>.</p>
                    </div>
                    <div>
                        <textarea id="reason" name="reason" rows="4"
                            class="w-full rounded-2xl border border-gray-200 bg-gray-50 text-sm px-4 py-3 focus:border-red-500 focus:ring-red-500 resize-none"
                            placeholder="Alasan penolakan..." required></textarea>
                    </div>
                    <div class="grid gap-3">
                        <button type="submit"
                            class="w-full py-3 bg-red-600 text-white rounded-xl font-black hover:bg-red-700 transition">KIRIM
                            PENOLAKAN</button>
                        <button type="button" @click="showRejectModal = false"
                            class="w-full py-3 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition text-sm">BATAL</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL RIWAYAT (HISTORY) --}}
        <div x-show="showHistoryModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0 bg-black/60 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <div @click.away="showHistoryModal = false"
                class="bg-white rounded-3xl w-full max-w-md shadow-2xl flex flex-col max-h-[85vh] sm:max-h-[80vh] overflow-hidden"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100">

                {{-- HEADER (Sticky) --}}
                <div class="p-5 sm:p-6 border-b border-gray-100 flex justify-between items-center bg-white z-10">
                    <div>
                        <h3 class="font-black text-xl text-gray-900">Riwayat Pengajuan</h3>
                        <p class="text-[10px] sm:text-xs font-bold text-gray-400 mt-1"
                            x-text="historyData.length + ' Catatan Aktivitas'"></p>
                    </div>
                    <button @click="showHistoryModal = false"
                        class="w-8 h-8 flex items-center justify-center bg-gray-50 text-gray-400 hover:text-gray-900 hover:bg-gray-200 rounded-full transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                {{-- BODY / TIMELINE (Scrollable) --}}
                <div
                    class="p-5 sm:p-6 overflow-y-auto bg-gray-50/50 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:bg-gray-300 [&::-webkit-scrollbar-thumb]:rounded-full">
                    <div class="relative border-l-2 border-gray-200 ml-3 space-y-6 pb-2">
                        <template x-for="(item, index) in historyData" :key="index">
                            <div class="ml-6 relative">

                                {{-- Titik Timeline Dinamis Berdasarkan Status --}}
                                <div class="absolute -left-[31px] mt-1.5 w-4 h-4 rounded-full ring-4 ring-gray-50 flex items-center justify-center"
                                    :class="{
                                        'bg-green-500': item.status === 'approved',
                                        'bg-red-500': item.status === 'rejected',
                                        'bg-gray-400': item.status === 'expired',
                                        'bg-orange-500': item.status === 'pending',
                                        'bg-black': !['approved', 'rejected', 'expired', 'pending'].includes(item
                                            .status)
                                    }">
                                    {{-- Animasi ping untuk data terbaru (paling atas) --}}
                                    <div x-show="index === 0" class="w-1.5 h-1.5 bg-white rounded-full animate-pulse">
                                    </div>
                                </div>

                                {{-- Card Konten Riwayat --}}
                                <div
                                    class="bg-white border border-gray-100 p-4 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300">
                                    <div class="flex justify-between items-start mb-2.5 gap-3">
                                        <span
                                            class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-lg"
                                            :class="{
                                                'bg-green-50 text-green-600': item.status === 'approved',
                                                'bg-red-50 text-red-600': item.status === 'rejected',
                                                'bg-gray-100 text-gray-600': item.status === 'expired',
                                                'bg-orange-50 text-orange-600': item.status === 'pending',
                                                'bg-gray-800 text-white': !['approved', 'rejected', 'expired',
                                                    'pending'].includes(item.status)
                                            }"
                                            x-text="item.status">
                                        </span>
                                        <span
                                            class="text-[9px] sm:text-[10px] text-gray-400 font-bold whitespace-nowrap"
                                            x-text="item.date"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed font-medium"
                                        x-text="item.note || 'Tidak ada catatan.'"></p>
                                </div>

                            </div>
                        </template>
                    </div>
                </div>

                {{-- FOOTER (Sticky) --}}
                <div class="p-4 sm:p-5 border-t border-gray-100 bg-white z-10">
                    <button type="button" @click="showHistoryModal = false"
                        class="w-full py-3.5 bg-gray-100 text-gray-700 font-black tracking-wide rounded-xl hover:bg-gray-200 transition text-sm">
                        TUTUP RIWAYAT
                    </button>
                </div>

            </div>
        </div>

    </div>
</x-app-layout>
