<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl tracking-tighter text-gray-900">Manajemen Konten</h2>
    </x-slot>

    <div x-data="{
        tab: localStorage.getItem('admin_tab') || 'upload',
    
        // State Modal Preview Video
        showModal: false,
        activeTitle: '',
        activeDesc: '',
        activeVideo: '',
    
        // State Form Edit Video
        vidEditMode: false,
        vidFormAction: '{{ route('admin.videos.store') }}',
        vidTitle: '{{ old('title') }}',
        vidCat: '{{ old('category_id') }}',
        vidDesc: '{{ old('description') }}',
    
        openModal(e) {
            let btn = e.currentTarget;
            this.activeTitle = btn.getAttribute('data-title');
            this.activeDesc = btn.getAttribute('data-desc') || 'Tidak ada deskripsi.';
            this.activeVideo = btn.getAttribute('data-url');
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.$refs.vidPlayer.pause();
            this.activeVideo = '';
        },
        editVideo(title, cat, desc, updateUrl) {
            this.vidEditMode = true;
            this.vidTitle = title;
            this.vidCat = cat;
            this.vidDesc = desc;
            this.vidFormAction = updateUrl;
            this.tab = 'upload';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        cancelVidEdit() {
            this.vidEditMode = false;
            this.vidTitle = '';
            this.vidCat = '';
            this.vidDesc = '';
            this.vidFormAction = '{{ route('admin.videos.store') }}';
        }
    }" x-init="$watch('tab', val => localStorage.setItem('admin_tab', val))" class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-1 space-y-6">
                <div class="flex bg-white p-1 rounded-2xl border border-gray-100 shadow-sm">
                    <button @click="tab = 'upload'" :class="tab === 'upload' ? 'bg-black text-white' : 'text-gray-500'"
                        class="flex-1 py-3 rounded-xl font-bold transition text-sm">Upload Video</button>
                    <button @click="tab = 'kategori'"
                        :class="tab === 'kategori' ? 'bg-black text-white' : 'text-gray-500'"
                        class="flex-1 py-3 rounded-xl font-bold transition text-sm">Kelola Kategori</button>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm min-h-[450px]">

                    <div x-show="tab === 'upload'" x-cloak>
                        <h3 class="font-black text-lg mb-6">
                            <span x-text="vidEditMode ? 'EDIT VIDEO' : 'UPLOAD VIDEO'"></span><span
                                class="text-red-500">.</span>
                        </h3>

                        <form :action="vidFormAction" method="POST" enctype="multipart/form-data"
                            x-data="{ uploading: false }" @submit="uploading = true" class="space-y-4">
                            @csrf

                            <template x-if="vidEditMode">
                                <input type="hidden" name="_method" value="PATCH">
                            </template>

                            <div>
                                <input type="text" name="title" x-model="vidTitle" placeholder="Judul Video"
                                    class="w-full rounded-2xl border-gray-200 focus:ring-black focus:border-black"
                                    required>
                                @error('title')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <select name="category_id" x-model="vidCat"
                                    class="w-full rounded-2xl border-gray-200 focus:ring-black focus:border-black"
                                    required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <textarea name="description" x-model="vidDesc" placeholder="Deskripsi video..."
                                class="w-full rounded-2xl border-gray-200 focus:ring-black focus:border-black" rows="3"></textarea>

                            <div x-data="{ isDragging: false, thumbName: '' }" @dragover.prevent="isDragging = true"
                                @dragleave.prevent="isDragging = false"
                                @drop.prevent="isDragging = false; 
                                    if($event.dataTransfer.files.length) { 
                                        $refs.thumbInput.files = $event.dataTransfer.files; 
                                        thumbName = $event.dataTransfer.files[0].name; 
                                    }"
                                :class="isDragging ? 'border-black bg-white border-dashed' : 'border-gray-200 bg-gray-50/50'"
                                class="border-2 rounded-2xl p-4 transition hover:bg-white cursor-pointer">

                                <label
                                    class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Gambar
                                    Sampul (Thumbnail)</label>

                                <input type="file" name="thumbnail" x-ref="thumbInput"
                                    @change="thumbName = $event.target.files[0] ? $event.target.files[0].name : ''"
                                    class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-black file:text-white hover:file:bg-gray-800"
                                    accept="image/jpeg,image/png,image/webp">

                                <p class="text-[10px] text-gray-400 mt-2">JPG/PNG/WEBP atau seret file ke sini</p>

                                <p x-show="thumbName" x-cloak class="text-xs font-bold text-blue-600 mt-2"
                                    x-text="'Dipilih: ' + thumbName"></p>

                                <p x-show="vidEditMode" x-cloak
                                    class="text-xs text-orange-500 mt-2 font-bold bg-orange-50 py-1 px-2 rounded-lg inline-block">
                                    *Biarkan kosong jika tidak ingin mengubah gambar.</p>

                                @error('thumbnail')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-data="{ isDragging: false, fileName: '' }" @dragover.prevent="isDragging = true"
                                @dragleave.prevent="isDragging = false"
                                @drop.prevent="isDragging = false; 
                                    if($event.dataTransfer.files.length) { 
                                        $refs.fileInput.files = $event.dataTransfer.files; 
                                        fileName = $event.dataTransfer.files[0].name; 
                                    }"
                                :class="isDragging ? 'border-black bg-gray-50' : 'border-gray-200'"
                                class="border-2 border-dashed rounded-2xl p-6 text-center transition">

                                <input type="file" name="video" x-ref="fileInput"
                                    @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                                    class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-black file:text-white hover:file:bg-gray-800"
                                    accept="video/mp4,video/x-m4v,video/*" :required="!vidEditMode">

                                <p class="text-[10px] text-gray-400 mt-2">MP4/MOV (Maks 100MB) atau seret file ke sini
                                </p>
                                <p x-show="fileName" x-cloak class="text-xs font-bold text-blue-600 mt-2"
                                    x-text="'File: ' + fileName"></p>
                                <p x-show="vidEditMode" x-cloak
                                    class="text-xs text-orange-500 mt-2 font-bold bg-orange-50 py-1 rounded-lg">*Biarkan
                                    kosong jika tidak ingin mengubah file video.</p>
                                @error('video')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex gap-2">
                                <button type="submit" :disabled="uploading"
                                    class="flex-1 bg-black text-white py-3 rounded-2xl font-black hover:bg-gray-800 transition disabled:opacity-50">
                                    <span x-show="!uploading"
                                        x-text="vidEditMode ? 'SIMPAN PERUBAHAN' : 'PUBLIKASIKAN VIDEO'"></span>
                                    <span x-show="uploading" x-cloak>SEDANG MEMPROSES...</span>
                                </button>

                                <button type="button" x-show="vidEditMode" @click="cancelVidEdit()"
                                    class="px-6 py-3 font-bold text-gray-500 bg-gray-100 rounded-2xl hover:bg-red-50 hover:text-red-500 transition-all">
                                    BATAL
                                </button>
                            </div>
                        </form>
                    </div>

                    <div x-show="tab === 'kategori'" x-cloak class="space-y-6" x-data="{ editMode: false, name: '', action: '{{ route('admin.categories.store') }}' }">
                        <h3 class="font-black text-lg">
                            <span x-text="editMode ? 'EDIT KATEGORI' : 'KELOLA KATEGORI'"></span><span
                                class="text-red-500">.</span>
                        </h3>
                        <form :action="action" method="POST" class="space-y-3">
                            @csrf
                            <template x-if="editMode"><input type="hidden" name="_method"
                                    value="PATCH"></template>
                            <input type="text" name="name" x-model="name" placeholder="Nama kategori..."
                                class="w-full rounded-2xl border-gray-200" required>
                            <div class="flex gap-2">
                                <button
                                    class="flex-1 bg-black text-white py-3 rounded-2xl font-black hover:bg-gray-800 transition"
                                    x-text="editMode ? 'UPDATE' : 'TAMBAH'"></button>
                                <button type="button" x-show="editMode"
                                    @click="editMode = false; name = ''; action = '{{ route('admin.categories.store') }}'"
                                    class="px-6 py-3 font-bold text-gray-500 bg-gray-100 rounded-2xl hover:bg-red-50 hover:text-red-500 transition-all">BATAL</button>
                            </div>
                        </form>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($categories as $cat)
                                <div class="flex items-center bg-white border border-gray-200 px-4 py-2 rounded-2xl">
                                    <span class="text-sm font-bold">{{ $cat->name }}</span>
                                    <div class="flex items-center ml-3 space-x-2">
                                        <button
                                            @click="editMode = true; name = '{{ $cat->name }}'; action = '{{ route('admin.categories.update', $cat->id) }}'"
                                            class="text-gray-400 hover:text-blue-600 transition p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}"
                                            method="POST" onsubmit="return confirm('Hapus kategori ini?')"
                                            class="flex items-center">
                                            @csrf @method('DELETE')
                                            <button class="text-gray-400 hover:text-red-600 transition p-1"><svg
                                                    class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg></button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                    <h3 class="font-black text-lg">DAFTAR VIDEO</h3>
                    <span
                        class="text-xs bg-gray-100 px-3 py-1 rounded-full font-bold text-gray-600">{{ $videos->total() }}
                        Total Video</span>
                </div>

                <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100">
                    <form method="GET" action="{{ route('admin.videos.index') }}"
                        class="flex flex-col sm:flex-row gap-3">

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari judul video..."
                            class="flex-1 rounded-xl border-gray-200 focus:ring-black focus:border-black text-sm">

                        <select name="category" onchange="this.form.submit()"
                            class="rounded-xl border-gray-200 focus:ring-black focus:border-black text-sm">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                            class="bg-black text-white px-6 py-2 rounded-xl font-bold text-sm hover:bg-gray-800 transition">
                            CARI
                        </button>

                        @if (request('search') || request('category'))
                            <a href="{{ route('admin.videos.index') }}"
                                class="bg-white border border-gray-200 text-gray-500 px-4 py-2 rounded-xl font-bold text-sm hover:bg-gray-100 transition flex items-center justify-center">
                                RESET
                            </a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-400 font-bold">
                            <tr>
                                <th class="px-6 py-4">Video</th>
                                <th class="px-6 py-4 hidden md:table-cell">Deskripsi</th>
                                <th class="px-6 py-4 hidden sm:table-cell">Kategori</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($videos as $video)
                                <tr class="hover:bg-gray-50 transition-colors group">
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-gray-900">{{ $video->title }}</p>
                                        <p class="text-xs text-blue-500 font-semibold sm:hidden mt-1">
                                            {{ $video->category->name ?? '-' }}</p>
                                    </td>

                                    <td class="px-6 py-4 hidden md:table-cell max-w-xs">
                                        <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                            {{ $video->description ?: '-' }}</p>
                                    </td>

                                    <td class="px-6 py-4 hidden sm:table-cell text-sm text-gray-600 font-medium">
                                        {{ $video->category->name ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-3">
                                            <button type="button"
                                                @click="editVideo('{{ addslashes($video->title) }}', '{{ $video->category_id }}', '{{ addslashes($video->description) }}', '{{ route('admin.videos.update', $video->id) }}')"
                                                class="text-orange-500 font-black text-xs hover:underline">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </button>

                                            <button type="button" data-title="{{ $video->title }}"
                                                data-desc="{{ $video->description }}"
                                                data-url="{{ route('admin.video.stream', $video->id) }}"
                                                @click="openModal($event)"
                                                class="text-blue-500 font-black text-xs hover:underline">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </button>

                                            <form action="{{ route('admin.videos.destroy', $video->id) }}"
                                                method="POST" onsubmit="return confirm('Hapus video ini?')">
                                                @csrf @method('DELETE')
                                                <button
                                                    class="text-red-400 font-black hover:text-red-600 text-xs transition">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div
                                            class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <p class="text-gray-400 font-bold">Belum ada video yang diupload.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($videos->hasPages())
                    <div class="p-4 border-t border-gray-50 bg-gray-50/50">
                        {{ $videos->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div x-show="showModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
            @keydown.escape.window="closeModal()">

            <div @click.away="closeModal()"
                class="bg-white rounded-3xl w-full max-w-4xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white shrink-0">
                    <h3 class="font-black text-xl text-gray-900 pr-8" x-text="activeTitle"></h3>
                    <button @click="closeModal()"
                        class="text-gray-400 hover:text-red-500 transition-colors p-2 rounded-full hover:bg-red-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="bg-black w-full aspect-video shrink-0 relative flex items-center justify-center group">
                    <video x-ref="vidPlayer" controls class="w-full h-full max-h-[50vh] bg-black"
                        :src="activeVideo" controlsList="nodownload"></video>
                </div>

                <div class="p-6 overflow-y-auto flex-1 bg-gray-50">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Deskripsi Video</h4>
                    <p class="text-gray-700 text-sm whitespace-pre-wrap leading-relaxed" x-text="activeDesc"></p>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
